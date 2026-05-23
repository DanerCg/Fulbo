from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.orm import Session
from pydantic import BaseModel
from datetime import date
from typing import List, Optional
from app.database import get_db
from app.models.partido import Partido, Equipo, Estadistica, Goleador, Cambio
from sqlalchemy import or_

router = APIRouter()


# ── Schemas ───────────────────────────────────────────────────────────────────

class GoleadorSchema(BaseModel):
    jugador:   str
    minuto:    Optional[int] = None
    es_penal:  bool = False
    es_propio: bool = False

class CambioSchema(BaseModel):
    jugador_sale:  str
    jugador_entra: str
    minuto:        Optional[int] = None

class EstadisticaSchema(BaseModel):
    formacion:          Optional[str]   = None   # "4-3-3"
    tiros_totales:      Optional[int]   = 0
    tiros_a_puerta:     Optional[int]   = 0
    corners:            Optional[int]   = 0
    posesion_pct:       Optional[float] = 0.0
    pases_totales:      Optional[int]   = 0
    pases_completados:  Optional[int]   = 0
    faltas:             Optional[int]   = 0
    tarjetas_amarillas: Optional[int]   = 0
    tarjetas_rojas:     Optional[int]   = 0
    fueras_de_juego:    Optional[int]   = 0
    notas:              Optional[str]   = None   # texto libre
    goleadores:         List[GoleadorSchema] = []
    cambios:            List[CambioSchema]   = []

class PartidoNuevo(BaseModel):
    equipo_local_id:     int
    equipo_visitante_id: int
    goles_local:         int
    goles_visitante:     int
    fecha:               date
    temporada:           int
    jornada:             Optional[int] = None
    stats_local:         Optional[EstadisticaSchema] = None
    stats_visitante:     Optional[EstadisticaSchema] = None


# ── Endpoints ─────────────────────────────────────────────────────────────────

@router.get("/")
def listar_partidos(equipo_id: int = None, limit: int = 20, db: Session = Depends(get_db)):
    query = db.query(Partido)
    if equipo_id:
        query = query.filter(
            or_(Partido.equipo_local_id == equipo_id,
                Partido.equipo_visitante_id == equipo_id)
        )
    return query.order_by(Partido.fecha.desc()).limit(limit).all()


@router.post("/")
def crear_partido(data: PartidoNuevo, db: Session = Depends(get_db)):
    local     = db.query(Equipo).filter(Equipo.id == data.equipo_local_id).first()
    visitante = db.query(Equipo).filter(Equipo.id == data.equipo_visitante_id).first()

    if not local:
        raise HTTPException(status_code=404, detail="Equipo local no encontrado")
    if not visitante:
        raise HTTPException(status_code=404, detail="Equipo visitante no encontrado")

    # Resultado
    if data.goles_local > data.goles_visitante:
        resultado = "L"
    elif data.goles_visitante > data.goles_local:
        resultado = "V"
    else:
        resultado = "E"

    partido = Partido(
        equipo_local_id=data.equipo_local_id,
        equipo_visitante_id=data.equipo_visitante_id,
        goles_local=data.goles_local,
        goles_visitante=data.goles_visitante,
        fecha=data.fecha,
        temporada=data.temporada,
        jornada=data.jornada,
        resultado=resultado,
    )
    db.add(partido)
    db.flush()  # para obtener el partido.id

    # Guardar estadísticas, goleadores y cambios
    for stats, equipo_id, es_local in [
        (data.stats_local,     data.equipo_local_id,     True),
        (data.stats_visitante, data.equipo_visitante_id, False),
    ]:
        if stats:
            stat = Estadistica(
                partido_id=partido.id,
                equipo_id=equipo_id,
                es_local=es_local,
                formacion=stats.formacion,
                tiros_totales=stats.tiros_totales,
                tiros_a_puerta=stats.tiros_a_puerta,
                corners=stats.corners,
                posesion_pct=stats.posesion_pct,
                pases_totales=stats.pases_totales,
                pases_completados=stats.pases_completados,
                faltas=stats.faltas,
                tarjetas_amarillas=stats.tarjetas_amarillas,
                tarjetas_rojas=stats.tarjetas_rojas,
                fueras_de_juego=stats.fueras_de_juego,
                notas=stats.notas,
            )
            db.add(stat)

            for g in stats.goleadores:
                db.add(Goleador(
                    partido_id=partido.id,
                    equipo_id=equipo_id,
                    jugador=g.jugador,
                    minuto=g.minuto,
                    es_penal=g.es_penal,
                    es_propio=g.es_propio,
                ))

            for c in stats.cambios:
                db.add(Cambio(
                    partido_id=partido.id,
                    equipo_id=equipo_id,
                    jugador_sale=c.jugador_sale,
                    jugador_entra=c.jugador_entra,
                    minuto=c.minuto,
                ))

    db.commit()
    return {
        "mensaje": f"Partido guardado: {local.nombre} {data.goles_local}-{data.goles_visitante} {visitante.nombre}",
        "partido_id": partido.id
    }


@router.delete("/{partido_id}")
def eliminar_partido(partido_id: int, db: Session = Depends(get_db)):
    partido = db.query(Partido).filter(Partido.id == partido_id).first()
    if not partido:
        raise HTTPException(status_code=404, detail="Partido no encontrado")
    db.delete(partido)
    db.commit()
    return {"mensaje": "Partido eliminado"}