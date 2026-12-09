<?php
/**
 * Vista: Aula Virtual
 * Contenido migrado desde aula-demo.html (legacy/html).
 * Variables: $pageTitle, $pageCss, $bodyClass, $user, $esDemo
 */
$esDemo = !empty($esDemo);
$cursoDemoId = isset($cursoDemoId) ? (int)$cursoDemoId : 1;
$leccionesDemoIds = isset($leccionesDemoIds) && is_array($leccionesDemoIds)
    ? array_values(array_map('intval', $leccionesDemoIds))
    : [];
$unidadesPagadas = isset($unidadesPagadas) && is_array($unidadesPagadas)
    ? array_values(array_unique(array_map('intval', $unidadesPagadas)))
    : [];
$unidadesVisibles = [1];
foreach ($unidadesPagadas as $up) {
    $up = (int)$up;
    if ($up >= 1 && $up <= 12) $unidadesVisibles[] = $up;
}
$unidadesVisibles = array_values(array_unique($unidadesVisibles));
sort($unidadesVisibles);

$reqUnidad = (int)($_GET['unidad'] ?? $_GET['curso_id'] ?? $_GET['curso'] ?? 1);
if ($esDemo || $reqUnidad < 1 || $reqUnidad > 12 || !in_array($reqUnidad, $unidadesVisibles, true)) {
    $unidadActiva = 1;
} else {
    $unidadActiva = $reqUnidad;
}

$reqLeccion = (int)($_GET['leccion'] ?? 0);
$minLeccionUnidad = ($unidadActiva - 1) * 8 + 1;
$maxLeccionUnidad = $unidadActiva * 8;
$leccionInicial = ($reqLeccion >= $minLeccionUnidad && $reqLeccion <= $maxLeccionUnidad)
    ? $reqLeccion
    : $minLeccionUnidad;

$semestresAula = [
    1 => ['titulo' => 'Semestre 1 · Básico', 'subtitulo' => 'U1–U4'],
    2 => ['titulo' => 'Semestre 2 · Intermedio', 'subtitulo' => 'U5–U8'],
    3 => ['titulo' => 'Semestre 3 · Avanzado', 'subtitulo' => 'U9–U12'],
];

$unidadesAula = [
    1 => [
        'id' => 1, 'semestre' => 1, 'icono' => 'fi-rr-book-open-cover',
        'titulo' => 'Unidad 1: Psicología y hábitos financieros',
        'videoUrl' => 'https://www.youtube.com/embed/WF6qLnuh4EA',
        'book' => 'La psicología del dinero', 'author' => 'Morgan Housel',
        'lecciones' => [
            1 => 'Diagnóstico de tu dinero',
            2 => 'Fugas de capital y micro-gastos hormiga',
            3 => 'La Regla 50/30/20 simplificada',
            4 => 'Método anti-deuda acelerado',
            5 => 'Págate primero y colchón de emergencia',
            6 => 'Presupuesto base cero',
            7 => 'Aprende a ahorrar: CETES e interés compuesto',
            8 => 'Tu libertad financiera con hábitos sólidos',
        ],
    ],
    2 => [
        'id' => 2, 'semestre' => 1, 'icono' => 'fi-rr-money-bill-wave',
        'titulo' => 'Unidad 2: Aprende a gastar y no gastar de más',
        'videoUrl' => 'https://www.youtube.com/embed/zA67rkRiGXI',
        'book' => 'Tu dinero o tu vida', 'author' => 'Vicki Robin y Joe Dominguez',
        'lecciones' => [
            9  => 'Cómo leer tu estado de cuenta sin emociones',
            10 => 'Gastos fijos vs variables: encuentra tu margen',
            11 => 'Presupuesto base cero paso a paso',
            12 => 'La regla 50/30/20 aplicada a tu ingreso real',
            13 => 'Suscripciones y las 7 fugas invisibles de tu quincena',
            14 => 'Compras por impulso y costo de oportunidad',
            15 => 'Cómo negociar compras y evitar meses sin intereses',
            16 => 'Auditoría mensual y ajuste de tu presupuesto',
        ],
    ],
    3 => [
        'id' => 3, 'semestre' => 1, 'icono' => 'fi-rr-flame',
        'titulo' => 'Unidad 3: No pidas préstamos: sal de tus deudas',
        'videoUrl' => 'https://www.youtube.com/embed/JGwWNGJdvx8',
        'book' => 'The Total Money Makeover', 'author' => 'Dave Ramsey',
        'lecciones' => [
            17 => 'El costo real del CAT y las tasas de interés',
            18 => 'Deuda buena vs deuda mala: criterios claros',
            19 => 'Inventario total de deudas y diagnóstico',
            20 => 'Método bola de nieve paso a paso',
            21 => 'Método avalancha: ahorra en intereses',
            22 => 'Tarjetas de crédito: paga siempre el total',
            23 => 'Renegociación de deudas sin quitas destructivas',
            24 => 'Vida libre de préstamos: protege tu flujo mensual',
        ],
    ],
    4 => [
        'id' => 4, 'semestre' => 1, 'icono' => 'fi-rr-shield-check',
        'titulo' => 'Unidad 4: Aprende a ahorrar y crea tu fondo de emergencia',
        'videoUrl' => 'https://www.youtube.com/embed/9xHOEs6WtaM',
        'book' => 'El hombre más rico de Babilonia', 'author' => 'George S. Clason',
        'lecciones' => [
            25 => 'Págate primero: el principio del 10%',
            26 => 'Cálculo exacto de tu fondo de paz mental',
            27 => 'Liquidez vs rendimiento: dónde guardar tu fondo',
            28 => 'Cuentas de ahorro y pagarés regulados en México',
            29 => 'Cómo automatizar tu ahorro cada quincena',
            30 => 'Estrategias antibloqueo para no tocar tu fondo',
            31 => 'Cuándo usar tu fondo de emergencia y cómo reponerlo',
            32 => 'Plan de ahorro progresivo a 6 meses',
        ],
    ],
    5 => [
        'id' => 5, 'semestre' => 2, 'icono' => 'fi-rr-credit-card',
        'titulo' => 'Unidad 5: Crédito bancario y Buró: negocia como un experto',
        'videoUrl' => 'https://www.youtube.com/embed/LK7qEnwi_R0',
        'book' => 'Guía para entender tu Buró de Crédito', 'author' => 'Círculo de Crédito',
        'lecciones' => [
            33 => 'Cómo funciona el Buró de Crédito y tu score',
            34 => 'Factores que suben o bajan tu puntaje crediticio',
            35 => 'Lectura profesional de tu reporte de crédito especial',
            36 => 'Uso estratégico de líneas de crédito y porcentaje de uso',
            37 => 'Cómo negociar tasas, anualidades y comisiones bancarias',
            38 => 'Consolidación y reestructura responsable de créditos',
            39 => 'Errores, aclaraciones y prevención de fraudes',
            40 => 'Crédito hipotecario y automotriz sin sobreendeudarte',
        ],
    ],
    6 => [
        'id' => 6, 'semestre' => 2, 'icono' => 'fi-rr-tools',
        'titulo' => 'Unidad 6: Materiales y herramientas digitales',
        'videoUrl' => 'https://www.youtube.com/embed/Ct8Gxo8StBU',
        'book' => 'Excel para finanzas personales', 'author' => 'María del Carmen Ruiz',
        'lecciones' => [
            41 => 'Plantilla maestra de presupuesto en Excel desde cero',
            42 => 'Google Sheets automatizado para control diario',
            43 => 'Tablero de flujo de caja e indicadores personales',
            44 => 'Calculadoras de amortización de deudas',
            45 => 'Apps de finanzas personales y fintech en México',
            46 => 'Alertas bancarias, reglas y automatización de pagos',
            47 => 'Seguridad digital y protección de tus cuentas',
            48 => 'Rutina semanal de 15 minutos con tu sistema digital',
        ],
    ],
    7 => [
        'id' => 7, 'semestre' => 2, 'icono' => 'fi-rr-chart-line-up',
        'titulo' => 'Unidad 7: Estrategias de inversión y renta fija',
        'videoUrl' => 'https://www.youtube.com/embed/hT_nvWreIhg',
        'book' => 'Guía del inversionista en CETES Directo', 'author' => 'Gobierno de México',
        'lecciones' => [
            49 => 'Valor del dinero en el tiempo e inflación real',
            50 => 'CETES Directo: cómo empezar desde $100 MXN',
            51 => 'Plazos en CETES (28, 91, 182 y 364 días) y liquidez',
            52 => 'BONDDIA, Bonos M y Udibonos explicados fácil',
            53 => 'SOFIPOs y pagarés bancarios: riesgos y seguro PROSOFIPO',
            54 => 'Interés compuesto aplicado a metas de mediano plazo',
            55 => 'Impuestos y retenciones en instrumentos de renta fija',
            56 => 'Escalera de vencimientos para ingresos periódicos',
        ],
    ],
    8 => [
        'id' => 8, 'semestre' => 2, 'icono' => 'fi-rr-chart-histogram',
        'titulo' => 'Unidad 8: Fondos indexados y renta variable',
        'videoUrl' => 'https://www.youtube.com/embed/fUr4GVauePo',
        'book' => 'El pequeño libro para invertir con sentido común', 'author' => 'John C. Bogle',
        'lecciones' => [
            57 => 'Cómo funciona la bolsa de valores sin mitos',
            58 => 'Acciones, fondos activos vs ETFs indexados',
            59 => 'Invertir en el S&P 500 y mercados globales desde México',
            60 => 'Dollar Cost Averaging (DCA): constancia sobre timing',
            61 => 'Perfil de riesgo y horizonte temporal de inversión',
            62 => 'Comisiones, spreads y reinversión de dividendos',
            63 => 'Cómo elegir casa de bolsa regulada (CNBV)',
            64 => 'Construye y balancea tu portafolio diversificado',
        ],
    ],
    9 => [
        'id' => 9, 'semestre' => 3, 'icono' => 'fi-rr-bank',
        'titulo' => 'Unidad 9: Protección patrimonial e impuestos',
        'videoUrl' => 'https://www.youtube.com/embed/QH2-TGUlwu4',
        'book' => 'Planeación fiscal para personas físicas', 'author' => 'IMCP',
        'lecciones' => [
            65 => 'Seguros indispensables: gastos médicos mayores y vida',
            66 => 'Cómo elegir deducible, coaseguro y suma asegurada',
            67 => 'Regímenes fiscales en México y obligaciones ante el SAT',
            68 => 'Deducciones personales para recuperar saldo a favor',
            69 => 'Plan Personal de Retiro (PPR) y beneficios fiscales',
            70 => 'AFORE, aportaciones voluntarias y retiro digno',
            71 => 'Organización de facturas, CFDI y declaración anual',
            72 => 'Blindaje patrimonial y prevención de riesgos legales',
        ],
    ],
    10 => [
        'id' => 10, 'semestre' => 3, 'icono' => 'fi-rr-bulb',
        'titulo' => 'Unidad 10: Emprendimiento y modelos de negocio',
        'videoUrl' => 'https://www.youtube.com/embed/SqcY0GlETPk',
        'book' => 'El método Lean Startup', 'author' => 'Eric Ries',
        'lecciones' => [
            73 => 'Cómo validar una idea de negocio con bajo capital',
            74 => 'Lienzo Canvas y propuesta de valor rentable',
            75 => 'Separar finanzas personales de las del negocio',
            76 => 'Flujo de caja, punto de equilibrio y capital de trabajo',
            77 => 'Estrategias de pricing: costos, márgenes y valor',
            78 => 'Ventas recurrentes y diversificación de ingresos',
            79 => 'Financiamiento responsable para crecer sin ahogarte',
            80 => 'Sistemas y delegación para escalar tus ingresos',
        ],
    ],
    11 => [
        'id' => 11, 'semestre' => 3, 'icono' => 'fi-rr-building',
        'titulo' => 'Unidad 11: Inversión inmobiliaria y FIBRAs',
        'videoUrl' => 'https://www.youtube.com/embed/WI5NKIe0DBk',
        'book' => 'El ABC de la inversión en bienes raíces', 'author' => 'Ken McElroy',
        'lecciones' => [
            81 => 'Comprar vs rentar: decide con números reales',
            82 => 'FIBRAs en México: bienes raíces desde poco capital',
            83 => 'Cómo analizar distribuciones, ocupación y CAP rate',
            84 => 'Rentas tradicionales vs rentas temporales',
            85 => 'Enganche, crédito hipotecario y tabla de amortización',
            86 => 'Costos ocultos: escrituración, mantenimiento y vacancia',
            87 => 'Plusvalía vs flujo mensual: define tu objetivo',
            88 => 'Evaluación integral de un proyecto inmobiliario',
        ],
    ],
    12 => [
        'id' => 12, 'semestre' => 3, 'icono' => 'fi-rr-trophy',
        'titulo' => 'Unidad 12: Independencia y legado financiero',
        'videoUrl' => 'https://www.youtube.com/embed/15RJzvoS2nc',
        'book' => 'La bolsa o la vida', 'author' => 'Vicki Robin y Joe Dominguez',
        'lecciones' => [
            89 => 'Qué es la independencia financiera y cómo medirla',
            90 => 'La regla del 4% y el cálculo de tu número mágico',
            91 => 'Portafolio todo terreno (All-Weather) para preservar capital',
            92 => 'Estrategias de retiro sostenible sin agotar tu patrimonio',
            93 => 'Ingresos pasivos: dividendos, rentas e intereses',
            94 => 'Plan financiero integral a 10 y 20 años',
            95 => 'Educación financiera familiar, testamento y sucesión',
            96 => 'Proyecto final: tu hoja de ruta de libertad financiera',
        ],
    ],
];
?>
<?php if (!$esDemo): ?>
<!-- ============================================================
     SIDEBAR LATERAL IZQUIERDA (MENÚ PRINCIPAL)
     ============================================================ -->
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<!-- Backdrop para cerrar sidebar en responsive -->
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar(false)"></div>
<?php endif; ?>

  <div class="main-wrapper" id="mainWrapper">

  <!-- Barra superior del estudiante -->
  <div class="logged-topbar">
    <div class="logged-topbar-left">
      <?php if (!$esDemo): ?>
      <button class="btn-sidebar-toggle" onclick="toggleSidebar()" aria-label="Abrir menú lateral"><i class="fi fi-rr-menu-burger"></i></button>
      <?php endif; ?>
      <div style="display: flex; align-items: center; gap: 10px;">
        <svg viewBox="0 0 240 210" xmlns="http://www.w3.org/2000/svg" style="width: 28px; height: 24px; flex-shrink: 0;" role="img" aria-label="Logo Sombrero de Graduación con Libros">
          <g>
            <rect x="26" y="162" width="188" height="30" rx="8" fill="#fabb15"/>
            <rect x="34" y="168" width="172" height="18" rx="4" fill="#fff6dd"/>
            <rect x="26" y="162" width="26" height="30" rx="8" fill="#e09800"/>
            <rect x="42" y="128" width="156" height="30" rx="8" fill="#cbf63e" transform="rotate(-2 120 143)"/>
            <rect x="50" y="134" width="140" height="18" rx="4" fill="#f2ffcd" transform="rotate(-2 120 143)"/>
            <rect x="42" y="128" width="26" height="30" rx="8" fill="#a9cf1e" transform="rotate(-2 120 143)"/>
            <rect x="58" y="94" width="124" height="30" rx="8" fill="#ffffff" transform="rotate(2 120 109)"/>
            <rect x="66" y="100" width="108" height="18" rx="4" fill="#d7f4e6" transform="rotate(2 120 109)"/>
            <rect x="58" y="94" width="26" height="30" rx="8" fill="#bce9d2" transform="rotate(2 120 109)"/>
          </g>
          <g>
            <path d="M88,66 L88,90 C88,106 152,106 152,90 L152,66 L120,82 Z" fill="#032d1f"/>
            <path d="M120,14 L216,58 L120,102 L24,58 Z" fill="#ffffff"/>
            <path d="M120,14 L216,58 L120,102 L24,58 Z" fill="none" stroke="#d7f4e6" stroke-width="3"/>
            <circle cx="120" cy="58" r="7" fill="#fabb15"/>
            <path d="M120,58 C160,58 196,60 204,62 L204,104" fill="none" stroke="#fabb15" stroke-width="5" stroke-linecap="round"/>
            <path d="M197,104 h14 l4,26 h-22 z" fill="#fabb15"/>
            <path d="M199,130 l1,14 M204,130 l0,14 M209,130 l-1,14" stroke="#fabb15" stroke-width="4" stroke-linecap="round"/>
          </g>
        </svg>
        <div class="page-current-title" id="pageCurrentTitle"><?= $esDemo ? 'Unidad 1' : 'Aula Virtual' ?></div>
      </div>
    </div>
    <div class="logged-topbar-right">
      <?php if ($esDemo): ?>
        <a href="index.php?page=home&skip_splash=1" class="demo-login-btn">
          <i class="fi fi-rr-home"></i>
          <span>Inicio</span>
        </a>
      <?php else: ?>
        <span class="topbar-greeting">Hola, <strong id="topbarUserName">Estudiante</strong></span>
      <?php endif; ?>
    </div>
  </div>


  <!-- HEADER INDIVIDUAL DEL AULA -->
  <header class="site-header">
    <div class="container nav-wrap">
      <a href="index.php?page=home&skip_splash=1" class="brand-logo">
        <svg viewBox="0 0 240 210" width="32" height="28" role="img" aria-label="Logo Sombrero de Graduación con Libros">
          <g>
            <rect x="26" y="162" width="188" height="30" rx="8" fill="#F5B800"/>
            <rect x="34" y="168" width="172" height="18" rx="4" fill="#fff6dd"/>
            <rect x="42" y="128" width="156" height="30" rx="8" fill="#28C76F" transform="rotate(-2 120 143)"/>
            <rect x="58" y="94" width="124" height="30" rx="8" fill="#ffffff" transform="rotate(2 120 109)"/>
          </g>
          <g>
            <path d="M88,66 L88,90 C88,106 152,106 152,90 L152,66 L120,82 Z" fill="#032d1f"/>
            <path d="M120,14 L216,58 L120,102 L24,58 Z" fill="#ffffff"/>
            <circle cx="120" cy="58" r="7" fill="#F5B800"/>
          </g>
        </svg>
        <span>Educación <strong>Financiera</strong></span>
      </a>
    </div>
  </header>

  <!-- BARRITA DE ESTADO DE AVANCE -->
  <?php
    $infoUnidadActiva = $unidadesAula[$unidadActiva] ?? $unidadesAula[1];
    $posUnidad = array_search($unidadActiva, $unidadesVisibles, true);
    $unidadPrev = ($posUnidad !== false && $posUnidad > 0) ? $unidadesVisibles[$posUnidad - 1] : null;
    $unidadNext = ($posUnidad !== false && $posUnidad < count($unidadesVisibles) - 1) ? $unidadesVisibles[$posUnidad + 1] : null;
  ?>
  <aside class="demo-progress-bar-strip">
    <div class="container progress-strip-inner">
      <div class="progress-strip-info">
        <span><i class="fi fi-rr-book-open-cover" style="margin-right:5px;"></i> <strong id="stripUnitName"><?= htmlspecialchars($infoUnidadActiva['titulo']) ?></strong></span>
      </div>
      <?php if (!$esDemo && count($unidadesVisibles) > 1): ?>
      <div class="aula-unit-switcher">
        <?php if ($unidadPrev !== null): ?>
          <a href="index.php?page=aula&unidad=<?= (int)$unidadPrev ?>" class="aula-unit-nav-btn" title="Ir a Unidad <?= (int)$unidadPrev ?>">← U<?= (int)$unidadPrev ?></a>
        <?php endif; ?>
        <select class="aula-unit-select" aria-label="Seleccionar unidad" onchange="if(this.value) window.location.href='index.php?page=aula&unidad=' + this.value;">
          <?php foreach ($semestresAula as $sId => $sInfo): ?>
            <?php
              $uSem = array_filter($unidadesAula, fn($u) => (int)$u['semestre'] === (int)$sId && in_array((int)$u['id'], $unidadesVisibles, true));
              if (empty($uSem)) continue;
            ?>
            <optgroup label="<?= htmlspecialchars($sInfo['titulo']) ?>">
              <?php foreach ($uSem as $uOpt): ?>
                <option value="<?= (int)$uOpt['id'] ?>" <?= (int)$uOpt['id'] === $unidadActiva ? 'selected' : '' ?>>
                  <?= htmlspecialchars($uOpt['titulo']) ?>
                </option>
              <?php endforeach; ?>
            </optgroup>
          <?php endforeach; ?>
        </select>
        <?php if ($unidadNext !== null): ?>
          <a href="index.php?page=aula&unidad=<?= (int)$unidadNext ?>" class="aula-unit-nav-btn" title="Ir a Unidad <?= (int)$unidadNext ?>">U<?= (int)$unidadNext ?> →</a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </aside>

  <!-- CONTENIDO PRINCIPAL DEL AULA -->
  <main class="classroom-main">
    <div class="container">
      <div class="curriculum-layout">

        <!-- COLUMNA IZQUIERDA: TEMARIO DE LA UNIDAD ACTUAL -->
        <div class="course-menu-card">
          <div class="menu-card-header">
            <h3>
              <span>Temario</span>
              <span class="status-tag" id="menuStatusTag">Unidad <?= (int)$unidadActiva ?></span>
            </h3>
          </div>

          <?php
            $semActId = (int)$infoUnidadActiva['semestre'];
            $semActInfo = $semestresAula[$semActId] ?? ['titulo' => 'Semestre ' . $semActId, 'subtitulo' => ''];
            $uId = (int)$infoUnidadActiva['id'];
          ?>
          <div class="semester-divider-bar">
            <strong><?= htmlspecialchars($semActInfo['titulo']) ?></strong>
            <span><?= htmlspecialchars($semActInfo['subtitulo']) ?></span>
          </div>
          <div class="unit-accordion" id="unitAccordion<?= $uId ?>">
            <div class="unit-title-bar unit-active" id="unitBar<?= $uId ?>" onclick="toggleUnit('unit<?= $uId ?>')">
              <span><i class="fi <?= htmlspecialchars($infoUnidadActiva['icono']) ?>" style="margin-right:6px;"></i> <?= htmlspecialchars($infoUnidadActiva['titulo']) ?></span>
              <span class="unit-badge badge-open"><?= $uId === 1 ? 'Gratis' : 'Activa' ?></span>
            </div>
            <ul class="lesson-list" id="unit<?= $uId ?>List">
              <?php foreach ($infoUnidadActiva['lecciones'] as $lId => $lTitle): ?>
                <li class="lesson-item<?= (int)$lId === $leccionInicial ? ' active' : '' ?>" id="itemLesson<?= (int)$lId ?>" onclick="selectLesson(<?= (int)$lId ?>)"><div class="lesson-info"><span class="lesson-icon"><i class="fi fi-rr-play-alt"></i></span><span><?= (int)$lId ?>. <?= htmlspecialchars($lTitle) ?></span></div><span class="lesson-status" style="color: var(--verde-claro);"></span></li>
              <?php endforeach; ?>
            </ul>
          </div>

        </div>

        <!-- COLUMNA DERECHA: REPRODUCTOR DE LA LECCIÓN -->
        <div class="lesson-player-card">
          
          <div class="lesson-player-header">
            <span class="lesson-meta-tag" id="lessonTag">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
              <span id="lessonTagText">Lección 1 de 8</span>
            </span>
            <span style="font-size: 15px; color: var(--gris-medio);" id="lessonDuration">12 min</span>
          </div>

          <h3 class="lesson-title" id="playerTitle">1. Diagnóstico de tu dinero: ¿A dónde se va lo que ganas?</h3>

          <!-- TABS DE RECURSOS DE LA LECCIÓN -->
          <div class="lesson-content-tabs">
            <button type="button" class="lesson-tab-btn active" id="btnTabVideo" onclick="switchLessonTab('video')">
              <i class="fi fi-rr-play-alt" style="margin-right:5px;"></i> Video
            </button>
            <button type="button" class="lesson-tab-btn" id="btnTabEjercicio" onclick="switchLessonTab('ejercicio')">
              <i class="fi fi-rr-edit" style="margin-right:5px;"></i> Ejercicio
            </button>
            <button type="button" class="lesson-tab-btn" id="btnTabAudio" onclick="switchLessonTab('audio')">
              <i class="fi fi-rr-headphones" style="margin-right:5px;"></i> Audio
            </button>
            <button type="button" class="lesson-tab-btn" id="btnTabLibro" onclick="switchLessonTab('libro')">
              <i class="fi fi-rr-book-alt" style="margin-right:5px;"></i> Lectura
            </button>
            <button type="button" class="lesson-tab-btn" id="btnTabTexto" onclick="switchLessonTab('texto')">
              <i class="fi fi-rr-document" style="margin-right:5px;"></i> Resumen
            </button>
          </div>

          <!-- PANE: VIDEO REAL CON CUESTIONARIO INTERACTIVO EN TIEMPO REAL -->
          <div class="lesson-tab-pane active" id="paneVideo" style="display: block;">
            <div class="video-player-wrapper" id="videoWrapper">
              <iframe id="lessonVideoIframe" src="https://www.youtube.com/embed/WF6qLnuh4EA?enablejsapi=1&rel=0&modestbranding=1" title="Video de la Lección" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
              
              <!-- OVERLAY DEL CUESTIONARIO SOBRE EL VIDEO -->
              <div class="vquiz-overlay" id="videoQuizOverlay" aria-modal="true" role="dialog">
                <div class="vquiz-card">
                  <div class="vquiz-header">
                    <span class="vquiz-badge-time" id="vquizTimeBadge"><i class="fi fi-rr-clock"></i> Minuto 0:30</span>
                    <span class="vquiz-badge-step" id="vquizStepBadge">Pregunta 1 de 3</span>
                  </div>
                  <h4 class="vquiz-question-title" id="vquizTitle">Pregunta de comprensión</h4>
                  <p class="vquiz-question-desc" id="vquizDesc">El video se ha pausado para validar tu comprensión antes de continuar.</p>
                  
                  <div class="vquiz-options-list" id="vquizOptionsContainer"></div>

                  <div class="vquiz-feedback" id="vquizFeedback"></div>

                  <div class="vquiz-actions">
                    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                      <button type="button" class="vquiz-btn-submit" id="vquizBtnSubmit" onclick="checkVideoQuestion()">
                        <i class="fi fi-rr-check"></i> Comprobar respuesta
                      </button>
                      <button type="button" class="vquiz-btn-continue" id="vquizBtnContinue" onclick="resumeVideoAfterQuiz()">
                        <i class="fi fi-rr-play"></i> Continuar clase
                      </button>
                      <button type="button" class="vquiz-btn-rewind" id="vquizBtnRewind" onclick="rewindVideoSegment()">
                        <i class="fi fi-rr-rewind"></i> Repasar (-15s)
                      </button>
                    </div>
                    <button type="button" class="vquiz-btn-skip" onclick="skipVideoQuestion()" title="Continuar el video sin responder">
                      Saltar por ahora →
                    </button>
                  </div>
                </div>
              </div>
            </div>

            
            <!-- ENLACE EXTERNO PARA VER EN YOUTUBE EN OTRA PESTAÑA -->
            <div class="video-ext-bar" id="videoExtBar" style="display: flex; justify-content: flex-end; align-items: center; margin: 10px 0 14px;">
              <a id="btnExternalVideo" href="https://youtu.be/SkHPWkxzE7o?si=AA9chSyG1lcZaSrY" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; background: #dc2626; color: #ffffff; text-decoration: none; padding: 8px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 700;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                <span>Ver en YouTube (otra pestaña) ↗</span>
              </a>
            </div>

            <div style="display:none" aria-hidden="true">
              <input type="checkbox" id="vquizAutoPauseToggle" checked onchange="toggleAutoPause(this.checked)">
              <span id="vquizScorePill"><span id="vquizScoreText"></span></span>
              <div id="vquizChipsContainer"></div>
            </div>
          </div>

          <!-- PANE: EJERCICIO PRÁCTICO -->
          <div class="lesson-tab-pane" id="paneEjercicio" style="display: none;">
            <div class="exercise-box exercise-interactive">
              <div class="exercise-topbar">
                <span class="exercise-tag" id="exerciseTag"><i class="fi fi-rr-edit" style="margin-right:4px;"></i> Ejercicio práctico</span>
                <div class="exercise-progress-meta">
                  <span id="exerciseStepLabel" style="display:none;">1/1</span>
                  <span id="exerciseScoreLabel">0 pts</span>
                </div>
              </div>
              <div class="exercise-progress-track"><div class="exercise-progress-fill" id="exerciseProgressFill"></div></div>
              <h4 class="exercise-title" id="exerciseTitle">Ejercicio interactivo</h4>
              <p class="exercise-desc" id="exerciseDesc">Elige una opción para continuar.</p>

              <div id="exerciseOptionsContainer" class="exercise-options"></div>

              <div id="exerciseFeedback" class="exercise-feedback" style="display:none;"></div>

              <div class="exercise-actions" style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:18px; flex-wrap:wrap;">
                <button type="button" id="btnPrevExercise" onclick="prevExerciseStep()" class="exercise-btn" style="display:none; background:#f1f5f9; color:#334155; border:1.5px solid #cbd5e1; padding:12px 22px; border-radius:12px; font-weight:700; font-size:15px; align-items:center; gap:6px; cursor:pointer; transition:all .2s ease;">
                  ← Atrás
                </button>
                <div style="display:flex; align-items:center; gap:10px; margin-left:auto;">
                  <button type="button" id="btnRetryExercise" onclick="retryExercise()" class="exercise-btn" style="display:none; background:#f8fafc; color:#64748b; border:1.5px solid #e2e8f0; padding:11px 18px; border-radius:12px; font-weight:700; font-size:14px; box-shadow:none; cursor:pointer;">
                    <i class="fi fi-rr-refresh"></i> Reintentar
                  </button>
                  <button type="button" id="btnNextExercise" onclick="nextExerciseStep()" class="exercise-btn" style="display:none; background:linear-gradient(135deg,#0ea5e9,#2563eb); color:#fff; border:none; padding:12px 24px; border-radius:12px; font-weight:700; font-size:15px; box-shadow:0 8px 18px rgba(37,99,235,.28); align-items:center; gap:6px; cursor:pointer; transition:all .2s ease;">
                    Continuar →
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- PANE: AUDIO PODCAST -->
          <div class="lesson-tab-pane" id="paneAudio" style="display: none;">
            <div class="audio-player-box">
              <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px;">
                <div style="width: 44px; height: 44px; border-radius: 50%; background: var(--amarillo-dorado); display: grid; place-items: center; font-size: 22.5px; color: #06402d; font-size: 20px;"><i class="fi fi-rr-headphones"></i></div>
                <div>
                  <h4 style="font-size: 18px; margin: 0; font-weight: 700;" id="audioTitle">Episodio de Audio</h4>
                  <span style="font-size: 14px; opacity: 0.8;" id="audioDuration">Duración: 18 min</span>
                </div>
              </div>
              <p style="font-size: 15px; opacity: 0.9; line-height: 1.5; margin-bottom: 16px;" id="audioDesc">
                Escucha este episodio especial mientras manejas, haces ejercicio o descansas.
              </p>
              <div style="background: rgba(255,255,255,0.12); padding: 12px 16px; border-radius: 10px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                <button type="button" id="btnPlayAudio" onclick="togglePlayAudioDemo(this)" style="background: var(--verde-claro); color: white; border: none; padding: 8px 18px; border-radius: 999px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                  <i class="fi fi-rr-play"></i> Reproducir episodio
                </button>
                <span id="audioTimeDisplay" style="font-size: 14px; opacity: 0.95; font-variant-numeric: tabular-nums;"><i class="fi fi-rr-clock"></i> 00:00 / 00:00</span>
              </div>
            </div>
          </div>

                    <!-- PANE: LECTURA Y LIBRO -->
          <div class="lesson-tab-pane" id="paneLibro" style="display: none;">
            <div class="book-download-card" style="margin-bottom:14px;">
              <div style="display: flex; align-items: flex-start; gap: 14px;">
                <div style="font-size: 34px; display:flex; align-items:center; color: var(--verde-principal);"><i class="fi fi-rr-book-alt"></i></div>
                <div>
                  <span style="font-size: 11.5px; font-weight: 700; background: #fef08a; color: #854d0e; padding: 2px 8px; border-radius: 999px;">LECTURA RECOMENDADA</span>
                  <h4 style="font-size: 18px; font-weight: 700; color: var(--gris-oscuro); margin: 6px 0 4px;" id="bookTitle">Libro Recomendado</h4>
                  <p style="font-size: 14.5px; color: var(--gris-medio); margin: 0 0 6px;" id="bookAuthor">Autor</p>
                  <p style="font-size: 15px; color: var(--gris-oscuro); margin: 0;" id="bookDesc">Descripción del material</p>
                </div>
              </div>
              <div style="display:flex;gap:8px;flex-wrap:wrap;flex-shrink:0;">
                <button type="button" onclick="openBookInNewTab()" style="background: var(--verde-principal); color: white; border: none; padding: 10px 16px; border-radius: 8px; font-weight: 700; cursor: pointer;"><i class="fi fi-rr-expand"></i> Abrir</button>
                <button type="button" onclick="downloadBookDemo()" style="background:#fff; color:var(--verde-principal); border:1px solid #cbd5e1; padding:10px 16px; border-radius:8px; font-weight:700; cursor:pointer;"><i class="fi fi-rr-download"></i> Descargar</button>
              </div>
            </div>
            <div class="book-reader-shell">
              <div class="book-reader-bar"><span><i class="fi fi-rr-book-open-cover"></i> Lectura en el aula</span><button type="button" onclick="switchLessonTab('video')" style="background:#fff;border:1px solid #cbd5e1;color:#334155;padding:6px 12px;border-radius:8px;font-weight:700;cursor:pointer;font-size:13px;"><i class="fi fi-rr-arrow-left"></i> Volver al video</button></div>
              <iframe id="bookReaderFrame" class="book-reader-frame" title="Lectura de la lección"></iframe>
            </div>
          </div>

          <!-- PANE: TEXTO DE LA LECCIÓNÓN -->
          <div class="lesson-tab-pane" id="paneTexto" style="display: none;">
            <div class="lesson-body" id="playerBody">
              <!-- Se llena dinámicamente -->
            </div>
          </div>

          <!-- GATE DE REGISTRO EN LECCIÓN 4 -->
          <div class="gate-callout" id="registrationGate" style="display: none;">
            <div style="font-size: 34.5px; margin-bottom: 8px; color: #f59e0b; display:flex; justify-content:center;"><i class="fi fi-rr-gift"></i></div>
            <h4>¿Te gustó lo que aprendiste en estos 3 temas?</h4>
            <p>
              <strong>¡Inscríbete gratis!</strong> Crea tu cuenta en 10 segundos y desbloquea de inmediato <strong>tu primer mes del Nivel 1 (Básico)</strong> de la carrera de 18 meses, sin ningún costo ni tarjeta de crédito.
            </p>
            <button class="btn-unlock-unit" onclick="openFreeRegisterModal()">
              <i class="fi fi-rr-lock-open-alt"></i> Inscribirme Gratis y Liberar Nivel 1
            </button>
          </div>

          <!-- NAVEGACIÓN ENTRE LECCIONES -->
          <div class="lesson-nav-actions" id="playerNavActions">
            <button class="btn-step-prev" id="btnPrevLesson" onclick="stepLesson(-1)" disabled style="opacity: 0.5;">
              ← Anterior
            </button>
            <button class="btn-step-next" id="btnNextLesson" onclick="stepLesson(1)">
              <span>Siguiente</span>
              <span>→</span>
            </button>
          </div>

          <!-- BANNER AL COMPLETAR UNIDAD 1 (OPCIÓN 4: GUARDAR PROGRESO) -->
          <div class="finish-unit-banner" id="finishUnitBanner" style="display: none;">
            <div class="finish-unit-banner-content">
              <div class="finish-unit-badge" id="finishUnitBadge"><i class="fi fi-sr-sparkles"></i> Unidad 1 completada</div>
              <h4 id="finishUnitTitle">Continúa a la Unidad 2</h4>
              <p id="finishUnitBannerDesc">Crea tu cuenta y paga tu membresía para desbloquear la siguiente unidad.</p>
            </div>
            <button type="button" class="btn-goto-sub" id="finishUnitButton" onclick="onCompletarUnidadGratis()">
              <i class="fi fi-rr-disk"></i> Continuar →
            </button>
          </div>

          <div class="locked-lesson-overlay" id="lockedLessonOverlay" style="display: none;">
            <div class="locked-lesson-card">
              <div class="locked-lesson-icon"><i class="fi fi-sr-lock"></i></div>
              <h4 id="lockedLessonTitle">Unidad 2 bloqueada</h4>
              <p id="lockedLessonDesc">Solo la Unidad 1 es gratis. Paga tu membresía para desbloquear esta unidad.</p>
              <div class="locked-lesson-btn-group">
                <button type="button" class="btn-unlock-unit" id="btnUnlockModalTrigger" onclick="openSaveProgressModal('locked_unit2')">
                  <i class="fi fi-rr-trophy"></i> Desbloquear →
                </button>
                <button type="button" class="locked-back-btn" id="lockedBackBtn" onclick="selectLesson(8)">Volver</button>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>
  </main>

  <!-- ============================================================
       OPCIÓN 4: MODAL INTELIGENTE DE "GUARDAR TU PROGRESO"
       ============================================================ -->
  <div class="modal-backdrop" id="saveProgressModal" role="dialog" aria-modal="true" style="display: none;">
    <div class="modal-panel save-progress-panel">
      <button type="button" class="modal-close" onclick="closeSaveProgressModal()" aria-label="Cerrar"><i class="fi fi-rr-cross-small"></i></button>

      <!-- CABECERA DE CELEBRACIÓN -->
      <div class="save-progress-header">
        <div class="save-progress-trophy">
          <div class="trophy-circle"><i class="fi fi-sr-trophy-star"></i></div>
          <span class="confetti-dot dot-1"></span>
          <span class="confetti-dot dot-2"></span>
          <span class="confetti-dot dot-3"></span>
          <span class="confetti-dot dot-4"></span>
        </div>
        <div class="badge-completed-unit"><span id="saveProgressBadge">Unidad 1 completada</span></div>
        <h3 id="saveProgressTitle">¡Buen avance!</h3>
        <p id="saveProgressSubtitle">Crea tu cuenta o inicia sesión para continuar.</p>
      </div>

      <div id="saveProgressCreateAccountBar" style="display:none;"></div>

      <!-- ESTADO A: SI EL USUARIO YA TIENE SESIÓN INICIADA -->
      <div id="saveProgressLoggedInSection" style="display: none;">
        <div class="logged-save-box">
          <p class="logged-save-msg" id="loggedSaveMsg">
            Hola, <strong id="loggedSaveName">Estudiante</strong>. Tu avance está guardado.
          </p>
          <div id="membershipStatusBox" class="membership-status-box">
            <!-- Rellenado dinámicamente si tiene membresía o si necesita pagar membresía -->
          </div>
          <button type="button" class="btn-membership-action secondary" style="margin-top:12px;" onclick="cambiarCuentaDesdeModal()">
            <i class="fi fi-rr-user-add"></i> Crear otra cuenta
          </button>
        </div>
      </div>

      <!-- ESTADO B: SI EL USUARIO NO ESTÁ LOGUEADO (INVITADO) -->
      <div id="saveProgressGuestSection">
        <div style="display:flex;justify-content:center;gap:8px;flex-wrap:wrap;margin-bottom:12px;font-size:13px;font-weight:700;">
          <span style="background:#065f46;color:#ecfdf5;padding:5px 10px;border-radius:999px;">1. Cuenta</span>
          <span style="color:#64748b;">→</span>
          <span style="background:#f1f5f9;color:#475569;padding:5px 10px;border-radius:999px;">2. Membresía</span>
        </div>

        <!-- PESTAÑAS: CREAR CUENTA vs INICIAR SESIÓN -->
        <div class="save-tabs-nav">
          <button type="button" class="save-tab-btn active" id="tabBtnRegister" onclick="switchSaveProgressTab('register')">
            <i class="fi fi-rr-user-add"></i> Crear cuenta
          </button>
          <button type="button" class="save-tab-btn" id="tabBtnLogin" onclick="switchSaveProgressTab('login')">
            <i class="fi fi-rr-sign-in-alt"></i> Ya tengo cuenta
          </button>
        </div>

        <div id="saveProgressAlert" class="save-progress-alert" style="display: none;"></div>

        <!-- FORMULARIO DE REGISTRO RÁPIDO -->
        <form id="formSaveRegister" onsubmit="handleSaveProgressRegister(event)" class="save-flow-form">
          <div class="modal-form-group">
            <label for="saveRegName">Nombre completo</label>
            <input type="text" id="saveRegName" placeholder="Tu nombre y apellido" required autocomplete="name">
          </div>
          <div class="modal-form-group">
            <label for="saveRegEmail">Correo electrónico</label>
            <input type="email" id="saveRegEmail" placeholder="tucorreo@ejemplo.com" required autocomplete="email">
          </div>
          <div class="modal-form-group">
            <label for="saveRegPass">Contraseña</label>
            <div class="password-field">
              <input type="password" id="saveRegPass" minlength="8" placeholder="Mín. 8: minúsculas, números y símbolos" required autocomplete="new-password">
              <button type="button" class="btn-toggle-eye" onclick="togglePasswordVisibility('saveRegPass', this)" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
            <span class="input-hint">Mín. 8 caracteres: solo minúsculas, números y símbolos (sin mayúsculas).</span>
          </div>
          <button type="submit" class="btn-submit-save" id="btnSubmitRegister">Crear cuenta</button>
        </form>

        <!-- FORMULARIO DE INICIO DE SESIÓN -->
        <form id="formSaveLogin" onsubmit="handleSaveProgressLogin(event)" class="save-flow-form" style="display: none;">
          <div class="modal-form-group">
            <label for="saveLogEmail">Correo electrónico</label>
            <input type="email" id="saveLogEmail" placeholder="tucorreo@ejemplo.com" required autocomplete="email">
          </div>
          <div class="modal-form-group">
            <label for="saveLogPass">Contraseña</label>
            <div class="password-field">
              <input type="password" id="saveLogPass" placeholder="Tu contraseña" required autocomplete="current-password">
              <button type="button" class="btn-toggle-eye" onclick="togglePasswordVisibility('saveLogPass', this)" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>
          <button type="submit" class="btn-submit-save" id="btnSubmitLogin">Iniciar sesión y continuar</button>
          <div style="text-align: center; margin-top: 10px;">
            <a href="index.php?page=home#login" class="link-forgot-pass">¿Olvidaste tu contraseña?</a>
          </div>
        </form>

        <p class="save-modal-foot-note"><i class="fi fi-rr-shield-check"></i> Tu avance se guarda al crear la cuenta.</p>
      </div>

    </div>
  </div>

  <footer class="site-footer">
    <div class="container">
      <p><strong>Educación Financiera</strong> — Aula Virtual de Aprendizaje.</p>
    </div>
  </footer>

  <!-- YouTube IFrame Player API & jsPDF -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://www.youtube.com/iframe_api"></script>

  <script>
    const lessonsData = {
      1: {
        title: "1. Diagnóstico de tu dinero: ¿A dónde se va lo que ganas?",
        tag: "Lección 1 de 8 (Mes Gratis)",
        duration: "14 min",
        videoUrl: "https://www.youtube.com/embed/WF6qLnuh4EA",
        videoCheckpoints: [
          {
            time: 25,
            timeLabel: "0:25",
            title: "¿Cuál es el error más frecuente al presupuestar?",
            desc: "Pregunta sobre el diagnóstico inicial del dinero:",
            options: [
              "Confiar en la memoria sin registrar ingresos y gastos por escrito",
              "Gastar más en alimentos que en ropa",
              "Ahorrar únicamente monedas en una alcancía",
              "Tener más de una cuenta bancaria"
            ],
            correct: 0,
            explanation: "¡Exacto! Presupuestar 'de memoria' falla siempre porque se omiten los gastos invisibles. Registrar por escrito es la base de todo diagnóstico financiero.",
            rewindTo: 10
          },
          {
            time: 70,
            timeLabel: "1:10",
            title: "¿Qué define realmente tu 'Ingreso Neto Disponible'?",
            desc: "Valida tu comprensión sobre el flujo de dinero:",
            options: [
              "La suma total de tu sueldo bruto prometido",
              "El saldo real disponible tras restar impuestos y deducciones obligatorias",
              "El límite de crédito autorizado en tus tarjetas",
              "Los préstamos que puedes solicitar"
            ],
            correct: 1,
            explanation: "¡Muy bien! Tus decisiones deben basarse siempre en el ingreso neto real libre de deducciones, nunca en el bruto.",
            rewindTo: 45
          },
          {
            time: 130,
            timeLabel: "2:10",
            title: "¿Para qué sirve auditar tus gastos durante 30 días?",
            desc: "Sobre la herramienta práctica presentada:",
            options: [
              "Para cancelar todas tus tarjetas de débito",
              "Para obtener una radiografía real y detectar fugas silenciosas de capital",
              "Para pedir un aumento al día siguiente",
              "Para dejar de comer fuera de por vida"
            ],
            correct: 1,
            explanation: "¡Correcto! Una auditoría de 30 días expone los hábitos automáticos que drenan tu capacidad de ahorro.",
            rewindTo: 95
          }
        ],
        audio: { title: "Mitos del dinero que te mantienen pobre", desc: "Desmontamos las creencias más comunes que frenan tu crecimiento financiero.", duration: "22 min" },
        book: { title: "Pequeño Cerdo Capitalista", author: "Sofía Macías", desc: "La guía práctica más leída sobre finanzas personales e inteligencia financiera en México." },
        exercise: {
          questions: [
            {
              title: "¿Cuál es el primer paso para organizar tus finanzas personales?",
              desc: "Identifica la acción más importante antes de cualquier decisión financiera:",
              options: [
                "Anotar mentalmente lo que gastas cada semana",
                "Registrar y auditar todos tus ingresos fijos y variables antes de gastar",
                "Dejar de gastar en alimentos y entretenimiento completamente",
                "Pedir un préstamo para pagar tarjetas"
              ],
              correct: 1,
              explanation: "El diagnóstico parte de conocer tu número real auditando tus ingresos y egresos por escrito."
            },
            {
              title: "¿Qué diferencia hay entre ingreso bruto e ingreso neto disponible?",
              desc: "Selecciona la definición correcta de ingreso neto:",
              options: [
                "El ingreso bruto es el que llega a tu cuenta bancaria",
                "El ingreso neto es el dinero real después de restar impuestos y deducciones obligatorias",
                "Ambos son iguales si trabajas de forma independiente",
                "El ingreso bruto se usa para calcular el ahorro mensual"
              ],
              correct: 1,
              explanation: "Las decisiones financieras siempre deben basarse en el ingreso neto real, nunca en el bruto prometido."
            },
            {
              title: "¿Para qué sirve registrar todos tus gastos durante 30 días consecutivos?",
              desc: "Sobre la auditoría personal de gastos:",
              options: [
                "Para cancelar todas tus tarjetas de crédito",
                "Para obtener una radiografía real de tus hábitos y detectar fugas silenciosas de capital",
                "Para pedir un aumento de sueldo al día siguiente",
                "Para dejar de salir a comer de por vida"
              ],
              correct: 1,
              explanation: "Una auditoría de 30 días expone los hábitos automáticos que drenan tu capacidad de ahorro sin que lo notes."
            },
            {
              title: "¿Cuál de estas opciones representa un gasto 'variable' en tu presupuesto?",
              desc: "Clasifica correctamente el tipo de gasto:",
              options: [
                "El pago mensual de renta o hipoteca",
                "La mensualidad de un crédito automotriz",
                "Las salidas a restaurantes y entretenimiento",
                "El seguro de gastos médicos con prima fija"
              ],
              correct: 2,
              explanation: "Los gastos variables cambian cada mes según tus decisiones; ahí está el mayor margen de ajuste y ahorro."
            },
            {
              title: "Si después de tu auditoría descubres que gastas más de lo que ganas, ¿cuál es el primer paso?",
              desc: "Aplica lo aprendido en esta lección:",
              options: [
                "Pedir un préstamo personal para cubrir el déficit",
                "Ignorarlo y esperar que el próximo mes mejore solo",
                "Identificar y recortar gastos variables no esenciales hasta equilibrar el flujo",
                "Vender todos tus activos inmediatamente"
              ],
              correct: 2,
              explanation: "El diagnóstico sin acción no sirve. El primer movimiento siempre es reducir lo variable para recuperar el equilibrio."
            }
          ]
        },
        body: `<p>Bienvenido al primer paso de tu educación financiera. En esta lección aprenderás a identificar con exactitud tu flujo neto mensual antes de gastar un solo peso.</p>
               <ul>
                 <li><strong>Cálculo de ingreso real disponible:</strong> Ingresos fijos vs variables.</li>
                 <li><strong>Los 3 errores comunes:</strong> Por qué presupuestar en la cabeza nunca funciona.</li>
                 <li><strong>Herramienta descargable:</strong> Hoja de auditoría personal en 5 minutos.</li>
               </ul>`
      },
      2: {
        title: "2. Fugas de capital y micro-gastos hormiga",
        tag: "Lección 2 de 8 (Mes Gratis)",
        duration: "11 min",
        videoUrl: "https://www.youtube.com/embed/DT6Nh3aV5Vc",
        externalUrl: "https://youtu.be/DT6Nh3aV5Vc?si=7Goupsx4H4p_JuUP",
        videoCheckpoints: [
          {
            time: 25,
            timeLabel: "0:25",
            title: "¿Qué es exactamente un 'Gasto Hormiga'?",
            desc: "Pregunta sobre el concepto fundamental de la clase:",
            options: [
              "Una inversión en un fondo a plazo fijo",
              "Pequeños desembolsos diarios casi imperceptibles que acumulados destruyen tu ahorro",
              "El pago de la renta o hipoteca",
              "El costo de una reparación mayor de emergencia"
            ],
            correct: 1,
            explanation: "¡Correcto! Cafés diarios, golosinas, comisiones no revisadas o suscripciones olvidadas parecen insignificantes pero suman decenas de miles de pesos al año.",
            rewindTo: 10
          },
          {
            time: 65,
            timeLabel: "1:05",
            title: "Si gastas $65 MXN diarios en compras impulsivas, ¿cuánto representa al año?",
            desc: "Calcula el costo de oportunidad de este hábito:",
            options: [
              "Alrededor de $3,500 MXN",
              "Más de $23,700 MXN al año",
              "Menos de $1,000 MXN",
              "Aproximadamente $7,500 MXN"
            ],
            correct: 1,
            explanation: "¡Exacto! $65 x 365 días son $23,725 MXN anuales, suficiente para crear tu fondo de emergencia o dar el enganche de una inversión rentable.",
            rewindTo: 40
          },
          {
            time: 110,
            timeLabel: "1:50",
            title: "¿En qué consiste la 'Regla de las 72 horas' para compras no esenciales?",
            desc: "Sobre la técnica psicológica de control:",
            options: [
              "Devolver el producto a los 3 días obligatoriamente",
              "Esperar 72 horas antes de comprar un impulso para enfriar la emoción y evaluar su necesidad",
              "Pagar en 3 cuotas con tarjeta",
              "Pedir la opinión a 3 familiares"
            ],
            correct: 1,
            explanation: "¡Excelente! La pausa de 72 horas neutraliza el pico de dopamina del marketing y te permite tomar decisiones conscientes.",
            rewindTo: 80
          }
        ],
        audio: { title: "Psicología del consumo impulsivo", desc: "Cómo los algoritmos y el marketing explotan tus sesgos para hacerte gastar de más.", duration: "19 min" },
        book: { title: "Hábitos Atómicos (Finanzas)", author: "James Clear", desc: "Cómo pequeños ajustes diarios construyen una muralla contra el desperdicio económico." },
        exercise: {
          questions: [
            {
              title: "¿Qué es exactamente un 'Gasto Hormiga'?",
              desc: "Identifica la definición correcta de este concepto:",
              options: [
                "El pago mensual de servicios básicos como agua y luz",
                "Pequeños desembolsos diarios casi imperceptibles que acumulados destruyen tu ahorro",
                "Una inversión de bajo rendimiento a largo plazo",
                "El costo de una reparación mayor de emergencia"
              ],
              correct: 1,
              explanation: "Cafés, golosinas, comisiones y suscripciones olvidadas parecen insignificantes pero suman decenas de miles de pesos al año."
            },
            {
              title: "Si gastas $65 MXN diarios en compras impulsivas, ¿cuánto representa eso al año?",
              desc: "Calcula el costo de oportunidad de este hábito:",
              options: [
                "Alrededor de $3,500 MXN",
                "Más de $23,700 MXN al año",
                "Menos de $1,000 MXN",
                "Aproximadamente $7,500 MXN"
              ],
              correct: 1,
              explanation: "$65 x 365 días son $23,725 MXN anuales, suficiente para crear tu fondo de emergencia o dar el enganche de una inversión."
            },
            {
              title: "¿En qué consiste la 'Regla de las 72 horas' para compras no esenciales?",
              desc: "Sobre la técnica psicológica de control del gasto impulsivo:",
              options: [
                "Devolver el producto obligatoriamente a los 3 días",
                "Esperar 72 horas antes de comprar un impulso para enfriar la emoción y evaluar su necesidad real",
                "Pagar en 3 cuotas con tarjeta para distribuir el impacto",
                "Pedir la opinión de al menos 3 familiares antes de comprar"
              ],
              correct: 1,
              explanation: "La pausa de 72 horas neutraliza el pico de dopamina del marketing y te permite tomar decisiones conscientes, no emocionales."
            },
            {
              title: "¿Cuál de estas estrategias reduce más eficazmente los gastos hormiga?",
              desc: "Selecciona la herramienta más efectiva para controlar micro-gastos:",
              options: [
                "Pagar todo en efectivo y llevar solo el dinero presupuestado",
                "Desactivar las notificaciones del banco",
                "Comprar en tiendas físicas en lugar de en línea",
                "Revisar el estado de cuenta solo una vez al año"
              ],
              correct: 0,
              explanation: "Usar efectivo con límite predefinido crea fricción física que reduce drásticamente las compras por impulso."
            },
            {
              title: "Una suscripción de $199 MXN/mes que nunca usas, ¿cuánto te cuesta en 5 años?",
              desc: "Calcula el impacto real de un cargo mensual olvidado:",
              options: [
                "$1,000 MXN en total",
                "$2,388 MXN al año, es decir $11,940 MXN en 5 años",
                "$500 MXN al año",
                "No tiene impacto porque es menos de $200"
              ],
              correct: 1,
              explanation: "$199 x 12 = $2,388/año. En 5 años son $11,940 MXN que pudieron haber crecido invertidos. Revisar y cancelar suscripciones sin uso es dinero inmediato."
            }
          ]
        },
        body: `<p>Los pequeños goteos hunden los barcos más grandes. En esta lección aprenderás a auditar cafés diarios, suscripciones duplicadas y compras por impulso.</p>
               <ul>
                 <li><strong>Técnica de los 30 días:</strong> Regla de espera antes de compras no esenciales.</li>
                 <li><strong>Cálculo del costo de oportunidad:</strong> Cuánto te cuesta ese gasto en 5 años invertido al 11%.</li>
                 <li><strong>Plan de sustitución inteligente:</strong> Disfrutar sin desangrar tu billetera.</li>
               </ul>
               <div style="margin-top: 18px; padding: 14px 16px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                 <div>
                   <div style="font-weight: 700; color: #991b1b; font-size: 14px;"><i class="fi fi-rr-play-alt"></i> Video explicativo: Fugas y Micro-Gastos Hormiga</div>
                   <div style="font-size: 12.5px; color: #b91c1c; margin-top: 2px;">Aprende a detectar fugas de dinero invisibles y proteger tu flujo mensual.</div>
                 </div>
                 <a href="https://youtu.be/DT6Nh3aV5Vc?si=7Goupsx4H4p_JuUP" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; background: #dc2626; color: #ffffff; text-decoration: none; padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: 700; box-shadow: 0 2px 4px rgba(220,38,38,0.2);">
                   Abrir video en YouTube ↗
                 </a>
               </div>`
      },
      3: {
        title: "3. La Regla 50/30/20 simplificada",
        tag: "Lección 3 de 8 (Mes Gratis)",
        duration: "15 min",
        videoUrl: "https://www.youtube.com/embed/NnL7zHjX0bU",
        videoCheckpoints: [
          {
            time: 30,
            timeLabel: "0:30",
            title: "En la regla 50/30/20, ¿qué categoría cubre el 50%?",
            desc: "Distribución del ingreso neto mensual:",
            options: [
              "Necesidades indispensables (vivienda, alimentos, transporte y servicios básicos)",
              "Salidas, entretenimiento y restaurantes",
              "Inversiones especulativas en cripto",
              "Compras de ropa de marca"
            ],
            correct: 0,
            explanation: "¡Correcto! El 50% garantiza tu subsistencia y compromisos fijos indispensables.",
            rewindTo: 10
          },
          {
            time: 75,
            timeLabel: "1:15",
            title: "¿A qué rubro se destina el 30% del presupuesto?",
            desc: "Valida tu conocimiento de la fórmula:",
            options: [
              "Pago de multas e intereses atrasados",
              "Deseos, estilo de vida, pasatiempos y entretenimiento consciente",
              "Guardarlo en efectivo en una caja",
              "Comisiones bancarias"
            ],
            correct: 1,
            explanation: "¡Exacto! El 30% te permite disfrutar del fruto de tu esfuerzo hoy, sin culpa y con límite claro.",
            rewindTo: 45
          },
          {
            time: 125,
            timeLabel: "2:05",
            title: "¿Por qué el 20% debe apartarse al inicio del mes ('Pagarte a ti primero')?",
            desc: "Sobre el principio de ahorro automático:",
            options: [
              "Porque si esperas al fin de mes, casi nunca sobra dinero para ahorrar",
              "Porque el banco cobra penalización si no lo retiras",
              "Para gastarlo en el fin de semana de quincena",
              "Porque es una ley fiscal obligatoria"
            ],
            correct: 0,
            explanation: "¡Muy bien! Si ahorras 'lo que sobre', nunca ahorrarás. Quien se paga a sí mismo primero asegura su patrimonio.",
            rewindTo: 90
          }
        ],
        audio: { title: "Automatiza tu presupuesto en 3 cuentas", desc: "El sistema de 3 cuentas bancarias para nunca volver a quedarte sin dinero antes de quincena.", duration: "25 min" },
        book: { title: "El Hombre más Rico de Babilonia", author: "George S. Clason", desc: "El principio clásico de pagarse a uno mismo primero al menos el 10% al 20% de lo ganado." },
        exercise: {
          questions: [
            {
              title: "Según la regla 50/30/20, ¿qué categoría cubre el 50% de tu ingreso neto?",
              desc: "Identifica la distribución correcta del presupuesto:",
              options: [
                "Deseos, salidas y entretenimiento personal",
                "Ahorro, inversión y pago de deudas",
                "Necesidades indispensables: vivienda, alimentos, transporte y servicios básicos",
                "Ropa, tecnología y lujos"
              ],
              correct: 2,
              explanation: "El 50% garantiza tu subsistencia y compromisos fijos indispensables sin los que no puedes vivir."
            },
            {
              title: "¿Qué representa el 30% en la regla 50/30/20?",
              desc: "Clasifica correctamente este bloque del presupuesto:",
              options: [
                "El pago de impuestos federales y seguridad social",
                "Deseos, estilo de vida, pasatiempos y entretenimiento consciente con límite claro",
                "El fondo de retiro obligatorio",
                "Comisiones bancarias y seguros obligatorios"
              ],
              correct: 1,
              explanation: "El 30% te permite disfrutar del fruto de tu esfuerzo hoy, sin culpa y con límite claro para no excederte."
            },
            {
              title: "Si ganas $20,000 MXN netos al mes, ¿cuánto debes destinar a ahorro e inversión?",
              desc: "Aplica la regla 50/30/20 con un ejemplo real:",
              options: [
                "$2,000 MXN (10%)",
                "$4,000 MXN (el 20% reservado para tu libertad futura)",
                "$6,000 MXN (30%)",
                "Lo que sobre después de pagar las salidas del fin de semana"
              ],
              correct: 1,
              explanation: "El 20% de $20,000 son exactamente $4,000 MXN destinados a pagar deudas, construir tu fondo de paz e invertir."
            },
            {
              title: "¿Por qué el 20% de ahorro debe apartarse al INICIO del mes ('Pagarte a ti primero')?",
              desc: "Sobre el principio fundamental del ahorro automático:",
              options: [
                "Porque el banco cobra penalización si no lo retiras al inicio",
                "Para gastarlo en el fin de semana de quincena sin culpa",
                "Porque si esperas al fin de mes, casi nunca sobra dinero para ahorrar",
                "Porque es una ley fiscal obligatoria en México"
              ],
              correct: 2,
              explanation: "Si ahorras 'lo que sobre', nunca ahorrarás. Quien se paga a sí mismo primero asegura su patrimonio a largo plazo."
            },
            {
              title: "¿Cuál de estas situaciones rompe la regla 50/30/20 y pone en riesgo tu estabilidad?",
              desc: "Identifica el comportamiento financiero peligroso:",
              options: [
                "Destinar el 20% a inversión antes de gastar en entretenimiento",
                "Revisar y ajustar el presupuesto cada mes según ingresos variables",
                "Usar el 30% de deseos para cubrir deudas de tarjeta atrasadas cada mes",
                "Automatizar la transferencia de ahorro el día de quincena"
              ],
              correct: 2,
              explanation: "Usar el bloque de deseos para pagar deudas indica que el 50% de necesidades ya está rebasado. Hay que reestructurar antes de que la situación empeore."
            }
          ]
        },
        body: `<p>El marco de distribución presupuestaria más sólido del mundo, adaptado al costo de vida real de México y Latinoamérica.</p>
               <ul>
                 <li><strong>50% Necesidades esenciales:</strong> Vivienda, despensa, transporte indispensable y servicios.</li>
                 <li><strong>30% Deseos y estilo de vida:</strong> Salidas, entretenimiento y gustos personales sin culpa.</li>
                 <li><strong>20% Ahorro e Inversión:</strong> Tu libertad financiera futura y pago acelerado de deudas.</li>
               </ul>`
      },
      4: {
        title: "4. Método anti-deuda acelerado: Bola de Nieve vs Avalancha",
        tag: "Lección 4 de 8 (Mes Gratis)",
        duration: "18 min",
        videoUrl: "https://www.youtube.com/embed/SkHPWkxzE7o",
        externalUrl: "https://youtu.be/SkHPWkxzE7o?si=AA9chSyG1lcZaSrY",
        videoCheckpoints: [
          {
            time: 30,
            timeLabel: "0:30",
            title: "¿Por qué es una trampa financiera pagar sólo el 'pago mínimo' de tu tarjeta?",
            desc: "Pausa sobre el costo del crédito bancario:",
            options: [
              "Porque el banco te cancela la tarjeta al día siguiente",
              "Porque casi todo el monto se va a intereses y la deuda puede tardar décadas en liquidarse",
              "Porque disminuye tu sueldo laboral automáticamente",
              "Porque el banco no reporta nada a Buró"
            ],
            correct: 1,
            explanation: "¡Exacto! El pago mínimo amortiza sólo una fracción ínfima del capital, generando intereses sobre intereses a favor del banco.",
            rewindTo: 10
          },
          {
            time: 75,
            timeLabel: "1:15",
            title: "¿Cómo funciona la estrategia de deudas 'Bola de Nieve'?",
            desc: "Lógica psicológica del método:",
            options: [
              "Pagar primero la deuda con el saldo total más pequeño para lograr una victoria rápida",
              "Pagar primero la deuda más grande",
              "Pagar todas las tarjetas por partes iguales",
              "Ignorar las deudas pequeñas"
            ],
            correct: 0,
            explanation: "¡Excelente! La victoria temprana de eliminar una deuda pequeña libera flujo de efectivo y motivación para demoler la siguiente.",
            rewindTo: 45
          },
          {
            time: 130,
            timeLabel: "2:10",
            title: "¿Cuál es la principal ventaja matemática del método 'Avalancha'?",
            desc: "Comparación técnica entre métodos:",
            options: [
              "Ahorra el máximo posible de dinero en intereses atacando primero la deuda con mayor CAT",
              "Elimina la obligación de pagar impuestos",
              "Te premia con puntos bancarios adicionales",
              "Borra el Buró de Crédito inmediatamente"
            ],
            correct: 0,
            explanation: "¡Correcto! El método Avalancha es matemáticamente el más eficiente porque ataca la tasa de interés más costosa en primer lugar.",
            rewindTo: 90
          }
        ],
        audio: { title: "Saliendo de la trampa del pago mínimo", desc: "Por qué los bancos adoran que pagues el mínimo y cómo cortar esa cadena para siempre.", duration: "24 min" },
        book: { title: "La Transformación Total de su Dinero", author: "Dave Ramsey", desc: "Paso a paso para demoler deudas de tarjetas y créditos personales con la Bola de Nieve." },
        exercise: {
          questions: [
            {
              title: "¿En qué consiste la estrategia 'Bola de Nieve' para liquidar deudas?",
              desc: "Identifica la lógica de ordenamiento de esta estrategia probada:",
              options: [
                "Pagar primero la deuda con el monto más grande para acabar antes",
                "Pagar primero la deuda con el saldo total más pequeño para lograr una victoria psicológica rápida",
                "Pagar solo los intereses de todas las tarjetas cada mes",
                "Ignorar las deudas pequeñas y enfocarse en la hipoteca"
              ],
              correct: 1,
              explanation: "Bola de nieve ataca la deuda menor primero para darte motivación, liberar flujo de caja y crear un ritmo imparable hasta la última deuda."
            },
            {
              title: "¿Cuál es la ventaja matemática del método 'Avalancha' frente a Bola de Nieve?",
              desc: "Comparación técnica entre los dos métodos anti-deuda:",
              options: [
                "Ahorra el máximo dinero en intereses atacando primero la deuda con mayor CAT (tasa más cara)",
                "Elimina la obligación de pagar impuestos sobre intereses",
                "Te premia con puntos bancarios adicionales y bonificaciones",
                "Borra automáticamente el historial en Buró de Crédito"
              ],
              correct: 0,
              explanation: "El método Avalancha es matemáticamente el más eficiente porque ataca la tasa de interés más costosa en primer lugar, reduciendo el total pagado."
            },
            {
              title: "¿Por qué es una trampa financiera pagar solo el 'mínimo' de tu tarjeta?",
              desc: "Sobre el verdadero costo del crédito bancario revolvente:",
              options: [
                "Porque el banco te cancela la tarjeta al mes siguiente",
                "Porque casi todo el monto se va a intereses y la deuda puede tardar décadas en liquidarse",
                "Porque disminuye tu sueldo laboral automáticamente",
                "Porque el banco no reporta pagos mínimos a Buró de Crédito"
              ],
              correct: 1,
              explanation: "El pago mínimo amortiza solo una fracción ínfima del capital, generando intereses sobre intereses perpetuamente a favor del banco."
            },
            {
              title: "¿Qué es el CAT (Costo Anual Total) y por qué debes compararlo antes de contratar crédito?",
              desc: "Identifica el significado y relevancia financiera del CAT:",
              options: [
                "Un impuesto estatal obligatorio aplicado a las tarjetas de crédito",
                "La medida oficial en México que integra tasa de interés, comisiones y seguros del crédito para comparar su costo real",
                "El saldo mínimo que exige mantener una tarjeta de crédito activa",
                "Un descuento especial por pronto pago que ofrecen algunos bancos"
              ],
              correct: 1,
              explanation: "El CAT incluye todos los costos reales del crédito. Elegir siempre el menor CAT puede ahorrarte miles de pesos en cada crédito que contrates."
            },
            {
              title: "Si tienes 3 deudas ($5,000, $12,000 y $40,000 MXN), ¿en qué orden las ataca el método Bola de Nieve?",
              desc: "Aplica la estrategia con un ejemplo real:",
              options: [
                "Primero la de $40,000, luego $12,000 y al final $5,000",
                "Las tres al mismo tiempo con pagos iguales",
                "Primero la de $5,000, luego $12,000 y al final la de $40,000",
                "Solo la que tiene la tasa más alta, ignorando las demás"
              ],
              correct: 2,
              explanation: "Bola de nieve siempre ordena de menor a mayor saldo. Eliminar la de $5,000 primero libera flujo que se suma al pago de la siguiente, acelerando el proceso."
            }
          ]
        },
        body: `<p>El método probado para liquidar deudas de tarjetas y préstamos en tiempo récord pagando el mínimo interés posible.</p>
               <ul>
                 <li><strong>Estrategia Bola de Nieve:</strong> Victorias psicológicas rápidas liquidando de menor a mayor saldo.</li>
                 <li><strong>Estrategia Avalancha:</strong> Ahorro matemático máximo atacando la tasa de interés más alta.</li>
                 <li><strong>Plan de ataque:</strong> Congelar tarjetas activas y redirigir cada excedente a capital.</li>
               </ul>
               <div style="margin-top: 18px; padding: 14px 16px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                 <div>
                   <div style="font-weight: 700; color: #991b1b; font-size: 14px;"><i class="fi fi-rr-play-alt"></i> Video explicativo del Método Anti-Deuda</div>
                   <div style="font-size: 12.5px; color: #b91c1c; margin-top: 2px;">Bola de Nieve vs Avalancha: ¿cuál es mejor para pagar tus deudas?</div>
                 </div>
                 <a href="https://youtu.be/SkHPWkxzE7o?si=AA9chSyG1lcZaSrY" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; background: #dc2626; color: #ffffff; text-decoration: none; padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: 700; box-shadow: 0 2px 4px rgba(220,38,38,0.2);">
                   Abrir video en YouTube ↗
                 </a>
               </div>`
      },
      5: {
        title: "5. Creación del Fondo de Paz y Emergencias",
        tag: "Lección 5 de 8 (Carrera Financiera)",
        duration: "16 min",
        videoUrl: "https://www.youtube.com/embed/vp_B6Z7eF68",
        externalUrl: "https://youtu.be/vp_B6Z7eF68?si=S854mK2puo4_ystd",
        videoCheckpoints: [
          {
            time: 30,
            timeLabel: "0:30",
            title: "¿De cuántos meses de gastos básicos debe componerse un fondo de emergencia ideal?",
            desc: "Blindaje ante imprevistos de vida:",
            options: [
              "De 1 semana de salario",
              "De 3 a 6 meses de gastos indispensables y fijos",
              "De 5 años de estilo de vida",
              "De 1 quincena de gastos corrientes"
            ],
            correct: 1,
            explanation: "¡Correcto! Entre 3 y 6 meses te dan tiempo suficiente para recuperarte de pérdida de empleo o contingencia de salud sin endeudarte.",
            rewindTo: 10
          },
          {
            time: 75,
            timeLabel: "1:15",
            title: "¿Dónde es idóneo resguardar tu fondo de emergencias?",
            desc: "Criterio de disponibilidad y riesgo:",
            options: [
              "En efectivo debajo del colchón",
              "En una cuenta segura, regulada y con liquidez diaria que pague rendimientos (ej. Bonddia/CETES)",
              "En acciones de alta volatilidad",
              "Prestado a un familiar"
            ],
            correct: 1,
            explanation: "¡Excelente! Necesitas disponibilidad inmediata sin riesgo de fluctuación negativa en su valor.",
            rewindTo: 45
          },
          {
            time: 125,
            timeLabel: "2:05",
            title: "¿Cuándo es legítimo utilizar los recursos del fondo de emergencias?",
            desc: "Regla de oro de preservación:",
            options: [
              "Únicamente ante imprevistos graves (urgencia médica, desempleo o avería indispensable)",
              "Para aprovechar una oferta de tecnología en el Buen Fin",
              "Para irse de vacaciones si no sobró dinero",
              "Para comprar boletos de un concierto"
            ],
            correct: 0,
            explanation: "¡Exacto! El fondo es tu salvavidas de supervivencia; usarlo para gustos destruye tu paz financiera.",
            rewindTo: 90
          }
        ],
        audio: { title: "Dormir en paz: La psicología del colchón financiero", desc: "Cómo tener 3 meses de gastos líquidos elimina el 90% del estrés diario.", duration: "20 min" },
        book: { title: "Tu Dinero Cuenta", author: "Howard Dayton", desc: "Estrategias de blindaje y preservación ante imprevistos de salud y empleo." },
        exercise: {
          questions: [
            {
              title: "¿De cuántos meses de gastos básicos debe componerse un fondo de emergencia ideal?",
              desc: "Blindaje ante imprevistos de vida:",
              options: [
                "De 1 semana de salario",
                "De 3 a 6 meses de gastos indispensables y fijos",
                "De 5 años de estilo de vida",
                "De 1 quincena de gastos corrientes"
              ],
              correct: 1,
              explanation: "Entre 3 y 6 meses te dan tiempo suficiente para recuperarte de pérdida de empleo o contingencia de salud sin endeudarte."
            },
            {
              title: "¿Dónde es idóneo resguardar tu fondo de emergencias?",
              desc: "Criterio de disponibilidad y riesgo del capital de reserva:",
              options: [
                "En efectivo debajo del colchón",
                "En una cuenta líquida y segura que pague rendimiento diario (ej. CETES Bonddia o cuenta a la vista)",
                "En acciones volátiles de alto riesgo",
                "En criptomonedas especulativas"
              ],
              correct: 1,
              explanation: "El fondo de emergencia exige liquidez inmediata y nula volatilidad, sin perder valor contra la inflación."
            },
            {
              title: "¿Cuándo es legítimo utilizar los recursos del fondo de emergencias?",
              desc: "Regla de oro de preservación del fondo:",
              options: [
                "Únicamente ante imprevistos graves como urgencia médica, desempleo o avería indispensable",
                "Para aprovechar ofertas del Buen Fin o rebajas de temporada",
                "Para irse de vacaciones si no sobró dinero en la quincena",
                "Para comprar boletos de un concierto"
              ],
              correct: 0,
              explanation: "El fondo es tu salvavidas de supervivencia; usarlo para compras impulsivas o gustos destruye tu paz financiera."
            },
            {
              title: "Si tus gastos fijos mensuales indispensables son de $15,000 MXN, ¿cuál es la meta mínima del fondo (3 meses)?",
              desc: "Calcula el monto correspondiente:",
              options: [
                "$15,000 MXN",
                "$30,000 MXN",
                "$45,000 MXN",
                "$90,000 MXN"
              ],
              correct: 2,
              explanation: "$15,000 x 3 meses = $45,000 MXN. Ese es el piso mínimo de seguridad para proteger tu tranquilidad ante cualquier imprevisto."
            },
            {
              title: "¿Qué paso debes seguir inmediatamente después de haber tenido que usar parte de tu fondo?",
              desc: "Recuperación y mantenimiento del blindaje:",
              options: [
                "Cancelar la cuenta del fondo y no volver a ahorrar",
                "Priorizar reponer el monto utilizado antes de realizar nuevos gastos no esenciales o inversiones",
                "Pedir un crédito bancario para reponerlo rápido",
                "Esperar a fin de año para ver si sobra dinero"
              ],
              correct: 1,
              explanation: "Tras atender la emergencia, tu prioridad de ahorro debe enfocarse en restituir el colchón protector a su nivel original."
            }
          ]
        },
        body: `<p>Un fondo de paz mental es el colchón que evita que cualquier imprevisto (médico, auto, desempleo) te regrese a la deuda.</p>
               <ul>
                 <li><strong>Regla de oro:</strong> De 3 a 6 meses de gastos fijos esenciales.</li>
                 <li><strong>Dónde colocarlo:</strong> Instrumentos regulados por CNBV con liquidez diaria (Bonddia/CETES).</li>
                 <li><strong>Reglas de uso:</strong> Solo para emergencias genuinas, no para vacaciones o rebajas.</li>
               </ul>
               <div style="margin-top: 18px; padding: 14px 16px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                 <div>
                   <div style="font-weight: 700; color: #991b1b; font-size: 14px;"><i class="fi fi-rr-play-alt"></i> Video explicativo: Fondo de Paz y Emergencias</div>
                   <div style="font-size: 12.5px; color: #b91c1c; margin-top: 2px;">Fondo de Emergencia con Poco Dinero: Guía Paso a Paso.</div>
                 </div>
                 <a href="https://youtu.be/vp_B6Z7eF68?si=S854mK2puo4_ystd" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; background: #dc2626; color: #ffffff; text-decoration: none; padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: 700; box-shadow: 0 2px 4px rgba(220,38,38,0.2);">
                   Abrir video en YouTube ↗
                 </a>
               </div>`
      },
      6: {
        title: "6. Negociación de créditos y blindaje financiero",
        tag: "Lección 6 de 8 (Carrera Financiera)",
        duration: "14 min",
        videoUrl: "https://www.youtube.com/embed/5k3f3p4P7-I",
        videoCheckpoints: [
          {
            time: 30,
            timeLabel: "0:30",
            title: "¿Qué es una 'Reestructura de Crédito' bancaria?",
            desc: "Opciones de negociación ante dificultades:",
            options: [
              "Un acuerdo con el banco para ajustar plazo y tasa fija a un pago mensual pagable",
              "Dejar de pagar y apagar el teléfono celular",
              "Pedir otro préstamo más caro para pagar el anterior",
              "Cancelar la cuenta bancaria sin avisar"
            ],
            correct: 0,
            explanation: "¡Muy bien! Reestructurar permite conservar tu reputación financiera pactando cuotas alcanzables.",
            rewindTo: 10
          },
          {
            time: 70,
            timeLabel: "1:10",
            title: "¿Qué consecuencia negativa tiene aceptar una 'Quita' agresiva?",
            desc: "Impacto en Buró de Crédito:",
            options: [
              "Deja una marca de quebranto en Buró de Crédito que dificulta nuevos créditos por años",
              "El banco te otorga un premio por liquidar antes",
              "No tiene ningún impacto negativo en tu historial",
              "Te exenta de pagar impuestos federales"
            ],
            correct: 0,
            explanation: "¡Correcto! La quita perdona una parte de la deuda, pero queda asentado que no cumpliste el 100% de tu compromiso.",
            rewindTo: 40
          },
          {
            time: 120,
            timeLabel: "2:00",
            title: "¿Cuál es el mejor momento para acercarse al banco a renegociar?",
            desc: "Momento óptimo de negociación:",
            options: [
              "Antes de caer en impago o en cuanto anticipes que no podrás cubrir la mensualidad",
              "Después de 2 años de no pagar nada",
              "Cuando el caso pase a un despacho judicial de cobranza",
              "Nunca, el banco nunca negocia"
            ],
            correct: 0,
            explanation: "¡Exacto! Los bancos ofrecen mejores planes y tasas a clientes preventivos antes de entrar en cartera vencida.",
            rewindTo: 85
          }
        ],
        audio: { title: "Cómo negociar quitas y reestructuras sin arruinar tu historial", desc: "Estrategias de negociación directa con instituciones bancarias y despachos de cobranza.", duration: "21 min" },
        book: { title: "Rompe la Barrera del No", author: "Chris Voss", desc: "Tácticas de negociación para conseguir mejores tasas, cancelaciones de anualidades y acuerdos." },
        exercise: {
          questions: [
            {
              title: "¿Qué es el CAT (Costo Anual Total) y por qué debes compararlo antes de aceptar un crédito?",
              desc: "Identifica el significado y relevancia financiera del CAT:",
              options: [
                "Un impuesto estatal obligatorio aplicado al crédito",
                "La medida oficial en México que integra tasa de interés, comisiones y seguros para conocer el costo real",
                "El saldo mínimo obligatorio que exige la tarjeta",
                "Un descuento especial por pronto pago bancario"
              ],
              correct: 1,
              explanation: "El CAT incluye todos los costos reales del crédito. Elegir siempre el menor CAT te ahorra miles de pesos en intereses y comisiones."
            },
            {
              title: "¿Qué es una 'Reestructura de Crédito' bancaria?",
              desc: "Opciones de negociación ante dificultades financieras:",
              options: [
                "Un acuerdo formal con el banco para ajustar plazo y tasa fija a un pago mensual alcanzable",
                "Dejar de pagar y cambiar de número telefónico",
                "Pedir otro préstamo más caro para tapar el anterior",
                "Cancelar la cuenta bancaria sin avisar"
              ],
              correct: 0,
              explanation: "Reestructurar permite conservar tu reputación financiera pactando cuotas alcanzables y acordes a tu flujo de efectivo actual."
            },
            {
              title: "¿Qué consecuencia negativa tiene aceptar una 'Quita' agresiva de una deuda?",
              desc: "Impacto en Buró de Crédito:",
              options: [
                "El banco te otorga un premio por liquidar antes",
                "Deja una marca de quebranto en Buró de Crédito que dificultará nuevos créditos por años",
                "No tiene ningún impacto negativo en tu historial crediticio",
                "Te exenta de pagar impuestos federales"
              ],
              correct: 1,
              explanation: "La quita perdona una parte del saldo, pero queda registrado en Buró que no cumpliste el 100% de tu compromiso crediticio."
            },
            {
              title: "¿Cuál es el momento idóneo para acercarte al banco a negociar tu crédito?",
              desc: "Momento óptimo de negociación preventiva:",
              options: [
                "Antes de caer en impago o en cuanto anticipes que tu flujo no alcanzará para la cuota",
                "Después de 2 años de no pagar nada",
                "Cuando el expediente ya fue enviado a un despacho judicial de cobranza",
                "Nunca, porque los bancos jamás negocian"
              ],
              correct: 0,
              explanation: "Los bancos ofrecen mejores condiciones y planes de alivio a clientes que negocian de forma preventiva antes de entrar a cartera vencida."
            },
            {
              title: "¿Cuál es la función principal de los seguros en tu blindaje patrimonial?",
              desc: "Protección integral contra contingencias mayores:",
              options: [
                "Generar rendimientos mensuales garantizados",
                "Transferir riesgos catastróficos a una aseguradora para evitar que una emergencia quiebre tus finanzas",
                "Reemplazar tu fondo de emergencia de liquidez diaria",
                "Evitar tener que hacer un presupuesto mensual"
              ],
              correct: 1,
              explanation: "Los seguros blindan el patrimonio: absorben los costos devastadores de siniestros mayores que de otro modo destruirían años de ahorro."
            }
          ]
        },
        body: `<p>Aprende a negociar con instituciones financieras para bajar tu tasa de interés, consolidar deudas caras y cancelar seguros innecesarios.</p>
               <ul>
                 <li><strong>Transferencia de saldos:</strong> Mover tu deuda a un banco que ofrezca tasa promocional del 0% al 12%.</li>
                 <li><strong>Revisión del Buró de Crédito:</strong> Cómo leer tu Reporte de Crédito Especial (Mi Buró).</li>
                 <li><strong>Blindaje patrimonial:</strong> El rol del seguro de gastos médicos y de auto como protección.</li>
               </ul>`
      },
      7: {
        title: "7. CETES y Primeros Pasos en Renta Fija",
        tag: "Lección 7 de 8 (Carrera Financiera)",
        duration: "19 min",
        videoUrl: "https://www.youtube.com/embed/d3UaX-s7eXU",
        videoCheckpoints: [
          {
            time: 30,
            timeLabel: "0:30",
            title: "¿Por qué el interés compuesto es la fuerza más potente del inversionista?",
            desc: "Concepto clave de acumulación de riqueza:",
            options: [
              "Porque reinvierte las ganancias periódicamente, generando intereses sobre intereses exponencialmente",
              "Porque duplica tu dinero de un día para otro",
              "Porque evita tener que pagar seguros",
              "Porque sólo funciona con millones de pesos"
            ],
            correct: 0,
            explanation: "¡Excelente! Cada rendimiento reinvertido se convierte en nuevo capital de trabajo, acelerando la curva de crecimiento patrimonial.",
            rewindTo: 10
          },
          {
            time: 75,
            timeLabel: "1:15",
            title: "¿Qué respaldo oficial tienen los CETES en México?",
            desc: "Seguridad y regulación de la inversión:",
            options: [
              "Garantía directa del Gobierno de México respaldada por SHCP y Banxico",
              "El respaldo de una cadena de tiendas departamentales",
              "Ningún respaldo formal",
              "Una plataforma extranjera no regulada"
            ],
            correct: 0,
            explanation: "¡Exacto! CETES es el instrumento con menor riesgo en México porque el deudor es el propio Gobierno Federal.",
            rewindTo: 45
          },
          {
            time: 130,
            timeLabel: "2:10",
            title: "¿En qué consiste la técnica DCA (Dollar Cost Averaging)?",
            desc: "Estrategia para invertir sin estrés:",
            options: [
              "Aportar periódicamente una cantidad fija sin preocuparte por los vaivenes temporales del mercado",
              "Comprar sólo divisas en billetes físicos",
              "Vender todo cada vez que las noticias sean malas",
              "Invertir únicamente una vez cada 5 años"
            ],
            correct: 0,
            explanation: "¡Muy bien! El DCA promedia tu precio de adquisición y elimina el sesgo emocional de intentar anticipar el mercado.",
            rewindTo: 90
          }
        ],
        audio: { title: "La magia del interés compuesto explicada para todos", desc: "Cómo Albert Einstein llamó al interés compuesto la octava maravilla del mundo y cómo activarlo.", duration: "27 min" },
        book: { title: "Inversionista de a Pie", author: "Omar Educación Financiera", desc: "Guía paso a paso para abrir cuenta en CETESdirecto, SOFIPOs y Casas de Bolsa reguladas en México." },
        exercise: {
          questions: [
            {
              title: "¿Qué son los CETES y qué institución respalda su pago en México?",
              desc: "Seguridad y regulación de la inversión:",
              options: [
                "Acciones de empresas privadas mexicanas de reciente creación",
                "Certificados de la Tesorería emitidos y respaldados por el Gobierno Federal de México",
                "Pagarés bancarios emitidos por casas de cambio no supervisadas",
                "Criptomonedas respaldadas por oro físico"
              ],
              correct: 1,
              explanation: "Los CETES son deuda gubernamental respaldada por la SHCP y Banxico, catalogados como el activo con menor riesgo crediticio del país."
            },
            {
              title: "Si inviertes $10,000 MXN en CETES al 11% anual reinvirtiendo intereses, ¿qué fenómeno activas?",
              desc: "Principio financiero de aceleración patrimonial:",
              options: [
                "Devaluación del capital inicial",
                "Interés compuesto (ganar rendimientos sobre los rendimientos acumulados)",
                "Especulación bursátil de alto riesgo",
                "Pérdida por comisiones bancarias obligatorias"
              ],
              correct: 1,
              explanation: "La reinversión periódica genera crecimiento exponencial porque cada nuevo periodo los intereses ganados también rinden."
            },
            {
              title: "¿Cuál es la diferencia principal entre invertir en Bonddia vs CETES a plazo fijo (ej. 1 año)?",
              desc: "Criterio de liquidez y horizonte temporal:",
              options: [
                "Bonddia tiene liquidez diaria en días hábiles; CETES a plazo retiene el capital hasta su vencimiento fijando la tasa",
                "Bonddia solo permite invertir en moneda extranjera",
                "CETES a plazo tiene mayor riesgo de quiebra que Bonddia",
                "No existe ninguna diferencia operativa entre ambos"
              ],
              correct: 0,
              explanation: "Bonddia te permite retirar tu dinero de lunes a viernes antes de la 1:00 PM, mientras que CETES a plazo bloquea la tasa durante todo el periodo acordado."
            },
            {
              title: "¿En qué consiste la técnica DCA (Dollar Cost Averaging) aplicada a la inversión?",
              desc: "Estrategia para invertir con disciplina:",
              options: [
                "Invertir todo el capital en un solo día del año",
                "Aportar periódicamente una cantidad fija sin preocuparte por los vaivenes temporales del mercado",
                "Comprar únicamente divisas en efectivo físico",
                "Vender todo cada vez que las noticias anuncien bajas en el mercado"
              ],
              correct: 1,
              explanation: "El DCA promedia tu precio de adquisición y elimina el sesgo emocional de intentar anticipar el mercado."
            },
            {
              title: "¿Qué comisión cobra la plataforma oficial cetesdirecto.com por administrar tu inversión?",
              desc: "Costos de intermediación en México:",
              options: [
                "5% sobre el rendimiento bruto generado",
                "0% de comisiones por apertura, administración o custodia",
                "Una cuota fija de $150 MXN mensuales",
                "10% sobre cada retiro bancario"
              ],
              correct: 1,
              explanation: "Cetesdirecto fue creada por el Gobierno Federal operada por Nafin sin intermediarios ni comisiones para el inversionista."
            }
          ]
        },
        body: `<p>Aprende a poner tu dinero a trabajar en el instrumento más seguro de México: Valores gubernamentales regulados por BANXICO y SHCP.</p>
               <ul>
                 <li><strong>¿Qué es CETESdirecto?:</strong> Plataforma directa sin intermediarios bancarios ni comisiones.</li>
                 <li><strong>Plazos disponibles:</strong> 28 días, 91 días, 6 meses, 1 año y 2 años.</li>
                 <li><strong>Instrucción de ahorro recurrente:</strong> Automatiza la compra de títulos en cada fecha de cobro.</li>
               </ul>`
      },
      8: {
        title: "8. Portafolios Pasivos, ETFs y Retiro Temprano",
        tag: "Lección 8 de 8 (Carrera Financiera)",
        duration: "22 min",
        videoUrl: "https://www.youtube.com/embed/yQeT95m2r8o",
        videoCheckpoints: [
          {
            time: 30,
            timeLabel: "0:30",
            title: "¿Qué define el estado de 'Libertad Financiera'?",
            desc: "Objetivo final del programa educativo:",
            options: [
              "Tus ingresos pasivos o rendimientos cubren el 100% de tus gastos sin depender de un empleo tradicional",
              "Tener una gran cantidad de dinero en billetes en tu domicilio",
              "Dejar de consumir cualquier bien o servicio",
              "Ganar un salario alto sin tener ahorros"
            ],
            correct: 0,
            explanation: "¡Exacto! Libertad financiera es soberanía sobre tu tiempo: tu capital trabaja para ti y no tú para pagar cuentas.",
            rewindTo: 10
          },
          {
            time: 75,
            timeLabel: "1:15",
            title: "¿Qué postula la 'Regla del 4%' del Estudio Trinity para el retiro?",
            desc: "Tasa de retiro seguro:",
            options: [
              "Retirar un 4% anual de tu portafolio diversificado ajustado por inflación preserva el capital por décadas",
              "Aportar 4% de propina en todas las comidas",
              "Pagar un 4% de impuesto especial",
              "Que las inversiones rinden siempre exactamente 4%"
            ],
            correct: 0,
            explanation: "¡Correcto! La regla del 4% es el referente global para calcular cuándo puedes retirarte con tranquilidad.",
            rewindTo: 45
          },
          {
            time: 125,
            timeLabel: "2:05",
            title: "¿Cómo calculas tu 'Número de Libertad Financiera' (Regla de 25x)?",
            desc: "Fórmula de capital de retiro:",
            options: [
              "Multiplicando tu gasto anual por 25 (ej. si gastas $240,000/año, tu meta es $6,000,000 MXN)",
              "Multiplicando tu sueldo mensual por 12",
              "Dividiendo tus deudas entre 25",
              "Sumando tus últimos 3 aguinaldos"
            ],
            correct: 0,
            explanation: "¡Excelente! Gasto anual x 25 = Patrimonio necesario para vivir del 4% anual sin tocar el capital central.",
            rewindTo: 85
          }
        ],
        audio: { title: "La Regla del 4% y la Filosofía FIRE", desc: "Cómo calcular el monto exacto para vivir de tus rentas e inversiones sin depender de un jefe.", duration: "30 min" },
        book: { title: "El Pequeño Libro para Invertir con Sentido Común", author: "John C. Bogle", desc: "La obra maestra del fundador de Vanguard sobre invertir en el índice S&P 500 a bajo costo.", duration: "300 pág." },
        exercise: {
          questions: [
            {
              title: "Según la Regla del 4% (Estudio Trinity), ¿cuánto necesitas acumular para retirarte si gastas $300,000 MXN al año?",
              desc: "Aplica la fórmula: Gasto Anual x 25 = Patrimonio de Libertad:",
              options: [
                "$1,000,000 MXN",
                "$7,500,000 MXN invertidos en portafolio diversificado global",
                "$500,000 MXN",
                "$50,000,000 MXN"
              ],
              correct: 1,
              explanation: "$300,000 x 25 = $7,500,000 MXN. Retirar el 4% anual ($300k) ajustado a inflación preserva el capital indefinidamente."
            },
            {
              title: "¿Qué es un ETF (Exchange Traded Fund) indexado y qué ventaja ofrece al inversionista?",
              desc: "Diversificación y bajo costo:",
              options: [
                "Un préstamo personal bancario de alto rendimiento",
                "Un fondo cotizado que replica un índice bursátil (como el S&P 500), otorgando diversificación instantánea a muy bajo costo",
                "Un seguro de vida obligatorio con prima no deducible",
                "Una cuenta de ahorro que no genera rendimientos"
              ],
              correct: 1,
              explanation: "Con un solo título de un ETF indexado inviertes en cientos de las empresas más rentables del mundo, reduciendo el riesgo a costo mínimo."
            },
            {
              title: "¿Qué define verdaderamente el estado de 'Libertad Financiera'?",
              desc: "Objetivo final del programa educativo:",
              options: [
                "Tener un empleo de alta jerarquía con horario de 12 horas diarias",
                "Tus ingresos pasivos y rendimientos cubren el 100% de tus gastos sin depender de un empleo tradicional",
                "Tener muchas tarjetas de crédito con límites elevados",
                "Guardar todo el dinero en efectivo bajo custodia personal"
              ],
              correct: 1,
              explanation: "Libertad financiera es soberanía sobre tu tiempo: tu capital trabaja para ti y no tú para pagar cuentas."
            },
            {
              title: "¿Por qué la inversión indexada pasiva suele superar al 'trading activo' a largo plazo?",
              desc: "Evidencia histórica de los mercados:",
              options: [
                "Porque requiere estar pegado a la pantalla comprando y vendiendo a diario",
                "Históricamente más del 85% de los fondos activos no logran superar al índice de mercado tras comisiones e impuestos",
                "Porque duplica tu dinero de un mes a otro garantizado",
                "Porque no tiene ningún tipo de volatilidad temporal"
              ],
              correct: 1,
              explanation: "La evidencia demuestra que la inversión pasiva y paciente en índices supera a la gran mayoría de gestores y traders profesionales a lo largo del tiempo."
            },
            {
              title: "¿Cuál es el principal enemigo del inversionista a largo plazo según John Bogle?",
              desc: "Factores que destruyen el interés compuesto:",
              options: [
                "Las altas comisiones de intermediación y las reacciones emocionales impulsivas ante la volatilidad",
                "La diversificación en muchas empresas globales",
                "Reinvertir los dividendos periódicamente",
                "Empezar a invertir a temprana edad"
              ],
              correct: 0,
              explanation: "Los costos excesivos drenan el rendimiento compuesto, y el pánico en las caídas temporales del mercado lleva a vender en el peor momento."
            }
          ]
        },
        body: `<p>La estrategia definitiva para inversores a largo plazo: Diversificación global a través de fondos indexados (ETFs como VOO, IVVpeso, VT).</p>
               <ul>
                 <li><strong>El índice S&P 500:</strong> Las 500 empresas más sólidas y rentables del mercado estadounidense.</li>
                 <li><strong>Estrategia DCA (Dollar Cost Averaging):</strong> Aportar un monto fijo cada mes sin importar los altibajos del mercado.</li>
                 <li><strong>Tu número de libertad financiera:</strong> Plan de retiro y proyección patrimonial a 10, 15 y 20 años.</li>
               </ul>`
      }
    };

    function buildLesson(cfg) {
      const qs = Array.isArray(cfg.questions) && cfg.questions.length ? cfg.questions : [
        {
          title: cfg.exerciseTitle,
          desc: 'Selecciona la respuesta correcta:',
          options: cfg.options,
          correct: cfg.correct,
          explanation: cfg.explanation
        },
        {
          title: '¿Cuál es el beneficio directo de dominar ' + cfg.title.toLowerCase() + '?',
          desc: 'Aplica el concepto principal de esta lección:',
          options: [
            'Evitar decisiones impulsivas y proteger tu estabilidad económica',
            'Delegar tus decisiones financieras en terceros sin supervisión',
            'Gastar todo el ingreso disponible en la primera semana del mes',
            'Suspender el registro de tus gastos'
          ],
          correct: 0,
          explanation: 'Comprender este principio fortalece tu criterio para tomar decisiones informadas y proteger tu dinero.'
        },
        {
          title: '¿Qué error frecuente debe evitarse al poner en práctica este tema?',
          desc: 'Identifica la práctica contraria a la salud financiera:',
          options: [
            'Documentar por escrito tus movimientos y metas',
            'Actuar por impulso sin revisar tus números reales',
            'Revisar periódicamente tus avances',
            'Comparar alternativas antes de comprometer recursos'
          ],
          correct: 1,
          explanation: 'La improvisación y la falta de registro son los principales detonantes de fugas y desequilibrio financiero.'
        },
        {
          title: 'En tu plan financiero a largo plazo, ¿cómo impacta la constancia en este aspecto?',
          desc: 'Evalúa la importancia del hábito:',
          options: [
            'Genera resultados acumulativos que multiplican tu tranquilidad y patrimonio',
            'No tiene ningún impacto si los montos iniciales son moderados',
            'Solo funciona si se cuenta con ingresos extraordinarios',
            'Aumenta el estrés y reduce la capacidad de decisión'
          ],
          correct: 0,
          explanation: 'La disciplina sostenida en pequeños hábitos produce transformaciones patrimoniales profundas en el tiempo.'
        },
        {
          title: '¿Cuál es la primera acción recomendada tras finalizar esta lección?',
          desc: 'Paso práctico de implementación inmediata:',
          options: [
            'Postergar cualquier ajuste hasta el próximo año',
            'Auditar tu situación actual y establecer una meta concreta para esta semana',
            'Solicitar un crédito adicional sin plan de pago',
            'Descartar lo aprendido si no se tienen deudas urgentes'
          ],
          correct: 1,
          explanation: 'El aprendizaje se consolida cuando lo llevas a la práctica con una acción inmediata en tu día a día.'
        }
      ];

      const checkpointTimes = [
        { time: 25, timeLabel: '0:25', rewindTo: 10 },
        { time: 65, timeLabel: '1:05', rewindTo: 45 },
        { time: 110, timeLabel: '1:50', rewindTo: 90 }
      ];
      const dynamicCheckpoints = qs.slice(0, 3).map((qItem, idx) => ({
        time: checkpointTimes[idx].time,
        timeLabel: checkpointTimes[idx].timeLabel,
        title: qItem.q,
        desc: 'Pregunta de comprensión sobre ' + cfg.title + ':',
        options: qItem.options,
        correct: qItem.correct,
        explanation: qItem.explanation,
        rewindTo: checkpointTimes[idx].rewindTo
      }));

      return {
        title: cfg.id + '. ' + cfg.title,
        tag: 'Lección ' + (((cfg.id - 1) % 8) + 1) + ' de 8 (' + cfg.unit + ')',
        duration: '16 min',
        videoUrl: cfg.videoUrl,
        videoCheckpoints: dynamicCheckpoints,
        audio: { title: cfg.audio, desc: 'Episodio complementario de esta lección.', duration: '18 min' },
        book: { title: cfg.book, author: cfg.author, desc: 'Lectura recomendada para profundizar en el tema.' },
        exercise: {
          questions: qs
        },
                body: '<p><strong>Resumen ejecutivo.</strong> ' + cfg.explanation + '</p>' +
              '<p>Esta lección aborda <strong>' + cfg.title + '</strong> dentro de ' + cfg.unit + '. El objetivo es comprender el concepto, identificar su aplicación en la vida cotidiana y tomar decisiones financieras con mayor criterio.</p>' +
              '<h3>Conceptos clave</h3><ul>' +
              '<li><strong>Definición:</strong> ' + cfg.explanation + '</li>' +
              '<li><strong>Relevancia:</strong> Dominar este tema permite mejorar la organización financiera y reducir decisiones impulsivas.</li>' +
              '<li><strong>Enfoque práctico:</strong> Analiza tu situación actual y aplica el concepto con un ejemplo real.</li></ul>' +
              '<h3>Aplicación recomendada</h3><ul>' +
              '<li>Identifica una situación personal relacionada con el tema.</li>' +
              '<li>Define una acción concreta que puedas realizar esta semana.</li>' +
              '<li>Evalúa el resultado y ajusta tu decisión con base en lo aprendido.</li></ul>' +
              '<h3>Cierre</h3><p>La constancia en la aplicación de estos principios fortalece hábitos financieros sólidos y favorece un progreso sostenido.</p>'
      };
    }

    const UNIDADES_CATALOGO = <?= json_encode(array_values($unidadesAula)) ?>;
    const UNIDADES_QUIZ_DEFAULTS = {
      2: { exerciseTitle: '¿Qué paso mejora de inmediato el control de tus gastos?', options: ['Ignorar compras menores a $100', 'Clasificar gastos y definir un presupuesto base cero', 'Usar la tarjeta para todo sin revisar', 'Esperar a fin de año para hacer cuentas'], correct: 1, explanation: 'Asignar cada peso con presupuesto base cero y clasificar movimientos elimina fugas de capital.' },
      3: { exerciseTitle: '¿Qué estrategia reduce el costo total de intereses al salir de deudas?', options: ['Pagar solo el mínimo', 'Atacar primero la tasa más alta (avalancha) o saldo menor (bola de nieve)', 'Solicitar otro préstamo para pagar el mínimo', 'Dejar de revisar el estado de cuenta'], correct: 1, explanation: 'Tanto bola de nieve como avalancha ordenan tus pagos para liquidar deudas sin pedir nuevos préstamos.' },
      4: { exerciseTitle: '¿Cuál es el propósito principal del fondo de emergencia?', options: ['Invertir en activos de alto riesgo', 'Cubrir de 3 a 6 meses de gastos esenciales ante imprevistos', 'Pagar vacaciones anuales', 'Reemplazar un presupuesto'], correct: 1, explanation: 'Un fondo líquido de 3 a 6 meses evita que cualquier imprevisto te obligue a endeudarte.' },
      5: { exerciseTitle: '¿Qué factor pesa más para mantener un buen score en Buró de Crédito?', options: ['Tener muchas tarjetas al límite', 'Pagar puntualmente y mantener bajo el porcentaje de uso', 'Cerrar todas las cuentas el mismo día', 'Consultar el reporte cada hora'], correct: 1, explanation: 'La puntualidad y un uso moderado de tu línea de crédito fortalecen tu historial.' },
      6: { exerciseTitle: '¿Qué ventaja ofrece automatizar tus finanzas con plantillas y apps?', options: ['Evitar revisar tus saldos', 'Detectar desviaciones y automatizar ahorro y pagos a tiempo', 'Gastar más sin darte cuenta', 'Sustituir los ingresos'], correct: 1, explanation: 'Las herramientas digitales convierten el seguimiento financiero en una rutina rápida y precisa.' },
      7: { exerciseTitle: '¿Qué instrumento de renta fija en México está respaldado por el Gobierno Federal?', options: ['Criptomonedas', 'CETES y bonos gubernamentales', 'Acciones individuales', 'Préstamos informales'], correct: 1, explanation: 'CETES y bonos gubernamentales ofrecen rendimiento conocido y bajo riesgo para tus metas.' },
      8: { exerciseTitle: '¿Qué caracteriza a la estrategia Dollar Cost Averaging (DCA) en ETFs?', options: ['Intentar adivinar el día más bajo del mercado', 'Invertir montos periódicos constantes sin importar el ruido diario', 'Invertir todo en una sola acción', 'Vender en cada caída'], correct: 1, explanation: 'Aportar periódicamente reduce el riesgo de entrar en un mal momento y aprovecha el largo plazo.' },
      9: { exerciseTitle: '¿Qué beneficio combina un Plan Personal de Retiro (PPR)?', options: ['Liquidez diaria sin comisiones', 'Ahorro para el retiro con deducciones fiscales legales', 'Exención automática de cualquier seguro', 'Crédito inmediato'], correct: 1, explanation: 'El PPR permite construir patrimonio para el retiro mientras optimizas tu carga fiscal anual.' },
      10: { exerciseTitle: '¿Qué regla financiera es clave al iniciar un emprendimiento?', options: ['Mezclar el dinero personal con el del negocio', 'Separar cuentas, validar demanda y cuidar el flujo de caja', 'Gastar todo el capital antes de vender', 'Fijar precios sin calcular costos'], correct: 1, explanation: 'Separar cuentas y controlar flujo de caja y márgenes mantiene sano el negocio.' },
      11: { exerciseTitle: '¿Qué permiten las FIBRAs en México?', options: ['Comprar una propiedad solo con millones de pesos', 'Invertir en bienes raíces generadores de renta desde montos accesibles', 'Evitar cualquier mantenimiento', 'Obtener ganancias garantizadas sin riesgo'], correct: 1, explanation: 'Las FIBRAs democratizan la inversión inmobiliaria con distribuciones periódicas.' },
      12: { exerciseTitle: '¿Cómo calcula la regla del 4% tu meta de independencia financiera?', options: ['Multiplicando tu salario mensual por 12', 'Multiplicando tu gasto anual necesario por 25', 'Sumando el límite de tus tarjetas', 'Dividiendo tus deudas entre 4'], correct: 1, explanation: 'Con un portafolio equivalente a 25 veces tu gasto anual, un retiro del 4% anual busca sostener tu estilo de vida.' }
    };

    UNIDADES_CATALOGO.forEach(function (u) {
      if (u.id === 1) return;
      const qDef = UNIDADES_QUIZ_DEFAULTS[u.id] || UNIDADES_QUIZ_DEFAULTS[2];
      Object.keys(u.lecciones).forEach(function (lIdStr) {
        const lId = Number(lIdStr);
        lessonsData[lId] = buildLesson({
          id: lId,
          title: u.lecciones[lIdStr],
          unit: 'Semestre ' + u.semestre + ' · Unidad ' + u.id,
          videoUrl: u.videoUrl,
          audio: u.lecciones[lIdStr],
          book: u.book,
          author: u.author,
          exerciseTitle: qDef.exerciseTitle,
          options: qDef.options,
          correct: qDef.correct,
          explanation: qDef.explanation
        });
      });
    });

    // ============================================================
    // GESTIÓN DEL CUESTIONARIO INTERACTIVO EN TIEMPO REAL DEL VIDEO
    // ============================================================
    let ytPlayer = null;
    let ytPollInterval = null;
    let vquizActiveCheckpoint = null;
    let vquizSelectedOption = null;
    let vquizAutoPause = true;

    function getYouTubeVideoId(url) {
      if (!url) return '';
      const match = url.match(/(?:embed\/|v\/|watch\?v=|youtu\.be\/|\/v=)([a-zA-Z0-9_-]+)/);
      return match ? match[1] : '';
    }

    function formatYTUrlWithAPI(url) {
      if (!url) return '';
      let cleanUrl = url;
      if (!cleanUrl.includes('enablejsapi=1')) {
        cleanUrl += (cleanUrl.includes('?') ? '&' : '?') + 'enablejsapi=1&rel=0&modestbranding=1';
      }
      if (!cleanUrl.includes('origin=') && window.location && /^https?:/.test(window.location.origin)) {
        cleanUrl += '&origin=' + encodeURIComponent(window.location.origin);
      }
      return cleanUrl;
    }

    // Persistencia de respuestas completadas en LocalStorage
    function getVquizState() {
      try {
        return JSON.parse(localStorage.getItem('vquiz_completed_answers') || '{}');
      } catch(e) {
        return {};
      }
    }

    function isVquizAnswered(lessonId, cpIndex) {
      const state = getVquizState();
      return !!state[`${lessonId}_${cpIndex}`];
    }

    function markVquizAnswered(lessonId, cpIndex) {
      const state = getVquizState();
      state[`${lessonId}_${cpIndex}`] = true;
      try {
        localStorage.setItem('vquiz_completed_answers', JSON.stringify(state));
      } catch(e) {}
      renderVquizBar(lessonId);
    }

    // Callback oficial de la API de YouTube
    window.onYouTubeIframeAPIReady = function() {
      initYouTubePlayer();
    };
    // La API puede cargar antes de definirse el callback: inicializar si ya está lista
    if (window.YT && window.YT.Player) {
      initYouTubePlayer();
    }

    function initYouTubePlayer() {
      const iframe = document.getElementById('lessonVideoIframe');
      if (!iframe || !window.YT || !window.YT.Player) return;
      if (ytPlayer) return;

      try {
        ytPlayer = new YT.Player('lessonVideoIframe', {
          events: {
            'onStateChange': onPlayerStateChange
          }
        });
      } catch(e) {
        console.warn('Modo asistido sin control directo de API YouTube:', e);
      }
    }

    function onPlayerStateChange(event) {
      // 1 = YT.PlayerState.PLAYING
      if (window.YT && event.data === window.YT.PlayerState.PLAYING) {
        startTrackingVideoTime();
      } else {
        stopTrackingVideoTime();
      }
    }

    function startTrackingVideoTime() {
      stopTrackingVideoTime();
      ytPollInterval = setInterval(checkVideoPlaybackTime, 350);
    }

    function stopTrackingVideoTime() {
      if (ytPollInterval) {
        clearInterval(ytPollInterval);
        ytPollInterval = null;
      }
    }

    let vquizTriggeredSession = {};

    function checkVideoPlaybackTime() {
      if (!ytPlayer || typeof ytPlayer.getCurrentTime !== 'function') return;
      const currentSec = ytPlayer.getCurrentTime();
      const lesson = lessonsData[currentLesson];
      if (!lesson || !lesson.videoCheckpoints) return;

      // Actualizar estilo visual del chip más cercano
      highlightActiveChip(currentSec);

      if (!vquizAutoPause) return;
      if (vquizActiveCheckpoint !== null) return; // ya hay una pregunta abierta

      for (let idx = 0; idx < lesson.videoCheckpoints.length; idx++) {
        const cp = lesson.videoCheckpoints[idx];
        const key = currentLesson + '_' + idx;
        if (isVquizAnswered(currentLesson, idx) || vquizTriggeredSession[key]) continue;
        if (currentSec >= cp.time) {
          vquizTriggeredSession[key] = true;
          triggerVideoCheckpoint(idx);
          break;
        }
      }
    }

    function highlightActiveChip(currentSec) {
      const lesson = lessonsData[currentLesson];
      if (!lesson || !lesson.videoCheckpoints) return;
      lesson.videoCheckpoints.forEach((cp, idx) => {
        const chip = document.getElementById(`vquizChip_${idx}`);
        if (!chip) return;
        if (!isVquizAnswered(currentLesson, idx) && Math.abs(currentSec - cp.time) <= 8) {
          chip.classList.add('current');
        } else {
          chip.classList.remove('current');
        }
      });
    }

    function triggerVideoCheckpoint(index) {
      const lesson = lessonsData[currentLesson];
      if (!lesson || !lesson.videoCheckpoints || !lesson.videoCheckpoints[index]) return;
      const cp = lesson.videoCheckpoints[index];
      
      vquizActiveCheckpoint = index;
      vquizSelectedOption = null;

      // Pausar video automáticamente
      if (ytPlayer && typeof ytPlayer.pauseVideo === 'function') {
        ytPlayer.pauseVideo();
      }

      // Llenar contenido del modal en video
      document.getElementById('vquizTimeBadge').innerHTML = '<i class="fi fi-rr-clock"></i> Pausa en ' + cp.timeLabel;
      document.getElementById('vquizStepBadge').textContent = 'Pregunta ' + (index + 1) + ' de ' + lesson.videoCheckpoints.length;
      document.getElementById('vquizTitle').textContent = cp.title;
      document.getElementById('vquizDesc').textContent = cp.desc;

      const letters = ['A', 'B', 'C', 'D'];
      const optHtml = cp.options.map((opt, i) => {
        return `<button type="button" class="vquiz-option-btn" id="vquizOpt_${i}" onclick="selectVquizOption(${i})">
          <span class="vquiz-option-letter">${letters[i]}</span>
          <span>${opt}</span>
        </button>`;
      }).join('');
      document.getElementById('vquizOptionsContainer').innerHTML = optHtml;

      const feedback = document.getElementById('vquizFeedback');
      feedback.className = 'vquiz-feedback';
      feedback.style.display = 'none';

      document.getElementById('vquizBtnSubmit').style.display = 'inline-flex';
      document.getElementById('vquizBtnContinue').style.display = 'none';
      document.getElementById('vquizBtnRewind').style.display = 'none';

      const overlay = document.getElementById('videoQuizOverlay');
      if (overlay) overlay.classList.add('active');
    }

    function selectVquizOption(index) {
      vquizSelectedOption = index;
      const buttons = document.querySelectorAll('#vquizOptionsContainer .vquiz-option-btn');
      buttons.forEach((btn, i) => {
        if (i === index) btn.classList.add('selected');
        else btn.classList.remove('selected');
      });
      const feedback = document.getElementById('vquizFeedback');
      if (feedback) feedback.style.display = 'none';
    }

    function checkVideoQuestion() {
      if (vquizActiveCheckpoint === null) return;
      const lesson = lessonsData[currentLesson];
      if (!lesson || !lesson.videoCheckpoints) return;
      const cp = lesson.videoCheckpoints[vquizActiveCheckpoint];
      const feedback = document.getElementById('vquizFeedback');

      if (vquizSelectedOption === null) {
        feedback.className = 'vquiz-feedback error';
        feedback.style.display = 'block';
        feedback.innerHTML = '<i class="fi fi-rr-exclamation"></i> Por favor selecciona una de las opciones antes de comprobar.';
        return;
      }

      if (vquizSelectedOption === cp.correct) {
        markVquizAnswered(currentLesson, vquizActiveCheckpoint);
        feedback.className = 'vquiz-feedback success';
        feedback.style.display = 'block';
        feedback.innerHTML = `<i class="fi fi-sr-sparkles" style="color:#f59e0b;"></i> <strong>¡Excelente comprensión!</strong> ${cp.explanation}<br><span style="font-size:14px; font-weight:700;">+25 Puntos ganados en tu progreso <i class="fi fi-sr-star" style="color:#f59e0b;"></i></span>`;
        
        document.getElementById('vquizBtnSubmit').style.display = 'none';
        document.getElementById('vquizBtnContinue').style.display = 'inline-flex';
        document.getElementById('vquizBtnRewind').style.display = 'none';

        checkAllVideoCheckpointsCompleted(lesson);
      } else {
        feedback.className = 'vquiz-feedback error';
        feedback.style.display = 'block';
        feedback.innerHTML = `<i class="fi fi-sr-cross-circle" style="color:#ef4444;"></i> <strong>Esa no es la respuesta correcta.</strong> Puedes repasar el fragmento reciente del video o intentarlo de nuevo.`;

        document.getElementById('vquizBtnRewind').style.display = 'inline-flex';
      }
    }

    function resumeVideoAfterQuiz() {
      const overlay = document.getElementById('videoQuizOverlay');
      if (overlay) overlay.classList.remove('active');
      vquizActiveCheckpoint = null;

      if (ytPlayer && typeof ytPlayer.playVideo === 'function') {
        ytPlayer.playVideo();
      }
    }

    function rewindVideoSegment() {
      const overlay = document.getElementById('videoQuizOverlay');
      if (overlay) overlay.classList.remove('active');
      
      const lesson = lessonsData[currentLesson];
      const cp = lesson && lesson.videoCheckpoints && lesson.videoCheckpoints[vquizActiveCheckpoint];
      vquizActiveCheckpoint = null;

      if (ytPlayer) {
        const targetSec = (cp && cp.rewindTo !== undefined) ? cp.rewindTo : Math.max(0, (cp ? cp.time : 15) - 15);
        if (typeof ytPlayer.seekTo === 'function') {
          ytPlayer.seekTo(targetSec, true);
        }
        if (typeof ytPlayer.playVideo === 'function') {
          ytPlayer.playVideo();
        }
      }
    }

    function skipVideoQuestion() {
      resumeVideoAfterQuiz();
    }

    function jumpToVideoCheckpoint(index) {
      const lesson = lessonsData[currentLesson];
      if (!lesson || !lesson.videoCheckpoints || !lesson.videoCheckpoints[index]) return;
      const cp = lesson.videoCheckpoints[index];

      if (ytPlayer && typeof ytPlayer.seekTo === 'function') {
        ytPlayer.seekTo(cp.time, true);
        ytPlayer.pauseVideo();
      }
      triggerVideoCheckpoint(index);
    }

    function toggleAutoPause(checked) {
      vquizAutoPause = checked;
    }

    function renderVquizBar(lessonId) {
      const container = document.getElementById('vquizChipsContainer');
      const scoreText = document.getElementById('vquizScoreText');
      if (!container) return;

      const lesson = lessonsData[lessonId];
      if (!lesson || !lesson.videoCheckpoints || lesson.videoCheckpoints.length === 0) {
        container.innerHTML = '<span style="font-size:14px; color:#64748b;">No hay puntos de control en esta lección.</span>';
        if (scoreText) scoreText.textContent = 'Sin cuestionario';
        return;
      }

      let completedCount = 0;
      const chipsHtml = lesson.videoCheckpoints.map((cp, idx) => {
        const answered = isVquizAnswered(lessonId, idx);
        if (answered) completedCount++;
        return `<button type="button" class="vquiz-chip-btn ${answered ? 'completed' : ''}" id="vquizChip_${idx}" onclick="jumpToVideoCheckpoint(${idx})" title="Clic para ir a este punto y responder">
          <span>${answered ? '<i class="fi fi-rr-check"></i>' : '<i class="fi fi-rr-clock"></i> ' + cp.timeLabel}</span>
          <span>Pregunta ${idx + 1}: ${cp.title.length > 34 ? cp.title.substring(0, 32) + '...' : cp.title}</span>
        </button>`;
      }).join('');

      container.innerHTML = chipsHtml;
      if (scoreText) {
        scoreText.textContent = `${completedCount}/${lesson.videoCheckpoints.length} superadas (+${completedCount * 25} XP)`;
      }
    }

    function checkAllVideoCheckpointsCompleted(lesson) {
      let allDone = true;
      lesson.videoCheckpoints.forEach((cp, idx) => {
        if (!isVquizAnswered(currentLesson, idx)) allDone = false;
      });

      if (allDone) {
        setTimeout(() => {
          const feedback = document.getElementById('vquizFeedback');
          if (feedback) {
            feedback.innerHTML += `<div style="margin-top:8px; padding-top:8px; border-top:1px dashed #6ee7b7; font-weight:700; color:#06402d;"><i class="fi fi-rr-trophy"></i> ¡Felicitaciones! Has completado todas las preguntas de comprensión de este video.</div>`;
          }
        }, 300);
      }
    }

    // ============================================================
    // TABS Y NAVEGACIÓN GENERAL DE LECCIONES
    // ============================================================
    function switchLessonTab(tab) {
      const tabs = ['video', 'ejercicio', 'audio', 'libro', 'texto'];
      tabs.forEach(t => {
        const btn = document.getElementById('btnTab' + t.charAt(0).toUpperCase() + t.slice(1));
        const pane = document.getElementById('pane' + t.charAt(0).toUpperCase() + t.slice(1));
        if (btn) {
          if (t === tab) btn.classList.add('active');
          else btn.classList.remove('active');
        }
        if (pane) {
          if (t === tab) {
            pane.classList.add('active');
            pane.style.display = 'block';
          } else {
            pane.classList.remove('active');
            pane.style.display = 'none';
          }
        }
      });
    }

        let exerciseState = { steps: [], step: 0, score: 0, selected: null, answered: false };
    let audioTimerInterval = null; let audioElapsedSec = 0; let audioTotalSec = 0;

    function getExerciseSteps(data) {
      const ex = data && data.exercise;
      if (!ex) return [];
      if (Array.isArray(ex.questions) && ex.questions.length) {
        return ex.questions.map(q => ({
          title: q.title || ex.title,
          desc: q.desc || 'Selecciona la opción correcta:',
          options: q.options || [],
          correct: q.correct,
          explanation: q.explanation || ex.explanation || ''
        }));
      }
      return [{
        title: ex.title || 'Ejercicio práctico',
        desc: ex.desc || 'Selecciona la opción correcta:',
        options: ex.options || [],
        correct: ex.correct,
        explanation: ex.explanation || ''
      }];
    }

    function renderExerciseForLesson(data) {
      exerciseState = {
        steps: getExerciseSteps(data),
        step: 0,
        score: 0,
        answers: {},
        selected: null,
        answered: false
      };
      renderExerciseStep();
    }

    function renderExerciseStep() {
      const steps = exerciseState.steps;
      const total = steps.length || 1;
      const step = steps[exerciseState.step];
      const feedback = document.getElementById('exerciseFeedback');
      const optsWrap = document.getElementById('exerciseOptionsContainer');
      const btnPrev = document.getElementById('btnPrevExercise');
      const btnNext = document.getElementById('btnNextExercise');
      const btnRetry = document.getElementById('btnRetryExercise');
      if (!step) return;

      const prev = exerciseState.answers[exerciseState.step];
      exerciseState.selected = prev ? prev.selected : null;
      exerciseState.answered = !!prev;

      // El título principal debe ser la pregunta real (step.title), y la descripción el subtítulo/instrucción
      const questionTitle = step.title || step.desc || 'Ejercicio práctico';
      const questionDesc = (step.title && step.desc && step.desc !== step.title) ? step.desc : '';

      document.getElementById('exerciseTitle').textContent = questionTitle;
      document.getElementById('exerciseDesc').textContent = questionDesc;

      const stepLabel = document.getElementById('exerciseStepLabel');
      if (stepLabel) {
        if (total > 1) {
          stepLabel.style.display = 'inline-block';
          stepLabel.textContent = 'Pregunta ' + (exerciseState.step + 1) + ' de ' + total;
        } else {
          stepLabel.style.display = 'none';
        }
      }

      document.getElementById('exerciseScoreLabel').textContent = exerciseState.score + ' pts';

      const progressPct = prev ? Math.round(((exerciseState.step + 1) / total) * 100) : Math.round((exerciseState.step / total) * 100);
      document.getElementById('exerciseProgressFill').style.width = progressPct + '%';

      optsWrap.innerHTML = step.options.map((opt, idx) => {
        const letter = String.fromCharCode(65 + idx);
        return '<button type="button" class="exercise-option" data-idx="' + idx + '" onclick="selectExerciseOption(' + idx + ')">' +
          '<span class="exercise-option-letter">' + letter + '</span><span>' + opt + '</span>' +
        '</button>';
      }).join('');

      feedback.style.display = 'none';
      feedback.className = 'exercise-feedback';
      feedback.innerHTML = '';

      const isLast = exerciseState.step >= total - 1;

      if (btnPrev) {
        btnPrev.style.display = total > 1 ? 'inline-flex' : 'none';
        btnPrev.disabled = (exerciseState.step === 0);
        btnPrev.style.opacity = (exerciseState.step === 0) ? '0.45' : '1';
        btnPrev.style.cursor = (exerciseState.step === 0) ? 'not-allowed' : 'pointer';
        btnPrev.innerHTML = '← Atrás';
      }
      if (btnNext) {
        if (total > 1) {
          btnNext.style.display = 'inline-flex';
          const canContinue = !!prev;
          btnNext.disabled = !canContinue;
          btnNext.style.opacity = canContinue ? '1' : '0.45';
          btnNext.style.cursor = canContinue ? 'pointer' : 'not-allowed';
          if (isLast) {
            btnNext.innerHTML = '<i class="fi fi-sr-check-circle"></i> Finalizar Ejercicio';
            btnNext.style.background = 'linear-gradient(135deg, #10b981, #059669)';
            btnNext.style.boxShadow = '0 8px 18px rgba(16,185,129,.28)';
          } else {
            btnNext.innerHTML = 'Continuar →';
            btnNext.style.background = 'linear-gradient(135deg, #0ea5e9, #2563eb)';
            btnNext.style.boxShadow = '0 8px 18px rgba(37,99,235,.28)';
          }
        } else {
          btnNext.style.display = 'none';
        }
      }
      if (btnRetry) {
        btnRetry.style.display = prev ? 'inline-flex' : 'none';
      }

      if (prev) {
        document.querySelectorAll('.exercise-option').forEach((el, idx) => {
          if (idx === step.correct) el.classList.add('correct');
          if (idx === prev.selected && !prev.correct) el.classList.add('incorrect');
          el.disabled = true;
        });
        feedback.style.display = 'block';
        feedback.className = 'exercise-feedback ' + (prev.correct ? 'is-good' : 'is-bad');
        const cleanExp = String(step.explanation || '').replace(/^[¡!]?\s*(Correcto|Exacto|Excelente|Muy bien|Perfecto|Genial|Así es)[.!]?\s*/i, '').trim();
        feedback.innerHTML = (prev.correct
          ? '<i class="fi fi-sr-check-circle" style="color:#10b981; margin-right:6px;"></i><strong>¡Correcto!</strong> ' + (cleanExp || step.explanation)
          : '<i class="fi fi-sr-cross-circle" style="color:#ef4444; margin-right:6px;"></i><strong>Respuesta incorrecta.</strong> ' + (cleanExp || step.explanation || 'La respuesta correcta está resaltada en verde.'))
          + (isLast ? '<div style="margin-top:8px; font-weight:700; color:var(--verde-principal);"><i class="fi fi-sr-sparkles"></i> Has completado esta actividad práctica (+ ' + exerciseState.score + ' pts).</div>' : '');

        if (isLast) document.getElementById('exerciseProgressFill').style.width = '100%';
      }
    }

    function selectExerciseOption(index) {
      if (exerciseState.answered) return;
      exerciseState.selected = index;
      checkExercise();
    }

    function checkExercise() {
      const step = exerciseState.steps[exerciseState.step];
      const feedback = document.getElementById('exerciseFeedback');
      if (!step) return;
      if (exerciseState.selected === null) {
        feedback.style.display = 'block';
        feedback.className = 'exercise-feedback is-warn';
        feedback.innerHTML = '<strong>Selecciona una opción</strong> antes de comprobar.';
        return;
      }
      const correct = exerciseState.selected === step.correct;
      exerciseState.answered = true;
      if (!exerciseState.answers[exerciseState.step]) {
        exerciseState.answers[exerciseState.step] = { selected: exerciseState.selected, correct };
        if (correct) exerciseState.score += 50;
      }
      renderExerciseStep();
    }

    function nextExerciseStep() {
      if (exerciseState.step < exerciseState.steps.length - 1) {
        exerciseState.step += 1;
        renderExerciseStep();
      } else {
        finishExercise();
      }
    }

    function finishExercise() {
      const steps = exerciseState.steps;
      const total = steps.length || 5;
      let correctCount = 0;
      for (let i = 0; i < total; i++) {
        if (exerciseState.answers[i] && exerciseState.answers[i].correct) {
          correctCount++;
        }
      }

      try {
        localStorage.setItem('exercise_completed_' + currentLesson, 'true');
      } catch(e) {}

      exerciseState.completed = true;
      renderExerciseCompletedView(correctCount, total);
    }

    function renderExerciseCompletedView(correctCount, total) {
      document.getElementById('exerciseTitle').textContent = '¡Actividad Práctica Concluida!';
      document.getElementById('exerciseDesc').textContent = 'Has respondido las ' + total + ' preguntas de esta lección.';
      document.getElementById('exerciseProgressFill').style.width = '100%';
      const stepLabel = document.getElementById('exerciseStepLabel');
      if (stepLabel) {
        stepLabel.style.display = 'inline-block';
        stepLabel.textContent = total + '/' + total;
      }
      document.getElementById('exerciseScoreLabel').textContent = exerciseState.score + ' pts';

      const feedback = document.getElementById('exerciseFeedback');
      if (feedback) feedback.style.display = 'none';

      const isPerfect = (correctCount === total);
      const pct = Math.round((correctCount / total) * 100);

      const optsWrap = document.getElementById('exerciseOptionsContainer');
      optsWrap.innerHTML = `
        <div style="text-align:center; padding:32px 20px; background:linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%); border-radius:18px; border:2px solid #86efac; margin:10px 0 20px;">
          <div style="width:74px; height:74px; margin:0 auto 16px; border-radius:50%; background:linear-gradient(135deg, #10b981, #059669); display:grid; place-items:center; color:#fff; font-size:36px; box-shadow:0 10px 24px rgba(16,185,129,.35);">
            <i class="fi fi-sr-trophy"></i>
          </div>
          <h3 style="font-size:22px; font-weight:800; color:#064e3b; margin:0 0 6px;">
            ${isPerfect ? '¡Puntaje Perfecto! <i class="fi fi-sr-star" style="color:#f59e0b;"></i>' : '¡Excelente Trabajo! <i class="fi fi-sr-trophy" style="color:#10b981;"></i>'}
          </h3>
          <p style="font-size:15px; color:#047857; margin:0 0 20px;">
            ${isPerfect ? 'Has dominado al 100% los conceptos de esta lección.' : 'Has completado todas las preguntas de evaluación práctica.'}
          </p>

          <div style="display:inline-flex; align-items:center; justify-content:center; gap:24px; background:#fff; padding:16px 32px; border-radius:16px; border:1px solid #d1fae5; box-shadow:0 6px 16px rgba(0,0,0,0.06); margin-bottom:24px; flex-wrap:wrap;">
            <div style="text-align:center;">
              <div style="font-size:26px; font-weight:800; color:#10b981;">${correctCount} / ${total}</div>
              <div style="font-size:13px; color:#64748b; font-weight:600;">Aciertos (${pct}%)</div>
            </div>
            <div style="width:1px; height:36px; background:#cbd5e1;"></div>
            <div style="text-align:center;">
              <div style="font-size:26px; font-weight:800; color:#f59e0b;">+${exerciseState.score} pts</div>
              <div style="font-size:13px; color:#64748b; font-weight:600;">Puntaje obtenido</div>
            </div>
          </div>

          <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
            <button type="button" onclick="switchLessonTab('video')" class="exercise-btn" style="background:linear-gradient(135deg, #10b981, #059669); color:#fff; border:none; padding:12px 22px; border-radius:12px; font-weight:700; font-size:14.5px; box-shadow:0 8px 18px rgba(16,185,129,.25); cursor:pointer;">
              <i class="fi fi-rr-play-alt"></i> Volver a la clase
            </button>
            <button type="button" onclick="reviewExerciseAnswers()" class="exercise-btn" style="background:#f8fafc; color:#334155; border:1.5px solid #cbd5e1; padding:12px 20px; border-radius:12px; font-weight:700; font-size:14.5px; cursor:pointer;">
              <i class="fi fi-rr-eye"></i> Revisar respuestas
            </button>
            <button type="button" onclick="retryExercise()" class="exercise-btn" style="background:#f1f5f9; color:#475569; border:1.5px solid #cbd5e1; padding:12px 20px; border-radius:12px; font-weight:700; font-size:14.5px; cursor:pointer;">
              <i class="fi fi-rr-refresh"></i> Reintentar
            </button>
          </div>
        </div>
      `;

      const btnPrev = document.getElementById('btnPrevExercise');
      const btnNext = document.getElementById('btnNextExercise');
      const btnRetry = document.getElementById('btnRetryExercise');
      if (btnPrev) btnPrev.style.display = 'none';
      if (btnNext) btnNext.style.display = 'none';
      if (btnRetry) btnRetry.style.display = 'none';
    }

    function reviewExerciseAnswers() {
      exerciseState.completed = false;
      exerciseState.step = 0;
      renderExerciseStep();
    }

    function prevExerciseStep() {
      if (exerciseState.step > 0) {
        exerciseState.step -= 1;
        renderExerciseStep();
      }
    }

    function retryExercise() {
      renderExerciseForLesson(lessonsData[currentLesson]);
    }
    function parseAudioDuration(text) { const m = String(text || '').match(/(\d+)/); return Math.max(60, (m ? parseInt(m[1], 10) : 18) * 60); }
    function formatAudioTime(sec) { sec = Math.max(0, Math.floor(sec)); const h = Math.floor(sec / 3600), m = Math.floor((sec % 3600) / 60), s = sec % 60; return (h > 0 ? String(h).padStart(2,'0') + ':' : '') + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0'); }
    function renderAudioTime() { const el = document.getElementById('audioTimeDisplay'); if (el) el.innerHTML = '<i class="fi fi-rr-clock"></i> ' + formatAudioTime(audioElapsedSec) + ' / ' + formatAudioTime(audioTotalSec); }
    function stopAudioTimer(reset) { if (audioTimerInterval) { clearInterval(audioTimerInterval); audioTimerInterval = null; } if (reset) audioElapsedSec = 0; renderAudioTime(); }
    function startAudioTimer() { stopAudioTimer(false); if (!audioTotalSec) audioTotalSec = parseAudioDuration(document.getElementById('audioDuration')?.textContent); renderAudioTime(); audioTimerInterval = setInterval(() => { audioElapsedSec += 1; if (audioElapsedSec >= audioTotalSec) { audioElapsedSec = audioTotalSec; renderAudioTime(); stopAudioTimer(false); togglePlayAudioDemo(document.getElementById('btnPlayAudio'), true); return; } renderAudioTime(); }, 1000); }
    function resetAudioForLesson() { window.audioDemoActive = false; const btn = document.getElementById('btnPlayAudio'); if (btn) { btn.innerHTML = '<i class="fi fi-rr-play"></i> Reproducir episodio'; btn.style.background = 'var(--verde-claro)'; } if ('speechSynthesis' in window) window.speechSynthesis.cancel(); audioTotalSec = parseAudioDuration(document.getElementById('audioDuration')?.textContent); stopAudioTimer(true); }
    function togglePlayAudioDemo(btn, ended) {
      btn = btn || document.getElementById('btnPlayAudio');
      if (ended) { window.audioDemoActive = false; if (btn) { btn.innerHTML = '<i class="fi fi-rr-play"></i> Reproducir episodio'; btn.style.background = 'var(--verde-claro)'; } if ('speechSynthesis' in window) window.speechSynthesis.cancel(); return; }
      if (!window.audioDemoActive) {
        window.audioDemoActive = true;
        if (btn) { btn.innerHTML = '<i class="fi fi-rr-pause"></i> Pausar episodio'; btn.style.background = '#e11d48'; }
        startAudioTimer();
        if ('speechSynthesis' in window) { window.speechSynthesis.cancel(); const title = document.getElementById('audioTitle').textContent; const desc = document.getElementById('audioDesc').textContent; const utter = new SpeechSynthesisUtterance('Reproduciendo episodio: ' + title + '. ' + desc); utter.lang = 'es-MX'; window.speechSynthesis.speak(utter); }
      } else {
        window.audioDemoActive = false;
        if (btn) { btn.innerHTML = '<i class="fi fi-rr-play"></i> Reproducir episodio'; btn.style.background = 'var(--verde-claro)'; }
        stopAudioTimer(false);
        if ('speechSynthesis' in window) window.speechSynthesis.cancel();
      }
    }

        function buildBookHtml() {
      const data = lessonsData[currentLesson] || {};
      const title = (data.book && data.book.title) || 'Lectura de la lección';
      const author = (data.book && data.book.author) || 'Educación Financiera';
      const desc = (data.book && data.book.desc) || '';
      const body = (data.body || '<p>Contenido no disponible.</p>');
      const lessonLabel = data.tag || ('Lección ' + currentLesson);
      return '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' + title + '</title>' +
        '<style>body{font-family:"Segoe UI",Arial,sans-serif;margin:0;background:#eef2f7;color:#0f172a}.wrap{max-width:920px;margin:0 auto;padding:32px 20px 48px}.card{background:#fff;border:1px solid #dbe4ee;border-radius:18px;padding:40px;box-shadow:0 10px 30px rgba(15,23,42,.06)}.eyebrow{display:inline-block;font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:#065f46;background:#ecfdf5;border:1px solid #bbf7d0;padding:4px 10px;border-radius:999px;margin-bottom:14px}h1{color:#06402d;margin:0 0 10px;font-size:34px;line-height:1.25} .meta{color:#475569;margin:0 0 22px;font-size:14px} .meta strong{color:#1e293b}.desc{background:#f8fafc;border-left:4px solid #00703c;color:#334155;padding:14px 16px;border-radius:8px;margin:0 0 28px;line-height:1.7}.section{margin-top:28px}.section h2{font-size:18px;color:#0f172a;margin:0 0 12px;padding-bottom:8px;border-bottom:1px solid #e2e8f0}.content{font-size:16px;line-height:1.85;color:#1e293b}.content p{margin:0 0 16px}.content ul{padding-left:22px;margin:0 0 16px}.content li{margin-bottom:10px}.note{margin-top:28px;padding:14px 16px;background:#fffbeb;border:1px solid #fde68a;border-radius:10px;color:#92400e;font-size:14px;line-height:1.6}footer{margin-top:30px;padding-top:16px;border-top:1px solid #e2e8f0;color:#64748b;font-size:13px;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}</style></head><body><div class="wrap"><article class="card">' +
        '<span class="eyebrow">' + lessonLabel + '</span><h1>' + title + '</h1><p class="meta"><strong>Autor:</strong> ' + author + ' &nbsp;|&nbsp; <strong>Programa:</strong> Educación Financiera</p>' +
        (desc ? '<div class="desc"><strong>Descripción:</strong> ' + desc + '</div>' : '') +
        '<section class="section"><h2>Desarrollo de la lectura</h2><div class="content">' + body + '</div></section>' +
        '<div class="note"><strong>Nota académica:</strong> Este material es un apoyo de estudio. Complementa la lectura con el video, el audio y el ejercicio práctico de la lección.</div>' +
        '<footer><span>Educación Financiera</span><span>Material de apoyo académico</span></footer></article></div></body></html>';
    }
    function renderBookReader() { const frame = document.getElementById('bookReaderFrame'); if (frame) frame.srcdoc = buildBookHtml(); }
    function openBookInNewTab() { const html = buildBookHtml(); const blob = new Blob([html], { type: 'text/html;charset=utf-8' }); const url = URL.createObjectURL(blob); window.open(url, '_blank', 'noopener'); setTimeout(() => URL.revokeObjectURL(url), 60000); }
    function downloadBookDemo() {
      const data = lessonsData[currentLesson] || {};
      const rawTitle = (data.book && data.book.title) || 'Lectura';
      const author = (data.book && data.book.author) || 'Educación Financiera';
      const desc = (data.book && data.book.desc) || '';
      const lessonLabel = data.tag || ('Lección ' + currentLesson);
      const safeTitle = rawTitle
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-zA-Z0-9_-]+/g, '_')
        .replace(/^_+|_+$/g, '') || 'Lectura';

      if (window.jspdf && window.jspdf.jsPDF) {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ unit: 'pt', format: 'letter' });
        const pageW = doc.internal.pageSize.getWidth();
        const pageH = doc.internal.pageSize.getHeight();
        const margin = 48;
        const maxW = pageW - margin * 2;
        let y = 52;

        const checkPage = (needed) => {
          if (y + needed > pageH - 54) {
            doc.addPage();
            y = 52;
          }
        };

        // Encabezado institucional
        doc.setFillColor(4, 64, 45);
        doc.roundedRect(margin, y, maxW, 64, 8, 8, 'F');
        doc.setTextColor(250, 187, 21);
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(10);
        doc.text(lessonLabel.toUpperCase(), margin + 16, y + 22);
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(16);
        const titleLines = doc.splitTextToSize(rawTitle, maxW - 32);
        doc.text(titleLines[0] || rawTitle, margin + 16, y + 45);
        y += 84;

        // Autor y programa
        doc.setTextColor(71, 85, 105);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(11);
        doc.text('Autor: ' + author + '   |   Programa: Educación Financiera', margin, y);
        y += 20;

        // Descripción
        if (desc) {
          const descLines = doc.splitTextToSize('Descripción: ' + desc, maxW - 24);
          const boxH = descLines.length * 15 + 18;
          checkPage(boxH);
          doc.setFillColor(248, 250, 252);
          doc.setDrawColor(0, 112, 60);
          doc.rect(margin, y, maxW, boxH, 'F');
          doc.setLineWidth(3);
          doc.line(margin, y, margin, y + boxH);
          doc.setTextColor(51, 65, 85);
          doc.setFontSize(10.5);
          doc.text(descLines, margin + 12, y + 18);
          y += boxH + 20;
        }

        // Contenido HTML convertido a bloques legibles
        const tmp = document.createElement('div');
        tmp.innerHTML = data.body || '<p>Contenido no disponible.</p>';
        const blocks = tmp.querySelectorAll('h3, h4, p, li');
        blocks.forEach((el) => {
          const tag = el.tagName.toLowerCase();
          const txt = (el.textContent || '').replace(/\s+/g, ' ').trim();
          if (!txt) return;
          if (tag === 'h3' || tag === 'h4') {
            checkPage(28);
            y += 6;
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(13);
            doc.setTextColor(6, 64, 45);
            const lines = doc.splitTextToSize(txt, maxW);
            doc.text(lines, margin, y);
            y += lines.length * 17 + 6;
          } else if (tag === 'li') {
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(11);
            doc.setTextColor(30, 41, 59);
            const lines = doc.splitTextToSize('• ' + txt, maxW - 14);
            checkPage(lines.length * 15 + 6);
            doc.text(lines, margin + 10, y);
            y += lines.length * 15 + 5;
          } else {
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(11);
            doc.setTextColor(30, 41, 59);
            const lines = doc.splitTextToSize(txt, maxW);
            checkPage(lines.length * 15 + 8);
            doc.text(lines, margin, y);
            y += lines.length * 15 + 8;
          }
        });

        doc.save(safeTitle + '_Lectura.pdf');
        return;
      }

      // Respaldo: abrir ventana de impresión para guardar como PDF
      const win = window.open('', '_blank');
      if (win) {
        win.document.open();
        win.document.write(buildBookHtml());
        win.document.close();
        win.focus();
        setTimeout(() => win.print(), 300);
      }
    }
function membresiaLocalActiva() {
      try {
        const sesion = JSON.parse(localStorage.getItem('edu_fin_session') || 'null');
        const email = (sesion && sesion.email) || <?= !empty($user['email']) ? json_encode($user['email']) : "''" ?>;
        if (!email) return false;
        const mem = JSON.parse(localStorage.getItem('edu_fin_membresia_' + String(email).toLowerCase()) || 'null');
        return !!(mem && mem.activa);
      } catch (e) {
        return false;
      }
    }

    const TOTAL_UNIDADES = UNIDADES_CATALOGO.length || 12;
    const TOTAL_LECCIONES = TOTAL_UNIDADES * 8;
    let currentLesson = 1;
    const CURSO_DEMO_ID = <?= (int)$cursoDemoId ?>;
    const LECCIONES_DEMO_IDS = <?= json_encode($leccionesDemoIds) ?>;
    const USUARIO_AUTENTICADO = <?= !empty($user) ? 'true' : 'false' ?>;
    const ES_DEMO = <?= $esDemo ? 'true' : 'false' ?>;
    const MEMBRESIA_ACTIVA_SERVER = <?= !empty($tieneMembresia) ? 'true' : 'false' ?>;
    const UNIDADES_PAGADAS_SERVER = <?= json_encode(array_values(array_map('intval', $unidadesPagadas ?? []))) ?>;
    const STORAGE_UNIDADES = 'ef_unidades_desbloqueadas';
    const STORAGE_PENDIENTE = 'ef_unidad_pendiente_desbloqueo';

    let unidadesDesbloqueadas = [1];
    if (!ES_DEMO && USUARIO_AUTENTICADO) {
      UNIDADES_PAGADAS_SERVER.forEach(function(u) {
        if (u >= 2 && u <= TOTAL_UNIDADES && unidadesDesbloqueadas.indexOf(u) === -1) {
          unidadesDesbloqueadas.push(u);
        }
      });
      if (MEMBRESIA_ACTIVA_SERVER && unidadesDesbloqueadas.indexOf(2) === -1) {
        unidadesDesbloqueadas.push(2);
      }
    }
    if (!ES_DEMO) {
      try { localStorage.setItem(STORAGE_UNIDADES, JSON.stringify(unidadesDesbloqueadas)); } catch (e) {}
      try {
        const pendiente = Number(localStorage.getItem(STORAGE_PENDIENTE) || 0);
        if (pendiente && unidadesDesbloqueadas.indexOf(pendiente) !== -1) {
          localStorage.removeItem(STORAGE_PENDIENTE);
        }
      } catch (e) {}
    }

    let unidadesCompletadas = [];
    if (!ES_DEMO) {
      try {
        for (let u = 1; u <= TOTAL_UNIDADES; u++) {
          if (localStorage.getItem('ef_progreso_unidad' + u) === 'completada') {
            unidadesCompletadas.push(u);
          }
        }
      } catch (e) {}
    }

    let MAX_FREE_LESSON = Math.max.apply(null, unidadesDesbloqueadas.filter(function(u) { return tieneAccesoAUnidad(u); })) * 8;
    let accesoUnidad2Activo = tieneAccesoAUnidad(2);
    let accesoUnidad3Activo = tieneAccesoAUnidad(3);

    function getUnidadInfo(unidad) {
      return UNIDADES_CATALOGO.find(function(u) { return Number(u.id) === Number(unidad); }) || null;
    }

    function selectLesson(id) {
      const data = lessonsData[id];
      if (!data) return;
      currentLesson = id;
      const unidadActual = Math.ceil(id / 8);
      toggleUnit('unit' + unidadActual);

      const lockedOverlay = document.getElementById('lockedLessonOverlay');
      if (!tieneAccesoAUnidad(unidadActual)) {
        if (lockedOverlay) {
          lockedOverlay.style.display = 'flex';
          const infoUnidad = getUnidadInfo(unidadActual);
          const tituloUnidad = infoUnidad ? infoUnidad.titulo : ('Unidad ' + unidadActual);
          const leccionRegreso = Math.max(1, (unidadActual - 1) * 8);
          const lockedTitle = document.getElementById('lockedLessonTitle');
          if (lockedTitle) lockedTitle.textContent = 'Unidad ' + unidadActual + ' bloqueada';
          const lockedDesc = document.getElementById('lockedLessonDesc');
          if (lockedDesc) lockedDesc.innerHTML = 'Paga tu membresía para desbloquear <strong>' + tituloUnidad + '</strong>.';
          const backBtn = document.getElementById('lockedBackBtn');
          if (backBtn) {
            backBtn.textContent = 'Volver';
            backBtn.onclick = function() { selectLesson(leccionRegreso); };
          }
          const triggerBtn = document.getElementById('btnUnlockModalTrigger');
          const isLogged = (typeof getCurrentUser === 'function' && getCurrentUser()) || <?= !empty($user) ? 'true' : 'false' ?>;
          if (triggerBtn) {
            triggerBtn.innerHTML = isLogged
              ? '<i class="fi fi-rr-credit-card"></i> Desbloquear Unidad ' + unidadActual + ' →'
              : '<i class="fi fi-rr-trophy"></i> Iniciar sesión o registrarse →';
            triggerBtn.onclick = function() {
              if (isLogged) {
                irASuscripcionDesdeModal(unidadActual);
              } else {
                openSaveProgressModal('locked_unit' + unidadActual);
              }
            };
          }
        }
        for (let i = 1; i <= TOTAL_LECCIONES; i++) {
          const item = document.getElementById('itemLesson' + i);
          if (item) {
            if (i === id) item.classList.add('active');
            else item.classList.remove('active');
          }
        }
        const nextBtn = document.getElementById('btnNextLesson');
        if (nextBtn) {
          nextBtn.disabled = true;
          nextBtn.style.opacity = "0.5";
        }
        return;
      }

      if (lockedOverlay) lockedOverlay.style.display = 'none';

      document.getElementById('playerTitle').textContent = data.title;
      document.getElementById('lessonTagText').textContent = data.tag;
      document.getElementById('lessonDuration').textContent = data.duration;
      document.getElementById('playerBody').innerHTML = data.body;

      // Cerrar cualquier overlay de video activo
      const overlay = document.getElementById('videoQuizOverlay');
      if (overlay) overlay.classList.remove('active');
      vquizActiveCheckpoint = null;

      // Actualizar reproductor de video (inicializar API si aún no se conectó)
      if (!ytPlayer && window.YT && window.YT.Player) initYouTubePlayer();
      const targetUrl = formatYTUrlWithAPI(data.videoUrl);
      const videoId = getYouTubeVideoId(data.videoUrl);

      if (ytPlayer && typeof ytPlayer.loadVideoById === 'function' && videoId) {
        try {
          ytPlayer.loadVideoById(videoId);
        } catch(e) {
          const iframe = document.getElementById('lessonVideoIframe');
          if (iframe) iframe.src = targetUrl;
        }
      } else {
        const iframe = document.getElementById('lessonVideoIframe');
        if (iframe && data.videoUrl) {
          iframe.src = targetUrl;
        }
      }

      // Actualizar enlace externo de YouTube para abrir en otra pestaña
      const extBtn = document.getElementById('btnExternalVideo');
      if (extBtn) {
        if (data.externalUrl) {
          extBtn.href = data.externalUrl;
        } else if (videoId) {
          extBtn.href = 'https://www.youtube.com/watch?v=' + videoId;
        } else if (data.videoUrl) {
          extBtn.href = data.videoUrl;
        }
      }
      renderVquizBar(id);

      // Actualizar ejercicio
      renderExerciseForLesson(data);

      // Actualizar audio
      if (data.audio) {
        document.getElementById('audioTitle').textContent = data.audio.title;
        document.getElementById('audioDuration').textContent = "Duración: " + data.audio.duration;
        document.getElementById('audioDesc').textContent = data.audio.desc;
        resetAudioForLesson();
      }

      // Actualizar libro
      if (data.book) {
        document.getElementById('bookTitle').textContent = data.book.title;
        document.getElementById('bookAuthor').textContent = "Autor: " + data.book.author;
        document.getElementById('bookDesc').textContent = data.book.desc;
      }
      renderBookReader();

      // Volver a la pestaña de video por defecto
      switchLessonTab('video');
      document.getElementById('playerBody').style.display = 'block';
      const regGate = document.getElementById('registrationGate');
      if (regGate) regGate.style.display = 'none';

      const siguienteUnidad = unidadActual + 1;
      const completandoUnidad = (id % 8 === 0) && (unidadActual < TOTAL_UNIDADES) && !tieneAccesoAUnidad(siguienteUnidad);
      const finishBanner = document.getElementById('finishUnitBanner');
      if (finishBanner) {
        finishBanner.style.display = completandoUnidad ? 'flex' : 'none';
        if (completandoUnidad) {
          const infoSiguiente = getUnidadInfo(siguienteUnidad);
          const finishBadge = document.getElementById('finishUnitBadge');
          if (finishBadge) finishBadge.innerHTML = '<i class="fi fi-sr-sparkles"></i> ¡Felicidades! Completaste la Unidad ' + unidadActual;
          const finishTitle = document.getElementById('finishUnitTitle');
          if (finishTitle) finishTitle.textContent = unidadActual === 1
            ? '¿Listo para guardar tu avance y continuar a la Unidad 2?'
            : '¿Listo para desbloquear la Unidad ' + siguienteUnidad + '?';
          const finishDesc = document.getElementById('finishUnitBannerDesc');
          if (finishDesc) finishDesc.textContent = unidadActual === 1
            ? 'Completaste la Unidad 1. Crea tu cuenta y activa tu membresía para continuar.'
            : 'Has terminado la Unidad ' + unidadActual + '. Paga tu membresía para desbloquear ' + (infoSiguiente ? infoSiguiente.titulo : ('Unidad ' + siguienteUnidad)) + '.';
          const finishButton = document.getElementById('finishUnitButton');
          if (finishButton) finishButton.innerHTML = unidadActual === 1
            ? '<i class="fi fi-rr-disk"></i> Guardar mi progreso →'
            : '<i class="fi fi-rr-credit-card"></i> Desbloquear Unidad ' + siguienteUnidad + ' →';
        }
      }

      for (let i = 1; i <= TOTAL_LECCIONES; i++) {
        const item = document.getElementById('itemLesson' + i);
        if (item) {
          if (i === id) item.classList.add('active');
          else item.classList.remove('active');
        }
      }

      const prevBtn = document.getElementById('btnPrevLesson');
      if (prevBtn) {
        prevBtn.disabled = (id === 1);
        prevBtn.style.opacity = (id === 1) ? "0.5" : "1";
      }

      const nextBtn = document.getElementById('btnNextLesson');
      if (nextBtn) {
        if (completandoUnidad && id === 8) {
          nextBtn.style.display = 'none';
        } else {
          nextBtn.style.display = '';
          if (completandoUnidad) {
            nextBtn.disabled = false;
            nextBtn.style.opacity = "1";
            nextBtn.classList.add('btn-next-finish');
            nextBtn.innerHTML = '<span><i class="fi fi-sr-lock"></i> Desbloquear Unidad ' + siguienteUnidad + '</span> <span>→</span>';
          } else {
            nextBtn.classList.remove('btn-next-finish');
            nextBtn.innerHTML = '<span>Siguiente</span> <span>→</span>';
            const esUltimaTotal = id >= TOTAL_LECCIONES;
            nextBtn.disabled = esUltimaTotal;
            nextBtn.style.opacity = esUltimaTotal ? "0.5" : "1";
          }
        }
      }
      actualizarMenuLateralPorAcceso();
    }

    const UNIDAD_ACTIVA_VISTA = <?= (int)$unidadActiva ?>;
    const LECCION_INICIAL_VISTA = <?= (int)$leccionInicial ?>;

    function stepLesson(direction) {
      const nextId = currentLesson + direction;
      if (nextId < 1 || nextId > TOTAL_LECCIONES) return;
      const nextUnit = Math.ceil(nextId / 8);
      if (direction === 1 && !tieneAccesoAUnidad(nextUnit)) {
        onCompletarUnidadGratis();
        return;
      }
      if (nextUnit !== UNIDAD_ACTIVA_VISTA) {
        window.location.href = 'index.php?page=aula&unidad=' + nextUnit + '&leccion=' + nextId;
        return;
      }
      selectLesson(nextId);
    }

    function toggleUnit(unitId) {
      for (let u = 1; u <= TOTAL_UNIDADES; u++) {
        const id = 'unit' + u;
        const list = document.getElementById(id + 'List');
        const bar = document.getElementById(id + 'Bar');
        const activa = (id === unitId);
        if (list) list.style.display = activa ? 'block' : 'none';
        if (bar) bar.classList.toggle('unit-active', activa);
      }
    }

    function tieneInscripcionActiva() {
      return false;
    }

    function actualizarMenuLateralPorAcceso() {
      const conAcceso = unidadesDesbloqueadas.some(function(u) { return u >= 2; });
      const totalLecciones = unidadesDesbloqueadas.length * 8;
      const unidadActual = Math.ceil(currentLesson / 8);
      const infoActual = getUnidadInfo(unidadActual);
      const menuTag = document.getElementById('menuStatusTag');
      if (menuTag) menuTag.textContent = ES_DEMO ? (totalLecciones + ' lecciones') : (totalLecciones + ' / ' + TOTAL_LECCIONES);
      const stripStatus = document.getElementById('stripStatus');
      if (stripStatus) stripStatus.textContent = conAcceso
        ? unidadesDesbloqueadas.length + ' unidades activas'
        : '';
      const stripUnit = document.getElementById('stripUnitName');
      if (stripUnit) stripUnit.textContent = infoActual
        ? 'Semestre ' + infoActual.semestre + ' · ' + infoActual.titulo
        : 'Unidad 1 — Psicología y hábitos financieros';
      const pageTitle = document.getElementById('pageCurrentTitle');
      if (pageTitle && <?= $esDemo ? 'true' : 'false' ?>) {
        pageTitle.textContent = conAcceso ? 'Aula Virtual' : 'Unidad 1';
      }

      const sidebar = document.getElementById('sidebarLeft');
      if (sidebar && conAcceso) {
        Array.prototype.forEach.call(
          sidebar.querySelectorAll('.sidebar-pill-free, .sidebar-pill-lock'),
          function (pill) { pill.remove(); }
        );
        Array.prototype.forEach.call(
          sidebar.querySelectorAll('.sidebar-link-locked'),
          function (link) { link.classList.remove('sidebar-link-locked'); }
        );
      }
    }

    function actualizarUnidadesPorAcceso() {
      accesoUnidad2Activo = tieneAccesoAUnidad(2);
      accesoUnidad3Activo = tieneAccesoAUnidad(3);
      MAX_FREE_LESSON = Math.max.apply(null, unidadesDesbloqueadas.filter(function(u) { return tieneAccesoAUnidad(u); })) * 8;

      const unidad1Completada = unidadesCompletadas.indexOf(1) !== -1;
      const badge1 = document.querySelector('#unitBar1 .unit-badge');
      if (badge1) {
        badge1.className = 'unit-badge badge-open';
        badge1.innerHTML = unidad1Completada
          ? '<i class="fi fi-rr-check-circle"></i>'
          : 'Gratis';
      }
      for (let i = 1; i <= 8; i++) {
        const item = document.getElementById('itemLesson' + i);
        if (!item) continue;
        const status = item.querySelector('.lesson-status');
        if (status) {
          status.textContent = '';
        }
        const icon = item.querySelector('.lesson-icon i');
        if (icon && unidad1Completada) icon.className = 'fi fi-rr-check-circle';
      }

      for (let u = 2; u <= TOTAL_UNIDADES; u++) {
        const abierta = tieneAccesoAUnidad(u);
        const completada = unidadesCompletadas.indexOf(u) !== -1;
        const accordion = document.getElementById('unitAccordion' + u);
        if (accordion) accordion.style.display = (ES_DEMO || !abierta) ? 'none' : 'block';

        const badge = document.querySelector('#unitBar' + u + ' .unit-badge');
        if (badge) {
          badge.className = 'unit-badge ' + (abierta ? 'badge-open' : 'badge-locked');
          badge.innerHTML = completada
            ? '<i class="fi fi-rr-check-circle"></i>'
            : (abierta ? 'Activa' : '<i class="fi fi-sr-lock"></i>');
        }

        const inicio = (u - 1) * 8 + 1;
        for (let i = inicio; i <= inicio + 7; i++) {
          const item = document.getElementById('itemLesson' + i);
          if (!item) continue;
          item.classList.toggle('locked', !abierta);
          const status = item.querySelector('.lesson-status');
          if (status) {
            status.textContent = '';
          }
          const icon = item.querySelector('.lesson-icon i');
          if (icon) icon.className = completada
            ? 'fi fi-rr-check-circle'
            : (abierta ? 'fi fi-rr-play-alt' : 'fi fi-sr-lock');
        }
      }
      actualizarMenuLateralPorAcceso();
    }

    function desbloquearUnidad(unidad) {
      if (unidad < 2 || unidad > TOTAL_UNIDADES) return;
      if (unidadesDesbloqueadas.indexOf(unidad) === -1) unidadesDesbloqueadas.push(unidad);
      try { localStorage.setItem(STORAGE_UNIDADES, JSON.stringify(unidadesDesbloqueadas)); } catch (e) {}
      try { localStorage.removeItem(STORAGE_PENDIENTE); } catch (e) {}
      actualizarUnidadesPorAcceso();
    }

    function tieneAccesoAUnidad(unidad) {
      unidad = Number(unidad);
      if (unidad <= 1) return true;
      if (typeof getCurrentUser === 'function') {
        const u = getCurrentUser();
        if (u && u.rol === 'admin') return true;
      }
      if (unidadesDesbloqueadas.indexOf(unidad) === -1) return false;
      // Secuencial: primero terminar la unidad anterior; luego pagar la siguiente
      return unidadesCompletadas.indexOf(unidad - 1) !== -1;
    }

    function marcarUnidadCompletada(unidad) {
      if (unidad < 1 || unidad > TOTAL_UNIDADES) return;
      if (unidadesCompletadas.indexOf(unidad) === -1) unidadesCompletadas.push(unidad);
      try { localStorage.setItem('ef_progreso_unidad' + unidad, 'completada'); } catch (e) {}
      actualizarUnidadesPorAcceso();
    }

    async function sincronizarProgresoUnidades() {
      if (!USUARIO_AUTENTICADO) return;
      try {
        const res = await fetch(API_BASE + '/index.php?endpoint=progreso&curso_id=' + CURSO_DEMO_ID, {
          credentials: 'include'
        });
        const data = await res.json();
        if (!data.success) return;
        const ids = Array.isArray(data.lecciones_completadas)
          ? data.lecciones_completadas.map(Number)
          : [];
        const esperadas = LECCIONES_DEMO_IDS.length || 8;
        if (data.completado || ids.length >= esperadas) marcarUnidadCompletada(1);
        for (let u = 2; u <= TOTAL_UNIDADES; u++) {
          const inicio = (u - 1) * 8 + 1;
          const fin = u * 8;
          const completadas = ids.filter(function (id) { return id >= inicio && id <= fin; }).length;
          if (completadas >= 8) marcarUnidadCompletada(u);
        }
      } catch (e) {}
    }

    function tieneMembresiaParaSiguienteUnidad(unidad) {
      return tieneAccesoAUnidad(unidad);
    }

    async function irASuscripcionDesdeModal(unidad, esRegistro) {
      const destino = 'index.php?page=suscripcion&checkout=1&unidad=' + unidad + (esRegistro ? '&registro=1' : '');
      if (unidad) {
        try { localStorage.setItem(STORAGE_PENDIENTE, String(unidad)); } catch (e) {}
      }
      try {
        if (typeof guardarProgresoPendiente === 'function') {
          await Promise.race([
            guardarProgresoPendiente(),
            new Promise(function(resolver) { setTimeout(resolver, 2500); })
          ]);
        }
      } catch (e) {}
      window.location.href = destino;
    }

    async function continuarConUnidadDesdeModal(unidad) {
      const u = Math.min(TOTAL_UNIDADES, Math.max(2, Number(unidad) || 2));
      if (!tieneMembresiaParaSiguienteUnidad(u)) {
        await irASuscripcionDesdeModal(u);
        return;
      }
      closeSaveProgressModal();
      selectLesson((u - 1) * 8 + 1);
    }

    async function continuarConUnidad2DesdeModal() {
      await continuarConUnidadDesdeModal(2);
    }

    async function continuarConUnidad3DesdeModal() {
      await continuarConUnidadDesdeModal(3);
    }

    // ============================================================
    // OPCIÓN 4: FLUJO INTELIGENTE "GUARDAR PROGRESO / MEMBRESÍA"
    // ============================================================
    function onCompletarUnidadGratis() {
      const unidad = Math.min(TOTAL_UNIDADES - 1, Math.max(1, Math.ceil(currentLesson / 8)));
      marcarUnidadCompletada(unidad);
      try {
        if (unidad === 1) {
          sessionStorage.setItem('ef_progreso_unidad1_datos', JSON.stringify({
            curso_id: CURSO_DEMO_ID,
            lecciones: LECCIONES_DEMO_IDS
          }));
        }
      } catch (err) {}
      openSaveProgressModal('unit' + unidad + '_complete');
    }

    function openSaveProgressModal(triggerSource) {
      const modal = document.getElementById('saveProgressModal');
      if (!modal) return;
      modal.classList.add('open');
      modal.style.display = 'flex';

      const origen = String(triggerSource || '');
      let unidadObjetivo = 2;
      let esBloqueo = false;
      const mLocked = origen.match(/locked_unit(\d+)/);
      const mComplete = origen.match(/unit(\d+)_complete/);
      const mUnidad = origen.match(/unidad(\d+)/);
      if (mLocked) {
        esBloqueo = true;
        unidadObjetivo = Number(mLocked[1]);
      } else if (mComplete) {
        unidadObjetivo = Math.min(TOTAL_UNIDADES, Number(mComplete[1]) + 1);
      } else if (mUnidad) {
        unidadObjetivo = Number(mUnidad[1]);
      }
      unidadObjetivo = Math.min(TOTAL_UNIDADES, Math.max(2, unidadObjetivo));
      const unidadPrevia = unidadObjetivo - 1;
      const infoObjetivo = getUnidadInfo(unidadObjetivo);
      const tituloObjetivo = infoObjetivo ? infoObjetivo.titulo : ('Unidad ' + unidadObjetivo);

      modal.dataset.motivo = 'unidad' + unidadObjetivo;
      modal.dataset.unidad = String(unidadObjetivo);

      const badge = document.getElementById('saveProgressBadge');
      if (badge) badge.innerHTML = esBloqueo
        ? '<i class="fi fi-sr-lock"></i> Unidad ' + unidadObjetivo + ' bloqueada'
        : 'Unidad ' + unidadPrevia + ' completada';
      const title = document.getElementById('saveProgressTitle');
      if (title) title.textContent = esBloqueo
        ? 'Desbloquea la Unidad ' + unidadObjetivo + ' con tu cuenta'
        : '¡Felicidades por completar la Unidad ' + unidadPrevia + '!';
      const subtitle = document.getElementById('saveProgressSubtitle');
      if (subtitle) {
        if (esBloqueo) {
          subtitle.style.display = '';
          subtitle.textContent = 'Inicia sesión y activa tu membresía para desbloquear ' + tituloObjetivo + '.';
        } else if (unidadObjetivo === 2) {
          subtitle.textContent = '';
          subtitle.style.display = 'none';
        } else {
          subtitle.style.display = '';
          subtitle.textContent = 'Completaste la Unidad ' + unidadPrevia + '. Paga tu membresía para desbloquear ' + tituloObjetivo + '.';
        }
      }
      const lessons = document.getElementById('saveProgressLessons');
      if (lessons) lessons.innerHTML = '<strong>' + (unidadPrevia * 8) + '/' + TOTAL_LECCIONES + '</strong> lecciones';
      const foot = document.querySelector('.save-modal-foot-note');
      if (foot) foot.innerHTML = '<i class="fi fi-rr-shield-check"></i> Al activar la membresía se desbloquea la Unidad ' + unidadObjetivo + '.';

      const user = <?= !empty($user) ? json_encode($user) : 'null' ?>;
      const loggedSection = document.getElementById('saveProgressLoggedInSection');
      const guestSection = document.getElementById('saveProgressGuestSection');
      const createBar = document.getElementById('saveProgressCreateAccountBar');
      const alertBox = document.getElementById('saveProgressAlert');
      if (alertBox) alertBox.style.display = 'none';
      if (createBar) createBar.style.display = 'none';

      if (user && (user.id || user.name || user.email)) {
        if (createBar) createBar.style.display = 'flex';
        if (loggedSection) loggedSection.style.display = 'block';
        if (guestSection) guestSection.style.display = 'none';
        const nameEl = document.getElementById('loggedSaveName');
        if (nameEl) nameEl.textContent = user.name || user.nombre || user.email || 'Estudiante';

        renderMembershipBoxInModal(user);
      } else {
        if (loggedSection) loggedSection.style.display = 'none';
        if (guestSection) guestSection.style.display = 'block';
        switchSaveProgressTab('register');
      }
    }

    function closeSaveProgressModal() {
      const modal = document.getElementById('saveProgressModal');
      if (!modal) return;
      modal.classList.remove('open');
      modal.style.display = 'none';
    }

    function renderMembershipBoxInModal(user) {
      const box = document.getElementById('membershipStatusBox');
      if (!box) return;

      const modal = document.getElementById('saveProgressModal');
      const unidadObjetivo = Math.min(TOTAL_UNIDADES, Math.max(2, Number((modal && modal.dataset.unidad) || 2)));
      const infoObjetivo = getUnidadInfo(unidadObjetivo);
      const tituloObjetivo = infoObjetivo ? infoObjetivo.titulo : ('Unidad ' + unidadObjetivo);
      const primeraLeccion = (unidadObjetivo - 1) * 8 + 1;
      const leccionRepaso = Math.max(1, (unidadObjetivo - 1) * 8);
      const tieneAcceso = tieneAccesoAUnidad(unidadObjetivo);

      if (tieneAcceso) {
        box.innerHTML = `
          <div class="membership-card-active">
            <h4><i class="fi fi-rr-check-circle"></i> Unidad ${unidadObjetivo} disponible</h4>
            <p>Ya pagaste la membresía de ${tituloObjetivo}. Puedes continuar.</p>
            <button type="button" class="btn-membership-action success" onclick="continuarConUnidadDesdeModal(${unidadObjetivo});">
              <i class="fi fi-rr-play"></i> Continuar a la Unidad ${unidadObjetivo} (Lección ${primeraLeccion}) →
            </button>
          </div>
        `;
      } else {
        box.innerHTML = `
          <div class="membership-card-paywall">
            <h4><i class="fi fi-rr-lock"></i> Desbloquea la Unidad ${unidadObjetivo}</h4>
            <p>Para continuar con <strong>${tituloObjetivo}</strong> necesitas pagar la membresía de esta unidad.</p>
            <a href="index.php?page=suscripcion&checkout=1&unidad=${unidadObjetivo}" class="btn-membership-action primary" onclick="event.preventDefault(); irASuscripcionDesdeModal(${unidadObjetivo});">
              <i class="fi fi-rr-credit-card"></i> Pagar membresía ($300 MXN/mes) →
            </a>
            <button type="button" class="btn-membership-action secondary" onclick="closeSaveProgressModal(); selectLesson(${leccionRepaso});">
              Repasar Lección ${leccionRepaso}
            </button>
          </div>
        `;
      }
    }

    function switchSaveProgressTab(tab) {
      const regTab = document.getElementById('tabBtnRegister');
      const logTab = document.getElementById('tabBtnLogin');
      const formReg = document.getElementById('formSaveRegister');
      const formLog = document.getElementById('formSaveLogin');
      const alertBox = document.getElementById('saveProgressAlert');
      if (alertBox) alertBox.style.display = 'none';

      if (tab === 'register') {
        if (regTab) regTab.classList.add('active');
        if (logTab) logTab.classList.remove('active');
        if (formReg) formReg.style.display = 'block';
        if (formLog) formLog.style.display = 'none';
      } else {
        if (logTab) logTab.classList.add('active');
        if (regTab) regTab.classList.remove('active');
        if (formLog) formLog.style.display = 'block';
        if (formReg) formReg.style.display = 'none';
      }
    }

    async function cambiarCuentaDesdeModal() {
      if (typeof logout === 'function') {
        await logout();
      }
      const loggedSection = document.getElementById('saveProgressLoggedInSection');
      const guestSection = document.getElementById('saveProgressGuestSection');
      const createBar = document.getElementById('saveProgressCreateAccountBar');
      if (loggedSection) loggedSection.style.display = 'none';
      if (guestSection) guestSection.style.display = 'block';
      if (createBar) createBar.style.display = 'none';
      switchSaveProgressTab('register');
      if (typeof updateAuthUI === 'function') updateAuthUI();
    }

    async function handleSaveProgressRegister(e) {
      e.preventDefault();
      const alertBox = document.getElementById('saveProgressAlert');
      const submitBtn = document.getElementById('btnSubmitRegister');

      const name = document.getElementById('saveRegName').value.trim();
      const email = document.getElementById('saveRegEmail').value.trim();
      const pass = document.getElementById('saveRegPass').value;

      if (!name || !email || !pass) {
        showSaveAlert('Todos los campos son obligatorios.', 'error');
        return;
      }
      if (typeof validateSignupPassword === 'function') {
        const passError = validateSignupPassword(pass);
        if (passError) {
          showSaveAlert(passError, 'error');
          return;
        }
      } else {
        if (pass.length < 8) {
          showSaveAlert('La contraseña debe tener al menos 8 caracteres.', 'error');
          return;
        }
        if (!/^[a-z0-9\x21-\x2F\x3A-\x40\x5B-\x60\x7B-\x7E]+$/.test(pass) || !/[a-z]/.test(pass) || !/[0-9]/.test(pass) || !/[\x21-\x2F\x3A-\x40\x5B-\x60\x7B-\x7E]/.test(pass)) {
          showSaveAlert('La contraseña solo permite minúsculas, números y símbolos (sin mayúsculas ni espacios), e incluir al menos uno de cada uno.', 'error');
          return;
        }
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fi fi-rr-spinner"></i> Guardando tu progreso...';
      }

      try {
        if (!CSRF_TOKEN && typeof loadCsrfToken === 'function') await loadCsrfToken();

        const res = await fetch(API_BASE + '/index.php?endpoint=registro', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', ...getCsrfHeaders() },
          credentials: 'include',
          body: JSON.stringify({ nombre: name, email: email, password: pass, csrf_token: CSRF_TOKEN })
        });
        const data = await res.json();

        if (data.success) {
          if (typeof setCurrentUser === 'function') setCurrentUser(data.user);
          if (data.csrf_token) CSRF_TOKEN = data.csrf_token;
          if (typeof syncInscripcionesDesdeAPI === 'function') await syncInscripcionesDesdeAPI();
          if (typeof syncMembresiaDesdeAPI === 'function') await syncMembresiaDesdeAPI();
          if (typeof updateAuthUI === 'function') updateAuthUI();

          showSaveAlert('¡Cuenta creada! Ahora realiza el pago de tu membresía para desbloquear la siguiente unidad.', 'success');

          try {
            localStorage.setItem('ef_progreso_unidad1', 'completada');
          } catch(err) {}

          setTimeout(async function() {
            const modalEl = document.getElementById('saveProgressModal');
            const unidad = Math.min(TOTAL_UNIDADES, Math.max(2, Number((modalEl && modalEl.dataset.unidad) || 2)));
            closeSaveProgressModal();
            if (data.user && data.user.rol === 'admin') {
              selectLesson((unidad - 1) * 8 + 1);
              return;
            }
            await irASuscripcionDesdeModal(unidad, true);
          }, 900);

        } else {
          showSaveAlert(data.message || 'Error al guardar progreso. Intenta de nuevo.', 'error');
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Crear cuenta';
          }
        }
      } catch (err) {
        showSaveAlert('Error de conexión con el servidor. Intenta de nuevo.', 'error');
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = 'Crear cuenta';
        }
      }
    }

    async function handleSaveProgressLogin(e) {
      e.preventDefault();
      const alertBox = document.getElementById('saveProgressAlert');
      const submitBtn = document.getElementById('btnSubmitLogin');

      const email = document.getElementById('saveLogEmail').value.trim();
      const pass = document.getElementById('saveLogPass').value;

      if (!email || !pass) {
        showSaveAlert('Ingresa tu correo y contraseña.', 'error');
        return;
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fi fi-rr-spinner"></i> Verificando credenciales...';
      }

      try {
        if (!CSRF_TOKEN && typeof loadCsrfToken === 'function') await loadCsrfToken();

        const res = await fetch(API_BASE + '/index.php?endpoint=login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', ...getCsrfHeaders() },
          credentials: 'include',
          body: JSON.stringify({ email: email, password: pass, csrf_token: CSRF_TOKEN })
        });
        const data = await res.json();

        if (data.success) {
          if (typeof setCurrentUser === 'function') setCurrentUser(data.user);
          if (data.csrf_token) CSRF_TOKEN = data.csrf_token;
          if (typeof syncInscripcionesDesdeAPI === 'function') await syncInscripcionesDesdeAPI();
          if (typeof syncMembresiaDesdeAPI === 'function') await syncMembresiaDesdeAPI();
          if (typeof updateAuthUI === 'function') updateAuthUI();

          showSaveAlert('¡Sesión iniciada! Ahora te llevamos al pago de membresía para continuar.', 'success');

          setTimeout(async function() {
            const modalEl = document.getElementById('saveProgressModal');
            const unidad = Math.min(TOTAL_UNIDADES, Math.max(2, Number((modalEl && modalEl.dataset.unidad) || 2)));
            await guardarProgresoPendiente();
            if (typeof sincronizarProgresoUnidades === 'function') await sincronizarProgresoUnidades();
            const tieneMem = (data.user && data.user.rol === 'admin') || (typeof tieneMembresiaActiva === 'function' && tieneMembresiaActiva());
            const pagadas = (typeof getUnidadesPagadas === 'function') ? getUnidadesPagadas() : [];
            const tieneUnidad = (data.user && data.user.rol === 'admin')
              || pagadas.indexOf(unidad) !== -1
              || (unidad === 2 && tieneMem);
            closeSaveProgressModal();
            if (!tieneUnidad) {
              await irASuscripcionDesdeModal(unidad);
              return;
            }
            desbloquearUnidad(unidad);
            selectLesson((unidad - 1) * 8 + 1);
          }, 1400);

        } else {
          showSaveAlert(data.message || 'Correo o contraseña incorrectos.', 'error');
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fi fi-rr-sign-in-alt"></i> Iniciar sesión y continuar al pago →';
          }
        }
      } catch (err) {
        showSaveAlert('Error de conexión con el servidor. Intenta de nuevo.', 'error');
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="fi fi-rr-sign-in-alt"></i> Iniciar sesión y continuar al pago →';
        }
      }
    }

    function showSaveAlert(msg, type) {
      const alertBox = document.getElementById('saveProgressAlert');
      if (!alertBox) return;
      alertBox.className = 'save-progress-alert ' + type;
      alertBox.innerHTML = (type === 'success' ? '<i class="fi fi-rr-check-circle"></i> ' : '<i class="fi fi-rr-cross-circle"></i> ') + msg;
      alertBox.style.display = 'block';
    }

    document.addEventListener("DOMContentLoaded", function() {
      actualizarUnidadesPorAcceso();
      sincronizarProgresoUnidades();
      selectLesson(LECCION_INICIAL_VISTA);
      setTimeout(actualizarUnidadesPorAcceso, 400);
      // Inicializar YouTube si la API ya estuviese disponible
      if (window.YT && window.YT.Player) {
        initYouTubePlayer();
      }
    });
  </script>

<script src="public/js/script.js?v=<?= time() ?>"></script>

