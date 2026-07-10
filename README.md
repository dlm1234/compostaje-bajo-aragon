# Compostaje Bajo Aragón

Proyecto académico ABR desarrollado durante el Ciclo Formativo de Grado Medio en Sistemas Microinformáticos y Redes. El objetivo fue diseñar una solución tecnológica para apoyar la gestión del sistema de compostaje de la Comarca del Bajo Aragón.

La solución combina una aplicación web, una base de datos relacional, documentación de red/servidor y una propuesta de automatización mediante sensores y microordenadores.

> Proyecto desarrollado en equipo. Diego Lorenzo Mir asumió funciones de liderazgo, coordinación técnica y documentación dentro del reto.

## Funcionalidades principales

- Gestión de localidades, áreas, filas, módulos y lotes de compostaje.
- Registro de magnitudes como temperatura, humedad y llenado.
- Registro de incidencias y acciones realizadas sobre los lotes.
- Roles de usuario: administrador, maestro compostador y usuario de lectura.
- Consulta de datos filtrados y visualización mediante tablas/gráficas.
- Propuesta de infraestructura con servidor Linux, red, proxy, DNS, SSL, FTP y copias de seguridad.
- Propuesta de automatización con sensores y microordenadores para captura de datos.

## Tecnologías

- PHP
- MySQL / phpMyAdmin
- HTML / CSS
- Apache
- Ubuntu Server
- SSH, FTP, DNS, proxy, SSL y copias de seguridad
- Raspberry Pi / sensores como propuesta de automatización

## Estructura del repositorio

```text
web/app/              Aplicación web PHP del reto
database/schema.sql   Esquema SQL limpio, sin datos de usuarios ni hashes antiguos
assets/screenshots/   Capturas representativas
```

## Notas de seguridad

Este repositorio es una versión limpia y presentable del proyecto académico original. Se han eliminado o sustituido credenciales antiguas, claves y datos de demostración que no aportaban valor técnico al repositorio público.

La configuración real debe definirse mediante variables de entorno usando `.env.example` como referencia.

## Documentación

- [Resumen del proyecto](docs/memoria-resumida.md)
- [Red y servidor](docs/red-y-servidor.md)
- [Modelo de datos](docs/modelo-datos.md)
- [Automatización](docs/automatizacion.md)
