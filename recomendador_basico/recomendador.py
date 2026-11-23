# ============================================================
# Recomendador táctico básico (versión de avance)
# Usa solo: equipos, goles y resultado de cada partido
# ============================================================

# ------------------------------------------------------------
# BLOQUE 1: IMPORTACIONES
# ------------------------------------------------------------
import os                # para armar rutas de archivos que funcionen en cualquier sistema operativo
import pandas as pd      # para leer el CSV y trabajar con los datos como tabla (DataFrame)


# ------------------------------------------------------------
# BLOQUE 2: CONFIGURACIÓN
# ------------------------------------------------------------
# Ruta del dataset. Se arma a partir de la ubicación de este archivo (__file__),
# así funciona sin importar desde qué carpeta se ejecute el programa.
CSV_PATH = os.path.join(os.path.dirname(__file__), "data", "dataset_liga_boliviana_v2.csv")

# Columnas que vamos a usar. El CSV trae muchas más (tiros, posesión, pases, etc.),
# pero en esta versión solo leemos estas 6 para mantenerlo simple.
COLUMNAS = ["torneo", "equipo_local", "equipo_visitante",
            "goles_local", "goles_visitante", "resultado"]


# ------------------------------------------------------------
# BLOQUE 3: CARGA DE DATOS
# ------------------------------------------------------------
def cargar_datos(ruta: str = CSV_PATH) -> pd.DataFrame:
    # usecols le dice a pandas que lea SOLO las columnas de la lista COLUMNAS,
    # ignorando el resto del archivo. Devuelve una tabla (DataFrame) con un partido por fila.
    return pd.read_csv(ruta, usecols=COLUMNAS)


# ------------------------------------------------------------
# BLOQUE 4: FILTRAR LOS PARTIDOS DE UN EQUIPO
# ------------------------------------------------------------
def partidos_del_equipo(df: pd.DataFrame, equipo: str, ultimos_n: int = 5) -> pd.DataFrame:
    # Se asume que el CSV está en orden cronológico (no hay columna de fecha)

    # Un equipo aparece en el CSV como local O como visitante.
    # La máscara es una serie de True/False: True si el equipo jugó ese partido en cualquiera de los dos lados.
    mask = (df["equipo_local"] == equipo) | (df["equipo_visitante"] == equipo)

    # df[mask] deja solo las filas donde la máscara es True.
    # tail(n) toma las últimas n filas, que serían los partidos más recientes.
    return df[mask].tail(ultimos_n)


# ------------------------------------------------------------
# BLOQUE 5: ANÁLISIS DEL RIVAL
# ------------------------------------------------------------
def analizar_rival(df: pd.DataFrame, rival: str, ultimos_n: int = 5) -> dict:
    # --- 5.1 Obtener los partidos recientes del rival ---
    partidos = partidos_del_equipo(df, rival, ultimos_n)

    # Con menos de 3 partidos el promedio no es confiable, así que se corta con un error.
    if len(partidos) < 3:
        raise ValueError(f"Datos insuficientes para {rival} ({len(partidos)} partidos, mínimo 3)")

    # --- 5.2 Recorrer partido por partido ---
    # forma: texto con el resultado de cada partido (ej. "VVEDV")
    # gf / gc: listas de goles a favor y en contra del rival en cada partido
    forma, gf, gc = "", [], []
    for _, p in partidos.iterrows():
        # ¿El rival jugó de local en este partido?
        es_local = p["equipo_local"] == rival

        # Los goles "a favor" dependen de si jugó de local o de visitante.
        # Si fue local, sus goles son goles_local; si fue visitante, son goles_visitante.
        # Los goles "en contra" son los del otro equipo.
        gf.append(p["goles_local"] if es_local else p["goles_visitante"])
        gc.append(p["goles_visitante"] if es_local else p["goles_local"])

        # Resultado desde el punto de vista del rival: V (victoria), E (empate), D (derrota)
        if p["resultado"] == "Empate":
            forma += "E"
        # Truco: (resultado == "Victoria_Local") es True/False y es_local también.
        # Si ambos coinciden, el rival ganó: ganó el local y él era local,
        # o ganó el visitante (False) y él era visitante (False).
        elif (p["resultado"] == "Victoria_Local") == es_local:
            forma += "V"
        else:
            forma += "D"

    # --- 5.3 Promedios de goles ---
    prom_gf = sum(gf) / len(gf)   # goles a favor por partido
    prom_gc = sum(gc) / len(gc)   # goles en contra por partido

    # --- 5.4 Clasificar la tendencia del rival según sus promedios ---
    # El orden importa: se evalúa de arriba hacia abajo y gana la primera condición que se cumpla.
    if prom_gf >= 2.0 and prom_gc >= 1.5:
        tendencia = "ofensivo con defensa permeable"   # mete mucho pero también recibe mucho
    elif prom_gf >= 2.0:
        tendencia = "ofensivo y sólido"                # mete mucho y recibe poco
    elif prom_gc <= 0.8:
        tendencia = "muy defensivo"                    # recibe muy pocos goles
    elif prom_gf <= 1.0:
        tendencia = "conservador"                      # casi no anota
    else:
        tendencia = "equilibrado"                      # ningún extremo

    # --- 5.5 Devolver el resumen como diccionario ---
    return {
        "rival": rival,
        "partidos_analizados": len(partidos),
        "forma_reciente": forma,
        "goles_a_favor": round(prom_gf, 2),
        "goles_en_contra": round(prom_gc, 2),
        "tendencia": tendencia,
    }


# ------------------------------------------------------------
# BLOQUE 6: RECOMENDACIONES
# ------------------------------------------------------------
def recomendar(analisis: dict) -> dict:
    # Dos listas vacías donde se van agregando las recomendaciones
    ataque, defensa = [], []

    # Recomendación de ATAQUE: depende de qué tan débil sea la defensa del rival.
    # Si recibe 1.5 goles o más por partido, conviene atacar de entrada.
    if analisis["goles_en_contra"] >= 1.5:
        ataque.append("El rival concede muchos goles: ir a buscar el partido desde el inicio")
    else:
        ataque.append("El rival defiende bien: paciencia en la elaboración")

    # Recomendación de DEFENSA: depende de qué tan goleador sea el rival.
    # Si anota 2 goles o más por partido, hay que cuidarse atrás.
    if analisis["goles_a_favor"] >= 2.0:
        defensa.append("El rival es goleador: línea defensiva media-baja, no dejar espacios")
    else:
        defensa.append("El rival genera pocas ocasiones: se puede arriesgar más con el balón")

    return {"ataque": ataque, "defensa": defensa}