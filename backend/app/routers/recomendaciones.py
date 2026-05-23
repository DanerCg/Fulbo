from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.orm import Session

from app.database import get_db
from app.services.recomendador import RecomendadorTactico
from app.schemas.recomendacion import RecomendacionRequest, RecomendacionResponse

router = APIRouter()


@router.post("/", response_model=RecomendacionResponse)
def obtener_recomendaciones(
    request: RecomendacionRequest,
    db: Session = Depends(get_db)
):
    """
    Endpoint principal. Laravel manda los nombres de los equipos
    y recibe las recomendaciones tácticas.

    Ejemplo de body:
    {
        "equipo_mi_id": 1,
        "equipo_rival_id": 2,
        "ultimos_n": 5
    }
    """
    recomendador = RecomendadorTactico(db)

    try:
        resultado = recomendador.generar(
            mi_equipo_id=request.equipo_mi_id,
            rival_id=request.equipo_rival_id,
            ultimos_n=request.ultimos_n,
        )
    except ValueError as e:
        raise HTTPException(status_code=404, detail=str(e))

    return resultado


@router.get("/equipos-disponibles")
def equipos_disponibles(db: Session = Depends(get_db)):
    """Lista los equipos que tienen suficientes datos para generar recomendaciones."""
    from app.models.partido import Equipo
    equipos = db.query(Equipo).filter(Equipo.activo == True).all()
    return [{"id": e.id, "nombre": e.nombre} for e in equipos]
