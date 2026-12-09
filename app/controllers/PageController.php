<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Logger;
use App\Models\SettingsModel;

class PageController extends Controller {
    public function home(): void {
        $this->renderPage('home', 'inicio/index', 'Inicio | Educación Financiera', '');
    }

    public function aula(): void {
        $esDemo = isset($_GET['preview']) && (string)$_GET['preview'] === '1';

        if (Session::userId() && $esDemo) {
            header('Location: index.php?page=aula');
            exit();
        }

        if (!Session::userId() && !$esDemo) {
            header('Location: index.php?page=aula&preview=1');
            exit();
        }

        $cursoDemoId = 1;
        $leccionesDemoIds = [];
        try {
            $courseModel = new \App\Models\CourseModel();
            foreach ($courseModel->getActiveLessons($cursoDemoId) as $leccion) {
                $leccionesDemoIds[] = (int)$leccion['id'];
            }
        } catch (\Throwable $e) {
            Logger::warning('Error consultando lecciones de la unidad gratuita', ['error' => $e->getMessage()]);
        }

        $unidadesPagadas = [];
        if (Session::userId()) {
            try {
                $membershipModel = new \App\Models\MembershipModel();
                $unidadesPagadas = Session::isAdmin()
                    ? range(2, 12)
                    : $membershipModel->obtenerUnidadesPagadas((int)Session::userId());
            } catch (\Throwable $e) {
                Logger::warning('Error consultando unidades pagadas en aula', ['error' => $e->getMessage()]);
            }
        }

        $bodyClass = $esDemo ? 'demo-preview' : 'user-logged-in';
        $title = $esDemo
            ? 'Unidad 1 Gratis | Educación Financiera'
            : 'Aula Virtual | Educación Financiera';
        $this->renderPage(
            'aula',
            'aprendizaje/detalle-curso',
            $title,
            $bodyClass,
            [
                'esDemo'           => $esDemo,
                'cursoDemoId'      => $cursoDemoId,
                'leccionesDemoIds' => $leccionesDemoIds,
                'unidadesPagadas'  => $unidadesPagadas,
            ]
        );
    }

    public function recursos(): void {
        if (!Session::userId()) {
            header('Location: index.php?page=home');
            exit();
        }
        $this->renderPage('recursos', 'herramientas/recursos', 'Recursos y Herramientas | Educación Financiera', 'user-logged-in');
    }

    public function reticula(): void {
        if (!Session::userId()) {
            header('Location: index.php?page=home');
            exit();
        }

        $unidadesPagadas = [];
        try {
            $membershipModel = new \App\Models\MembershipModel();
            $unidadesPagadas = Session::isAdmin()
                ? range(2, 12)
                : $membershipModel->obtenerUnidadesPagadas((int)Session::userId());
        } catch (\Throwable $e) {
            Logger::warning('Error consultando unidades pagadas en retícula', ['error' => $e->getMessage()]);
        }

        $this->renderPage(
            'reticula',
            'aprendizaje/reticula',
            'Retícula Académica | Educación Financiera',
            'user-logged-in',
            ['unidadesPagadas' => $unidadesPagadas]
        );
    }

    public function metas(): void {
        if (!Session::userId()) {
            header('Location: index.php?page=home');
            exit();
        }
        $this->renderPage('metas', 'herramientas/metas', 'Mis Metas Financieras | Educación Financiera', 'user-logged-in');
    }

    public function configuraciones(): void {
        if (!Session::userId()) {
            header('Location: index.php?page=home');
            exit();
        }
        $this->renderPage('configuraciones', 'cuenta/configuraciones', 'Configuración de Perfil | Educación Financiera', 'user-logged-in');
    }

    public function suscripcion(): void {
        $esCheckout = isset($_GET['checkout']) && (string)$_GET['checkout'] === '1';
        $unidadCheckout = isset($_GET['unidad']) ? (int)$_GET['unidad'] : 0;
        $pagoPendiente = isset($_GET['pago']) && (string)$_GET['pago'] === 'pendiente';

        if (!Session::userId() && !$esCheckout) {
            header('Location: index.php?page=home&login=1&redirect=suscripcion');
            exit();
        }

        $bodyClass = $esCheckout ? 'checkout-preview' : 'user-logged-in';
        $this->renderPage(
            'suscripcion',
            'cuenta/suscripcion',
            'Planes y Membresías | Educación Financiera',
            $bodyClass,
            [
                'esCheckout'     => $esCheckout,
                'unidadCheckout' => $unidadCheckout,
                'pagoPendiente'  => $pagoPendiente,
            ]
        );
    }

    private function renderPage(string $slug, string $view, string $title, string $bodyClass, array $extraData = []): void {
        $settings = new SettingsModel();

        if ($slug !== 'reticula'
            && !Session::isAdmin()
            && $settings->isEnabled('modo_mantenimiento')) {
            http_response_code(503);
            $this->view('errores/mantenimiento', [
                'pageTitle'   => 'Mantenimiento | ' . $settings->get('nombre_plataforma'),
                'pageCss'     => [],
                'bodyClass'   => 'maintenance-page',
                'user'        => Session::user(),
                'currentPage' => '',
                'mensaje'     => $settings->get('mensaje_mantenimiento'),
                'nombre'      => $settings->get('nombre_plataforma'),
            ], 'main');
            return;
        }

        $userId = Session::userId();
        $tieneMembresia = false;
        if ($userId) {
            if (Session::isAdmin()) {
                $tieneMembresia = true;
            } else {
                try {
                    $membershipModel = new \App\Models\MembershipModel();
                    $mem = $membershipModel->getByUser($userId);
                    $tipoMem = strtolower(trim((string)($mem['tipo_membresia'] ?? '')));
                    $vigenteMem = empty($mem['fecha_vencimiento']) || strtotime((string)$mem['fecha_vencimiento']) >= time();
                    $tieneMembresia = !empty($mem['activa']) && $vigenteMem && in_array($tipoMem, ['pro', 'premium'], true);
                } catch (\Throwable $e) {
                    Logger::warning('Error consultando membresía en renderPage', ['error' => $e->getMessage()]);
                }
            }
        }

        $this->view($view, array_merge([
            'pageTitle'      => $title,
            'pageCss'        => ["public/css/pages/{$slug}.css"],
            'bodyClass'      => $bodyClass,
            'user'           => Session::user(),
            'currentPage'    => $slug,
            'tieneMembresia' => $tieneMembresia,
        ], $extraData), 'main');
    }
}
