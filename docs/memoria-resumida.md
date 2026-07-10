# Resumen del proyecto

El proyecto plantea una solución tecnológica para mejorar la gestión del compostaje en distintas localidades de la Comarca del Bajo Aragón.

La aplicación web permite registrar, consultar y administrar información relacionada con áreas de compostaje, filas, módulos, lotes, mediciones, acciones e incidencias. El objetivo era facilitar el trabajo del maestro compostador y centralizar los datos para su revisión posterior.

## Contexto funcional

El sistema de compostaje se organiza jerárquicamente:

```text
Localidad → Área → Fila → Módulo → Lote
```

Sobre los lotes se registran:

- Magnitudes: temperatura, humedad, llenado, etc.
- Acciones: removido, riego, trasvase, cosecha, etc.
- Incidencias: larvas, moscas, impropios, lixiviado, mal tapado, entre otras.

## Roles

- **Administrador**: gestión completa del sistema.
- **Maestro compostador**: introducción y consulta de datos operativos.
- **Lectura**: consulta de información y gráficas.

## Trabajo realizado

- Boceto funcional de la aplicación.
- Diseño de base de datos.
- Desarrollo web con PHP, HTML, CSS y MySQL.
- Diseño de infraestructura de red y servidor.
- Propuesta de automatización de toma de datos con sensores.
- Documentación técnica del proyecto.
