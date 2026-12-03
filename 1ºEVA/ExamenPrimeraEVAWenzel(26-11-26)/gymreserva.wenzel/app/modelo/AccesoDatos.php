<?php
require_once "Clase.php";
require_once "Socio.php";

class AccesoDatos {
    
    private static $modelo = null;
    private $dbh = null;
    private $stmt = null;
    
    public static function initModelo(){
        if (self::$modelo == null){
            self::$modelo = new AccesoDatos();
        }
        return self::$modelo;
    }
    
    // CAMBIAR LA CONTRASEÑA
    private function __construct(){
        
        try {
            $dsn = "mysql:host=localhost;dbname=gestionfitness;charset=utf8";
            $this->dbh = new PDO($dsn, "root", "root");
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e){
            echo "Error de conexión ".$e->getMessage();
            exit();
        }
        // Construyo la consulta
        
        
    }

    // devuelve el socio o null si no existe
    public function getSocio(int $codigo){
        $socio = null;
        $this->stmt = $this->dbh->prepare("select * from Socio where codigo_socio = :codigo");
        $this->stmt->setFetchMode(PDO::FETCH_CLASS, 'Socio');
        $this->stmt->bindValue(':codigo', $codigo);
        if ($this->stmt->execute()){
            if ($obj = $this->stmt->fetch()){
                $socio = $obj;
            }
        }
        return $socio;
    }

    // busco una clase de esa actividad que tenga plazas suficientes
    // (hay actividades con varias clases, por ejemplo Crossfit)
    public function getClaseLibre(string $actividad, int $plazas){
        $clase = null;
        $this->stmt = $this->dbh->prepare("select * from Clase where actividad = :actividad and plazas_libres >= :plazas order by plazas_libres desc");
        $this->stmt->setFetchMode(PDO::FETCH_CLASS, 'Clase');
        $this->stmt->bindValue(':actividad', $actividad);
        $this->stmt->bindValue(':plazas', $plazas);
        if ($this->stmt->execute()){
            if ($obj = $this->stmt->fetch()){
                $clase = $obj;
            }
        }
        return $clase;
    }

    // resta las plazas de la clase y suma una asistencia al socio
    // uso una transaccion para que se hagan los dos update o ninguno
    public function reservarClase(int $codigo_socio, int $codigo_clase, int $plazas):bool {
        try {
            $this->dbh->beginTransaction();

            $this->stmt = $this->dbh->prepare("update Clase set plazas_libres = plazas_libres - :plazas where codigo_clase = :codigo and plazas_libres >= :plazas2");
            $this->stmt->bindValue(':plazas', $plazas);
            $this->stmt->bindValue(':plazas2', $plazas);
            $this->stmt->bindValue(':codigo', $codigo_clase);
            $this->stmt->execute();
            if ($this->stmt->rowCount() != 1){
                $this->dbh->rollBack();
                return false;
            }

            $this->stmt = $this->dbh->prepare("update Socio set contador_asistencias = contador_asistencias + 1 where codigo_socio = :codigo");
            $this->stmt->bindValue(':codigo', $codigo_socio);
            $this->stmt->execute();

            $this->dbh->commit();
            return true;
        } catch (PDOException $e){
            $this->dbh->rollBack();
            return false;
        }
    }

    // cierro la conexion
    public function close(){
        $this->dbh = null;
        self::$modelo = null;
    }

    // evito que se pueda clonar el objeto
    public function __clone(){
        trigger_error('La clonación no permitida', E_USER_ERROR);
    }
}
