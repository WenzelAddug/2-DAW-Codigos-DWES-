<?php
class Socio {
    private $codigo_socio;
    private $nombre;
    private $contador_asistencias;
    private $bloqueado;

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
