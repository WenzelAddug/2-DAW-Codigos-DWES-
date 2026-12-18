<?php
/*
 * CONSULTA A UN API
 * 
 */

// ESTA OPCIONES DE CONTEXTO SON NECESARIAS POR USAR EL PROXY  


// Devuelve un JSON
$valor = file_get_contents("http://api.openweathermap.org/data/2.5/weather?q=Sevilla,es&appid=f08a050596e0119a383c0335f18b11e5");
$resu  =json_decode($valor);
echo "<pre>";
print_r($resu);
echo "</pre>";


echo " TEMPERATURA EN MADRID: <BR>";
// Ojo temperatura en grados kelvin 0º = 273
echo "Temperatura Máxima: ". ($resu->main->temp_max - 273). "<br>";
echo "Temperatura Mínima: ". ($resu->main->temp_min - 273). "<br>";

// 28.1174303,-15.4808168,
echo " TEMPERATURA EN LAS PALMAS(Canarias) <BR> "; // Coordenadas de google Map 28.1174303,-15.4808168,
$valor = file_get_contents("http://api.openweathermap.org/data/2.5/weather?lat=28.11&lon=-15.48&appid=f08a050596e0119a383c0335f18b11e5");
$resu  =json_decode($valor);
echo "Temperatura Máxima: ". ($resu->main->temp_max - 273). "<br>";
echo "Temperatura Mínima: ". ($resu->main->temp_min - 273). "<br>";



?>