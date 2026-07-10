# Modelo de datos

El modelo de datos se diseñó alrededor del proceso real de gestión del compostaje.

## Entidades principales

- Localidades
- Áreas de compostaje
- Filas
- Módulos
- Lotes
- Usuarios
- Roles
- Magnitudes
- Acciones
- Incidencias

## Relación funcional

El lote es la entidad principal sobre la que se registran los datos operativos. Cada lote se ubica dentro de un módulo, que pertenece a una fila, dentro de un área y una localidad.

```text
Localidad → Área → Fila → Módulo → Lote
```

Los usuarios registran mediciones y operaciones sobre los lotes según su rol dentro del sistema.

## Esquema SQL

El esquema limpio está disponible en:

```text
database/schema.sql
```

El archivo se ha preparado sin datos antiguos de usuarios ni hashes de contraseña para mantener el repositorio público limpio.
