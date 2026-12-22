# Panamá Turismo

Web de una agencia de viajes ficticia: muestra paquetes turísticos, recibe reservas y tiene un panel de administración con gráficas. Proyecto 2 de Desarrollo de Software VII, Universidad Tecnológica de Panamá, 2026.

![Paquetes turísticos](docs/paquetes.png)

## Qué hace

- Muestra los paquetes con su precio, días y transporte.
- Registra reservas, calcula el total y envía un correo de confirmación.
- Recibe mensajes de contacto y permite responderlos desde el panel.
- Administra paquetes, reservas, mensajes y usuarios.
- Presenta las reservas por mes y por provincia.

![Panel de administración](docs/panel.png)

## Tecnologías

PHP con arquitectura MVC, MySQL con procedimientos almacenados, HTML, CSS, JavaScript, Chart.js y PHPMailer.

![Diagrama de la arquitectura](docs/arquitectura-mvc.png)

## Cómo probarlo

Necesitas PHP 8, MySQL o MariaDB, y Composer.

```bash
composer install
mysql -u root -p < database/panama_turismo.sql
mysql -u root -p < database/procedimientos.sql
mysql -u root -p < database/datos_ejemplo.sql
php -S localhost:8000
```

Abre `http://localhost:8000`. El panel está en `index.php?controller=admin&action=login`, con usuario `demo` y contraseña `Demo2026!`. Los paquetes y clientes son datos de ejemplo.

La conexión se ajusta con las variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASSWORD`. El correo usa `SMTP_USER` y `SMTP_PASSWORD`; sin ellas, la reserva se guarda pero no se envía el mensaje.

## Cambios después de la entrega

- Las contraseñas del panel se guardan como hash.
- Las credenciales de correo y base de datos salieron del código.
- Se agregaron los procedimientos almacenados y datos de ejemplo.

## Equipo

Kevin Rodríguez, Aaron Gálvez, Amy Ceballos, Diego González, Eliecer González y Melany González.
