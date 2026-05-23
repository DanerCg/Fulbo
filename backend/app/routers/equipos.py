from fastapi import APIRouter, Depends
from sqlalchemy.orm import Session
from app.database import get_db
from app.models.partido import Equipo

router = APIRouter()

@router.get("/")
def listar_equipos(db: Session = Depends(get_db)):
    return db.query(Equipo).filter(Equipo.activo == True).all()

@router.post("/")
def crear_equipo(nombre: str, ciudad: str = "", db: Session = Depends(get_db)):
    equipo = Equipo(nombre=nombre, ciudad=ciudad)
    db.add(equipo)
    db.commit()
    db.refresh(equipo)
    return equipo