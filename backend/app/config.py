from pydantic_settings import BaseSettings
from typing import List


class Settings(BaseSettings):
    # App
    APP_NAME: str = "TacticasIA"
    APP_ENV: str = "development"
    SECRET_KEY: str = "cambia_esto"

    # Base de datos
    DATABASE_URL: str

    # API-Football
    API_FOOTBALL_KEY: str = "pon_tu_key_aqui"
    API_FOOTBALL_HOST: str = "api-football-v1.p.rapidapi.com"
    API_FOOTBALL_BASE_URL: str = "https://api-football-v1.p.rapidapi.com/v3"
    LIGA_BOLIVIANA_ID: int = 206

    # CORS — ya no viene del .env, está fijo aquí
    ALLOWED_ORIGINS: List[str] = ["http://localhost", "http://127.0.0.1"]

    class Config:
        env_file = ".env"
        env_file_encoding = "utf-8"
        extra = "ignore"


settings = Settings()