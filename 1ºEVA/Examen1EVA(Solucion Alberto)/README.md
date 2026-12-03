# Examen 1ª Evaluación (26-11-2026) - Solución del profesor Alberto

Esta carpeta tiene la **solución oficial del profesor Alberto** del examen práctico de PHP (no es código mío).
Mi solución está en [ExamenPrimeraEVAWenzel(26-11-26)](../ExamenPrimeraEVAWenzel(26-11-26)).

Aplicación de reservas de actividades para una cadena de gimnasios con la BD **gestionfitness** (tablas `Socio` y `Clase`), usando MVC, patrón Singleton y PDO.

## Estructura
- `index.html`: formulario que envía por POST a `app/proreserva.php`.
- `app/proreserva.php`: controlador con los casos A, B, C, D (cookie) y E.
- `app/modelo/AccesoDatos.php`: `obtenerSocio()`, `obtenerActividad()`, `anotarSocioAsistencia()` y `anotarReservaPlaza()`.
- `app/modelo/Socio.php` y `app/modelo/Clase.php`: clases con `__get` y `__set`.
- `app/vistas/verError.php` y `app/vistas/verReserva.php`: vistas.

## Diferencias con mi solución
- En el caso A el profesor separa dos mensajes: campos vacíos y plazas incorrectas.
- La cookie del profesor se llama como el código del socio, así que limita la reserva por socio. La mía es una sola cookie que limita el navegador.
- El profesor hace los dos `UPDATE` por separado. Yo los hice dentro de una transacción.
- En las vistas el botón Volver usa `window.history.back()`.
