import sys
import os
sys.path.append(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

import requests
from datetime import datetime
from app.database import SessionLocal
from app.models.partido import Equipo, Partido, Estadistica
from app.config import settings

BASE_URL = "https://v3.football.api-sports.io"
HEADERS = {
    "x-apisports-key": settings.API_FOOTBALL_KEY
}
LIGA_ID = 344  # Liga Boliviana

def obtener_equipos():
    print("📥 Descargando equipos de la Liga Boliviana...")
    url = f"{BASE_URL}/teams?league={LIGA_ID}&season=2024"
    response = requests.get(url, headers=HEADERS)
    data = response.json()

    db = SessionLocal()
    equipos_guardados = 0

    for item in data.get("response", []):
        equipo_data = item["team"]
        existente = db.query(Equipo).filter(
            Equipo.api_football_id == equipo_data["id"]
        ).first()

        if not existente:
            equipo = Equipo(
                api_football_id=equipo_data["id"],
                nombre=equipo_data["name"],
                ciudad=item.get("venue", {}).get("city", ""),
                liga="Liga Boliviana",
                pais="Bolivia"
            )
            db.add(equipo)
            equipos_guardados += 1
            print(f"  ✅ {equipo_data['name']}")
        else:
            print(f"  ⏭️  {equipo_data['name']} (ya existe)")

    db.commit()
    db.close()
    print(f"\n✅ {equipos_guardados} equipos nuevos guardados\n")


def obtener_partidos(temporada=2024):
    print(f"📥 Descargando partidos temporada {temporada}...")
    url = f"{BASE_URL}/fixtures?league={LIGA_ID}&season={temporada}"
    response = requests.get(url, headers=HEADERS)
    data = response.json()

    db = SessionLocal()
    partidos_guardados = 0

    for item in data.get("response", []):
        fixture = item["fixture"]
        teams   = item["teams"]
        goals   = item["goals"]

        # Solo partidos terminados
        if fixture["status"]["short"] != "FT":
            continue

        # Buscar equipos en la BD
        local = db.query(Equipo).filter(
            Equipo.api_football_id == teams["home"]["id"]
        ).first()
        visitante = db.query(Equipo).filter(
            Equipo.api_football_id == teams["away"]["id"]
        ).first()

        if not local or not visitante:
            continue

        # Evitar duplicados
        existente = db.query(Partido).filter(
            Partido.api_football_id == fixture["id"]
        ).first()
        if existente:
            continue

        # Determinar resultado
        goles_l = goals["home"] or 0
        goles_v = goals["away"] or 0
        if goles_l > goles_v:
            resultado = "L"
        elif goles_v > goles_l:
            resultado = "V"
        else:
            resultado = "E"

        fecha_str = fixture["date"][:10]
        fecha = datetime.strptime(fecha_str, "%Y-%m-%d").date()

        partido = Partido(
            api_football_id=fixture["id"],
            equipo_local_id=local.id,
            equipo_visitante_id=visitante.id,
            fecha=fecha,
            temporada=temporada,
            goles_local=goles_l,
            goles_visitante=goles_v,
            resultado=resultado,
        )
        db.add(partido)
        partidos_guardados += 1
        print(f"  ✅ {local.nombre} {goles_l}-{goles_v} {visitante.nombre}")

    db.commit()
    db.close()
    print(f"\n✅ {partidos_guardados} partidos nuevos guardados\n")


if __name__ == "__main__":
    obtener_equipos()
    obtener_partidos(2026)
    obtener_partidos(2025)
    obtener_partidos(2024)
    obtener_partidos(2023)
    print("🎉 ¡Datos descargados correctamente!")