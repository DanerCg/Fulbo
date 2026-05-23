# Base de Datos - Fulbo Sistema Táctico

## Estructura de BD

El sistema usa **PostgreSQL** con 2 bases de datos:

1. **fulbo** - Base de datos principal del sistema Laravel
2. **tacticas_ia** - Base de datos para el sistema de IA/ML

## Recrear las bases de datos

### Laravel (fulbo)
```bash
cd ../frontend
php artisan migrate:fresh --seed
```

### Python/IA (tacticas_ia)
```bash
cd ../backend
python scripts/crear_bd.py
python scripts/recolectar_datos.py
```

## Archivos SQL

- `fulbo.sql` - Dump de la BD Laravel
- `tacticas_ia.sql` - Dump de la BD Python/IA

Para restaurar:
```bash
psql -U postgres fulbo < fulbo.sql
psql -U postgres tacticas_ia < tacticas_ia.sql
```