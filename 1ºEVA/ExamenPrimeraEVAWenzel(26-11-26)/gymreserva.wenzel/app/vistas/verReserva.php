<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reserva realizada</title>
     <link rel="stylesheet" href="../estilos.css">
    
</head>
<body>
    <div class="container">
        <img src="../logo.png"  class="logo-img">
        <h2>ACTIVIDAD RESERVADA </h2>
    
    <!-- datos de la reserva -->
    Muchas gracias <b><?= $socio->nombre ?></b> <br>
    Se ha reservado su clase <b><?= $clase->actividad ?></b> <br>
    En la sala <b><?= $clase->instalacion ?></b> <br>
    Número de plazas: <b><?= $plazas ?></b> <br>
    </div>
</body>
</html>
