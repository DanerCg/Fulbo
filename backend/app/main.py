from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from contextlib import asynccontextmanager

from app.config import settings
from app.database import engine, Base
from app.routers import equipos, partidos, recomendaciones


# Se ejecuta al iniciar el servidor
@asynccontextmanager
async def lifespan(app: FastAPI):
    # Crear tablas en BD si no existen
    Base.metadata.create_all(bind=engine)
    print("✅ Base de datos conectada y tablas listas")
    yield
    print("🛑 Servidor apagado")


app = FastAPI(
    title="TácticasIA",
    description="Sistema de recomendaciones tácticas de fútbol con IA",
    version="1.0.0",
    lifespan=lifespan,
)

# CORS: permite que Laravel (u otros orígenes) llamen a esta API
app.add_middleware(
    CORSMiddleware,
    allow_origins=settings.ALLOWED_ORIGINS,
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Registrar los routers (grupos de endpoints)
app.include_router(equipos.router,         prefix="/api/equipos",         tags=["Equipos"])
app.include_router(partidos.router,        prefix="/api/partidos",        tags=["Partidos"])
app.include_router(recomendaciones.router, prefix="/api/recomendaciones", tags=["Recomendaciones"])


@app.get("/", tags=["Health"])
def health_check():
    return {
        "status": "ok",
        "app": settings.APP_NAME,
        "version": "1.0.0",
        "docs": "/docs",
    }
