from pydantic import BaseModel, Field
from typing import List, Optional


class RecomendacionRequest(BaseModel):
    equipo_mi_id:    int = Field(..., description="ID de tu equipo en la BD")
    equipo_rival_id: int = Field(..., description="ID del rival en la BD")
    ultimos_n:       int = Field(default=5, ge=3, le=15, description="Últimos N partidos a analizar (mín 3, máx 15)")

    class Config:
        json_schema_extra = {
            "example": {
                "equipo_mi_id": 1,
                "equipo_rival_id": 2,
                "ultimos_n": 5
            }
        }


class RecomendacionTactica(BaseModel):
    ataque:             List[str]
    defensa:            List[str]
    estilo:             str
    formacion_sugerida: str
    alertas:            List[str]


class AnalisisRival(BaseModel):
    forma_reciente:     str   # Ej: "WDLWW"
    promedio_goles_a_favor:  float
    promedio_goles_en_contra: float
    tendencia:          str   # "ofensivo", "defensivo", "equilibrado"
    fortalezas:         List[str]
    debilidades:        List[str]


class RecomendacionResponse(BaseModel):
    mi_equipo:          str
    rival:              str
    partidos_analizados: int
    analisis_rival:     AnalisisRival
    recomendaciones:    RecomendacionTactica
    confianza:          float = Field(..., ge=0.0, le=1.0, description="Nivel de confianza del modelo (0 a 1)")
    nota:               Optional[str] = "Las recomendaciones son orientativas basadas en datos históricos."
