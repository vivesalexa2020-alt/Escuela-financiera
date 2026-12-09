<?php
$csrf = \App\Core\Csrf::generateToken();
$config = array_merge([
    'nombre_plataforma'     => 'Educación Financiera',
    'correo_soporte'        => '',
    'moneda'                => 'MXN',
    'zona_horaria'          => 'America/Mexico_City',
    'permitir_registro'     => '1',
    'login_max_intentos'    => '5',
    'login_ventana_minutos' => '15',
    'modo_mantenimiento'    => '0',
    'mensaje_mantenimiento' => '',
    'anuncio_activo'        => '0',
    'anuncio_texto'         => '',
    'anuncio_tipo'          => 'info',
], $config ?? []);

$adminName = htmlspecialchars($user['name'] ?? 'Administrador');
$totalUsuarios = (int)($stats['usuarios'] ?? 0);
$totalAdmins   = (int)($stats['admins'] ?? 0);
$totalCursos   = (int)($stats['cursos'] ?? 0);
$totalCursosActivos = (int)($stats['cursos_activos'] ?? 0);
$totalMembresias = (int)($stats['membresias'] ?? 0);
$totalInscripciones = (int)($stats['inscripciones'] ?? 0);
$totalProgresos = (int)($stats['progresos'] ?? 0);
$totalLogros = (int)($stats['logros'] ?? 0);
$totalEstudiantes = max(0, $totalUsuarios - $totalAdmins);
$totalLecciones = array_sum(array_map(fn($c) => (int)($c['total_lecciones'] ?? 0), $cursos ?? []));
$totalEjercicios = array_sum(array_map(fn($c) => (int)($c['total_ejercicios'] ?? 0), $cursos ?? []));
$totalAudios = array_sum(array_map(fn($c) => (int)($c['total_audios'] ?? 0), $cursos ?? []));
$totalLibros = array_sum(array_map(fn($c) => (int)($c['total_libros'] ?? 0), $cursos ?? []));

$memPorTipo = ['gratis' => 0, 'pro' => 0, 'premium' => 0];
foreach (($membresias ?? []) as $m) {
    if (!empty($m['activa']) && isset($memPorTipo[$m['tipo_membresia']])) {
        $memPorTipo[$m['tipo_membresia']]++;
    }
}

$selectedCursoId = (int)($selectedCursoId ?? 0);
$selectedCurso   = $selectedCurso ?? null;
$leccionesCurso  = $leccionesCurso ?? [];
$librosCurso     = $librosCurso ?? [];
$audiosCurso     = $audiosCurso ?? [];
$ejerciciosCurso = $ejerciciosCurso ?? [];
$totalSemestres  = max(1, (int)($totalSemestres ?? ($config['total_semestres'] ?? 3)));
?>
<style>
:root{
  --adm-bg:#f8fafc;
  --adm-card-bg:#ffffff;
  --adm-text:#0f172a;
  --adm-muted:#64748b;
  --adm-border:#e2e8f0;
  --adm-sidebar:#04291d;
  --adm-sidebar-border:#084d37;
  --adm-sidebar-title:#a7f3d0;
  --adm-sidebar-link:#d1fae5;
  --adm-sidebar-active:#fabb15;
  --adm-primary:#00703c;
  --adm-primary-grad:linear-gradient(135deg, #00703c, #10b981);
  --adm-accent:#fabb15;
  --adm-focus:rgba(0,112,60,0.35);
}
[data-theme="fintech"]{
  --adm-bg:#f8fafc;
  --adm-card-bg:#ffffff;
  --adm-text:#0f172a;
  --adm-muted:#64748b;
  --adm-border:#e2e8f0;
  --adm-sidebar:#0f172a;
  --adm-sidebar-border:#1e293b;
  --adm-sidebar-title:#94a3b8;
  --adm-sidebar-link:#cbd5e1;
  --adm-sidebar-active:#38bdf8;
  --adm-primary:#0284c7;
  --adm-primary-grad:linear-gradient(135deg, #0284c7, #38bdf8);
  --adm-accent:#38bdf8;
  --adm-focus:rgba(2,132,199,0.35);
}
[data-theme="dark"]{
  --adm-bg:#0b1120;
  --adm-card-bg:#1e293b;
  --adm-text:#f1f5f9;
  --adm-muted:#94a3b8;
  --adm-border:#334155;
  --adm-sidebar:#030712;
  --adm-sidebar-border:#1f2937;
  --adm-sidebar-title:#9ca3af;
  --adm-sidebar-link:#94a3b8;
  --adm-sidebar-active:#22c55e;
  --adm-primary:#16a34a;
  --adm-primary-grad:linear-gradient(135deg, #15803d, #22c55e);
  --adm-accent:#22c55e;
  --adm-focus:rgba(34,197,94,0.35);
}

/* Base & Typography */
.admin-page{margin:0;padding:0;background:linear-gradient(180deg,#eef7f2 0%,#f8fafc 180px,#f8fafc 100%);color:var(--adm-text);font-family:'Poppins',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif}
.admin-page button,.admin-page input,.admin-page select,.admin-page textarea{font-family:inherit;color:inherit}
[data-theme="dark"] .admin-page{background:linear-gradient(180deg,#0f1a2e 0%,#0b1120 220px,#0b1120 100%)}
*:focus-visible{
  outline:2px solid var(--adm-primary) !important;
  outline-offset:2px !important;
}

/* Topbar */
.adm-topbar{
  position:fixed;top:0;left:0;right:0;z-index:1100;height:62px;
  background:var(--adm-card-bg);border-bottom:2px solid var(--adm-primary);
  display:flex;align-items:center;justify-content:space-between;
  padding:0 20px;box-shadow:0 2px 10px rgba(0,0,0,0.04);
}
.adm-topbar-left{display:flex;align-items:center;gap:12px}
.adm-menu-toggle{
  display:none;background:#f1f5f9;border:1px solid #cbd5e1;border-radius:8px;
  width:38px;height:38px;align-items:center;justify-content:center;
  font-size:18px;cursor:pointer;color:#0f172a;transition:all .15s;
}
.adm-menu-toggle:hover{background:#e2e8f0}
.adm-topbar-badge{
  background:var(--adm-primary-grad);color:#fff;padding:6px 14px;border-radius:8px;
  font-size:12.5px;font-weight:800;letter-spacing:.04em;display:flex;align-items:center;gap:7px;
  box-shadow:0 2px 6px rgba(0,112,60,0.2);
}
.adm-topbar-center{font-size:13.5px;color:var(--adm-muted)}
.adm-topbar-right{display:flex;align-items:center;gap:10px}
.adm-theme-picker{display:flex;align-items:center;gap:5px;background:#f1f5f9;padding:3px 8px;border-radius:20px;border:1px solid #e2e8f0}
[data-theme="dark"] .adm-theme-picker{background:#0f172a;border-color:#334155}
.adm-theme-btn{width:20px;height:20px;border-radius:50%;border:2px solid #fff;cursor:pointer;outline:none;transition:transform .15s}
.adm-theme-btn:hover{transform:scale(1.2)}
.adm-theme-emerald{background:#00703c}
.adm-theme-fintech{background:#0284c7}
.adm-theme-dark{background:#111827}

.adm-btn-student,.adm-btn-logout{
  padding:7px 14px;border-radius:8px;font-size:12.5px;font-weight:600;
  text-decoration:none;cursor:pointer;border:1px solid;display:inline-flex;
  align-items:center;gap:6px;transition:all .15s;
}
.adm-btn-student{background:#ecfdf5;color:#065f46;border-color:#a7f3d0}
.adm-btn-student:hover{background:#d1fae5}
.adm-btn-logout{background:#fef2f2;color:#991b1b;border-color:#fecaca}
.adm-btn-logout:hover{background:#fee2e2}

/* Sidebar Drawer & Backdrop */
.adm-sidebar-backdrop{
  display:none;position:fixed;top:0;left:0;right:0;bottom:0;
  background:rgba(15,23,42,0.55);backdrop-filter:blur(3px);z-index:1050;
  transition:opacity .2s ease;
}
.adm-sidebar-backdrop.active{display:block}

.adm-sidebar{
  position:fixed;top:62px;left:0;bottom:0;width:250px;
  background:var(--adm-sidebar);border-right:1px solid var(--adm-sidebar-border);
  overflow-y:auto;display:flex;flex-direction:column;
  box-shadow:2px 0 8px rgba(0,0,0,0.04);z-index:1060;transition:transform .25s cubic-bezier(0.4,0,0.2,1);
}
.adm-sidebar-nav{flex:1;padding:16px 0}
.adm-sidebar-title{padding:12px 20px 6px;font-size:10.5px;font-weight:800;color:var(--adm-sidebar-title);letter-spacing:.08em}
.adm-sidebar-link{
  display:flex;align-items:center;gap:10px;padding:11px 20px;
  color:var(--adm-sidebar-link);font-size:13.5px;text-decoration:none;
  border-left:4px solid transparent;cursor:pointer;transition:all .15s;
}
.adm-sidebar-link:hover{background:rgba(255,255,255,0.08);color:#fff}
.adm-sidebar-link.active{
  background:rgba(255,255,255,0.13);color:var(--adm-sidebar-active);
  border-left-color:var(--adm-sidebar-active);font-weight:700;
}
.adm-icon{width:22px;text-align:center;font-size:16px;display:inline-flex;align-items:center;justify-content:center}
.adm-sidebar-footer{
  padding:14px 20px;border-top:1px solid var(--adm-sidebar-border);
  display:flex;align-items:center;gap:10px;background:rgba(0,0,0,0.15);
}
.adm-sidebar-avatar{
  width:36px;height:36px;border-radius:50%;background:var(--adm-accent);
  color:#06402d;display:flex;align-items:center;justify-content:center;font-weight:800;
}
.adm-sidebar-user-name{color:#e2e8f0;font-size:13px;font-weight:600}
.adm-sidebar-user-role{font-size:10.5px;color:#06402d;background:#fabb15;padding:2px 8px;border-radius:99px;font-weight:800}

/* Main Layout */
.adm-main{margin-left:250px;margin-top:62px;padding:24px 28px 56px;min-height:calc(100vh - 62px);box-sizing:border-box}
.adm-page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:14px;padding:18px 20px;border-radius:16px;background:linear-gradient(135deg,#ffffff,#f0fdf4);border:1px solid #dbeee3;box-shadow:0 4px 14px rgba(0,112,60,.05)}
[data-theme="fintech"] .adm-page-header{background:linear-gradient(135deg,#fff,#eff6ff);border-color:#dbeafe}
[data-theme="dark"] .adm-page-header{background:linear-gradient(135deg,#1e293b,#162033);border-color:#334155}
.adm-page-header h2{font-size:1.45rem;font-weight:800;color:var(--adm-text);margin:0;display:flex;align-items:center;gap:8px}
.adm-page-header p{font-size:.86rem;color:var(--adm-muted);margin:4px 0 0}

/* Flash Messages */
.adm-flash{
  padding:14px 18px;border-radius:10px;margin-bottom:22px;font-size:.9rem;
  font-weight:600;display:flex;align-items:center;justify-content:space-between;
}
.adm-flash.ok{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
.adm-flash.error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
.adm-flash-close{background:none;border:none;cursor:pointer;font-size:16px;color:inherit;opacity:0.7}
.adm-flash-close:hover{opacity:1}

/* KPI Cards */
.adm-kpi-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin-bottom:24px}
.adm-kpi-card{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;border-radius:20px;padding:26px 18px 22px;color:var(--adm-text);position:relative;overflow:hidden;min-height:168px;cursor:pointer;border:1px solid var(--adm-border);text-align:center;background:var(--adm-card-bg);box-shadow:0 1px 2px rgba(15,23,42,.05),0 10px 26px rgba(15,23,42,.05);transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
.adm-kpi-card::before{content:'';position:absolute;left:0;right:0;top:0;height:4px;background:var(--kpi-grad);opacity:.95}
.adm-kpi-card::after{content:'';position:absolute;right:-26px;top:-26px;width:104px;height:104px;border-radius:50%;background:var(--kpi-grad);opacity:.08;pointer-events:none}
.adm-kpi-card:hover{transform:translateY(-5px);box-shadow:0 2px 4px rgba(15,23,42,.06),0 18px 36px rgba(15,23,42,.14);border-color:transparent}
.adm-kpi-top{display:flex;align-items:center;justify-content:center;width:100%;margin-bottom:10px;position:relative;z-index:1}
.adm-kpi-ico{width:74px;height:74px;border-radius:22px;background:var(--kpi-grad);display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;box-shadow:0 10px 20px rgba(15,23,42,.18)}
.adm-kpi-val{font-size:2.1rem;font-weight:800;line-height:1.05;color:var(--adm-text);position:relative;z-index:1;letter-spacing:-.02em}
.adm-kpi-lbl{font-size:.95rem;font-weight:700;color:var(--adm-text);margin-top:2px;position:relative;z-index:1}
.adm-kpi-sub{font-size:.78rem;color:var(--adm-muted);margin-top:2px;position:relative;z-index:1}
@media(max-width:1100px){.adm-kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.adm-kpi-grid{grid-template-columns:1fr}}

/* Tables & Cards */
.adm-table-card{
  background:var(--adm-card-bg);border:1px solid var(--adm-border);
  border-radius:14px;overflow:hidden;margin-bottom:24px;box-shadow:0 3px 12px rgba(0,0,0,0.02);
}
.adm-table-header{
  padding:16px 20px;display:flex;align-items:center;justify-content:space-between;
  gap:12px;border-bottom:1px solid var(--adm-border);flex-wrap:wrap;background:rgba(0,0,0,0.015);
}
.adm-table-header h3{font-size:1.02rem;font-weight:700;color:var(--adm-text);margin:0;display:flex;align-items:center;gap:6px}
.adm-table-actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}

/* Responsive Table Wrapper */
.adm-table-responsive{
  width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;
}
table.adm-table{width:100%;border-collapse:collapse;font-size:.85rem}
table.adm-table th,table.adm-table td{padding:12px 14px;text-align:left;border-bottom:1px solid var(--adm-border);vertical-align:middle}
table.adm-table th{background:rgba(0,0,0,0.025);color:var(--adm-muted);font-size:.73rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em}
table.adm-table tr:hover td{background:rgba(0,0,0,0.015)}

/* Badges */
.adm-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:700}
.adm-badge.admin{background:#fef3c7;color:#92400e}.adm-badge.estudiante{background:#e0f2fe;color:#0369a1}
.adm-badge.activo{background:#dcfce7;color:#16a34a}.adm-badge.inactivo{background:#fee2e2;color:#dc2626}
.adm-badge.gratis{background:#ecfdf5;color:#047857;border:1px solid #d1fae5}.adm-badge.pro{background:#fffbeb;color:#b45309;border:1px solid #fde68a}.adm-badge.premium{background:#f5f3ff;color:#7c3aed;border:1px solid #ddd6fe}
.adm-badge.pill{background:#e2e8f0;color:#334155;border-radius:6px;padding:2px 8px;font-size:.74rem}
[data-theme="dark"] .adm-badge.pill{background:#334155;color:#e2e8f0}

/* User Avatars */
.adm-user-cell{display:flex;align-items:center;gap:10px}
.adm-user-avatar{width:32px;height:32px;border-radius:50%;background:#e0f2fe;color:#0369a1;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700}
.adm-user-avatar.is-admin{background:#ede9fe;color:#7c3aed}

/* Inputs, Selects & Buttons */
.adm-role-select,.adm-input,.adm-search-input,.adm-filter-select,.adm-select{
  padding:8px 12px;border-radius:8px;border:1px solid #cbd5e1;background:#fff;
  font-size:.84rem;font-family:inherit;color:var(--adm-text);transition:border-color .15s,box-shadow .15s;
}
[data-theme="dark"] .adm-role-select,
[data-theme="dark"] .adm-input,
[data-theme="dark"] .adm-search-input,
[data-theme="dark"] .adm-filter-select,
[data-theme="dark"] .adm-select{
  background:#0f172a;border-color:#334155;color:#f1f5f9;
}
.adm-role-select:focus,.adm-input:focus,.adm-search-input:focus,.adm-filter-select:focus,.adm-select:focus{
  outline:none;border-color:var(--adm-primary);box-shadow:0 0 0 3px var(--adm-focus);
}
.adm-input{width:100%;box-sizing:border-box}

.adm-action-btn{
  display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;
  border:1px solid #cbd5e1;background:#fff;font-size:.8rem;font-weight:600;
  color:#334155;cursor:pointer;text-decoration:none;transition:all .15s;
}
[data-theme="dark"] .adm-action-btn{background:#0f172a;border-color:#334155;color:#e2e8f0}
.adm-action-btn:hover{background:#f8fafc;border-color:#94a3b8}
[data-theme="dark"] .adm-action-btn:hover{background:#1e293b}
.adm-action-btn.primary{
  background:var(--adm-primary-grad);color:#fff;border:none;box-shadow:0 2px 8px rgba(0,112,60,0.22);
}
.adm-action-btn.primary:hover{opacity:0.92;box-shadow:0 4px 12px rgba(0,112,60,0.3)}
.adm-action-btn.success{color:#15803d;border-color:#bbf7d0;background:#f0fdf4}
.adm-action-btn.success:hover{background:#dcfce7}
.adm-action-btn.danger{color:#b91c1c;border-color:#fecaca;background:#fef2f2}
.adm-action-btn.danger:hover{background:#fee2e2}
.adm-action-btn.warning{color:#b45309;border-color:#fde68a;background:#fffbeb}
.adm-action-btn.warning:hover{background:#fef3c7}

.adm-inline-form{display:inline-flex;gap:6px;flex-wrap:wrap;align-items:center;margin:0}
.adm-empty{text-align:center;color:var(--adm-muted);padding:32px;font-style:italic}
.adm-help{font-size:.78rem;color:var(--adm-muted);margin:6px 0 0}

/* Tab Panels */
.adm-tab-content{display:none}
.adm-tab-content.active{display:block}

/* Collapse / Form Box */
.adm-semester-group{background:var(--adm-card-bg);border:1px solid var(--adm-border);border-radius:16px;padding:18px 20px;margin-bottom:20px;box-shadow:0 4px 14px rgba(15,23,42,.04)}
.adm-semester-header{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px}
.adm-semester-title{margin:0;font-size:1.08rem;font-weight:800;color:var(--adm-text);display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.adm-semester-title i{color:var(--adm-primary)}
.adm-semester-level{font-weight:500;color:var(--adm-muted);font-size:.95rem}
.adm-semester-count{display:inline-flex;align-items:center;padding:5px 12px;border-radius:999px;font-size:.8rem;font-weight:700;background:#e0f2fe;color:#0369a1}
.adm-units-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px}
.adm-unit-card{display:flex;flex-direction:column;border-radius:14px;overflow:hidden;text-decoration:none;background:var(--adm-card-bg);border:1px solid var(--adm-border);box-shadow:0 6px 18px rgba(15,23,42,.06);transition:transform .16s ease,box-shadow .16s ease;color:var(--adm-text)}
.adm-unit-card:hover{transform:translateY(-3px);box-shadow:0 12px 26px rgba(15,23,42,.12)}
.adm-cr-header{position:relative;padding:16px 16px 26px;background:var(--cr-bg,linear-gradient(135deg,#0f766e,#14b8a6));color:#fff;min-height:106px}
.adm-cr-num{font-size:.72rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;opacity:.88;margin-bottom:4px}
.adm-cr-title{font-size:1rem;font-weight:800;line-height:1.3;padding-right:34px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.adm-cr-avatar{position:absolute;right:14px;bottom:-18px;width:38px;height:38px;border-radius:50%;background:var(--cr-badge,#0d9488);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.95rem;border:3px solid var(--adm-card-bg,#fff);box-shadow:0 4px 10px rgba(15,23,42,.16)}
.adm-cr-body{padding:22px 16px 10px;flex:1}
.adm-cr-sub{font-size:.82rem;color:var(--adm-muted);font-weight:500}
.adm-cr-footer{display:flex;align-items:center;justify-content:space-between;padding:10px 16px 12px;border-top:1px solid var(--adm-border);font-size:.78rem;color:var(--adm-muted)}
.adm-cr-stats{display:flex;align-items:center;gap:10px}
.adm-cr-stats span{display:inline-flex;align-items:center;gap:4px}
.adm-collapse-box{
  background:var(--adm-card-bg);border:2px dashed var(--adm-primary);
  border-radius:12px;padding:20px;margin-bottom:22px;box-shadow:0 4px 14px rgba(0,0,0,0.03);
}
.adm-form-group{margin-bottom:14px}
.adm-form-group label{display:block;font-size:.82rem;font-weight:700;color:var(--adm-text);margin-bottom:5px}
.adm-form-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}

/* Course Card Details */
.adm-course-card{
  display:flex;align-items:center;gap:18px;background:var(--adm-card-bg);
  border:1px solid var(--adm-border);border-radius:14px;padding:16px 20px;
  margin-bottom:20px;flex-wrap:wrap;box-shadow:0 3px 10px rgba(0,0,0,0.02);
}
.adm-course-thumb{
  width:95px;height:70px;border-radius:10px;object-fit:cover;
  background:#e2e8f0;display:flex;align-items:center;justify-content:center;
  color:var(--adm-muted);font-size:26px;border:1px solid var(--adm-border);
}
.adm-subtabs{display:flex;gap:8px;border-bottom:2px solid var(--adm-border);margin-bottom:20px;overflow-x:auto}
.adm-subtab-btn{
  padding:10px 16px;font-size:.86rem;font-weight:600;color:var(--adm-muted);
  background:none;border:none;border-bottom:3px solid transparent;cursor:pointer;
  white-space:nowrap;transition:color .15s;
}
.adm-subtab-btn:hover{color:var(--adm-primary)}
.adm-subtab-btn.active{color:var(--adm-primary);border-bottom-color:var(--adm-primary);font-weight:700}
.adm-subcontent{display:none}
.adm-subcontent.active{display:block}
.adm-edit-details summary{cursor:pointer;color:var(--adm-primary);font-weight:700;font-size:.82rem;padding:4px 0}

/* Memberships and Config */
.adm-mem-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px}
.adm-mem-card{
  background:var(--adm-card-bg);border:1px solid var(--adm-border);border-radius:14px;
  padding:22px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,0.02);
}
.mem-icon{font-size:32px;margin-bottom:8px}
.mem-desc{font-size:.82rem;color:var(--adm-muted)}
.adm-quick-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;margin-top:0}
.adm-quick-btn{
  display:flex;align-items:center;gap:10px;padding:14px 16px;border-radius:12px;
  background:var(--adm-card-bg);border:1px solid var(--adm-border);font-weight:600;
  color:var(--adm-text);cursor:pointer;text-decoration:none;transition:all .15s;
}
.adm-quick-btn:hover{border-color:var(--adm-primary);background:#f0fdf4;box-shadow:0 3px 10px rgba(0,112,60,0.08)}
[data-theme="dark"] .adm-quick-btn:hover{background:#1e293b}

.adm-config-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px;margin-bottom:24px}
.adm-config-card{background:var(--adm-card-bg);border:1px solid var(--adm-border);border-radius:14px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,0.02)}
.adm-config-card h3{font-size:1.05rem;font-weight:700;color:var(--adm-text);margin:0 0 16px;border-bottom:1px solid var(--adm-border);padding-bottom:10px}
.adm-check-row{
  display:flex;align-items:flex-start;gap:10px;padding:10px 12px;
  border:1px solid var(--adm-border);border-radius:10px;background:rgba(0,0,0,0.015);margin-bottom:12px;
}
.adm-check-row small{display:block;color:var(--adm-muted);font-weight:400}

/* Responsive Breakpoints */
@media(max-width:900px){
  .adm-menu-toggle{display:inline-flex}
  .adm-sidebar{
    transform:translateX(-100%);z-index:1200;width:270px;
  }
  .adm-sidebar.open{
    transform:translateX(0);box-shadow:4px 0 24px rgba(0,0,0,0.35);
  }
  .adm-main{margin-left:0;padding:20px 16px 48px}
  .adm-topbar-center{display:none}
}
@media(max-width:550px){
  .adm-topbar-badge span{display:none}
  .adm-page-header h2{font-size:1.3rem}
  .adm-btn-student span{display:none}
}
</style>

<!-- Backdrop overlay para sidebar en móviles -->
<div id="admSidebarBackdrop" class="adm-sidebar-backdrop" onclick="toggleAdminSidebar(false)" aria-hidden="true"></div>

<!-- Topbar -->
<header class="adm-topbar" role="banner">
  <div class="adm-topbar-left">
    <button class="adm-menu-toggle" id="admMenuToggle" onclick="toggleAdminSidebar()" aria-label="Abrir menú de navegación" aria-expanded="false">
      <i class="fi fi-sr-menu-burger"></i>
    </button>
    <div class="adm-topbar-badge">
      <svg viewBox="0 0 240 210" style="width:20px;height:18px" fill="none" aria-hidden="true"><rect x="26" y="162" width="188" height="30" rx="8" fill="#fabb15"/><path d="M120,14 L216,58 L120,102 L24,58 Z" fill="#ffffff"/></svg>
      <span>ADMIN</span>
    </div>
  </div>
  <div class="adm-topbar-center"><strong><?= $adminName ?></strong></div>
  <div class="adm-topbar-right">
    <div class="adm-theme-picker" title="Cambiar tema visual" role="group" aria-label="Selector de tema">
      <button class="adm-theme-btn adm-theme-emerald" onclick="setAdminTheme('emerald')" title="Esmeralda & Oro" aria-label="Tema Esmeralda"></button>
      <button class="adm-theme-btn adm-theme-fintech" onclick="setAdminTheme('fintech')" title="Azul Fintech" aria-label="Tema Azul Fintech"></button>
      <button class="adm-theme-btn adm-theme-dark" onclick="setAdminTheme('dark')" title="Modo Oscuro" aria-label="Tema Modo Oscuro"></button>
    </div>
    <a href="index.php?page=aula" class="adm-btn-student" target="_blank" title="Abrir aula virtual"><i class="fi fi-sr-graduation-cap"></i> <span>Aula</span></a>
    <button class="adm-btn-logout" onclick="adminLogout()" title="Cerrar sesión"><i class="fi fi-sr-sign-out-alt"></i> <span>Salir</span></button>
  </div>
</header>

<!-- Sidebar de Navegación -->
<aside class="adm-sidebar" id="admSidebar" aria-label="Menú principal de administración">
  <nav class="adm-sidebar-nav" role="tablist" aria-orientation="vertical">
    <div class="adm-sidebar-title">PRINCIPAL</div>
    <a class="adm-sidebar-link active" id="tab-btn-dashboard" role="tab" aria-selected="true" aria-controls="tab-dashboard" data-tab="dashboard" onclick="showAdminTab('dashboard')" tabindex="0">
      <i class="fi fi-sr-chart-pie adm-icon"></i> Resumen
    </a>
    
    <div class="adm-sidebar-title">CONTENIDO</div>
    <a class="adm-sidebar-link" id="tab-btn-contenido" role="tab" aria-selected="false" aria-controls="tab-contenido" data-tab="contenido" onclick="showAdminTab('contenido')" tabindex="0">
      <i class="fi fi-sr-film adm-icon"></i> Cursos
    </a>
    <a class="adm-sidebar-link" id="tab-btn-inscripciones" role="tab" aria-selected="false" aria-controls="tab-inscripciones" data-tab="inscripciones" onclick="showAdminTab('inscripciones')" tabindex="0">
      <i class="fi fi-sr-document-signed adm-icon"></i> Inscripciones
    </a>
    <a class="adm-sidebar-link" id="tab-btn-progreso" role="tab" aria-selected="false" aria-controls="tab-progreso" data-tab="progreso" onclick="showAdminTab('progreso')" tabindex="0">
      <i class="fi fi-sr-chart-histogram adm-icon"></i> Progreso
    </a>
    <a class="adm-sidebar-link" id="tab-btn-logros" role="tab" aria-selected="false" aria-controls="tab-logros" data-tab="logros" onclick="showAdminTab('logros')" tabindex="0">
      <i class="fi fi-sr-trophy adm-icon"></i> Logros
    </a>
    
    <div class="adm-sidebar-title">USUARIOS</div>
    <a class="adm-sidebar-link" id="tab-btn-usuarios" role="tab" aria-selected="false" aria-controls="tab-usuarios" data-tab="usuarios" onclick="showAdminTab('usuarios')" tabindex="0">
      <i class="fi fi-sr-users-alt adm-icon"></i> Usuarios
    </a>
    <a class="adm-sidebar-link" id="tab-btn-membresias" role="tab" aria-selected="false" aria-controls="tab-membresias" data-tab="membresias" onclick="showAdminTab('membresias')" tabindex="0">
      <i class="fi fi-sr-credit-card adm-icon"></i> Membresías
    </a>
    
    <div class="adm-sidebar-title">SISTEMA</div>
    <a class="adm-sidebar-link" id="tab-btn-auditoria" role="tab" aria-selected="false" aria-controls="tab-auditoria" data-tab="auditoria" onclick="showAdminTab('auditoria')" tabindex="0">
      <i class="fi fi-sr-shield-check adm-icon"></i> Auditoría
    </a>
    <a class="adm-sidebar-link" id="tab-btn-config" role="tab" aria-selected="false" aria-controls="tab-config" data-tab="config" onclick="showAdminTab('config')" tabindex="0">
      <i class="fi fi-sr-settings adm-icon"></i> Configuración
    </a>
  </nav>
  <div class="adm-sidebar-footer">
    <div class="adm-sidebar-avatar"><?= strtoupper(mb_substr($adminName,0,1)) ?></div>
    <div>
      <div class="adm-sidebar-user-name"><?= $adminName ?></div>
      <span class="adm-sidebar-user-role">Administrador</span>
    </div>
  </div>
</aside>

<!-- Contenido Principal -->
<main class="adm-main" id="adminMain">
  <?php if (!empty($flash)): ?>
    <div class="adm-flash <?= htmlspecialchars($flash['tipo']) ?>" role="alert">
      <div style="display:flex;align-items:center;gap:8px">
        <i class="fi <?= $flash['tipo'] === 'ok' ? 'fi-sr-check-circle' : 'fi-sr-triangle-warning' ?>"></i>
        <span><?= htmlspecialchars($flash['texto']) ?></span>
      </div>
      <button class="adm-flash-close" onclick="this.parentElement.remove()" aria-label="Cerrar notificación">&times;</button>
    </div>
  <?php endif; ?>

  <!-- ── 1. RESUMEN GENERAL ────────────────────────────────────────── -->
  <section id="tab-dashboard" class="adm-tab-content active" role="tabpanel" aria-labelledby="tab-btn-dashboard" tabindex="0">
    <div class="adm-page-header">
      <div>
        <h2><i class="fa-solid fa-chart-pie" style="color:var(--adm-primary)"></i> Resumen</h2>
      </div>
    </div>

    <?php
      $kpisResumen = [
        ['label' => 'Estudiantes',    'val' => $totalEstudiantes,                         'sub' => 'Alumnos registrados', 'icon' => 'fa-users',          'grad' => 'linear-gradient(135deg,#059669,#10b981)', 'tab' => 'usuarios'],
        ['label' => 'Administrador', 'val' => $totalAdmins,                              'sub' => 'Acceso total',        'icon' => 'fa-shield-halved',  'grad' => 'linear-gradient(135deg,#6d28d9,#8b5cf6)', 'tab' => 'usuarios'],
        ['label' => 'Cursos activos', 'val' => $totalCursosActivos . ' / ' . $totalCursos,'sub' => 'En ' . $totalSemestres . ($totalSemestres === 1 ? ' semestre' : ' semestres'), 'icon' => 'fa-book', 'grad' => 'linear-gradient(135deg,#0284c7,#06b6d4)', 'tab' => 'contenido'],
        ['label' => 'Lecciones',      'val' => $totalLecciones,                           'sub' => 'Videos disponibles',  'icon' => 'fa-video',          'grad' => 'linear-gradient(135deg,#d97706,#f59e0b)', 'tab' => 'contenido'],
        ['label' => 'Libros',         'val' => $totalLibros,                              'sub' => 'Material PDF',        'icon' => 'fa-book-open',      'grad' => 'linear-gradient(135deg,#0f766e,#14b8a6)', 'tab' => 'contenido'],
        ['label' => 'Audios',         'val' => $totalAudios,                              'sub' => 'Podcasts y guías',    'icon' => 'fa-headphones',     'grad' => 'linear-gradient(135deg,#4338ca,#6366f1)', 'tab' => 'contenido'],
        ['label' => 'Ejercicios',     'val' => $totalEjercicios,                          'sub' => 'Prácticas activas',   'icon' => 'fa-pen-to-square',  'grad' => 'linear-gradient(135deg,#0369a1,#3b82f6)', 'tab' => 'contenido'],
        ['label' => 'Membresías',     'val' => $totalMembresias,                          'sub' => 'Suscripciones',       'icon' => 'fa-credit-card',    'grad' => 'linear-gradient(135deg,#b45309,#eab308)', 'tab' => 'membresias'],
      ];
    ?>
    <div class="adm-kpi-grid">
      <?php foreach ($kpisResumen as $kpi): ?>
        <button type="button" class="adm-kpi-card" style="--kpi-grad:<?= $kpi['grad'] ?>" onclick="showAdminTab('<?= $kpi['tab'] ?>')">
          <div class="adm-kpi-top">
            <div class="adm-kpi-ico"><i class="fa-solid <?= $kpi['icon'] ?>"></i></div>
            <i class="fa-solid fa-arrow-right" style="position:absolute;right:0;top:50%;transform:translateY(-50%);color:var(--adm-muted);opacity:.6;font-size:.8rem"></i>
          </div>
          <div>
            <div class="adm-kpi-val"><?= htmlspecialchars((string)$kpi['val']) ?></div>
            <div class="adm-kpi-lbl"><?= htmlspecialchars($kpi['label']) ?></div>
            <div class="adm-kpi-sub"><?= htmlspecialchars($kpi['sub']) ?></div>
          </div>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="adm-table-card">
      <div class="adm-table-header"><h3><i class="fa-solid fa-bolt" style="color:#f59e0b"></i> Accesos rápidos</h3></div>
      <div style="padding:18px 20px">
        <div class="adm-quick-grid">
          <a class="adm-quick-btn" onclick="showAdminTab('contenido')"><i class="fa-solid fa-film" style="font-size:20px;color:var(--adm-primary)"></i> Cursos</a>
          <a class="adm-quick-btn" onclick="showAdminTab('usuarios')"><i class="fa-solid fa-users" style="font-size:20px;color:#0284c7"></i> Usuarios</a>
          <a class="adm-quick-btn" href="index.php?page=admin/exportar-pdf&tipo=usuarios" target="_blank"><i class="fa-solid fa-file-pdf" style="font-size:20px;color:#ef4444"></i> PDF Alumnos</a>
          <a class="adm-quick-btn" href="index.php?page=admin/exportar-pdf&tipo=progreso" target="_blank"><i class="fa-solid fa-file-pdf" style="font-size:20px;color:#ef4444"></i> PDF Avances</a>
          <a class="adm-quick-btn" onclick="showAdminTab('config')"><i class="fa-solid fa-bullhorn" style="font-size:20px;color:#f59e0b"></i> Aviso global</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ── 2. GESTIÓN DE CURSOS Y CONTENIDOS MULTIMEDIA ─────────────── -->
  <section id="tab-contenido" class="adm-tab-content" role="tabpanel" aria-labelledby="tab-btn-contenido" tabindex="0">
    <div class="adm-page-header">
      <div>
        <h2><i class="fa-solid fa-film" style="color:var(--adm-primary)"></i> Cursos</h2>
      </div>
      <?php if (!empty($showUnitsGrid)): ?>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
          <form method="post" action="index.php?page=admin/semestres/agregar" style="display:inline">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <button type="submit" class="adm-action-btn success" title="Agregar otro semestre">
              <i class="fa-solid fa-plus"></i> Semestre
            </button>
          </form>
          <button type="button" class="adm-action-btn primary" onclick="toggleElem('box-nuevo-curso')"><i class="fa-solid fa-plus"></i> Nueva unidad</button>
        </div>
      <?php else: ?>
        <a href="index.php?page=admin&tab=contenido" class="adm-action-btn"><i class="fa-solid fa-grip"></i> Unidades</a>
      <?php endif; ?>
    </div>

    <div id="box-nuevo-curso" class="adm-collapse-box" style="display:none">
      <form method="post" action="index.php?page=admin/cursos/crear" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="adm-form-row" style="margin-bottom:12px">
          <div class="adm-form-group"><label>Código</label><input class="adm-input" name="codigo" placeholder="Ej: FIN-401" required></div>
          <div class="adm-form-group"><label>Título de la unidad</label><input class="adm-input" name="titulo" placeholder="Ej: Libertad Financiera" required></div>
          <div class="adm-form-group"><label>Semestre</label><select class="adm-select" name="semestre">
            <?php
              $nivelesOpciones = [1 => 'Nivel Básico', 2 => 'Nivel Intermedio', 3 => 'Nivel Avanzado'];
              for ($ss = 1; $ss <= $totalSemestres; $ss++):
                $lblNivel = $nivelesOpciones[$ss] ?? ('Nivel ' . $ss);
            ?>
              <option value="<?= $ss ?>">Semestre <?= $ss ?> · <?= htmlspecialchars($lblNivel) ?></option>
            <?php endfor; ?>
          </select></div>
        </div>
        <div class="adm-form-row" style="margin-bottom:12px">
          <div class="adm-form-group"><label>Categoría</label><input class="adm-input" name="categoria" value="General" placeholder="Ej: Finanzas Personales"></div>
          <div class="adm-form-group"><label>Nivel</label><select class="adm-select" name="nivel">
            <option value="principiante">Principiante</option>
            <option value="intermedio">Intermedio</option>
            <option value="avanzado">Avanzado</option>
          </select></div>
          <div class="adm-form-group"><label>Duración (horas)</label><input class="adm-input" type="number" step="0.5" min="0.5" name="duracion_horas" value="2.0"></div>
          <div class="adm-form-group"><label>N° Unidad / Orden</label><input class="adm-input" type="number" min="1" name="orden" value="<?= count($cursos) + 1 ?>"></div>
        </div>
        <div class="adm-form-group"><label>Descripción</label><textarea class="adm-input" name="descripcion" rows="2" placeholder="Describe qué aprenderá el alumno en esta unidad..."></textarea></div>
        <div class="adm-form-row" style="margin-bottom:12px;align-items:center">
          <div class="adm-form-group" style="margin-bottom:0"><label>Imagen de portada (opcional)</label><input class="adm-input" type="file" name="imagen" accept=".jpg,.jpeg,.png,.webp"></div>
          <label style="display:inline-flex;align-items:center;gap:8px;font-size:.86rem;font-weight:700;cursor:pointer;margin-top:18px">
            <input type="checkbox" name="activo" value="1" checked> Unidad activa y visible para alumnos
          </label>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap"><button type="submit" class="adm-action-btn primary"><i class="fa-solid fa-floppy-disk"></i> Guardar y agregar contenido</button><button type="button" class="adm-action-btn" onclick="toggleElem('box-nuevo-curso')">Cancelar</button></div>
      </form>
    </div>

    <?php if (!empty($showUnitsGrid)): ?>
      <?php
        $crThemes = [
          ['linear-gradient(135deg,#0f766e,#14b8a6)', '#0d9488', 'fa-brain'],
          ['linear-gradient(135deg,#047857,#10b981)', '#059669', 'fa-wallet'],
          ['linear-gradient(135deg,#1d4ed8,#3b82f6)', '#2563eb', 'fa-sack-dollar'],
          ['linear-gradient(135deg,#6d28d9,#8b5cf6)', '#7c3aed', 'fa-credit-card'],
          ['linear-gradient(135deg,#b91c1c,#ef4444)', '#dc2626', 'fa-chart-line'],
          ['linear-gradient(135deg,#0369a1,#0ea5e9)', '#0284c7', 'fa-shield-halved'],
          ['linear-gradient(135deg,#b45309,#f59e0b)', '#d97706', 'fa-lightbulb'],
          ['linear-gradient(135deg,#334155,#64748b)', '#475569', 'fa-file-invoice-dollar'],
          ['linear-gradient(135deg,#0f766e,#2dd4bf)', '#0d9488', 'fa-building'],
          ['linear-gradient(135deg,#4338ca,#6366f1)', '#4f46e5', 'fa-crown'],
          ['linear-gradient(135deg,#be185d,#ec4899)', '#db2777', 'fa-gem'],
          ['linear-gradient(135deg,#15803d,#22c55e)', '#16a34a', 'fa-landmark'],
        ];
        $semestresBase = [
          1 => ['nivel' => 'Nivel Básico', 'icono' => 'fa-seedling'],
          2 => ['nivel' => 'Nivel Intermedio', 'icono' => 'fa-chart-line'],
          3 => ['nivel' => 'Nivel Avanzado', 'icono' => 'fa-crown'],
        ];
        $maxSemestre = $totalSemestres;
        $cursosPorSemestre = [];
        foreach ($cursos as $cur) {
          $sem = max(1, (int)($cur['semestre'] ?? 1));
          if ($sem > $maxSemestre) { $maxSemestre = $sem; }
          $cursosPorSemestre[$sem][] = $cur;
        }
        $semestresMeta = [];
        for ($semIdx = 1; $semIdx <= $maxSemestre; $semIdx++) {
          if (!isset($cursosPorSemestre[$semIdx])) { $cursosPorSemestre[$semIdx] = []; }
          $base = $semestresBase[$semIdx] ?? ['nivel' => 'Nivel ' . $semIdx, 'icono' => 'fa-graduation-cap'];
          $semestresMeta[$semIdx] = [
            'titulo' => 'Semestre ' . $semIdx,
            'nivel'  => $base['nivel'],
            'icono'  => $base['icono'],
          ];
        }
      ?>
      <?php foreach ($semestresMeta as $semNum => $sMeta):
        $listaCursos = $cursosPorSemestre[$semNum];
        $puedeQuitarSem = ($maxSemestre > 1);
      ?>
        <div class="adm-semester-group" data-semester="<?= $semNum ?>">
          <div class="adm-semester-header">
            <h3 class="adm-semester-title">
              <i class="fa-solid <?= $sMeta['icono'] ?>"></i>
              <span><?= $sMeta['titulo'] ?></span>
              <span class="adm-semester-level">· <?= $sMeta['nivel'] ?></span>
            </h3>
            <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
              <span class="adm-semester-count">
                <?= count($listaCursos) ?> <?= count($listaCursos) === 1 ? 'unidad' : 'unidades' ?>
              </span>
              <button type="button" class="adm-action-btn" style="padding:6px 10px" onclick="openNewCourseForSemester(<?= $semNum ?>, <?= count($listaCursos) ?>)" title="Agregar unidad al <?= htmlspecialchars($sMeta['titulo']) ?>" aria-label="Agregar unidad al <?= htmlspecialchars($sMeta['titulo']) ?>">
                <i class="fa-solid fa-plus"></i>
              </button>
              <?php if ($puedeQuitarSem): ?>
                <button type="button" class="adm-action-btn danger" style="padding:6px 10px" onclick="abrirModalQuitarSemestre(<?= $semNum ?>, '<?= htmlspecialchars($sMeta['titulo'], ENT_QUOTES) ?>', <?= count($listaCursos) ?>)" title="Quitar <?= htmlspecialchars($sMeta['titulo']) ?>" aria-label="Quitar <?= htmlspecialchars($sMeta['titulo']) ?>">
                  <i class="fa-solid fa-trash"></i>
                </button>
              <?php endif; ?>
            </div>
          </div>
          <?php if (empty($listaCursos)): ?>
            <div class="adm-empty" style="padding:20px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;text-align:left">
              <span>No hay unidades registradas en el <?= htmlspecialchars($sMeta['titulo']) ?>. Crea una unidad para agregarle videos, libros, audios y ejercicios.</span>
              <button type="button" class="adm-action-btn primary" onclick="openNewCourseForSemester(<?= $semNum ?>, 0)">
                <i class="fa-solid fa-plus"></i> Agregar unidad al <?= htmlspecialchars($sMeta['titulo']) ?>
              </button>
            </div>
          <?php else: ?>
            <div class="adm-units-grid">
              <?php foreach ($listaCursos as $pos => $cur):
                $uNum = (int)($cur['orden'] ?: (($semNum - 1) * 4 + $pos + 1));
                $th = $crThemes[($uNum - 1) % count($crThemes)];
                $tituloLimpio = preg_replace('/^Unidad\s+\d+\s*:\s*/iu', '', (string)$cur['titulo']);
              ?>
                <a class="adm-unit-card" href="index.php?page=admin&tab=contenido&curso_id=<?= (int)$cur['id'] ?>">
                  <div class="adm-cr-header" style="--cr-bg:<?= $th[0] ?>">
                    <div class="adm-cr-num">Unidad <?= $uNum ?></div>
                    <div class="adm-cr-title"><?= htmlspecialchars($tituloLimpio) ?></div>
                    <div class="adm-cr-avatar" style="--cr-badge:<?= $th[1] ?>">
                      <i class="fa-solid <?= $th[2] ?>"></i>
                    </div>
                  </div>
                  <div class="adm-cr-body">
                    <div class="adm-cr-sub"><?= htmlspecialchars($sMeta['titulo']) ?> · <?= htmlspecialchars($sMeta['nivel']) ?></div>
                  </div>
                  <div class="adm-cr-footer">
                    <div class="adm-cr-stats">
                      <span title="Lecciones"><i class="fa-solid fa-video"></i> <?= (int)($cur['total_lecciones'] ?? 0) ?></span>
                      <span title="Libros"><i class="fa-solid fa-book-open"></i> <?= (int)($cur['total_libros'] ?? 0) ?></span>
                      <span title="Audios"><i class="fa-solid fa-headphones"></i> <?= (int)($cur['total_audios'] ?? 0) ?></span>
                      <span title="Ejercicios"><i class="fa-solid fa-pen-to-square"></i> <?= (int)($cur['total_ejercicios'] ?? 0) ?></span>
                    </div>
                    <i class="fa-solid fa-arrow-right"></i>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php elseif ($selectedCurso): ?>
      <div class="adm-course-card">
        <div style="flex:1">
          <div style="font-size:1.1rem;font-weight:800;color:var(--adm-text)"><?= htmlspecialchars($selectedCurso['titulo']) ?></div>
          <div style="font-size:.84rem;color:var(--adm-muted);margin-top:3px"><?= htmlspecialchars($selectedCurso['codigo']) ?> · Semestre <?= (int)$selectedCurso['semestre'] ?></div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button type="button" class="adm-action-btn warning" onclick="toggleElem('box-editar-curso')"><i class="fi fi-sr-edit"></i> Editar</button>
          <a href="index.php?page=admin&tab=contenido" class="adm-action-btn"><i class="fi fi-sr-arrow-left"></i> Volver</a>
        </div>
      </div>
      <div id="box-editar-curso" class="adm-collapse-box" style="display:none">
        <form method="post" action="index.php?page=admin/cursos/actualizar" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>"><input type="hidden" name="id" value="<?= (int)$selectedCurso['id'] ?>">
          <div class="adm-form-row" style="margin-bottom:12px">
            <div class="adm-form-group"><label>Código</label><input class="adm-input" name="codigo" value="<?= htmlspecialchars($selectedCurso['codigo']) ?>" required></div>
            <div class="adm-form-group"><label>Título</label><input class="adm-input" name="titulo" value="<?= htmlspecialchars($selectedCurso['titulo']) ?>" required></div>
            <div class="adm-form-group"><label>Semestre</label><select class="adm-select" name="semestre"><?php for($ss=1;$ss<=max($totalSemestres,(int)$selectedCurso['semestre']);$ss++): ?><option value="<?= $ss ?>" <?= (int)$selectedCurso['semestre']===$ss?'selected':'' ?>>Semestre <?= $ss ?></option><?php endfor; ?></select></div>
          </div>
          <div class="adm-form-group"><label>Descripción</label><textarea class="adm-input" name="descripcion" rows="2"><?= htmlspecialchars((string)$selectedCurso['descripcion']) ?></textarea></div>
          <div style="display:flex;gap:10px"><button type="submit" class="adm-action-btn primary">Guardar</button><button type="button" class="adm-action-btn" onclick="toggleElem('box-editar-curso')">Cancelar</button></div>
        </form>
      </div>
      <div class="adm-subtabs" role="tablist">
        <button class="adm-subtab-btn active" data-sub="videos" onclick="showSubTab('videos')"><i class="fi fi-sr-video-camera-alt"></i> Videos (<?= count($leccionesCurso) ?>)</button>
        <button class="adm-subtab-btn" data-sub="libros" onclick="showSubTab('libros')"><i class="fi fi-sr-book-open-cover"></i> Libros (<?= count($librosCurso) ?>)</button>
        <button class="adm-subtab-btn" data-sub="audios" onclick="showSubTab('audios')"><i class="fi fi-sr-headphones"></i> Audios (<?= count($audiosCurso) ?>)</button>
        <button class="adm-subtab-btn" data-sub="ejercicios" onclick="showSubTab('ejercicios')"><i class="fi fi-sr-edit"></i> Ejercicios (<?= count($ejerciciosCurso) ?>)</button>
      </div>
      <div id="sub-videos" class="adm-subcontent active">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px">
          <h3 style="margin:0;font-size:1.05rem;color:var(--adm-text)">Lecciones</h3>
          <button class="adm-action-btn primary" onclick="toggleElem('box-nueva-leccion')"><i class="fi fi-sr-plus"></i> Agregar</button>
        </div>

        <div id="box-nueva-leccion" class="adm-collapse-box" style="display:none">
          <h4 style="margin:0 0 12px;color:var(--adm-text)">Nueva Lección en: <em><?= htmlspecialchars($selectedCurso['titulo']) ?></em></h4>
          <form method="post" action="index.php?page=admin/lecciones/crear">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
            <div class="adm-form-row" style="margin-bottom:10px">
              <div class="adm-form-group"><label>Título de la Lección</label><input class="adm-input" name="titulo" required placeholder="Ej: Fundamentos del Ahorro Inteligente"></div>
              <div class="adm-form-group"><label>Duración (ej: 14:30)</label><input class="adm-input" name="duracion" value="15:00"></div>
              <div class="adm-form-group"><label>Orden</label><input class="adm-input" type="number" name="orden" value="<?= count($leccionesCurso) + 1 ?>"></div>
            </div>
            <div class="adm-form-group">
              <label>URL del Video (YouTube, Vimeo o URL directa MP4)</label>
              <input class="adm-input" name="video_url" placeholder="https://www.youtube.com/watch?v=... o https://player.vimeo.com/video/...">
            </div>
            <div class="adm-form-group">
              <label>Notas / Resumen / Instrucciones de la clase</label>
              <textarea class="adm-input" name="contenido" rows="3" placeholder="Puntos clave de la lección, notas o resumen para el estudiante..."></textarea>
            </div>
            <div style="display:flex;gap:10px">
              <button class="adm-action-btn primary">Guardar Lección</button>
              <button type="button" class="adm-action-btn" onclick="toggleElem('box-nueva-leccion')">Cancelar</button>
            </div>
          </form>
        </div>

        <div class="adm-table-card">
          <div class="adm-table-responsive">
            <table class="adm-table">
              <thead>
                <tr>
                  <th style="width:70px">Orden</th>
                  <th>Lección</th>
                  <th>Duración</th>
                  <th>Video</th>
                  <th>Estado</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($leccionesCurso)): ?>
                  <tr><td colspan="6" class="adm-empty">No hay lecciones registradas en este curso.</td></tr>
                <?php else: foreach ($leccionesCurso as $lec): ?>
                  <tr>
                    <td style="font-weight:700;color:var(--adm-muted)">#<?= (int)$lec['orden'] ?></td>
                    <td>
                      <div style="font-weight:700;color:var(--adm-text)"><?= htmlspecialchars($lec['titulo']) ?></div>
                      <div style="font-size:.78rem;color:var(--adm-muted);max-width:320px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        <?= htmlspecialchars($lec['contenido'] ?: 'Sin notas') ?>
                      </div>
                    </td>
                    <td><span class="adm-badge pill"><i class="fi fi-rr-clock"></i> <?= htmlspecialchars($lec['duracion']) ?></span></td>
                    <td>
                      <?php if (!empty($lec['video_url'])): ?>
                        <a href="<?= htmlspecialchars($lec['video_url']) ?>" target="_blank" style="color:#0ea5e9;font-weight:600;font-size:.82rem" title="<?= htmlspecialchars($lec['video_url']) ?>">
                          <i class="fi fi-sr-play"></i> Ver enlace
                        </a>
                      <?php else: ?>
                        <span style="color:#94a3b8;font-size:.8rem">Sin video</span>
                      <?php endif; ?>
                    </td>
                    <td><span class="adm-badge <?= $lec['activo'] ? 'activo' : 'inactivo' ?>"><?= $lec['activo'] ? 'Activa' : 'Inactiva' ?></span></td>
                    <td>
                      <div style="display:flex;gap:6px">
                        <details class="adm-edit-details">
                          <summary>Editar</summary>
                          <form method="post" action="index.php?page=admin/lecciones/actualizar" style="margin-top:8px;background:var(--adm-card-bg);border:1px solid var(--adm-border);padding:12px;border-radius:8px">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                            <input type="hidden" name="leccion_id" value="<?= (int)$lec['id'] ?>">
                            <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
                            <div class="adm-form-group"><label>Título</label><input class="adm-input" name="titulo" value="<?= htmlspecialchars($lec['titulo']) ?>" required></div>
                            <div class="adm-form-row" style="margin-bottom:8px">
                              <div class="adm-form-group"><label>Duración</label><input class="adm-input" name="duracion" value="<?= htmlspecialchars($lec['duracion']) ?>"></div>
                              <div class="adm-form-group"><label>Orden</label><input class="adm-input" type="number" name="orden" value="<?= (int)$lec['orden'] ?>"></div>
                              <div class="adm-form-group"><label>Activo</label><select class="adm-input" name="activo"><option value="1" <?= $lec['activo']?'selected':'' ?>>Sí</option><option value="0" <?= !$lec['activo']?'selected':'' ?>>No</option></select></div>
                            </div>
                            <div class="adm-form-group"><label>Video URL</label><input class="adm-input" name="video_url" value="<?= htmlspecialchars((string)($lec['video_url']??'')) ?>"></div>
                            <div class="adm-form-group"><label>Contenido</label><textarea class="adm-input" name="contenido" rows="2"><?= htmlspecialchars((string)$lec['contenido']) ?></textarea></div>
                            <button class="adm-action-btn success">Guardar Cambios</button>
                          </form>
                        </details>
                        <form method="post" action="index.php?page=admin/lecciones/eliminar" class="adm-inline-form" onsubmit="return confirmarAccionFormulario(event, '¿Eliminar esta lección?');">
                          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                          <input type="hidden" name="leccion_id" value="<?= (int)$lec['id'] ?>">
                          <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
                          <button class="adm-action-btn danger" title="Eliminar"><i class="fi fi-sr-trash"></i></button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- SUB-TAB: LIBROS / EBOOKS -->
      <div id="sub-libros" class="adm-subcontent">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px">
          <h3 style="margin:0;font-size:1.05rem;color:var(--adm-text)">Libros</h3>
          <button class="adm-action-btn primary" onclick="toggleElem('box-nuevo-libro')"><i class="fi fi-sr-plus"></i> Agregar</button>
        </div>

        <div id="box-nuevo-libro" class="adm-collapse-box" style="display:none">
          <h4 style="margin:0 0 12px;color:var(--adm-text)">Añadir Libro a: <em><?= htmlspecialchars($selectedCurso['titulo']) ?></em></h4>
          <form method="post" action="index.php?page=admin/libros/crear" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
            <div class="adm-form-row" style="margin-bottom:10px">
              <div class="adm-form-group"><label>Título del Libro</label><input class="adm-input" name="titulo" required placeholder="Ej: La Psicología del Dinero"></div>
              <div class="adm-form-group"><label>Autor</label><input class="adm-input" name="autor" placeholder="Morgan Housel"></div>
              <div class="adm-form-group"><label>Tipo</label>
                <select class="adm-input" name="tipo">
                  <option value="ebook">Ebook / Libro digital</option>
                  <option value="manual">Manual de Trabajo</option>
                  <option value="guia">Guía Rápida / Resumen</option>
                  <option value="lectura">Lectura Complementaria</option>
                </select>
              </div>
              <div class="adm-form-group"><label>Orden</label><input class="adm-input" type="number" name="orden" value="<?= count($librosCurso) + 1 ?>"></div>
            </div>
            <div class="adm-form-row" style="margin-bottom:10px">
              <div class="adm-form-group">
                <label>Subir Archivo PDF</label>
                <input class="adm-input" type="file" name="archivo_file" accept=".pdf">
              </div>
              <div class="adm-form-group">
                <label>O Enlace URL Directo al PDF</label>
                <input class="adm-input" name="archivo_url" placeholder="https://... o ruta del archivo">
              </div>
            </div>
            <div class="adm-form-group">
              <label>Descripción / Sinopsis</label>
              <textarea class="adm-input" name="descripcion" rows="2" placeholder="Resumen del material para el alumno..."></textarea>
            </div>
            <div style="display:flex;gap:10px">
              <button class="adm-action-btn primary">Guardar Libro</button>
              <button type="button" class="adm-action-btn" onclick="toggleElem('box-nuevo-libro')">Cancelar</button>
            </div>
          </form>
        </div>

        <div class="adm-table-card">
          <div class="adm-table-responsive">
            <table class="adm-table">
              <thead>
                <tr>
                  <th style="width:70px">Orden</th>
                  <th>Libro / Material</th>
                  <th>Autor</th>
                  <th>Tipo</th>
                  <th>Archivo PDF</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($librosCurso)): ?>
                  <tr><td colspan="6" class="adm-empty">No hay libros registrados en este curso.</td></tr>
                <?php else: foreach ($librosCurso as $lib): ?>
                  <tr>
                    <td style="font-weight:700;color:var(--adm-muted)">#<?= (int)$lib['orden'] ?></td>
                    <td>
                      <div style="font-weight:700;color:var(--adm-text)"><i class="fi fi-sr-file-pdf" style="color:#ef4444;margin-right:4px;"></i> <?= htmlspecialchars($lib['titulo']) ?></div>
                      <div style="font-size:.78rem;color:var(--adm-muted);max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($lib['descripcion'] ?: '-') ?></div>
                    </td>
                    <td><?= htmlspecialchars($lib['autor'] ?: 'Anónimo') ?></td>
                    <td><span class="adm-badge pill"><?= ucfirst(htmlspecialchars($lib['tipo'])) ?></span></td>
                    <td>
                      <?php if (!empty($lib['archivo_url'])): ?>
                        <a href="<?= htmlspecialchars($lib['archivo_url']) ?>" target="_blank" style="color:#0ea5e9;font-weight:600;font-size:.82rem">
                          <i class="fi fi-sr-download" style="margin-right:4px;"></i> Descargar PDF
                        </a>
                      <?php else: ?>
                        <span style="color:#94a3b8;font-size:.8rem">Sin archivo</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div style="display:flex;gap:6px">
                        <details class="adm-edit-details">
                          <summary>Editar</summary>
                          <form method="post" action="index.php?page=admin/libros/actualizar" enctype="multipart/form-data" style="margin-top:8px;background:var(--adm-card-bg);border:1px solid var(--adm-border);padding:12px;border-radius:8px">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                            <input type="hidden" name="libro_id" value="<?= (int)$lib['id'] ?>">
                            <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
                            <div class="adm-form-group"><label>Título</label><input class="adm-input" name="titulo" value="<?= htmlspecialchars($lib['titulo']) ?>" required></div>
                            <div class="adm-form-row" style="margin-bottom:8px">
                              <div class="adm-form-group"><label>Autor</label><input class="adm-input" name="autor" value="<?= htmlspecialchars($lib['autor']) ?>"></div>
                              <div class="adm-form-group"><label>Tipo</label><input class="adm-input" name="tipo" value="<?= htmlspecialchars($lib['tipo']) ?>"></div>
                              <div class="adm-form-group"><label>Orden</label><input class="adm-input" type="number" name="orden" value="<?= (int)$lib['orden'] ?>"></div>
                            </div>
                            <div class="adm-form-group">
                              <label>Cambiar Archivo (PDF)</label>
                              <input class="adm-input" type="file" name="archivo_file" accept=".pdf" style="margin-bottom:4px">
                              <input class="adm-input" name="archivo_url" value="<?= htmlspecialchars((string)($lib['archivo_url']??'')) ?>" placeholder="O enlace URL">
                            </div>
                            <div class="adm-form-group"><label>Descripción</label><textarea class="adm-input" name="descripcion" rows="2"><?= htmlspecialchars((string)$lib['descripcion']) ?></textarea></div>
                            <button class="adm-action-btn success">Guardar Cambios</button>
                          </form>
                        </details>
                        <form method="post" action="index.php?page=admin/libros/eliminar" class="adm-inline-form" onsubmit="return confirmarAccionFormulario(event, '¿Eliminar este libro?');">
                          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                          <input type="hidden" name="libro_id" value="<?= (int)$lib['id'] ?>">
                          <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
                          <button class="adm-action-btn danger" title="Eliminar"><i class="fi fi-sr-trash"></i></button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- SUB-TAB: AUDIOS / PODCASTS -->
      <div id="sub-audios" class="adm-subcontent">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px">
          <h3 style="margin:0;font-size:1.05rem;color:var(--adm-text)">Audios</h3>
          <button class="adm-action-btn primary" onclick="toggleElem('box-nuevo-audio')"><i class="fi fi-sr-plus"></i> Agregar</button>
        </div>

        <div id="box-nuevo-audio" class="adm-collapse-box" style="display:none">
          <h4 style="margin:0 0 12px;color:var(--adm-text)">Añadir Audio a: <em><?= htmlspecialchars($selectedCurso['titulo']) ?></em></h4>
          <form method="post" action="index.php?page=admin/audios/crear" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
            <div class="adm-form-row" style="margin-bottom:10px">
              <div class="adm-form-group"><label>Título del Audio</label><input class="adm-input" name="titulo" required placeholder="Ej: Hábitos Financieros Explicados"></div>
              <div class="adm-form-group"><label>Duración (ej: 20:00)</label><input class="adm-input" name="duracion" value="20:00"></div>
              <div class="adm-form-group"><label>Orden</label><input class="adm-input" type="number" name="orden" value="<?= count($audiosCurso) + 1 ?>"></div>
            </div>
            <div class="adm-form-row" style="margin-bottom:10px">
              <div class="adm-form-group">
                <label>Subir Archivo de Audio (MP3, WAV, OGG, M4A)</label>
                <input class="adm-input" type="file" name="audio_file" accept="audio/*">
              </div>
              <div class="adm-form-group">
                <label>O Enlace URL del Audio</label>
                <input class="adm-input" name="audio_url" placeholder="https://... o ruta del archivo">
              </div>
            </div>
            <div class="adm-form-group">
              <label>Descripción / Notas</label>
              <textarea class="adm-input" name="descripcion" rows="2" placeholder="Resumen de los temas tratados..."></textarea>
            </div>
            <div style="display:flex;gap:10px">
              <button class="adm-action-btn primary">Guardar Audio</button>
              <button type="button" class="adm-action-btn" onclick="toggleElem('box-nuevo-audio')">Cancelar</button>
            </div>
          </form>
        </div>

        <div class="adm-table-card">
          <div class="adm-table-responsive">
            <table class="adm-table">
              <thead>
                <tr>
                  <th style="width:70px">Orden</th>
                  <th>Audio</th>
                  <th>Duración</th>
                  <th>Reproductor</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($audiosCurso)): ?>
                  <tr><td colspan="5" class="adm-empty">No hay audios registrados en este curso.</td></tr>
                <?php else: foreach ($audiosCurso as $aud): ?>
                  <tr>
                    <td style="font-weight:700;color:var(--adm-muted)">#<?= (int)$aud['orden'] ?></td>
                    <td>
                      <div style="font-weight:700;color:var(--adm-text)"><i class="fi fi-sr-headphones"></i> <?= htmlspecialchars($aud['titulo']) ?></div>
                      <div style="font-size:.78rem;color:var(--adm-muted);max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($aud['descripcion'] ?: '-') ?></div>
                    </td>
                    <td><span class="adm-badge pill"><i class="fi fi-rr-clock"></i> <?= htmlspecialchars($aud['duracion']) ?></span></td>
                    <td>
                      <?php if (!empty($aud['audio_url'])): ?>
                        <audio controls style="height:32px;max-width:220px">
                          <source src="<?= htmlspecialchars($aud['audio_url']) ?>">
                          Audio no soportado.
                        </audio>
                      <?php else: ?>
                        <span style="color:#94a3b8;font-size:.8rem">Sin audio</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div style="display:flex;gap:6px">
                        <details class="adm-edit-details">
                          <summary>Editar</summary>
                          <form method="post" action="index.php?page=admin/audios/actualizar" enctype="multipart/form-data" style="margin-top:8px;background:var(--adm-card-bg);border:1px solid var(--adm-border);padding:12px;border-radius:8px">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                            <input type="hidden" name="audio_id" value="<?= (int)$aud['id'] ?>">
                            <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
                            <div class="adm-form-group"><label>Título</label><input class="adm-input" name="titulo" value="<?= htmlspecialchars($aud['titulo']) ?>" required></div>
                            <div class="adm-form-row" style="margin-bottom:8px">
                              <div class="adm-form-group"><label>Duración</label><input class="adm-input" name="duracion" value="<?= htmlspecialchars($aud['duracion']) ?>"></div>
                              <div class="adm-form-group"><label>Orden</label><input class="adm-input" type="number" name="orden" value="<?= (int)$aud['orden'] ?>"></div>
                            </div>
                            <div class="adm-form-group">
                              <label>Cambiar Archivo de Audio</label>
                              <input class="adm-input" type="file" name="audio_file" accept="audio/*" style="margin-bottom:4px">
                              <input class="adm-input" name="audio_url" value="<?= htmlspecialchars((string)($aud['audio_url']??'')) ?>">
                            </div>
                            <div class="adm-form-group"><label>Descripción</label><textarea class="adm-input" name="descripcion" rows="2"><?= htmlspecialchars((string)$aud['descripcion']) ?></textarea></div>
                            <button class="adm-action-btn success">Guardar Cambios</button>
                          </form>
                        </details>
                        <form method="post" action="index.php?page=admin/audios/eliminar" class="adm-inline-form" onsubmit="return confirmarAccionFormulario(event, '¿Eliminar este audio?');">
                          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                          <input type="hidden" name="audio_id" value="<?= (int)$aud['id'] ?>">
                          <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
                          <button class="adm-action-btn danger" title="Eliminar"><i class="fi fi-sr-trash"></i></button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- SUB-TAB: EJERCICIOS / QUIZZES -->
      <div id="sub-ejercicios" class="adm-subcontent">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px">
          <h3 style="margin:0;font-size:1.05rem;color:var(--adm-text)">Ejercicios</h3>
          <button class="adm-action-btn primary" onclick="toggleElem('box-nuevo-ejercicio')"><i class="fi fi-sr-plus"></i> Agregar</button>
        </div>

        <div id="box-nuevo-ejercicio" class="adm-collapse-box" style="display:none">
          <h4 style="margin:0 0 12px;color:var(--adm-text)">Nuevo Ejercicio en: <em><?= htmlspecialchars($selectedCurso['titulo']) ?></em></h4>
          <form method="post" action="index.php?page=admin/ejercicios/crear">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
            <div class="adm-form-row" style="margin-bottom:10px">
              <div class="adm-form-group"><label>Título del Ejercicio</label><input class="adm-input" name="titulo" required placeholder="Ej: Simulación de Presupuesto Mensual"></div>
              <div class="adm-form-group"><label>Tipo de ejercicio</label>
                <select class="adm-input" name="tipo">
                  <option value="practica">Práctica interactiva</option>
                  <option value="quiz">Cuestionario / Quiz</option>
                  <option value="simulacion">Simulador Financiero</option>
                  <option value="reto">Reto semanal</option>
                </select>
              </div>
              <div class="adm-form-group"><label>Orden</label><input class="adm-input" type="number" name="orden" value="<?= count($ejerciciosCurso) + 1 ?>"></div>
            </div>
            <div class="adm-form-group">
              <label>Instrucciones y Desarrollo de la Actividad</label>
              <textarea class="adm-input" name="descripcion" rows="3" required placeholder="Instrucciones paso a paso de lo que debe realizar el estudiante..."></textarea>
            </div>
            <div style="display:flex;gap:10px">
              <button class="adm-action-btn primary">Guardar Ejercicio</button>
              <button type="button" class="adm-action-btn" onclick="toggleElem('box-nuevo-ejercicio')">Cancelar</button>
            </div>
          </form>
        </div>

        <div class="adm-table-card">
          <div class="adm-table-responsive">
            <table class="adm-table">
              <thead>
                <tr>
                  <th style="width:70px">Orden</th>
                  <th>Ejercicio</th>
                  <th>Tipo</th>
                  <th>Instrucciones</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($ejerciciosCurso)): ?>
                  <tr><td colspan="5" class="adm-empty">No hay ejercicios registrados en este curso.</td></tr>
                <?php else: foreach ($ejerciciosCurso as $ej): ?>
                  <tr>
                    <td style="font-weight:700;color:var(--adm-muted)">#<?= (int)$ej['orden'] ?></td>
                    <td><div style="font-weight:700;color:var(--adm-text)"><i class="fi fi-sr-edit" style="color:#6366f1;margin-right:4px;"></i> <?= htmlspecialchars($ej['titulo']) ?></div></td>
                    <td><span class="adm-badge pill"><?= ucfirst(htmlspecialchars($ej['tipo'])) ?></span></td>
                    <td style="font-size:.82rem;color:var(--adm-muted);max-width:350px">
                      <?= htmlspecialchars(mb_strimwidth($ej['descripcion'], 0, 110, '...')) ?>
                    </td>
                    <td>
                      <div style="display:flex;gap:6px">
                        <details class="adm-edit-details">
                          <summary>Editar</summary>
                          <form method="post" action="index.php?page=admin/ejercicios/actualizar" style="margin-top:8px;background:var(--adm-card-bg);border:1px solid var(--adm-border);padding:12px;border-radius:8px">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                            <input type="hidden" name="ejercicio_id" value="<?= (int)$ej['id'] ?>">
                            <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
                            <div class="adm-form-group"><label>Título</label><input class="adm-input" name="titulo" value="<?= htmlspecialchars($ej['titulo']) ?>" required></div>
                            <div class="adm-form-row" style="margin-bottom:8px">
                              <div class="adm-form-group"><label>Tipo</label><input class="adm-input" name="tipo" value="<?= htmlspecialchars($ej['tipo']) ?>"></div>
                              <div class="adm-form-group"><label>Orden</label><input class="adm-input" type="number" name="orden" value="<?= (int)$ej['orden'] ?>"></div>
                            </div>
                            <div class="adm-form-group"><label>Instrucciones</label><textarea class="adm-input" name="descripcion" rows="3" required><?= htmlspecialchars($ej['descripcion']) ?></textarea></div>
                            <button class="adm-action-btn success">Guardar Cambios</button>
                          </form>
                        </details>
                        <form method="post" action="index.php?page=admin/ejercicios/eliminar" class="adm-inline-form" onsubmit="return confirmarAccionFormulario(event, '¿Eliminar este ejercicio?');">
                          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                          <input type="hidden" name="ejercicio_id" value="<?= (int)$ej['id'] ?>">
                          <input type="hidden" name="curso_id" value="<?= (int)$selectedCurso['id'] ?>">
                          <button class="adm-action-btn danger" title="Eliminar"><i class="fi fi-sr-trash"></i></button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="adm-table-card" style="padding:40px;text-align:center">
        <div style="font-size:42px;color:var(--adm-muted);margin-bottom:12px"><i class="fi fi-sr-book-alt"></i></div>
        <h3 style="color:var(--adm-text);margin-bottom:8px">No hay cursos registrados o ninguno ha sido seleccionado</h3>
        <p style="color:var(--adm-muted);margin-bottom:18px">Puedes crear tu primer curso o materia para estructurar los semestres de la escuela financiera.</p>
        <button class="adm-action-btn primary" onclick="toggleElem('box-nuevo-curso')"><i class="fi fi-sr-plus"></i> Crear Primer Curso</button>
      </div>
    <?php endif; ?>
  </section>

  <!-- ── 3. GESTIÓN DE USUARIOS Y ESTUDIANTES ──────────────────────── -->
  <section id="tab-usuarios" class="adm-tab-content" role="tabpanel" aria-labelledby="tab-btn-usuarios" tabindex="0">
    <div class="adm-page-header">
      <div>
        <h2><i class="fi fi-sr-users-alt" style="color:var(--adm-primary)"></i> Usuarios</h2>
        <p><?= $totalEstudiantes ?> estudiantes · <?= $totalAdmins ?> admins</p>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <button type="button" class="adm-action-btn success" onclick="toggleElem('box-nuevo-usuario')">
          <i class="fi fi-sr-user-add"></i> Nuevo
        </button>
        <a href="index.php?page=admin/exportar-pdf&tipo=usuarios" target="_blank" class="adm-action-btn primary">
          <i class="fi fi-sr-file-pdf"></i> PDF
        </a>
        <a href="index.php?page=admin/exportar&tipo=usuarios" class="adm-action-btn" title="Descargar Excel CSV">
          <i class="fi fi-sr-file-spreadsheet"></i> CSV
        </a>
      </div>
    </div>

    <!-- Formulario colapsable para crear usuario -->
    <div id="box-nuevo-usuario" class="adm-collapse-box" style="display:none">
      <h3 style="margin:0 0 12px;color:var(--adm-text);font-size:1.1rem;display:flex;align-items:center;gap:8px">
        <i class="fi fi-sr-user-add" style="color:#16a34a"></i> Registrar Nuevo Alumno o Administrador
      </h3>
      <form method="post" action="index.php?page=admin/usuarios/crear">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="adm-form-row" style="margin-bottom:12px">
          <div class="adm-form-group">
            <label for="nu_nombre">Nombre Completo</label>
            <input id="nu_nombre" class="adm-input" name="nombre" required placeholder="Ej: Carlos Ramírez Morales">
          </div>
          <div class="adm-form-group">
            <label for="nu_email">Correo Electrónico</label>
            <input id="nu_email" class="adm-input" type="email" name="email" required placeholder="alumno@correo.com">
          </div>
          <div class="adm-form-group">
            <label for="nu_pass">Contraseña Inicial (mín. 6 caracteres)</label>
            <input id="nu_pass" class="adm-input" type="password" name="password" minlength="6" required placeholder="••••••••">
          </div>
        </div>
        <div class="adm-form-row" style="margin-bottom:14px">
          <div class="adm-form-group">
            <label for="nu_rol">Rol en la Plataforma</label>
            <select id="nu_rol" name="rol" class="adm-select">
              <option value="estudiante" selected>Estudiante (Acceso al Aula)</option>
              <option value="admin">Administrador (Acceso Total y Panel)</option>
            </select>
          </div>
          <div class="adm-form-group">
            <label for="nu_mem">Membresía Inicial</label>
            <select id="nu_mem" name="tipo_membresia" class="adm-select">
              <option value="gratis" selected>Gratis (1 mes)</option>
              <option value="pro">Pro (Acceso ilimitado por semestres)</option>
              <option value="premium">Premium (Acceso total anual + tutorías)</option>
            </select>
          </div>
        </div>
        <div style="display:flex;gap:10px">
          <button type="submit" class="adm-action-btn success"><i class="fi fi-sr-check"></i> Registrar Usuario</button>
          <button type="button" class="adm-action-btn" onclick="toggleElem('box-nuevo-usuario')">Cancelar</button>
        </div>
      </form>
    </div>
    
    <div class="adm-table-card">
      <div class="adm-table-header">
        <h3>Usuarios (<span id="userCountVisible"><?= count($usuarios) ?></span>)</h3>
        <div class="adm-table-actions">
          <input id="userSearch" class="adm-search-input" placeholder="Buscar por nombre o correo..." oninput="filtrarUsuarios()" aria-label="Buscar usuarios">
          <select id="rolFilter" class="adm-filter-select" onchange="filtrarUsuarios()" aria-label="Filtrar por rol">
            <option value="">Todos los roles</option>
            <option value="estudiante">Solo Estudiantes</option>
            <option value="admin">Solo Administradores</option>
          </select>
        </div>
      </div>
      <div class="adm-table-responsive">
        <table class="adm-table">
          <thead>
            <tr>
              <th style="width:60px">#</th>
              <th>Usuario</th>
              <th>Email</th>
              <th>Rol</th>
              <th>Fecha Registro</th>
              <th>Estado</th>
              <th>Cambiar Rol</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody id="usersTableBody">
            <?php if (empty($usuarios)): ?>
              <tr><td colspan="8" class="adm-empty">No hay usuarios registrados en el sistema.</td></tr>
            <?php else: $numUsuario = 0; foreach ($usuarios as $u): 
              $numUsuario++;
              $ini = strtoupper(mb_substr($u['nombre'],0,1)); 
              $isAdmin = $u['rol'] === 'admin'; 
              $isSelf = (int)$u['id'] === (int)($user['id'] ?? 0); 
            ?>
              <tr class="user-row" data-nombre="<?= htmlspecialchars(strtolower($u['nombre'])) ?>" data-email="<?= htmlspecialchars(strtolower($u['email'])) ?>" data-rol="<?= htmlspecialchars($u['rol']) ?>">
                <td style="font-weight:700;color:var(--adm-muted)"><?= $numUsuario ?></td>
                <td>
                  <div class="adm-user-cell">
                    <div class="adm-user-avatar <?= $isAdmin ? 'is-admin' : '' ?>"><?= $ini ?></div>
                    <span style="font-weight:600;color:var(--adm-text)"><?= htmlspecialchars($u['nombre']) ?></span>
                  </div>
                </td>
                <td style="color:var(--adm-muted)"><?= htmlspecialchars($u['email']) ?></td>
                <td><span class="adm-badge <?= htmlspecialchars($u['rol']) ?>"><?= $isAdmin ? 'Admin' : 'Estudiante' ?></span></td>
                <td style="color:var(--adm-muted);font-size:.82rem"><?= date('d/m/Y H:i', strtotime($u['fecha_creacion'])) ?></td>
                <td><span class="adm-badge <?= $u['activo'] ? 'activo' : 'inactivo' ?>"><?= $u['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
                <td>
                  <form method="post" action="index.php?page=admin/usuarios/rol" class="adm-inline-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="usuario_id" value="<?= (int)$u['id'] ?>">
                    <select name="rol" class="adm-role-select" onchange="this.form.submit()" <?= $isSelf ? 'disabled' : '' ?>>
                      <option value="estudiante" <?= $u['rol']==='estudiante'?'selected':'' ?>>Estudiante</option>
                      <option value="admin" <?= $u['rol']==='admin'?'selected':'' ?>>Admin</option>
                    </select>
                  </form>
                </td>
                <td>
                  <div style="display:flex;gap:6px;align-items:center">
                    <button type="button" class="adm-action-btn" style="background:#0284c7;color:#fff;" onclick="toggleElem('edit-user-<?= (int)$u['id'] ?>')" title="Editar datos del usuario">
                      <i class="fi fi-sr-edit"></i> Editar
                    </button>
                    <form method="post" action="index.php?page=admin/usuarios/estado" class="adm-inline-form">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                      <input type="hidden" name="usuario_id" value="<?= (int)$u['id'] ?>">
                      <input type="hidden" name="activo" value="<?= $u['activo'] ? '0' : '1' ?>">
                      <button class="adm-action-btn <?= $u['activo'] ? 'danger' : 'success' ?>" <?= $isSelf ? 'disabled' : '' ?>>
                        <?= $u['activo'] ? 'Desactivar' : 'Activar' ?>
                      </button>
                    </form>
                    <form method="post" action="index.php?page=admin/usuarios/eliminar" class="adm-inline-form" onsubmit="return confirmarAccionFormulario(event, '¿Seguro que deseas eliminar definitivamente a <?= htmlspecialchars(addslashes($u['nombre'])) ?>?');">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                      <input type="hidden" name="usuario_id" value="<?= (int)$u['id'] ?>">
                      <button class="adm-action-btn danger" <?= $isSelf ? 'disabled' : '' ?> title="Eliminar"><i class="fi fi-sr-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
              <!-- Formulario de edición expandible para el usuario -->
              <tr id="edit-user-<?= (int)$u['id'] ?>" style="display:none;background:rgba(0,0,0,0.02)">
                <td colspan="8" style="padding:16px;">
                  <form method="post" action="index.php?page=admin/usuarios/editar" style="background:var(--adm-card-bg);border:1px solid var(--adm-border);padding:18px;border-radius:10px;text-align:left;">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="usuario_id" value="<?= (int)$u['id'] ?>">
                    <h4 style="margin:0 0 12px;color:var(--adm-text);font-size:0.98rem;display:flex;align-items:center;gap:6px">
                      <i class="fi fi-sr-edit" style="color:#0284c7"></i> Editar Usuario #<?= (int)$u['id'] ?>: <?= htmlspecialchars($u['nombre']) ?>
                    </h4>
                    <div class="adm-form-row" style="margin-bottom:10px">
                      <div class="adm-form-group">
                        <label>Nombre Completo</label>
                        <input class="adm-input" name="nombre" value="<?= htmlspecialchars($u['nombre']) ?>" required>
                      </div>
                      <div class="adm-form-group">
                        <label>Email</label>
                        <input class="adm-input" type="email" name="email" value="<?= htmlspecialchars($u['email']) ?>" required>
                      </div>
                      <div class="adm-form-group">
                        <label>Nueva Contraseña (dejar en blanco para conservar actual)</label>
                        <input class="adm-input" type="password" name="password" placeholder="Nueva contraseña (opcional)">
                      </div>
                    </div>
                    <div class="adm-form-row" style="margin-bottom:12px">
                      <div class="adm-form-group">
                        <label>Rol de Usuario</label>
                        <select name="rol" class="adm-select" <?= $isSelf ? 'disabled' : '' ?>>
                          <option value="estudiante" <?= $u['rol']==='estudiante'?'selected':'' ?>>Estudiante</option>
                          <option value="admin" <?= $u['rol']==='admin'?'selected':'' ?>>Administrador</option>
                        </select>
                      </div>
                    </div>
                    <div style="display:flex;gap:10px">
                      <button type="submit" class="adm-action-btn primary"><i class="fi fi-sr-disk"></i> Guardar Cambios</button>
                      <button type="button" class="adm-action-btn" onclick="toggleElem('edit-user-<?= (int)$u['id'] ?>')">Cancelar</button>
                    </div>
                  </form>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ── 4. INSCRIPCIONES ─────────────────────────────────────────── -->
  <section id="tab-inscripciones" class="adm-tab-content" role="tabpanel" aria-labelledby="tab-btn-inscripciones" tabindex="0">
    <div class="adm-page-header">
      <div>
        <h2><i class="fi fi-sr-document-signed" style="color:var(--adm-primary)"></i> Inscripciones</h2>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="index.php?page=admin/exportar-pdf&tipo=inscripciones" target="_blank" class="adm-action-btn primary">
          <i class="fi fi-sr-file-pdf"></i> PDF
        </a>
        <a href="index.php?page=admin/exportar&tipo=inscripciones" class="adm-action-btn" title="Descargar Excel">
          <i class="fi fi-sr-file-spreadsheet"></i> CSV
        </a>
      </div>
    </div>
    
    <div class="adm-table-card">
      <div class="adm-table-header">
        <h3>Registros (<span id="inscCountVisible"><?= $totalInscripciones ?></span>)</h3>
        <div class="adm-table-actions">
          <input id="inscSearch" class="adm-search-input" placeholder="Buscar por alumno o materia..." oninput="filtrarInscripciones()" aria-label="Buscar inscripciones">
        </div>
      </div>
      <div class="adm-table-responsive">
        <table class="adm-table">
          <thead>
            <tr>
              <th style="width:60px">ID</th>
              <th>Estudiante</th>
              <th>Email</th>
              <th>Materia / Clave</th>
              <th>Semestre</th>
              <th>Fecha Inscripción</th>
            </tr>
          </thead>
          <tbody id="inscTableBody">
            <?php if (empty($inscripciones)): ?>
              <tr><td colspan="6" class="adm-empty">No hay inscripciones registradas.</td></tr>
            <?php else: foreach ($inscripciones as $i): ?>
              <tr class="insc-row" data-estudiante="<?= htmlspecialchars(strtolower($i['usuario_nombre'])) ?>" data-materia="<?= htmlspecialchars(strtolower($i['materia_id'])) ?>">
                <td style="font-weight:700;color:var(--adm-muted)">#<?= (int)$i['id'] ?></td>
                <td style="font-weight:600;color:var(--adm-text)"><?= htmlspecialchars($i['usuario_nombre']) ?></td>
                <td style="color:var(--adm-muted)"><?= htmlspecialchars($i['usuario_email']) ?></td>
                <td><span class="adm-badge estudiante"><?= htmlspecialchars($i['materia_id']) ?></span></td>
                <td>Semestre <?= (int)$i['semestre'] ?></td>
                <td style="color:var(--adm-muted);font-size:.82rem"><?= date('d/m/Y H:i', strtotime($i['fecha_inscripcion'])) ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ── 5. PROGRESO DE ESTUDIANTES ───────────────────────────────── -->
  <section id="tab-progreso" class="adm-tab-content" role="tabpanel" aria-labelledby="tab-btn-progreso" tabindex="0">
    <div class="adm-page-header">
      <div>
        <h2><i class="fi fi-sr-chart-histogram" style="color:var(--adm-primary)"></i> Progreso</h2>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="index.php?page=admin/exportar-pdf&tipo=progreso" target="_blank" class="adm-action-btn primary">
          <i class="fi fi-sr-file-pdf"></i> PDF
        </a>
        <a href="index.php?page=admin/exportar&tipo=progreso" class="adm-action-btn" title="Descargar Excel">
          <i class="fi fi-sr-file-spreadsheet"></i> CSV
        </a>
      </div>
    </div>

    <div class="adm-table-card">
      <div class="adm-table-header">
        <h3>Avances (<span id="progCountVisible"><?= $totalProgresos ?></span>)</h3>
        <div class="adm-table-actions">
          <input id="progSearch" class="adm-search-input" placeholder="Buscar por alumno o curso..." oninput="filtrarProgreso()" aria-label="Buscar avance">
        </div>
      </div>
      <div class="adm-table-responsive">
        <table class="adm-table">
          <thead>
            <tr>
              <th>Estudiante</th>
              <th>Curso</th>
              <th>Porcentaje de Avance</th>
              <th>Estado</th>
              <th>Última Actividad</th>
            </tr>
          </thead>
          <tbody id="progTableBody">
            <?php if (empty($progresos)): ?>
              <tr><td colspan="5" class="adm-empty">No hay registros de progreso aún.</td></tr>
            <?php else: foreach ($progresos as $p): 
              $pct = (float)$p['porcentaje']; 
              $done = $pct >= 100 || (int)$p['completado'] === 1; 
            ?>
              <tr class="prog-row" data-estudiante="<?= htmlspecialchars(strtolower($p['usuario_nombre'])) ?>" data-curso="<?= htmlspecialchars(strtolower($p['curso_titulo'])) ?>">
                <td>
                  <div style="font-weight:600;color:var(--adm-text)"><?= htmlspecialchars($p['usuario_nombre']) ?></div>
                  <div style="font-size:.75rem;color:var(--adm-muted)"><?= htmlspecialchars($p['usuario_email']) ?></div>
                </td>
                <td>
                  <div style="font-weight:600;color:var(--adm-text)"><?= htmlspecialchars($p['curso_titulo']) ?></div>
                  <div style="font-size:.75rem;color:var(--adm-muted)"><?= htmlspecialchars($p['curso_codigo']) ?></div>
                </td>
                <td style="min-width:140px">
                  <div style="font-weight:700;color:var(--adm-text);margin-bottom:4px"><?= number_format($pct,0) ?>%</div>
                  <div style="background:#e2e8f0;border-radius:99px;height:8px;overflow:hidden">
                    <div style="background:<?= $done ? '#10b981' : '#0284c7' ?>;height:100%;width:<?= min(100,max(0,$pct)) ?>%"></div>
                  </div>
                </td>
                <td><span class="adm-badge <?= $done ? 'activo' : 'estudiante' ?>"><?= $done ? 'Completado' : 'En curso' ?></span></td>
                <td style="color:var(--adm-muted);font-size:.82rem"><?= htmlspecialchars($p['fecha_actualizacion'] ?? '-') ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ── 6. LOGROS Y GAMIFICACIÓN ─────────────────────────────────── -->
  <section id="tab-logros" class="adm-tab-content" role="tabpanel" aria-labelledby="tab-btn-logros" tabindex="0">
    <div class="adm-page-header">
      <div>
        <h2><i class="fi fi-sr-trophy" style="color:#f59e0b"></i> Logros</h2>
      </div>
      <div>
        <button class="adm-action-btn primary" onclick="toggleElem('box-nuevo-logro')"><i class="fi fi-sr-plus"></i> Nuevo</button>
      </div>
    </div>

    <!-- Formulario para crear logro -->
    <div id="box-nuevo-logro" class="adm-collapse-box" style="display:none">
      <h3 style="margin:0 0 12px;color:var(--adm-text)"><i class="fi fi-sr-trophy" style="color:#f5b800;margin-right:6px;"></i> Crear Nueva Insignia o Logro</h3>
      <form method="post" action="index.php?page=admin/logros/crear">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="adm-form-row" style="margin-bottom:10px">
          <div class="adm-form-group"><label>Nombre del Logro</label><input class="adm-input" name="nombre" required placeholder="Ej: Maestro del Presupuesto"></div>
          <div class="adm-form-group"><label>Icono (ej: fi-sr-trophy, fi-sr-medal)</label><input class="adm-input" name="icono" value="fi-sr-medal" required></div>
          <div class="adm-form-group"><label>Puntos requeridos</label><input class="adm-input" type="number" name="puntos_requeridos" value="100" min="0"></div>
          <div class="adm-form-group"><label>Cursos completados requeridos</label><input class="adm-input" type="number" name="cursos_requeridos" placeholder="Opcional"></div>
        </div>
        <div class="adm-form-group">
          <label>Descripción del Logro</label>
          <textarea class="adm-input" name="descripcion" rows="2" required placeholder="Explica cómo se desbloquea esta medalla..."></textarea>
        </div>
        <div style="display:flex;gap:10px">
          <button class="adm-action-btn primary">Guardar Logro</button>
          <button type="button" class="adm-action-btn" onclick="toggleElem('box-nuevo-logro')">Cancelar</button>
        </div>
      </form>
    </div>

    <div class="adm-table-card">
      <div class="adm-table-header"><h3>Insignias (<?= count($logros) ?>)</h3></div>
      <div class="adm-table-responsive">
        <table class="adm-table">
          <thead>
            <tr>
              <th style="width:60px">ID</th>
              <th>Insignia y Nombre</th>
              <th>Requisitos</th>
              <th>Alumnos Desbloqueados</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($logros)): ?>
              <tr><td colspan="6" class="adm-empty">No hay logros registrados.</td></tr>
            <?php else: foreach ($logros as $l): ?>
              <tr>
                <td style="font-weight:700;color:var(--adm-muted)">#<?= (int)$l['id'] ?></td>
                <td>
                  <div style="font-weight:700;color:var(--adm-text);font-size:.95rem">
                    <?php if (!empty($l['icono']) && strpos($l['icono'], 'fi-') !== false): ?>
                      <i class="fi <?= htmlspecialchars($l['icono']) ?>" style="color:#f59e0b;margin-right:4px"></i>
                    <?php else: ?>
                      <i class="fi fi-sr-medal" style="color:#f59e0b;margin-right:4px"></i>
                    <?php endif; ?> 
                    <?= htmlspecialchars($l['nombre']) ?>
                  </div>
                  <div style="font-size:.78rem;color:var(--adm-muted)"><?= htmlspecialchars($l['descripcion']) ?></div>
                </td>
                <td style="font-size:.82rem;color:var(--adm-text)">
                  <?= (int)$l['puntos_requeridos'] ?> pts
                  <?= !empty($l['cursos_requeridos']) ? ' · '.(int)$l['cursos_requeridos'].' cursos' : '' ?>
                </td>
                <td><span class="adm-badge estudiante"><?= (int)($l['total_desbloqueos'] ?? 0) ?> estudiantes</span></td>
                <td><span class="adm-badge <?= $l['activo'] ? 'activo' : 'inactivo' ?>"><?= $l['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
                <td>
                  <div style="display:flex;gap:6px">
                    <form method="post" action="index.php?page=admin/logros/estado" class="adm-inline-form">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                      <input type="hidden" name="logro_id" value="<?= (int)$l['id'] ?>">
                      <input type="hidden" name="activo" value="<?= $l['activo'] ? '0' : '1' ?>">
                      <button class="adm-action-btn <?= $l['activo'] ? 'warning' : 'success' ?>">
                        <?= $l['activo'] ? 'Desactivar' : 'Activar' ?>
                      </button>
                    </form>
                    <form method="post" action="index.php?page=admin/logros/eliminar" class="adm-inline-form" onsubmit="return confirmarAccionFormulario(event, '¿Eliminar este logro?');">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                      <input type="hidden" name="logro_id" value="<?= (int)$l['id'] ?>">
                      <button class="adm-action-btn danger" title="Eliminar"><i class="fi fi-sr-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ── 7. MEMBRESÍAS Y SUSCRIPCIONES ────────────────────────────── -->
  <section id="tab-membresias" class="adm-tab-content" role="tabpanel" aria-labelledby="tab-btn-membresias" tabindex="0">
    <div class="adm-page-header">
      <div>
        <h2><i class="fi fi-sr-credit-card" style="color:var(--adm-primary)"></i> Membresías</h2>
      </div>
    </div>
    
    <div class="adm-table-card">
      <div class="adm-table-header"><h3>Pagos pendientes (<?= count($pagosPendientes ?? []) ?>)</h3></div>
      <div class="adm-table-responsive">
        <table class="adm-table">
          <thead>
            <tr>
              <th>Estudiante</th>
              <th>Referencia</th>
              <th>Unidad</th>
              <th>Monto</th>
              <th>Método</th>
              <th>Fecha</th>
              <th>Revisión</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($pagosPendientes)): ?>
              <tr><td colspan="7" class="adm-empty">No hay pagos pendientes de revisión.</td></tr>
            <?php else: foreach ($pagosPendientes as $p): ?>
              <tr>
                <td>
                  <div style="font-weight:600;color:var(--adm-text)"><?= htmlspecialchars($p['usuario_nombre']) ?></div>
                  <div style="font-size:.75rem;color:var(--adm-muted)"><?= htmlspecialchars($p['usuario_email']) ?></div>
                </td>
                <td><strong><?= htmlspecialchars($p['referencia']) ?></strong></td>
                <td>Unidad <?= (int)$p['unidad'] ?></td>
                <td>$<?= number_format((float)$p['monto'], 2) ?> MXN</td>
                <td><?= $p['metodo_pago'] === 'tarjeta' ? 'Tarjeta' : 'SPEI' ?></td>
                <td><?= htmlspecialchars($p['fecha_creacion']) ?></td>
                <td>
                  <form method="post" action="index.php?page=admin/pagos/actualizar" class="adm-inline-form" style="display:inline-flex;gap:6px;">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="pago_id" value="<?= (int)$p['id'] ?>">
                    <input type="hidden" name="estado" value="aprobado">
                    <button class="adm-action-btn success" onclick="return confirmarAccionFormulario(event, '¿Confirmar el pago de <?= htmlspecialchars($p['usuario_nombre'], ENT_QUOTES) ?> y activar su membresía?');">Aprobar</button>
                  </form>
                  <form method="post" action="index.php?page=admin/pagos/actualizar" class="adm-inline-form" style="display:inline-flex;gap:6px;">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="pago_id" value="<?= (int)$p['id'] ?>">
                    <input type="hidden" name="estado" value="rechazado">
                    <button class="adm-action-btn danger" onclick="return confirmarAccionFormulario(event, '¿Rechazar este pago?');">Rechazar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="adm-mem-grid" style="margin-top:20px">
      <div class="adm-mem-card adm-mem-gratis"><div class="mem-icon"><i class="fi fi-sr-leaf"></i></div><h4>Gratis</h4><p class="mem-desc">Unidad 1 · 1 mes</p><span class="adm-badge gratis"><?= $memPorTipo['gratis'] ?> activas</span></div>
      <div class="adm-mem-card adm-mem-pro"><div class="mem-icon"><i class="fi fi-sr-star"></i></div><h4>Pro</h4><p class="mem-desc">Unidades pagadas</p><span class="adm-badge pro"><?= $memPorTipo['pro'] ?> activas</span></div>
      <div class="adm-mem-card adm-mem-premium"><div class="mem-icon"><i class="fi fi-sr-gem"></i></div><h4>Premium</h4><p class="mem-desc">Acceso anual</p><span class="adm-badge premium"><?= $memPorTipo['premium'] ?> activas</span></div>
    </div>

    <div class="adm-table-card" style="margin-top:20px">
      <div class="adm-table-header"><h3>Membresías (<?= count($membresias) ?>)</h3></div>
      <div class="adm-table-responsive">
        <table class="adm-table">
          <thead>
            <tr>
              <th>Usuario</th>
              <th>Plan y Vencimiento</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($membresias)): ?>
              <tr><td colspan="3" class="adm-empty">No hay membresías registradas.</td></tr>
            <?php else: foreach ($membresias as $m): ?>
              <tr>
                <td>
                  <div style="font-weight:600;color:var(--adm-text)"><?= htmlspecialchars($m['usuario_nombre']) ?></div>
                  <div style="font-size:.75rem;color:var(--adm-muted)"><?= htmlspecialchars($m['usuario_email']) ?></div>
                </td>
                <td>
                  <form method="post" action="index.php?page=admin/membresias/actualizar" class="adm-inline-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="membresia_id" value="<?= (int)$m['id'] ?>">
                    <select name="tipo_membresia" class="adm-role-select">
                      <option value="gratis" <?= $m['tipo_membresia']==='gratis'?'selected':'' ?>>Gratis</option>
                      <option value="pro" <?= $m['tipo_membresia']==='pro'?'selected':'' ?>>Pro</option>
                      <option value="premium" <?= $m['tipo_membresia']==='premium'?'selected':'' ?>>Premium</option>
                    </select>
                    <select name="activa" class="adm-role-select">
                      <option value="1" <?= $m['activa']?'selected':'' ?>>Activa</option>
                      <option value="0" <?= !$m['activa']?'selected':'' ?>>Inactiva</option>
                    </select>
                    <input type="date" name="fecha_vencimiento" class="adm-input" style="width:auto" value="<?= htmlspecialchars($m['fecha_vencimiento'] ? substr($m['fecha_vencimiento'],0,10) : '') ?>">
                    <button class="adm-action-btn success">Guardar</button>
                  </form>
                </td>
                <td><span class="adm-badge <?= $m['activa'] ? 'activo' : 'inactivo' ?>"><?= $m['activa'] ? 'Activa' : 'Inactiva' ?></span></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ── 8. AUDITORÍA DE SEGURIDAD ─────────────────────────────────── -->
  <section id="tab-auditoria" class="adm-tab-content" role="tabpanel" aria-labelledby="tab-btn-auditoria" tabindex="0">
    <div class="adm-page-header">
      <div>
        <h2><i class="fi fi-sr-shield-check" style="color:var(--adm-primary)"></i> Auditoría</h2>
      </div>
    </div>
    
    <div class="adm-table-card">
      <div class="adm-table-header"><h3>Inicios de sesión</h3></div>
      <div class="adm-table-responsive">
        <table class="adm-table">
          <thead>
            <tr>
              <th>Fecha y Hora</th>
              <th>Usuario</th>
              <th>Email</th>
              <th>Dirección IP</th>
              <th>Resultado</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($logins)): ?>
              <tr><td colspan="5" class="adm-empty">Sin registros recientes de inicio de sesión.</td></tr>
            <?php else: foreach ($logins as $log): ?>
              <tr>
                <td style="color:var(--adm-muted);font-size:.82rem"><?= date('d/m/Y H:i:s', strtotime($log['fecha_intent'])) ?></td>
                <td style="font-weight:600"><?= htmlspecialchars($log['usuario_nombre'] ?: 'Desconocido') ?></td>
                <td style="color:var(--adm-muted)"><?= htmlspecialchars($log['email']) ?></td>
                <td style="color:var(--adm-muted);font-size:.82rem"><?= htmlspecialchars($log['ip_address'] ?: '-') ?></td>
                <td><span class="adm-badge <?= $log['exitoso'] ? 'activo' : 'inactivo' ?>"><?= $log['exitoso'] ? 'Éxito' : 'Fallido' ?></span></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="adm-table-card">
      <div class="adm-table-header"><h3>Cambios de perfil</h3></div>
      <div class="adm-table-responsive">
        <table class="adm-table">
          <thead>
            <tr>
              <th>Fecha y Hora</th>
              <th>Usuario</th>
              <th>Campo Modificado</th>
              <th>Valor Anterior</th>
              <th>Valor Nuevo</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($cambios)): ?>
              <tr><td colspan="5" class="adm-empty">Sin cambios registrados.</td></tr>
            <?php else: foreach ($cambios as $ch): ?>
              <tr>
                <td style="color:var(--adm-muted);font-size:.82rem"><?= date('d/m/Y H:i:s', strtotime($ch['fecha_cambio'])) ?></td>
                <td style="font-weight:600"><?= htmlspecialchars($ch['usuario_nombre'] ?: $ch['email']) ?></td>
                <td><span class="adm-badge estudiante"><?= htmlspecialchars($ch['campo_cambiado']) ?></span></td>
                <td style="color:var(--adm-muted)"><?= htmlspecialchars($ch['valor_anterior'] ?? '-') ?></td>
                <td style="color:var(--adm-muted)"><?= htmlspecialchars($ch['valor_nuevo'] ?? '-') ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ── 9. CONFIGURACIÓN Y ANUNCIOS ───────────────────────────────── -->
  <section id="tab-config" class="adm-tab-content" role="tabpanel" aria-labelledby="tab-btn-config" tabindex="0">
    <div class="adm-page-header">
      <div>
        <h2><i class="fi fi-sr-settings" style="color:var(--adm-primary)"></i> Configuración</h2>
      </div>
    </div>

    <form method="post" action="index.php?page=admin/configuracion">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
      
      <!-- Anuncio Global para Estudiantes -->
      <div class="adm-config-card" style="margin-bottom:20px;border-left:4px solid #0ea5e9">
        <h3><i class="fi fi-sr-bullhorn" style="color:#0ea5e9;margin-right:6px;"></i> Aviso global</h3>
        <div class="adm-check-row">
          <input type="hidden" name="anuncio_activo" value="0">
          <input type="checkbox" id="anuncio_activo" name="anuncio_activo" value="1" <?= $config['anuncio_activo']==='1'?'checked':'' ?>>
          <label for="anuncio_activo">Mostrar aviso en el aula</label>
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group" style="flex:2">
            <label for="anuncio_texto">Mensaje</label>
            <input id="anuncio_texto" class="adm-input" name="anuncio_texto" placeholder="Ej: Nuevo taller este sábado 6:00 PM" value="<?= htmlspecialchars($config['anuncio_texto']) ?>">
          </div>
          <div class="adm-form-group">
            <label for="anuncio_tipo">Estilo</label>
            <select id="anuncio_tipo" class="adm-input" name="anuncio_tipo">
              <option value="info" <?= $config['anuncio_tipo']==='info'?'selected':'' ?>>Informativo</option>
              <option value="exito" <?= $config['anuncio_tipo']==='exito'?'selected':'' ?>>Novedad</option>
              <option value="alerta" <?= $config['anuncio_tipo']==='alerta'?'selected':'' ?>>Alerta</option>
            </select>
          </div>
        </div>
      </div>

      <div class="adm-config-grid">
        <div class="adm-config-card">
          <h3>Plataforma</h3>
          <div class="adm-form-group">
            <label for="cfg_nombre">Nombre</label>
            <input id="cfg_nombre" class="adm-input" name="nombre_plataforma" maxlength="80" required value="<?= htmlspecialchars($config['nombre_plataforma']) ?>">
          </div>
          <div class="adm-form-group">
            <label for="cfg_soporte">Correo de soporte</label>
            <input id="cfg_soporte" class="adm-input" type="email" name="correo_soporte" value="<?= htmlspecialchars($config['correo_soporte']) ?>">
          </div>
          <div class="adm-form-row">
            <div class="adm-form-group">
              <label for="cfg_moneda">Moneda</label>
              <select id="cfg_moneda" class="adm-input" name="moneda">
                <?php foreach (['MXN','USD','EUR','COP','ARS','CLP','PEN'] as $code): ?>
                  <option value="<?= $code ?>" <?= $config['moneda']===$code?'selected':'' ?>><?= $code ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="adm-form-group">
              <label for="cfg_zona">Zona horaria</label>
              <input id="cfg_zona" class="adm-input" name="zona_horaria" value="<?= htmlspecialchars($config['zona_horaria']) ?>">
            </div>
          </div>
        </div>

        <div class="adm-config-card">
          <h3>Acceso</h3>
          <div class="adm-check-row">
            <input type="hidden" name="permitir_registro" value="0">
            <input type="checkbox" id="permitir_registro" name="permitir_registro" value="1" <?= $config['permitir_registro']==='1'?'checked':'' ?>>
            <label for="permitir_registro">Permitir registro público</label>
          </div>
          <div class="adm-form-row">
            <div class="adm-form-group">
              <label for="cfg_intentos">Máx. intentos</label>
              <input id="cfg_intentos" class="adm-input" type="number" name="login_max_intentos" min="1" max="20" value="<?= htmlspecialchars($config['login_max_intentos']) ?>">
            </div>
            <div class="adm-form-group">
              <label for="cfg_ventana">Bloqueo (min)</label>
              <input id="cfg_ventana" class="adm-input" type="number" name="login_ventana_minutos" min="1" max="120" value="<?= htmlspecialchars($config['login_ventana_minutos']) ?>">
            </div>
          </div>
        </div>

        <div class="adm-config-card">
          <h3>Mantenimiento</h3>
          <div class="adm-check-row">
            <input type="hidden" name="modo_mantenimiento" value="0">
            <input type="checkbox" id="modo_mantenimiento" name="modo_mantenimiento" value="1" <?= $config['modo_mantenimiento']==='1'?'checked':'' ?>>
            <label for="modo_mantenimiento">Activar mantenimiento</label>
          </div>
          <div class="adm-form-group">
            <label for="cfg_msg_mant">Mensaje</label>
            <textarea id="cfg_msg_mant" class="adm-input" name="mensaje_mantenimiento" rows="3" maxlength="500"><?= htmlspecialchars($config['mensaje_mantenimiento']) ?></textarea>
          </div>
        </div>
      </div>

      <div style="margin-bottom:28px">
        <button type="submit" class="adm-action-btn primary" style="padding:10px 22px;font-size:.9rem"><i class="fi fi-sr-disk"></i> Guardar</button>
      </div>
    </form>

    <div class="adm-config-card" style="margin-bottom:24px">
      <h3><i class="fi fi-sr-key" style="margin-right:6px;color:var(--adm-primary)"></i> Contraseña de administrador</h3>
      <form method="post" action="index.php?page=admin/password">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="adm-form-row" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr))">
          <div class="adm-form-group"><label for="pwd_act">Contraseña Actual</label><input id="pwd_act" class="adm-input" type="password" name="password_actual" required></div>
          <div class="adm-form-group"><label for="pwd_new">Nueva Contraseña</label><input id="pwd_new" class="adm-input" type="password" name="password_nueva" minlength="8" required></div>
          <div class="adm-form-group"><label for="pwd_conf">Confirmar Nueva Contraseña</label><input id="pwd_conf" class="adm-input" type="password" name="password_confirmar" minlength="8" required></div>
        </div>
        <p class="adm-help" style="margin:0 0 12px">Mínimo 8 caracteres: solo minúsculas, números y símbolos (sin mayúsculas).</p>
        <button type="submit" class="adm-action-btn primary">Actualizar Contraseña</button>
      </form>
    </div>
  </section>
</main>

<div id="modalQuitarSemestre" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,.55);backdrop-filter:blur(3px);align-items:center;justify-content:center;padding:16px">
  <div style="background:var(--adm-card-bg,#fff);color:var(--adm-text,#0f172a);border:1px solid var(--adm-border,#e2e8f0);border-radius:16px;max-width:440px;width:100%;padding:24px;box-shadow:0 20px 50px rgba(15,23,42,.25)">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
      <div style="width:42px;height:42px;border-radius:12px;background:rgba(239,68,68,.12);color:#dc2626;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0">
        <i class="fa-solid fa-triangle-exclamation"></i>
      </div>
      <div>
        <h3 id="modalQuitarSemestreTitulo" style="margin:0;font-size:1.08rem;font-weight:800">Quitar semestre</h3>
        <p style="margin:2px 0 0;font-size:.82rem;color:var(--adm-muted,#64748b)">Esta acción no se puede deshacer</p>
      </div>
    </div>
    <p id="modalQuitarSemestreMensaje" style="margin:0 0 20px;font-size:.92rem;line-height:1.5;color:var(--adm-text,#334155)"></p>
    <form method="post" action="index.php?page=admin/semestres/quitar" style="display:flex;justify-content:flex-end;gap:10px">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
      <input type="hidden" name="semestre" id="modalQuitarSemestreInput" value="">
      <button type="button" class="adm-action-btn" onclick="cerrarModalQuitarSemestre()">Cancelar</button>
      <button type="submit" class="adm-action-btn danger"><i class="fa-solid fa-trash"></i> Sí, quitar semestre</button>
    </form>
  </div>
</div>

<script>
// Confirmaciones personalizadas (sustituyen a la ventana nativa del navegador)
function cerrarConfirmacionPersonalizada() {
  var o = document.getElementById('confirmPersonalizado');
  if (o) { if (o._onKey) document.removeEventListener('keydown', o._onKey); o.remove(); }
}
function mostrarConfirmacion(mensaje) {
  return new Promise(function(resolve) {
    cerrarConfirmacionPersonalizada();
    var overlay = document.createElement('div');
    overlay.id = 'confirmPersonalizado';
    overlay.style.cssText = 'position:fixed;inset:0;background:rgba(15,23,42,.55);backdrop-filter:blur(3px);display:flex;align-items:center;justify-content:center;z-index:999999;padding:16px;';
    overlay.innerHTML =
      '<div role="dialog" aria-modal="true" style="background:#ffffff;border-radius:18px;max-width:400px;width:100%;padding:26px 24px 22px;text-align:center;box-shadow:0 24px 50px rgba(0,0,0,.25);">' +
        '<div style="width:54px;height:54px;margin:0 auto 12px;border-radius:50%;background:#fef3c7;color:#d97706;display:flex;align-items:center;justify-content:center;font-size:24px;"><i class="fi fi-rr-interrogation"></i></div>' +
        '<p style="margin:0 0 20px;font-size:15.5px;color:#334155;line-height:1.55;white-space:pre-line;"></p>' +
        '<div style="display:flex;gap:10px;">' +
          '<button type="button" data-acc="cancelar" style="flex:1;padding:11px 16px;border-radius:10px;border:1.5px solid #cbd5e1;background:#ffffff;color:#334155;font-weight:800;font-size:15px;cursor:pointer;">Cancelar</button>' +
          '<button type="button" data-acc="aceptar" style="flex:1;padding:11px 16px;border-radius:10px;border:none;background:#00703C;color:#ffffff;font-weight:800;font-size:15px;cursor:pointer;">Aceptar</button>' +
        '</div></div>';
    overlay.querySelector('p').textContent = mensaje;
    document.body.appendChild(overlay);
    function fin(v) { cerrarConfirmacionPersonalizada(); resolve(v); }
    overlay.querySelector('[data-acc="aceptar"]').addEventListener('click', function() { fin(true); });
    overlay.querySelector('[data-acc="cancelar"]').addEventListener('click', function() { fin(false); });
    overlay.addEventListener('click', function(ev) { if (ev.target === overlay) fin(false); });
    overlay._onKey = function(ev) { if (ev.key === 'Escape') fin(false); };
    document.addEventListener('keydown', overlay._onKey);
    var btnAceptar = overlay.querySelector('[data-acc="aceptar"]');
    if (btnAceptar) btnAceptar.focus();
  });
}
function confirmarAccionFormulario(ev, mensaje) {
  if (ev && ev.preventDefault) ev.preventDefault();
  var form = null;
  if (ev && ev.target) {
    if (ev.target.form) form = ev.target.form;
    else if (ev.target.closest) form = ev.target.closest('form');
  }
  mostrarConfirmacion(mensaje).then(function(ok) { if (ok && form) form.submit(); });
  return false;
}

function openNewCourseForSemester(semNum, cantActual){
  var box = document.getElementById('box-nuevo-curso');
  if(!box) return;
  box.style.display = 'block';
  var selSem = box.querySelector('select[name="semestre"]');
  if(selSem){ selSem.value = String(semNum); }
  var selNivel = box.querySelector('select[name="nivel"]');
  if(selNivel){
    selNivel.value = semNum === 1 ? 'principiante' : (semNum === 2 ? 'intermedio' : 'avanzado');
  }
  var ordenInput = box.querySelector('input[name="orden"]');
  if(ordenInput){
    ordenInput.value = String((semNum - 1) * 4 + (cantActual || 0) + 1);
  }
  var codigoInput = box.querySelector('input[name="codigo"]');
  if(codigoInput && !codigoInput.value){
    codigoInput.placeholder = 'Ej: FIN-' + semNum + '0' + ((cantActual || 0) + 1);
  }
  if(codigoInput){ try{ codigoInput.focus(); }catch(e){} }
  box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function abrirModalQuitarSemestre(semNum, titulo, cantCursos){
  var modal = document.getElementById('modalQuitarSemestre');
  var input = document.getElementById('modalQuitarSemestreInput');
  var titleEl = document.getElementById('modalQuitarSemestreTitulo');
  var msgEl = document.getElementById('modalQuitarSemestreMensaje');
  if(!modal || !input || !titleEl || !msgEl) return;
  input.value = String(semNum);
  titleEl.textContent = 'Quitar ' + titulo;
  if(cantCursos > 0){
    msgEl.textContent = 'El ' + titulo + ' tiene ' + cantCursos + (cantCursos === 1 ? ' unidad' : ' unidades') + '. Si lo quitas, también se eliminarán sus unidades y contenidos.';
  } else {
    msgEl.textContent = '¿Seguro que deseas quitar el ' + titulo + '?';
  }
  modal.style.display = 'flex';
}

function cerrarModalQuitarSemestre(){
  var modal = document.getElementById('modalQuitarSemestre');
  if(modal){ modal.style.display = 'none'; }
}

document.getElementById('modalQuitarSemestre')?.addEventListener('click', function(e){
  if(e.target === this){ cerrarModalQuitarSemestre(); }
});
/* Control de Pestañas Principales con actualización de URL */
function showAdminTab(tabName){
  document.querySelectorAll('.adm-tab-content').forEach(function(el){
    el.classList.remove('active');
    el.style.display='none';
  });
  document.querySelectorAll('.adm-sidebar-link').forEach(function(el){
    el.classList.remove('active');
    el.setAttribute('aria-selected', 'false');
  });
  var tab = document.getElementById('tab-' + tabName);
  if(tab){
    tab.style.display='block';
    tab.classList.add('active');
    try{ tab.focus(); }catch(e){}
  }
  var link = document.querySelector('[data-tab="' + tabName + '"]');
  if(link){
    link.classList.add('active');
    link.setAttribute('aria-selected', 'true');
  }
  if(window.history && window.history.replaceState){
    var u = new URL(window.location);
    u.searchParams.set('tab', tabName);
    window.history.replaceState(null, '', u);
  }
  // En móviles, cerrar el sidebar al seleccionar una pestaña
  if(window.innerWidth <= 900){
    toggleAdminSidebar(false);
  }
}

/* Control de Sub-pestañas de contenidos */
function showSubTab(subName){
  document.querySelectorAll('.adm-subcontent').forEach(function(el){
    el.classList.remove('active');
    el.style.display='none';
  });
  document.querySelectorAll('.adm-subtab-btn').forEach(function(el){
    el.classList.remove('active');
  });
  var sub = document.getElementById('sub-' + subName);
  if(sub){ sub.style.display='block'; sub.classList.add('active'); }
  var btn = document.querySelector('[data-sub="' + subName + '"]');
  if(btn){ btn.classList.add('active'); }
}

/* Toggle colapsable accesible */
function toggleElem(id){
  var el = document.getElementById(id);
  if(el){
    var isHidden = (el.style.display === 'none' || el.style.display === '');
    el.style.display = isHidden ? 'block' : 'none';
    if(isHidden){
      var firstInput = el.querySelector('input:not([type="hidden"]), select, textarea');
      if(firstInput){ try{ firstInput.focus(); }catch(e){} }
    }
  }
}

/* Toggle Sidebar móvil */
function toggleAdminSidebar(forceState){
  var sidebar = document.getElementById('admSidebar');
  var backdrop = document.getElementById('admSidebarBackdrop');
  var toggleBtn = document.getElementById('admMenuToggle');
  if(!sidebar || !backdrop) return;
  
  var isOpen = sidebar.classList.contains('open');
  var newState = (typeof forceState === 'boolean') ? forceState : !isOpen;
  
  if(newState){
    sidebar.classList.add('open');
    backdrop.classList.add('active');
    if(toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
  } else {
    sidebar.classList.remove('open');
    backdrop.classList.remove('active');
    if(toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
  }
}

/* Filtros en tiempo real */
function filtrarUsuarios(){
  var s = (document.getElementById('userSearch').value || '').toLowerCase().trim();
  var r = document.getElementById('rolFilter').value;
  var visible = 0;
  document.querySelectorAll('.user-row').forEach(function(row){
    var n = row.getAttribute('data-nombre') || '', e = row.getAttribute('data-email') || '', rol = row.getAttribute('data-rol') || '';
    var match = ((n.indexOf(s) !== -1 || e.indexOf(s) !== -1) && (!r || rol === r));
    row.style.display = match ? '' : 'none';
    if(match) visible++;
  });
  var counter = document.getElementById('userCountVisible');
  if(counter) counter.textContent = visible;
}

function filtrarInscripciones(){
  var s = (document.getElementById('inscSearch').value || '').toLowerCase().trim();
  var visible = 0;
  document.querySelectorAll('.insc-row').forEach(function(row){
    var e = row.getAttribute('data-estudiante') || '', m = row.getAttribute('data-materia') || '';
    var match = (e.indexOf(s) !== -1 || m.indexOf(s) !== -1);
    row.style.display = match ? '' : 'none';
    if(match) visible++;
  });
  var counter = document.getElementById('inscCountVisible');
  if(counter) counter.textContent = visible;
}

function filtrarProgreso(){
  var s = (document.getElementById('progSearch').value || '').toLowerCase().trim();
  var visible = 0;
  document.querySelectorAll('.prog-row').forEach(function(row){
    var e = row.getAttribute('data-estudiante') || '', c = row.getAttribute('data-curso') || '';
    var match = (e.indexOf(s) !== -1 || c.indexOf(s) !== -1);
    row.style.display = match ? '' : 'none';
    if(match) visible++;
  });
  var counter = document.getElementById('progCountVisible');
  if(counter) counter.textContent = visible;
}

/* Gestión de Tema Visual */
function setAdminTheme(theme){
  if(theme === 'emerald'){
    document.documentElement.removeAttribute('data-theme');
  } else {
    document.documentElement.setAttribute('data-theme', theme);
  }
  try{ localStorage.setItem('adm_theme', theme); }catch(e){}
}
(function(){
  try{
    var saved = localStorage.getItem('adm_theme') || 'emerald';
    setAdminTheme(saved);
  }catch(e){}
})();

/* Cerrar sesión */
function adminConfirmarCerrarSesion() {
  return new Promise(function (resolve) {
    var overlay = document.createElement('div');
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.style.cssText = 'position:fixed;inset:0;background:rgba(3,24,16,0.55);display:flex;align-items:center;justify-content:center;z-index:100000;padding:20px;';
    overlay.innerHTML =
      '<div style="background:#fff;border-radius:18px;max-width:400px;width:100%;padding:28px 26px;box-shadow:0 18px 50px rgba(0,0,0,0.25);text-align:center;font-family:inherit;">' +
        '<div style="width:64px;height:64px;margin:0 auto 16px;border-radius:50%;background:#fee2e2;color:#dc2626;display:flex;align-items:center;justify-content:center;font-size:28px;"><i class="fi fi-rr-sign-out-alt"></i></div>' +
        '<h3 style="margin:0 0 8px;font-size:22px;font-weight:800;color:#06402d;">&iquest;Cerrar sesi&oacute;n?</h3>' +
        '<p style="margin:0 0 24px;font-size:15.5px;color:#64748b;line-height:1.5;">&iquest;Seguro que deseas salir de tu cuenta?</p>' +
        '<div style="display:flex;gap:12px;justify-content:center;">' +
          '<button type="button" data-accion="cancelar" style="flex:1;padding:12px 18px;border-radius:12px;border:1.5px solid #cbd5e1;background:#f8fafc;color:#334155;font-weight:700;font-size:15.5px;cursor:pointer;">Cancelar</button>' +
          '<button type="button" data-accion="cerrar" style="flex:1;padding:12px 18px;border-radius:12px;border:none;background:#dc2626;color:#fff;font-weight:700;font-size:15.5px;cursor:pointer;">Cerrar sesi&oacute;n</button>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);
    function cerrar(valor) {
      if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
      document.removeEventListener('keydown', onKey);
      resolve(valor);
    }
    function onKey(ev) { if (ev.key === 'Escape') cerrar(false); }
    overlay.addEventListener('click', function (ev) {
      var btn = ev.target.closest ? ev.target.closest('[data-accion]') : null;
      if (btn) { cerrar(btn.getAttribute('data-accion') === 'cerrar'); return; }
      if (ev.target === overlay) cerrar(false);
    });
    document.addEventListener('keydown', onKey);
  });
}

async function adminLogout(){
  if(!(await adminConfirmarCerrarSesion())) return;
  try{ localStorage.removeItem('edu_fin_session'); }catch(e){}
  fetch('api/index.php?endpoint=logout', {method:'POST', credentials:'include'}).finally(function(){
    window.location.href = 'index.php';
  });
}

/* Inicialización al cargar la página */
document.addEventListener('DOMContentLoaded', function(){
  var p = new URLSearchParams(window.location.search);
  var t = p.get('tab');
  var sec = p.get('sec');
  var validTabs = ['dashboard','contenido','inscripciones','progreso','logros','usuarios','membresias','auditoria','config'];
  showAdminTab(validTabs.indexOf(t) !== -1 ? t : 'dashboard');
  if(sec){ showSubTab(sec); }

  // Atajo de teclado: Escape cierra la barra lateral en móviles
  document.addEventListener('keydown', function(ev){
    if(ev.key === 'Escape'){
      toggleAdminSidebar(false);
    }
  });
});
</script>
