from sqlalchemy.orm import Session
from sqlalchemy import or_, and_
import pandas as pd
import numpy as np

from app.models.partido import Equipo, Partido, Estadistica


class RecomendadorTactico:
    def __init__(self, db: Session):
        self.db = db

    def generar(self, mi_equipo_id: int, rival_id: int, ultimos_n: int = 5) -> dict:
        mi_equipo = self.db.query(Equipo).filter(Equipo.id == mi_equipo_id).first()
        rival     = self.db.query(Equipo).filter(Equipo.id == rival_id).first()

        if not mi_equipo:
            raise ValueError(f"No se encontró el equipo con id {mi_equipo_id}")
        if not rival:
            raise ValueError(f"No se encontró el equipo rival con id {rival_id}")

        partidos_rival = (
            self.db.query(Partido)
            .filter(or_(
                Partido.equipo_local_id == rival_id,
                Partido.equipo_visitante_id == rival_id
            ))
            .order_by(Partido.fecha.desc())
            .limit(ultimos_n)
            .all()
        )

        if len(partidos_rival) < 3:
            raise ValueError(f"No hay suficientes partidos del rival ({len(partidos_rival)}). Mínimo 3.")

        metricas  = self._calcular_metricas(rival_id, partidos_rival)
        analisis  = self._analizar_rival(metricas, partidos_rival, rival_id)
        recomendaciones = self._generar_recomendaciones(metricas)

        return {
            "mi_equipo":           mi_equipo.nombre,
            "rival":               rival.nombre,
            "partidos_analizados": len(partidos_rival),
            "analisis_rival":      analisis,
            "recomendaciones":     recomendaciones,
            "confianza":           self._calcular_confianza(len(partidos_rival), metricas),
            "nota":                "Las recomendaciones son orientativas basadas en datos históricos."
        }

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
                "goles_a_favor":      goles_a_favor  or 0,
                "goles_en_contra":    goles_en_contra or 0,
                "resultado":          partido.resultado,
                "es_local":           es_local,
                "tiene_stats":        stat is not None,
                # Stats detalladas (0 si no hay)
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

        # Formación más usada
        formaciones = [f for f in df["formacion"].tolist() if f]
        formacion_mas_usada = max(set(formaciones), key=formaciones.count) if formaciones else "Desconocida"

        # Precisión de pase (evitar división por cero)
        df["precision_pase"] = df.apply(
            lambda r: r["pases_completados"] / r["pases_totales"] if r["pases_totales"] > 0 else 0,
            axis=1
        )

        # Notas relevantes del rival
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
            "victorias":               int((df["resultado"] == "L").sum() + (df["resultado"] == "V").sum()),
            "partidos":                len(df),
            "partidos_con_stats":      partidos_con_stats,
            "formacion_mas_usada":     formacion_mas_usada,
            "notas_observadas":        notas,
        }

    def _analizar_rival(self, metricas: dict, partidos: list, rival_id: int) -> dict:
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

        # Tendencia
        gf = metricas["promedio_goles_favor"]
        gc = metricas["promedio_goles_contra"]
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

        return {
            "forma_reciente":              forma,
            "promedio_goles_a_favor":      round(gf, 2),
            "promedio_goles_en_contra":    round(gc, 2),
            "tendencia":                   tendencia,
            "formacion_habitual":          metricas["formacion_mas_usada"],
            "fortalezas":                  fortalezas or ["Sin fortalezas claras detectadas"],
            "debilidades":                 debilidades or ["Sin debilidades claras detectadas"],
            "observaciones":               metricas["notas_observadas"],
        }

    def _generar_recomendaciones(self, metricas: dict) -> dict:
        ataque, defensa, alertas = [], [], []

        gf  = metricas["promedio_goles_favor"]
        gc  = metricas["promedio_goles_contra"]
        pos = metricas["promedio_posesion"]
        formacion_rival = metricas["formacion_mas_usada"]

        # ── ATAQUE ────────────────────────────────────────────────────────
        if gc >= 1.5:
            ataque.append("El rival concede muchos goles — ir a buscar el partido desde el inicio")
            ataque.append("Presión alta para forzar errores en la salida del rival")
        else:
            ataque.append("El rival defiende bien — paciencia en la elaboración, no precipitar")
            ataque.append("Buscar espacios en transiciones rápidas tras recuperar el balón")

        if metricas["promedio_fuera_juego"] >= 3:
            ataque.append("La línea defensiva rival es muy alta — explotar con carreras en profundidad y pases en diagonal")

        if metricas["promedio_faltas"] >= 14:
            ataque.append("El rival comete muchas faltas — buscar zonas de tiro libre cerca del área")

        if pos >= 58:
            ataque.append("El rival busca dominar la pelota — presión alta organizada para robar en campo rival")
        elif pos <= 42:
            ataque.append("El rival cede el balón — aprovechar la posesión para desgastarlo y crear ocasiones")

        # Recomendación específica según formación rival
        if formacion_rival == "4-4-2":
            ataque.append("Ante un 4-4-2: atacar por el carril central entre los dos mediocentros o por las bandas cuando el mediocampista sube")
        elif formacion_rival == "4-3-3":
            ataque.append("Ante un 4-3-3: aprovechar los espacios que dejan los extremos al subir — contraataques rápidos por bandas")
        elif formacion_rival == "5-3-2" or formacion_rival == "5-4-1":
            ataque.append("Ante una defensa de 5: paciencia, mover el balón de lado a lado para abrir huecos en el bloque bajo")
        elif formacion_rival == "4-2-3-1":
            ataque.append("Ante un 4-2-3-1: atacar entre líneas con el mediapunta propio para superar el doble pivote rival")

        # ── DEFENSA ───────────────────────────────────────────────────────
        if gf >= 2.0:
            defensa.append("El rival es muy goleador — no dejar espacios a sus espaldas, línea defensiva media-baja")
            defensa.append("Marcar al hombre a sus delanteros más peligrosos desde el inicio")
        else:
            defensa.append("El rival genera pocas ocasiones — se puede arriesgar más con el balón en ataque")

        if metricas["promedio_tiros_puerta"] >= 5:
            defensa.append("El rival remata frecuentemente — cerrar los espacios de tiro dentro del área")

        if metricas["promedio_corners"] >= 6:
            defensa.append("El rival genera muchos corners — marcar en zona, cuidado con segundas jugadas")
            alertas.append("Alto peligro en balón parado — revisar marcaje específico en corners y faltas laterales")

        if metricas["promedio_rojas"] >= 0.3:
            defensa.append("El rival tiende a quedarse con inferioridad — esperar y aprovechar esos momentos")

        # Recomendación defensiva según formación rival
        if formacion_rival == "4-3-3":
            defensa.append("Ante un 4-3-3: tapar los extremos rivales con los laterales propios y el mediocampista más cercano")
        elif formacion_rival == "4-4-2":
            defensa.append("Ante un 4-4-2: el doble pivote propio debe controlar a los dos delanteros — no dejar girar al '9'")

        # ── ESTILO ────────────────────────────────────────────────────────
        if pos >= 58:
            estilo = "Contragolpe organizado: dejar que el rival tenga el balón y golpear en transición con velocidad"
        elif pos <= 42:
            estilo = "Juego posicional: dominar el balón para desgastar al rival que no sabe qué hacer sin él"
        elif gc >= 1.5:
            estilo = "Juego directo y vertical: el rival concede, ir a buscar el gol sin rodeos"
        else:
            estilo = "Juego mixto: equilibrio entre posesión y transiciones directas según el momento del partido"

        # ── FORMACIÓN SUGERIDA ────────────────────────────────────────────
        if formacion_rival == "4-3-3" and pos >= 55:
            formacion = "4-5-1 (bloque medio para contrarrestar su posesión)"
        elif gc >= 1.5 and gf >= 2.0:
            formacion = "4-3-3 (partido abierto esperado, atacar con amplitud)"
        elif gc <= 0.8:
            formacion = "4-2-3-1 (más creatividad en ataque para romper su defensa sólida)"
        elif pos >= 58:
            formacion = "4-4-2 bloque bajo (aguantar su dominio y salir rápido)"
        else:
            formacion = "4-3-3"

        # ── ALERTAS ───────────────────────────────────────────────────────
        if metricas["promedio_amarillas"] >= 2.5:
            alertas.append("Rival muy agresivo — evitar provocaciones y duelos innecesarios")
        if gf >= 2.5:
            alertas.append("Rival muy goleador — máxima concentración desde el inicio, no dormirse")
        if metricas["promedio_rojas"] >= 0.3:
            alertas.append("El rival tiende a quedarse con 10 — tener variante táctica preparada para ese escenario")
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

    def _calcular_confianza(self, n_partidos: int, metricas: dict) -> float:
        base = min(0.5 + (n_partidos - 3) * 0.05, 0.85)
        # Si tiene estadísticas detalladas, sube la confianza
        ratio_stats = metricas["partidos_con_stats"] / metricas["partidos"]
        bonus = ratio_stats * 0.10
        return round(min(base + bonus, 0.95), 2)