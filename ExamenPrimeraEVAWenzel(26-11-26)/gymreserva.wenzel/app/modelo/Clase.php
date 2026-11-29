<?php
class Clase {
    private $codigo_clase;
    private $actividad;
    private $instalacion;
    private $precio_sesion;
    private $plazas_libres;

    // getter y setter con metodos magicos
    public function __set($nombre, $valor){
        if (property_exists($this, $nombre)){
            $this->$nombre = $valor;
        }
    }

    public function __get($nombre){
        if (property_exists($this, $nombre)){
            return $this->$nombre;
        }
    }
}
