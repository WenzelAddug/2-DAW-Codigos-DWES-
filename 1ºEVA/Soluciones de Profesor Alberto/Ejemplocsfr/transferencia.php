<?php
// ------------------ transferencia.php --------
session_start();
if ( !isset( $_SESSION['permiso'] )){
echo " No a pasado por acceso";
die();
} 
$token=uniqid();
$_SESSION['token'] = $token ;
?>
<form action="transfiere.php" method="POST">
<input type='hidden' name='token' value='<?= $token ?>'>
Cantidad: <input type="text" id="id_c" name="cantidad"/><br />
Destino: <input type="text" id="id_d" name="destino"/><br />
<input type="submit" value="Enviar"/>
</form>

