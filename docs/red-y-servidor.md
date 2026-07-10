# Red y servidor

El reto incluyó el diseño de la infraestructura necesaria para desplegar la aplicación y permitir la conexión de las zonas de compostaje.

## Servidor

La propuesta técnica contemplaba un servidor basado en Ubuntu Server con servicios para alojar la aplicación web y gestionar la base de datos.

Componentes trabajados:

- Ubuntu Server
- Apache
- PHP
- MySQL / phpMyAdmin
- SSH para administración remota
- FTP para transferencia de archivos
- Firewall mediante UFW/iptables
- Certificado SSL/HTTPS
- Copias de seguridad con herramientas como `rsync`

## Red

Se estudiaron alternativas de conectividad para áreas de compostaje distribuidas:

- Enlaces mediante antenas inalámbricas.
- Conectividad mediante tarjeta SIM/router.
- Uso de panel fotovoltaico y batería para alimentación en ubicaciones remotas.
- Conexión de microordenadores/sensores hacia el servidor.

## Objetivo técnico

Garantizar que los datos recogidos en composteras remotas pudieran llegar al sistema central para su almacenamiento y consulta.
