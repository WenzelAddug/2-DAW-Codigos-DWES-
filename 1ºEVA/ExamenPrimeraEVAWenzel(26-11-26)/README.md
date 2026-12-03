# Examen Primera Evaluación (26-11-2026) - PHP

Examen práctico de DWES: aplicación de reservas de actividades para una cadena de gimnasios.
Consulta la base de datos **gestionfitness** (tablas `Socio` y `Clase`).

Hecho a partir del proyecto inicial del profesor (modelo vista controlador con patrón Singleton y PDO). La solución está en la carpeta `gymreserva.wenzel`.

## Estructura
- `index.html`: formulario (código de socio, actividad y n.º de plazas) que envía por POST a `app/proreserva.php`.
- `app/proreserva.php`: controlador, comprueba los casos de error y hace la reserva.
- `app/modelo/Socio.php` y `app/modelo/Clase.php`: clases que mapean las tablas.
- `app/modelo/AccesoDatos.php`: conexión a la BD y consultas (Singleton).
- `app/vistas/verError.php`: vista con el mensaje de error y botón para volver.
- `app/vistas/verReserva.php`: vista con los datos de la reserva.
- `app/modelo/base.sql`: script para crear las tablas.

## Casos
1. No hay código de socio o el n.º de plazas no es correcto.
2. El código de socio no existe.
3. El socio está bloqueado.
4. Ya ha hecho una reserva en las últimas 24 horas (cookie).
5. No hay plazas disponibles en la actividad.
6. Reserva correcta: se restan las plazas, se suma una asistencia al socio y se genera la cookie.

## Cómo probarlo
1. Crear la BD `gestionfitness` e importar `app/modelo/base.sql` (usuario `root` / contraseña `root`).
2. Copiar la carpeta `gymreserva.wenzel` en `htdocs` y abrir `index.html` en el navegador.
