"""
Script para cargar el dataset sintético de la Liga Boliviana
directamente a la base de datos PostgreSQL (tacticas_ia).

Uso:
    python scripts/cargar_dataset_bd.py
"""

import pandas as pd
import psycopg2
from psycopg2.extras import execute_values
from datetime import date
import random
import os

# ============================================================
# CONEXIÓN A LA BD
# ============================================================
DB_CONFIG = {
    "host":     "localhost",
    "port":     5432,
    "dbname":   "tacticas_ia",
    "user":     "postgres",
    "password": "12345678",
}

# Ruta al dataset
DATASET_PATH = os.path.join(os.path.dirname(__file__), "../data/dataset_liga_boliviana_v2.csv")

# ============================================================
# FECHAS POR TORNEO (para que los partidos tengan fechas reales)
# ============================================================
FECHAS_TORNEO = {
    "Apertura_2024": {"inicio": date(2024, 2, 1),  "fin": date(2024, 6, 30)},
    "Clausura_2025": {"inicio": date(2024, 7, 1),  "fin": date(2024, 12, 15)},
    "Apertura_2025": {"inicio": date(2025, 2, 1),  "fin": date(2025, 6, 30)},
}

def fecha_aleatoria(torneo: str) -> date:
    rango = FECHAS_TORNEO[torneo]
    delta = (rango["fin"] - rango["inicio"]).days
    return rango["inicio"] + pd.Timedelta(days=random.randint(0, delta))

# ============================================================
# MAIN
# ============================================================
def main():
    print("📂 Leyendo dataset...")
    df = pd.read_csv(DATASET_PATH)
    print(f"   {len(df)} partidos encontrados")

    print("\n🔌 Conectando a PostgreSQL...")
    conn = psycopg2.connect(**DB_CONFIG)
    cur  = conn.cursor()

    # ── Obtener equipos existentes en la BD ──────────────────
    cur.execute("SELECT id, nombre FROM equipos WHERE activo = true;")
    equipos_bd = {row[1]: row[0] for row in cur.fetchall()}
    print(f"   {len(equipos_bd)} equipos encontrados en la BD")

    # ── Filtrar solo partidos cuyos equipos existen en la BD ─
    df_valido = df[
        df["equipo_local"].isin(equipos_bd) &
        df["equipo_visitante"].isin(equipos_bd)
    ].copy()
    print(f"   {len(df_valido)} partidos con equipos válidos en la BD")

    if len(df_valido) == 0:
        print("\n⚠️  Ningún equipo del dataset coincide con los de la BD.")
        print("   Equipos en el dataset:", sorted(df["equipo_local"].unique()))
        print("   Equipos en la BD:", sorted(equipos_bd.keys()))
        cur.close()
        conn.close()
        return

    # ── Mapeo de resultado ────────────────────────────────────
    def mapear_resultado(row):
        if row["goles_local"] > row["goles_visitante"]:
            return "L"   # Local gana
        elif row["goles_local"] < row["goles_visitante"]:
            return "V"   # Visitante gana
        else:
            return "E"   # Empate

    df_valido["resultado_bd"] = df_valido.apply(mapear_resultado, axis=1)

    # ── Insertar partidos ─────────────────────────────────────
    print("\n⚽ Insertando partidos...")
    partidos_insertados = 0
    partidos_fallados   = 0

    for _, row in df_valido.iterrows():
        try:
            local_id    = equipos_bd[row["equipo_local"]]
            visitante_id = equipos_bd[row["equipo_visitante"]]
            fecha        = fecha_aleatoria(row["torneo"])
            temporada    = fecha.year

            # Determinar jornada aproximada por torneo
            jornada = random.randint(1, 30)

            # Insertar partido
            cur.execute("""
                INSERT INTO partidos (
                    equipo_local_id, equipo_visitante_id,
                    goles_local, goles_visitante,
                    fecha, temporada, jornada, resultado
                )
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s)
                RETURNING id;
            """, (
                local_id, visitante_id,
                int(row["goles_local"]), int(row["goles_visitante"]),
                fecha, temporada, jornada,
                row["resultado_bd"]
            ))
            partido_id = cur.fetchone()[0]

            # Insertar estadísticas del equipo LOCAL
            cur.execute("""
                INSERT INTO estadisticas (
                    partido_id, equipo_id,
                    tiros_totales, tiros_a_puerta, goles, corners,
                    posesion_pct, pases_totales, pases_completados,
                    faltas, tarjetas_amarillas, tarjetas_rojas,
                    fueras_de_juego, es_local, formacion
                )
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s);
            """, (
                partido_id, local_id,
                int(row["tiros_totales_local"]),
                int(row["tiros_a_puerta_local"]),
                int(row["goles_local"]),
                int(row["corners_local"]),
                float(row["posesion_pct_local"]),
                int(row["pases_totales_local"]),
                int(row["pases_completados_local"]),
                int(row["faltas_local"]),
                int(row["tarjetas_amarillas_local"]),
                int(row["tarjetas_rojas_local"]),
                int(row["fueras_de_juego_local"]),
                True,
                row["formacion_local"],
            ))

            # Insertar estadísticas del equipo VISITANTE
            cur.execute("""
                INSERT INTO estadisticas (
                    partido_id, equipo_id,
                    tiros_totales, tiros_a_puerta, goles, corners,
                    posesion_pct, pases_totales, pases_completados,
                    faltas, tarjetas_amarillas, tarjetas_rojas,
                    fueras_de_juego, es_local, formacion
                )
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s);
            """, (
                partido_id, visitante_id,
                int(row["tiros_totales_visitante"]),
                int(row["tiros_a_puerta_visitante"]),
                int(row["goles_visitante"]),
                int(row["corners_visitante"]),
                float(row["posesion_pct_visitante"]),
                int(row["pases_totales_visitante"]),
                int(row["pases_completados_visitante"]),
                int(row["faltas_visitante"]),
                int(row["tarjetas_amarillas_visitante"]),
                int(row["tarjetas_rojas_visitante"]),
                int(row["fueras_de_juego_visitante"]),
                False,
                row["formacion_visitante"],
            ))

            partidos_insertados += 1

        except Exception as e:
            partidos_fallados += 1
            conn.rollback()
            print(f"   ⚠️  Error en partido {row['equipo_local']} vs {row['equipo_visitante']}: {e}")
            continue

        conn.commit()

    print(f"\n✅ Partidos insertados: {partidos_insertados}")
    if partidos_fallados > 0:
        print(f"⚠️  Partidos fallados:   {partidos_fallados}")

    cur.close()
    conn.close()
    print("\n🎉 Dataset cargado correctamente en la BD tacticas_ia")

if __name__ == "__main__":
    main()
