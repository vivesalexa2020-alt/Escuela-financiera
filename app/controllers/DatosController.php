<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Logger;
use App\Models\DatosModel;

class DatosController extends Controller {
    private DatosModel $datosModel;

    public function __construct() {
        parent::__construct();
        $this->datosModel = new DatosModel();
    }

    public function index(): void {
        $userId = $this->requireAuth();
        try {
            $row = $this->datosModel->getByUser($userId);
            if (!$row) {
                $this->jsonResponse(['success' => true, 'datos' => null]);
                return;
            }
            $decode = static function ($json) {
                if ($json === null || $json === '') return null;
                $v = json_decode((string)$json, true);
                return is_array($v) ? $v : null;
            };
            $this->jsonResponse([
                'success' => true,
                'datos' => [
                    'metas' => $decode($row['metas_json']),
                    'retos' => $decode($row['retos_json']),
                    'retos_eliminados' => $decode($row['retos_eliminados_json']),
                    'deudas' => $decode($row['deudas_json']),
                    'actualizado' => $row['actualizado'],
                ],
            ]);
        } catch (\Throwable $e) {
            Logger::error('Error al consultar datos del estudiante', ['error' => $e->getMessage()]);
            $this->jsonResponse(['success' => false, 'message' => 'Error al obtener tus datos'], 500);
        }
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Método no permitido'], 405);
        }

        $userId = $this->requireAuth();
        $data = $this->getRequestData();

        $soloArreglo = static function ($v) {
            return is_array($v) ? $v : null;
        };
        $metas = array_key_exists('metas', $data) ? $soloArreglo($data['metas']) : null;
        $retos = array_key_exists('retos', $data) ? $soloArreglo($data['retos']) : null;
        $retosEliminados = array_key_exists('retos_eliminados', $data) ? $soloArreglo($data['retos_eliminados']) : null;
        $deudas = array_key_exists('deudas', $data) ? $soloArreglo($data['deudas']) : null;

        foreach ([$metas, $retos, $retosEliminados, $deudas] as $campo) {
            if ($campo !== null && strlen((string)json_encode($campo)) > 1048576) {
                $this->jsonResponse(['success' => false, 'message' => 'Los datos superan el tamaño permitido'], 413);
            }
        }

        try {
            $ok = $this->datosModel->guardar($userId, $metas, $retos, $retosEliminados, $deudas);
            $this->jsonResponse(['success' => (bool)$ok, 'message' => $ok ? 'Datos guardados' : 'No se pudieron guardar']);
        } catch (\Throwable $e) {
            Logger::error('Error al guardar datos del estudiante', ['error' => $e->getMessage()]);
            $this->jsonResponse(['success' => false, 'message' => 'Error al guardar tus datos'], 500);
        }
    }
}
