import os
import pickle
import pandas as pd
from sqlalchemy.orm import Session
from sqlalchemy import or_, and_

from app.models.partido import Equipo, Partido, Estadistica

# ============================================================
# CARGAR EL ÁRBOL DE DECISIONES
# ============================================================
MODEL_PATH = os.path.join(os.path.dirname(__file__), "../../data/arbol_decisiones_v2.pkl")

try:
    with open(MODEL_PATH, "rb") as f:
        arbol_modelo = pickle.load(f)
    print("✅ Árbol de decisiones cargado correctamente")
except Exception as e:
    arbol_modelo = None
    print(f"⚠️  No se pudo cargar el árbol: {e}")

# ============================================================
# MAPA DE RECOMENDACIONES POR ESTILO (del árbol)
# ============================================================
RECOMENDACIONES_ESTILO = {
    "posesion": {
        "descripcion":   "Equipo de posesión — busca dominar el balón y construir desde atrás",
        "ataque_extra":  "Presionar alto para robarle el balón en su salida — son vulnerables bajo presión intensa",
        "defensa_extra": "Bloque medio compacto, cerrar líneas de pase interiores, no perseguir el balón",
    },
    "presion_alta": {
        "descripcion":   "Equipo de presión alta — agresivo en la recuperación, deja espacios a sus espaldas",
        "ataque_extra":  "Pelota larga a referencia y segunda jugada — aprovechar los espacios que deja su presión",
        "defensa_extra": "Salida limpia desde atrás con pase corto, resistir su presión los primeros 15 minutos",
    },
    "ofensivo": {
        "descripcion":   "Equipo muy ofensivo — genera muchas ocasiones pero puede ser permeable atrás",
        "ataque_extra":  "Aprovechar los espacios que dejan al volcarse al ataque — transiciones rápidas",
        "defensa_extra": "Línea defensiva media-baja, no dejar espacios a sus espaldas, marcar a sus extremos",
    },
    "contraataque": {
        "descripcion":   "Equipo de contraataque — cede el balón y golpea en velocidad",
        "ataque_extra":  "Paciencia en ataque posicional, no abrir espacios, circular el balón horizontalmente",
        "defensa_extra": "No adelantar líneas innecesariamente, cuidar las espaldas de los laterales",
    },
    "bloque_medio": {
        "descripcion":   "Equipo de bloque medio — defiende ordenado y espera el error rival",
        "ataque_extra":  "Centros laterales, tiros de larga distancia y desbordes individuales para abrir el bloque",
        "defensa_extra": "Vigilar sus salidas rápidas en transición — son peligrosos al contraataque",
    },
    "directo": {
        "descripcion":   "Equipo de juego directo — pelota larga al delantero referencia y segunda jugada",
        "ataque_extra":  "Superar su primera línea con pase y desde ahí tener superioridad numérica",
        "defensa_extra": "Dominar el juego aéreo, ganar segundas jugadas, línea alta para atrapar offside",
    },
}

# ============================================================
# MAPEO DE IDs: Laravel (fulbo) → tacticas_ia
# ============================================================
MAPA_EQUIPOS = {
    37: 314,  # Bolívar
    38: 320,  # The Strongest
    39: 312,  # Always Ready
    40: 313,  # Blooming
    41: 318,  # Oriente Petrolero
    42: 311,  # Aurora
    43: 316,  # Jorge Wilstermann
    44: 317,  # Nacional Potosí
    45: 319,  # Royal Pari
    46: 315,  # Guabirá
    47: 321,  # Santa Cruz
    48: 322,  # Independiente Petrolero
    49: 323,  # Real Tomayapo
    50: 324,  # San Antonio Bulo Bulo
    51: 325,  # Universitario de Vinto
    52: 326,  # Real Oruro
    53: 327,  # Gualberto Villarroel SJ
}


class RecomendadorTactico:
    def __init__(self, db: Session):
        self.db = db

    def generar(self, mi_equipo_id: int, rival_id: int, ultimos_n: int = 5) -> dict:

        # ── Convertir IDs de Laravel → tacticas_ia ───────────────────────
        mi_equipo_id_ia = MAPA_EQUIPOS.get(mi_equipo_id, mi_equipo_id)
        rival_id_ia     = MAPA_EQUIPOS.get(rival_id, rival_id)
        

        # ── Buscar equipos por nombre usando el ID original de Laravel ────
        mi_equipo = self.db.query(Equipo).filter(Equipo.id == mi_equipo_id_ia).first()
        rival     = self.db.query(Equipo).filter(Equipo.id == rival_id_ia).first()

        if not mi_equipo:
            raise ValueError(f"No se encontró el equipo con id {mi_equipo_id_ia} en tacticas_ia")
        if not rival:
            raise ValueError(f"No se encontró el equipo rival con id {rival_id_ia} en tacticas_ia")

        partidos_rival = (
            self.db.query(Partido)
            .filter(or_(
                Partido.equipo_local_id    == rival_id_ia,
                Partido.equipo_visitante_id == rival_id_ia
            ))
            .order_by(Partido.fecha.desc())
            .limit(ultimos_n)
            .all()
        )

        if len(partidos_rival) < 3:
            raise ValueError(f"No hay suficientes partidos del rival ({len(partidos_rival)}). Mínimo 3.")

        metricas        = self._calcular_metricas(rival_id_ia, partidos_rival)
        estilo_ia       = self._predecir_estilo_ia(metricas)
        analisis        = self._analizar_rival(metricas, partidos_rival, rival_id_ia, estilo_ia)
        recomendaciones = self._generar_recomendaciones(metricas, estilo_ia)

        return {
            "mi_equipo":           mi_equipo.nombre,
            "rival":               rival.nombre,
            "partidos_analizados": len(partidos_rival),
            "estilo_rival_ia":     estilo_ia,
            "analisis_rival":      analisis,
            "recomendaciones":     recomendaciones,
            "confianza":           self._calcular_confianza(len(partidos_rival), metricas),
            "nota":                "Recomendaciones generadas con árbol de decisiones entrenado con datos de la Liga Boliviana."
        }

    # ============================================================
    # PREDICCIÓN DEL ÁRBOL DE DECISIONES
    # ============================================================
    def _predecir_estilo_ia(self, metricas: dict) -> str:
        if arbol_modelo is None:
            return "sin_modelo"

        try:
            pases_completados = metricas.get("promedio_pases_totales", 300) * metricas["precision_pase"]

            entrada = pd.DataFrame([{
                "tiros_totales_visitante":      metricas["promedio_tiros"],
                "tiros_a_puerta_visitante":     metricas["promedio_tiros_puerta"],
                "posesion_pct_visitante":       metricas["promedio_posesion"],
                "pases_totales_visitante":      metricas.get("promedio_pases_totales", 300),
                "pases_completados_visitante":  pases_completados,
                "faltas_visitante":             metricas["promedio_faltas"],
                "tarjetas_amarillas_visitante": metricas["promedio_amarillas"],
                "tarjetas_rojas_visitante":     metricas["promedio_rojas"],
                "fueras_de_juego_visitante":    metricas["promedio_fuera_juego"],
                "es_local_visitante":           0,
                "corners_visitante":            metricas["promedio_corners"],
            }])

            return arbol_modelo.predict(entrada)[0]
        except Exception as e:
            print(f"⚠️  Error en predicción del árbol: {e}")
            return "sin_modelo"

    # ============================================================
    # CALCULAR MÉTRICAS DEL RIVAL
    # ============================================================
    def _calcular_metricas(self, rival_id: int, partidos: list) -> dict:
        stats_list = []

        for partido in partidos:
            es_local = partido.equipo_local_id == rival_id
            stat = (
                self.db.query(Estadistica)
                .filter(and_(
                    Estadistica.partido_id == partido.id,
                    Estadistica.equipo_id  == rival_id
                ))
                .first()
            )

            goles_a_favor   = partido.goles_local     if es_local else partido.goles_visitante
            goles_en_contra = partido.goles_visitante if es_local else partido.goles_local

            fila = {
                "goles_a_favor":      goles_a_favor   or 0,
                "goles_en_contra":    goles_en_contra or 0,
                "resultado":          partido.resultado,
                "es_local":           es_local,
                "tiene_stats":        stat is not None,
                "tiros_totales":      stat.tiros_totales      if stat else 0,
                "tiros_a_puerta":     stat.tiros_a_puerta     if stat else 0,
                "posesion_pct":       stat.posesion_pct       if stat else 50.0,
                "pases_totales":      stat.pases_totales      if stat else 0,
                "pases_completados":  stat.pases_completados  if stat else 0,
                "faltas":             stat.faltas             if stat else 0,
                "tarjetas_amarillas": stat.tarjetas_amarillas if stat else 0,
                "tarjetas_rojas":     stat.tarjetas_rojas     if stat else 0,
                "corners":            stat.corners            if stat else 0,
                "fueras_de_juego":    stat.fueras_de_juego    if stat else 0,
                "formacion":          stat.formacion          if stat else None,
                "notas":              stat.notas              if stat else None,
            }
            stats_list.append(fila)

        df = pd.DataFrame(stats_list)

        formaciones = [f for f in df["formacion"].tolist() if f]
        formacion_mas_usada = max(set(formaciones), key=formaciones.count) if formaciones else "Desconocida"

        df["precision_pase"] = df.apply(
            lambda r: r["pases_completados"] / r["pases_totales"] if r["pases_totales"] > 0 else 0,
            axis=1
        )

        notas = [n for n in df["notas"].tolist() if n and str(n) != "nan"]
        partidos_con_stats = int(df["tiene_stats"].sum())

        return {
            "promedio_goles_favor":    float(df["goles_a_favor"].mean()),
            "promedio_goles_contra":   float(df["goles_en_contra"].mean()),
            "promedio_tiros":          float(df["tiros_totales"].mean()),
            "promedio_tiros_puerta":   float(df["tiros_a_puerta"].mean()),
            "promedio_posesion":       float(df["posesion_pct"].mean()),
            "precision_pase":          float(df["precision_pase"].mean()),
            "promedio_faltas":         float(df["faltas"].mean()),
            "promedio_amarillas":      float(df["tarjetas_amarillas"].mean()),
            "promedio_rojas":          float(df["tarjetas_rojas"].mean()),
            "promedio_corners":        float(df["corners"].mean()),
            "promedio_fuera_juego":    float(df["fueras_de_juego"].mean()),
            "promedio_pases_totales":  float(df["pases_totales"].mean()),
            "victorias":               int((df["resultado"] == "L").sum() + (df["resultado"] == "V").sum()),
            "partidos":                len(df),
            "partidos_con_stats":      partidos_con_stats,
            "formacion_mas_usada":     formacion_mas_usada,
            "notas_observadas":        notas,
        }

    # ============================================================
    # ANÁLISIS DEL RIVAL
    # ============================================================
    def _analizar_rival(self, metricas: dict, partidos: list, rival_id: int, estilo_ia: str) -> dict:
        forma = ""
        for p in partidos[:5]:
            if p.resultado == "L" and p.equipo_local_id == rival_id:
                forma += "W"
            elif p.resultado == "V" and p.equipo_visitante_id == rival_id:
                forma += "W"
            elif p.resultado == "E":
                forma += "D"
            else:
                forma += "L"

        gf  = metricas["promedio_goles_favor"]
        gc  = metricas["promedio_goles_contra"]
        pos = metricas["promedio_posesion"]

        if gf >= 2.0 and gc >= 1.5:
            tendencia = "ofensivo con defensa permeable"
        elif gf >= 2.0 and gc < 1.0:
            tendencia = "ofensivo y sólido"
        elif gc <= 0.8:
            tendencia = "muy defensivo"
        elif gf <= 1.0:
            tendencia = "conservador"
        elif pos >= 55:
            tendencia = "dominante en posesión"
        else:
            tendencia = "equilibrado"

        fortalezas, debilidades = [], []

        if gf >= 2.0:
            fortalezas.append("Alta capacidad goleadora")
        if gc <= 0.8:
            fortalezas.append("Defensa muy sólida")
        if pos >= 55:
            fortalezas.append("Dominio del balón")
        if metricas["precision_pase"] >= 0.82:
            fortalezas.append("Alta precisión de pase")
        if metricas["promedio_tiros_puerta"] >= 5:
            fortalezas.append("Muy peligroso en remate")
        if metricas["promedio_corners"] >= 6:
            fortalezas.append("Genera mucho peligro en balón parado")

        if gc >= 1.5:
            debilidades.append("Defensa permeable")
        if gf <= 1.0:
            debilidades.append("Dificultades para generar ocasiones")
        if metricas["promedio_faltas"] >= 14:
            debilidades.append("Tendencia a cometer muchas faltas")
        if metricas["promedio_fuera_juego"] >= 3:
            debilidades.append("Línea defensiva adelantada, vulnerable al espacio")
        if metricas["promedio_amarillas"] >= 2.5:
            debilidades.append("Equipo muy agresivo, propenso a quedar con inferioridad")
        if metricas["precision_pase"] < 0.70:
            debilidades.append("Poca precisión en el pase, pierde el balón fácilmente")

        descripcion_estilo = RECOMENDACIONES_ESTILO.get(
            estilo_ia, {}
        ).get("descripcion", "Estilo no determinado")

        return {
            "forma_reciente":           forma,
            "promedio_goles_a_favor":   round(gf, 2),
            "promedio_goles_en_contra": round(gc, 2),
            "tendencia":                tendencia,
            "estilo_detectado_ia":      estilo_ia,
            "descripcion_estilo":       descripcion_estilo,
            "formacion_habitual":       metricas["formacion_mas_usada"],
            "fortalezas":               fortalezas or ["Sin fortalezas claras detectadas"],
            "debilidades":              debilidades or ["Sin debilidades claras detectadas"],
            "observaciones":            metricas["notas_observadas"],
        }

    # ============================================================
    # GENERAR RECOMENDACIONES
    # ============================================================
    def _generar_recomendaciones(self, metricas: dict, estilo_ia: str) -> dict:
        ataque, defensa, alertas = [], [], []

        gf  = metricas["promedio_goles_favor"]
        gc  = metricas["promedio_goles_contra"]
        pos = metricas["promedio_posesion"]
        formacion_rival = metricas["formacion_mas_usada"]

        # ── RECOMENDACIONES DEL ÁRBOL DE DECISIONES ───────────────────────
        if estilo_ia in RECOMENDACIONES_ESTILO:
            ataque.append(f"[IA] {RECOMENDACIONES_ESTILO[estilo_ia]['ataque_extra']}")
            defensa.append(f"[IA] {RECOMENDACIONES_ESTILO[estilo_ia]['defensa_extra']}")

        # ── ATAQUE (reglas manuales) ──────────────────────────────────────
        if gc >= 1.5:
            ataque.append("El rival concede muchos goles — ir a buscar el partido desde el inicio")
            ataque.append("Presión alta para forzar errores en la salida del rival")
        else:
            ataque.append("El rival defiende bien — paciencia en la elaboración, no precipitar")
            ataque.append("Buscar espacios en transiciones rápidas tras recuperar el balón")

        if metricas["promedio_fuera_juego"] >= 3:
            ataque.append("Línea defensiva rival muy alta — explotar con carreras en profundidad y pases en diagonal")

        if metricas["promedio_faltas"] >= 14:
            ataque.append("El rival comete muchas faltas — buscar zonas de tiro libre cerca del área")

        if pos >= 58:
            ataque.append("El rival busca dominar la pelota — presión alta organizada para robar en campo rival")
        elif pos <= 42:
            ataque.append("El rival cede el balón — aprovechar la posesión para desgastarlo")

        if formacion_rival == "4-4-2":
            ataque.append("Ante un 4-4-2: atacar por el carril central entre los dos mediocentros")
        elif formacion_rival == "4-3-3":
            ataque.append("Ante un 4-3-3: aprovechar los espacios que dejan los extremos al subir")
        elif formacion_rival in ["5-3-2", "5-4-1"]:
            ataque.append("Ante defensa de 5: paciencia, mover el balón de lado a lado para abrir huecos")
        elif formacion_rival == "4-2-3-1":
            ataque.append("Ante un 4-2-3-1: atacar entre líneas para superar el doble pivote rival")

        # ── DEFENSA (reglas manuales) ─────────────────────────────────────
        if gf >= 2.0:
            defensa.append("El rival es muy goleador — línea defensiva media-baja, no dejar espacios")
            defensa.append("Marcar al hombre a sus delanteros más peligrosos desde el inicio")
        else:
            defensa.append("El rival genera pocas ocasiones — se puede arriesgar más con el balón")

        if metricas["promedio_tiros_puerta"] >= 5:
            defensa.append("El rival remata frecuentemente — cerrar los espacios de tiro dentro del área")

        if metricas["promedio_corners"] >= 6:
            defensa.append("El rival genera muchos corners — marcar en zona, cuidado con segundas jugadas")
            alertas.append("Alto peligro en balón parado — revisar marcaje en corners y faltas laterales")

        if formacion_rival == "4-3-3":
            defensa.append("Ante un 4-3-3: tapar los extremos rivales con los laterales propios")
        elif formacion_rival == "4-4-2":
            defensa.append("Ante un 4-4-2: el doble pivote propio debe controlar a los dos delanteros")

        # ── ESTILO SUGERIDO ───────────────────────────────────────────────
        if pos >= 58:
            estilo = "Contragolpe organizado: dejar que el rival tenga el balón y golpear en transición"
        elif pos <= 42:
            estilo = "Juego posicional: dominar el balón para desgastar al rival"
        elif gc >= 1.5:
            estilo = "Juego directo y vertical: el rival concede, ir a buscar el gol sin rodeos"
        else:
            estilo = "Juego mixto: equilibrio entre posesión y transiciones según el momento"

        # ── FORMACIÓN SUGERIDA ────────────────────────────────────────────
        if formacion_rival == "4-3-3" and pos >= 55:
            formacion = "4-5-1 (bloque medio para contrarrestar su posesión)"
        elif gc >= 1.5 and gf >= 2.0:
            formacion = "4-3-3 (partido abierto esperado, atacar con amplitud)"
        elif gc <= 0.8:
            formacion = "4-2-3-1 (más creatividad para romper su defensa sólida)"
        elif pos >= 58:
            formacion = "4-4-2 bloque bajo (aguantar su dominio y salir rápido)"
        else:
            formacion = "4-3-3"

        # ── ALERTAS ───────────────────────────────────────────────────────
        if metricas["promedio_amarillas"] >= 2.5:
            alertas.append("Rival muy agresivo — evitar provocaciones y duelos innecesarios")
        if gf >= 2.5:
            alertas.append("Rival muy goleador — máxima concentración desde el inicio")
        if metricas["promedio_rojas"] >= 0.3:
            alertas.append("El rival tiende a quedarse con 10 — tener variante táctica preparada")
        if metricas["notas_observadas"]:
            for nota in metricas["notas_observadas"]:
                alertas.append(f"Observación registrada: {nota}")

        return {
            "ataque":             ataque,
            "defensa":            defensa,
            "estilo":             estilo,
            "formacion_sugerida": formacion,
            "alertas":            alertas or ["Sin alertas especiales detectadas"],
        }

    # ============================================================
    # CALCULAR CONFIANZA
    # ============================================================
    def _calcular_confianza(self, n_partidos: int, metricas: dict) -> float:
        base = min(0.5 + (n_partidos - 3) * 0.05, 0.85)
        ratio_stats = metricas["partidos_con_stats"] / metricas["partidos"]
        bonus = ratio_stats * 0.10
        if arbol_modelo is not None:
            bonus += 0.05
        return round(min(base + bonus, 0.95), 2)