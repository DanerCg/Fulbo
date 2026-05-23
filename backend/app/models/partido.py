from sqlalchemy import Column, Integer, String, Float, Boolean, Date, DateTime, ForeignKey, Text
from sqlalchemy.orm import relationship
from sqlalchemy.sql import func

from app.database import Base


class Equipo(Base):
    __tablename__ = "equipos"

    id              = Column(Integer, primary_key=True, index=True)
    api_football_id = Column(Integer, unique=True, nullable=True)
    nombre          = Column(String(100), nullable=False)
    ciudad          = Column(String(100))
    liga            = Column(String(100), default="Liga Boliviana")
    pais            = Column(String(50), default="Bolivia")
    activo          = Column(Boolean, default=True)
    creado_en       = Column(DateTime(timezone=True), server_default=func.now())

    partidos_local     = relationship("Partido", foreign_keys="Partido.equipo_local_id",     back_populates="equipo_local")
    partidos_visitante = relationship("Partido", foreign_keys="Partido.equipo_visitante_id",  back_populates="equipo_visitante")


class Partido(Base):
    __tablename__ = "partidos"

    id                  = Column(Integer, primary_key=True, index=True)
    api_football_id     = Column(Integer, unique=True, nullable=True)
    equipo_local_id     = Column(Integer, ForeignKey("equipos.id"), nullable=False)
    equipo_visitante_id = Column(Integer, ForeignKey("equipos.id"), nullable=False)
    fecha               = Column(Date, nullable=False)
    temporada           = Column(Integer)
    jornada             = Column(Integer)
    goles_local         = Column(Integer)
    goles_visitante     = Column(Integer)
    resultado           = Column(String(1))
    creado_en           = Column(DateTime(timezone=True), server_default=func.now())

    equipo_local      = relationship("Equipo", foreign_keys=[equipo_local_id],      back_populates="partidos_local")
    equipo_visitante  = relationship("Equipo", foreign_keys=[equipo_visitante_id],   back_populates="partidos_visitante")
    estadisticas      = relationship("Estadistica", back_populates="partido", cascade="all, delete")
    goleadores        = relationship("Goleador",    back_populates="partido",        cascade="all, delete")
    cambios           = relationship("Cambio",      back_populates="partido",        cascade="all, delete")


class Estadistica(Base):
    __tablename__ = "estadisticas"

    id                  = Column(Integer, primary_key=True, index=True)
    partido_id          = Column(Integer, ForeignKey("partidos.id"), nullable=False)
    equipo_id           = Column(Integer, ForeignKey("equipos.id"),  nullable=False)

    # Formación
    formacion           = Column(String(20))         # "4-3-3", "4-4-2", etc

    # Ataque
    tiros_totales       = Column(Integer, default=0)
    tiros_a_puerta      = Column(Integer, default=0)
    corners             = Column(Integer, default=0)

    # Posesión
    posesion_pct        = Column(Float,   default=0.0)
    pases_totales       = Column(Integer, default=0)
    pases_completados   = Column(Integer, default=0)

    # Defensa / disciplina
    faltas              = Column(Integer, default=0)
    tarjetas_amarillas  = Column(Integer, default=0)
    tarjetas_rojas      = Column(Integer, default=0)
    fueras_de_juego     = Column(Integer, default=0)

    # Datos relevantes del partido (texto libre)
    notas               = Column(Text, nullable=True)  # "Jugó con línea de 5 por lesiones"

    es_local            = Column(Boolean, default=True)

    partido  = relationship("Partido", back_populates="estadisticas")
    equipo   = relationship("Equipo")


class Goleador(Base):
    __tablename__ = "goleadores"

    id          = Column(Integer, primary_key=True, index=True)
    partido_id  = Column(Integer, ForeignKey("partidos.id"), nullable=False)
    equipo_id   = Column(Integer, ForeignKey("equipos.id"),  nullable=False)
    jugador     = Column(String(100), nullable=False)
    minuto      = Column(Integer)
    es_penal    = Column(Boolean, default=False)
    es_propio   = Column(Boolean, default=False)

    partido = relationship("Partido", back_populates="goleadores")
    equipo  = relationship("Equipo")


class Cambio(Base):
    __tablename__ = "cambios"

    id          = Column(Integer, primary_key=True, index=True)
    partido_id  = Column(Integer, ForeignKey("partidos.id"), nullable=False)
    equipo_id   = Column(Integer, ForeignKey("equipos.id"),  nullable=False)
    jugador_sale  = Column(String(100))
    jugador_entra = Column(String(100))
    minuto        = Column(Integer)

    partido = relationship("Partido", back_populates="cambios")
    equipo  = relationship("Equipo")