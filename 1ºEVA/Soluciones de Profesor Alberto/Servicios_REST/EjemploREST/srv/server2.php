<?php
declare(strict_types=1);
/** VERSION MAS COMPLETA CON GEMINI  */
/* Servidor RESTful para gestión de clientes (eTienda)
 * GET    /clientes          -- Obtiene la lista completa de clientes
 * GET    /clientes/{id}     -- Obtiene el cliente con cod_cliente = {id}
 * POST   /clientes/{id}     -- Crea un nuevo cliente con cod_cliente = {id}
 * PUT    /clientes/{id}     -- Incrementa accesos (y actualiza datos si se envían)
 * DELETE /clientes/{id}     -- Elimina el cliente con cod_cliente = {id}
 */

require_once 'AccesoDatos.php';

class Server
{
    private AccesoDatos $db;

    public function __construct()
    {
        $this->db = AccesoDatos::initModelo();
    }

    /**
     * Punto de entrada principal del servidor REST
     */
    public function serve(): void
    {
        // Cabeceras estándar para API REST
        header('Content-Type: application/json; charset=utf-8');

        $uri = $_SERVER['REQUEST_URI'] ?? '';
        $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // Extraer segmentos de la ruta a partir de 'clientes'
        $path = parse_url($uri, PHP_URL_PATH) ?? '';
        $segmentos = array_values(array_filter(explode('/', $path), fn($s) => $s !== ''));

        $indiceRecurso = array_search('clientes', $segmentos, true);

        if ($indiceRecurso === false) {
            $this->enviarRespuesta(404, ['error' => 'Recurso no encontrado. Use /clientes']);
            return;
        }

        $codCliente = $segmentos[$indiceRecurso + 1] ?? null;

        try {
            if ($codCliente === null) {
                $this->procesarColeccion($metodo);
            } else {
                $this->procesarElemento($metodo, $codCliente);
            }
        } catch (Throwable $e) {
            // Captura cualquier error inesperado de BD o PHP sin romper el formato JSON
            $this->enviarRespuesta(500, [
                'error' => 'Error interno del servidor',
                'detalle' => $e->getMessage()
            ]);
        }
    }

    /**
     * Maneja peticiones sobre /clientes
     */
    private function procesarColeccion(string $metodo): void
    {
        if ($metodo === 'GET') {
            $this->getClientes();
            return;
        }

        header('Allow: GET');
        $this->enviarRespuesta(405, ['error' => "Método $metodo no permitido en la colección"]);
    }

    /**
     * Maneja peticiones sobre /clientes/{id}
     */
    private function procesarElemento(string $metodo, string $codRaw): void
    {
        // Validar que el código de cliente sea un entero positivo (según etienda.sql: int NOT NULL)
        if (!ctype_digit($codRaw) || (int)$codRaw <= 0) {
            $this->enviarRespuesta(400, ['error' => 'El código de cliente debe ser un número entero positivo']);
            return;
        }

        $codCliente = (int)$codRaw;

        switch ($metodo) {
            case 'GET':
                $this->getUnCliente($codCliente);
                break;

            case 'POST':
                $this->postCliente($codCliente);
                break;

            case 'PUT':
                $this->putCliente($codCliente);
                break;

            case 'DELETE':
                $this->deleteCliente($codCliente);
                break;

            default:
                header('Allow: GET, POST, PUT, DELETE');
                $this->enviarRespuesta(405, ['error' => "Método $metodo no permitido"]);
                break;
        }
    }

    // --- HANDLERS DE CADA OPERACIÓN ---

    private function getClientes(): void
    {
        $clientes = $this->db->dameClientes();
        $this->enviarRespuesta(200, $clientes);
    }

    private function getUnCliente(int $codCliente): void
    {
        if (!$this->db->existeCliente($codCliente)) {
            $this->enviarRespuesta(404, ['error' => "Cliente #$codCliente no encontrado"]);
            return;
        }

        $cliente = $this->db->dameUnCliente($codCliente);
        $this->enviarRespuesta(200, $cliente);
    }

    private function postCliente(int $codCliente): void
    {
        if ($this->db->existeCliente($codCliente)) {
            $this->enviarRespuesta(409, ['error' => "Ya existe un cliente con el código #$codCliente"]);
            return;
        }

        $data = $this->leerJsonEntrada();
        if ($data === null) {
            return; // leerJsonEntrada ya envió el 400 Bad Request
        }

        // Validación de campos obligatorios y restricciones de etienda.sql (varchar(10))
        $nombre = isset($data['nombre']) ? trim((string)$data['nombre']) : '';
        $clave  = isset($data['clave'])  ? trim((string)$data['clave'])  : '';
        $veces  = isset($data['veces'])  ? filter_var($data['veces'], FILTER_VALIDATE_INT) : 0;

        if ($nombre === '' || $clave === '') {
            $this->enviarRespuesta(400, ['error' => 'Los campos "nombre" y "clave" son obligatorios']);
            return;
        }

        if (mb_strlen($nombre) > 10 || mb_strlen($clave) > 10) {
            $this->enviarRespuesta(400, ['error' => 'El nombre y la clave no pueden superar los 10 caracteres']);
            return;
        }

        if ($veces === false || $veces < 0) {
            $this->enviarRespuesta(400, ['error' => 'El campo "veces" debe ser un entero mayor o igual a 0']);
            return;
        }

        $this->db->nuevoCliente($codCliente, $nombre, $clave, $veces);

        // 201 Created + lista actualizada (para mantener compatibilidad con el renderizado de tabla del front-end)
        $this->enviarRespuesta(201, $this->db->dameClientes());
    }

    private function putCliente(int $codCliente): void
    {
        if (!$this->db->existeCliente($codCliente)) {
            $this->enviarRespuesta(404, ['error' => "Cliente #$codCliente no encontrado"]);
            return;
        }

        $data = $this->leerJsonEntrada();
        if ($data === null) {
            return;
        }

        if (!isset($data['valor']) || filter_var($data['valor'], FILTER_VALIDATE_INT) === false) {
            $this->enviarRespuesta(400, ['error' => 'Se requiere el campo numérico entero "valor"']);
            return;
        }

        $valor = (int)$data['valor'];
        $this->db->incrementaVeces($codCliente, $valor);

        // Si AccesoDatos dispone de un método para actualizar nombre/clave y el cliente los envió, se pueden procesar aquí:
        if (method_exists($this->db, 'actualizarCliente') && (isset($data['nombre']) || isset($data['clave']))) {
            $actual = $this->db->dameUnCliente($codCliente);
            $nuevoNombre = isset($data['nombre']) ? mb_substr(trim((string)$data['nombre']), 0, 10) : $actual->nombre;
            $nuevaClave  = isset($data['clave'])  ? mb_substr(trim((string)$data['clave']), 0, 10)  : $actual->clave;
            $this->db->actualizarCliente($codCliente, $nuevoNombre, $nuevaClave);
        }

        $this->enviarRespuesta(200, $this->db->dameClientes());
    }

    private function deleteCliente(int $codCliente): void
    {
        if (!$this->db->existeCliente($codCliente)) {
            $this->enviarRespuesta(404, ['error' => "Cliente #$codCliente no encontrado"]);
            return;
        }

        $this->db->borrarCliente($codCliente);
        $this->enviarRespuesta(200, $this->db->dameClientes());
    }

    // --- UTILIDADES INTERNAS ---

    /**
     * Lee y decodifica el cuerpo JSON de la petición
     */
    private function leerJsonEntrada(): ?array
    {
        $raw = file_get_contents('php://input');
        if ($raw === false || trim($raw) === '') {
            $this->enviarRespuesta(400, ['error' => 'El cuerpo de la petición está vacío']);
            return null;
        }

        $data = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
            $this->enviarRespuesta(400, ['error' => 'JSON mal formado: ' . json_last_error_msg()]);
            return null;
        }

        return $data;
    }

    /**
     * Envía una respuesta HTTP con código de estado y cuerpo JSON limpio
     */
    private function enviarRespuesta(int $codigoHttp, mixed $payload): void
    {
        http_response_code($codigoHttp);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    }
}

$server = new Server();
$server->serve();