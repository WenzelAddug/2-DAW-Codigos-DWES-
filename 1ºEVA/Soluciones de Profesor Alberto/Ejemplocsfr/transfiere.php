<?php
// ------------------ transfiere.php --------
session_start();
if ( !isset( $_SESSION['permiso'] )){
    echo " No a pasado por acceso";
    die();
}
/* SI existen y son iguales */
if ( isset($_SESSION['token'])  &&  isset($_POST['token'])
      &&  $_SESSION['token'] == $_POST['token']){

$cantidad=$_POST['cantidad'];
$destino=$_POST['destino'];
echo "Enviados $cantidad € a cuenta $destino.";

}
else {
echo " Intento de ataque";
}
?>