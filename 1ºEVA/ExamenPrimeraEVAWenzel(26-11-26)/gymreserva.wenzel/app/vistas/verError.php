<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error en la Reserva</title>
     <link rel="stylesheet" href="../estilos.css">
    
</head>
<body>
    <div class="container">
        <img src="../logo.png"  class="logo-img">
        <h2>ERROR AL RESERVA TU CLASE</h2>
        <p><?php echo $mensaje; ?></p>
        <!-- boton para volver al formulario -->
        <button onclick="window.location.href='../index.html';">VOLVER</button>
    </div>
</body>
</html>
