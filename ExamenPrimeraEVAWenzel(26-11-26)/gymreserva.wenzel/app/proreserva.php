<?php
require_once "modelo/AccesoDatos.php";

// a) compruebo que llega el codigo de socio y un numero de plazas correcto
if (empty($_POST['codigo_socio']) || !is_numeric($_POST['codigo_socio'])
    || empty($_POST['plazas']) || !is_numeric($_POST['plazas']) || $_POST['plazas'] < 1
    || empty($_POST['actividad'])) {
    $mensaje = "No se ha introducido un código de socio o el número de plazas no es correcto.";
    include_once("vistas/verError.php");
    exit();
}

$codigo_socio = intval($_POST['codigo_socio']);
$actividad = $_POST['actividad'];
$plazas = intval($_POST['plazas']);

$ac = AccesoDatos::initModelo();

// b) el socio no existe
$socio = $ac->getSocio($codigo_socio);
if ($socio == null) {
    $mensaje = "No existe ningún socio asociado a ese código en el sistema.";
    include_once("vistas/verError.php");
    exit();
}

// c) el socio esta bloqueado
if ($socio->bloqueado == 1) {
    $mensaje = "El socio $socio->nombre está bloqueado.";
    include_once("vistas/verError.php");
    exit();
}

// d) ya ha hecho una reserva en las ultimas 24 horas (cookie)
if (isset($_COOKIE['reservagym'])) {
    $mensaje = "Ya ha realizado una reserva en las últimas 24 horas. Solo se puede hacer una reserva al día.";
    include_once("vistas/verError.php");
    exit();
}

// e) no hay plazas disponibles en la actividad
$clase = $ac->getClaseLibre($actividad, $plazas);
if ($clase == null) {
    $mensaje = "No hay plazas disponibles en la actividad seleccionada.";
    include_once("vistas/verError.php");
    exit();
}

// hago la reserva
if (!$ac->reservarClase($codigo_socio, $clase->codigo_clase, $plazas)) {
    $mensaje = "No se ha podido realizar la reserva.";
    include_once("vistas/verError.php");
    exit();
}

// genero la cookie para 24 horas
setcookie("reservagym", $codigo_socio, time() + 3600 * 24);

$ac->close();
include_once("vistas/verReserva.php");
