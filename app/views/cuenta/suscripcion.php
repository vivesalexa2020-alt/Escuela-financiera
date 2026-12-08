<?php
/**
 * Vista: Planes y MembresÃ­as
 * Contenido migrado desde suscripcion.html (legacy/html).
 * Variables: $pageTitle, $pageCss, $bodyClass, $user, $esCheckout, $unidadCheckout, $pagoPendiente
  */
$esCheckout = !empty($esCheckout);
$unidadCheckout = isset($unidadCheckout) ? (int)$unidadCheckout : 0;
$pagoPendiente = !empty($pagoPendiente);
$esRegistroNuevo = isset($_GET['registro']) && (string)$_GET['registro'] === '1';
$unidadCheckoutValida = ($unidadCheckout >= 2 && $unidadCheckout <= 12) ? $unidadCheckout : 2;
$nombresUnidades = [
  2  => 'Unidad 2: Aprende a gastar y no gastar de más',
  3  => 'Unidad 3: No pidas préstamos: sal de tus deudas',
  4  => 'Unidad 4: Aprende a ahorrar y crea tu fondo de emergencia',
  5  => 'Unidad 5: Crédito bancario y Buró: negocia como un experto',
  6  => 'Unidad 6: Materiales y herramientas digitales',
  7  => 'Unidad 7: Estrategias de inversión y renta fija',
  8  => 'Unidad 8: Fondos indexados y renta variable',
  9  => 'Unidad 9: Protección patrimonial e impuestos',
  10 => 'Unidad 10: Emprendimiento y modelos de negocio',
  11 => 'Unidad 11: Inversión inmobiliaria y FIBRAs',
  12 => 'Unidad 12: Independencia y legado financiero',
];
$nombreUnidadCheckout = $nombresUnidades[$unidadCheckoutValida] ?? ('Unidad ' . $unidadCheckoutValida);
$pagarUnidadEspecifica = $esCheckout && $unidadCheckout >= 2 && $unidadCheckout <= 12;
$requiereLogin = $esCheckout && empty($user);
?>
<?php if (!$esCheckout): ?>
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
      <?php if (!$esCheckout): ?>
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
        <div class="page-current-title">Membresía y Planes</div>
      </div>
    </div>
    <div class="logged-topbar-right">
      <?php if ($esCheckout): ?>
        <a href="<?= !empty($user) ? 'index.php?page=aula' : 'index.php?page=aula&preview=1' ?>" class="btn-cta-upgrade" style="padding: 6px 14px; font-size: 15px; font-weight: 700; background: var(--amarillo-dorado); color: #06402d; border-radius: 8px; text-decoration: none;">
          <i class="fi fi-rr-arrow-left"></i> Volver al aula
        </a>
      <?php else: ?>
        <span class="topbar-greeting">Hola, <strong id="topbarUserName">Estudiante</strong></span>
        <a href="index.php?page=suscripcion" class="btn-cta-upgrade" style="padding: 6px 14px; font-size: 15px; font-weight: 700; background: var(--amarillo-dorado); color: #06402d; border-radius: 8px; text-decoration: none;">Membresía Completa</a>
      <?php endif; ?>
    </div>
  </div>



  <!-- HERO -->
  <section class="pricing-hero">
    <div class="container">
      <h1>Membresía Completa</h1>
      <p>Acceso total a los 3 niveles, herramientas y certificados. Cancela cuando quieras.</p>
    </div>
  </section>

  <!-- CONTENIDO PRINCIPAL: 2 COLUMNAS -->
  <main class="container">
    <div class="pricing-layout">

      <!-- COLUMNA 1: RESUMEN DE BENEFICIOS -->
      <div class="plan-summary-card">
        <span class="plan-tag">PLAN MENSUAL</span>
        <div class="plan-price-wrap">
          <span class="amount">$1,500</span>
          <span class="period">MXN / mes</span>
        </div>
        <p class="plan-desc">Cancela en cualquier momento sin penalizaciones.</p>

        <ul class="benefit-list">
          <li>
            <span class="benefit-icon"><i class="fi fi-rr-check"></i></span>
            <span><strong>3 niveles completos</strong> (Básico, Intermedio y Avanzado).</span>
          </li>
          <li>
            <span class="benefit-icon"><i class="fi fi-rr-check"></i></span>
            <span><strong>Método anti-deuda</strong> con plantillas en Excel.</span>
          </li>
          <li>
            <span class="benefit-icon"><i class="fi fi-rr-check"></i></span>
            <span><strong>Fondo de emergencia e inversión</strong> paso a paso.</span>
          </li>
          <li>
            <span class="benefit-icon"><i class="fi fi-rr-check"></i></span>
            <span><strong>Calculadoras y recursos</strong> para alumnos.</span>
          </li>
          <li>
            <span class="benefit-icon"><i class="fi fi-rr-check"></i></span>
            <span><strong>Certificado</strong> al completar cada nivel.</span>
          </li>
        </ul>
      </div>

      <!-- COLUMNA 2: PAGO Y DATOS BANCARIOS -->
      <div class="checkout-card">
        <h3>Elige tu método de pago</h3>
        <p class="subtitle">Acreditación rápida y segura de tu cuenta de estudiante</p>

        <!-- SELECTOR DE MÉTODO -->
        <div class="payment-methods-grid">
          <label class="method-card selected" id="methodSpeiLabel" onclick="selectMethod('spei')">
            <input type="radio" name="paymethod" id="paySpei" checked>
            <div class="method-details">
              <h5><i class="fi fi-rr-bank"></i> Transferencia SPEI</h5>
              <p>Directo desde tu app bancaria.</p>
            </div>
          </label>

          <label class="method-card" id="methodCardLabel" onclick="selectMethod('card')">
            <input type="radio" name="paymethod" id="payCard">
            <div class="method-details">
              <h5><i class="fi fi-rr-credit-card"></i> Tarjeta Débito/Crédito</h5>
              <p>Cobro seguro en línea.</p>
            </div>
          </label>
        </div>

        <!-- DETALLES BANCARIOS SPEI -->
        <div class="bank-box" id="bankBox">
          <h4>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M3 10h18M5 10v11M19 10v11M9 10v11M15 10v11M12 2L2 7h20L12 2z"/></svg>
            Datos para tu Transferencia Interbancaria (SPEI):
          </h4>

          <div class="bank-data-row">
            <span class="bank-label">Banco receptor:</span>
            <span class="bank-val">BBVA México</span>
          </div>
          <div class="bank-data-row">
            <span class="bank-label">Beneficiario:</span>
            <span class="bank-val">Educación Financiera MX A.C.</span>
          </div>
          <div class="bank-data-row">
            <span class="bank-label">CLABE Interbancaria:</span>
            <span class="bank-val">
              <span id="clabeVal">012 180 01548962314 5</span>
              <button class="btn-copy" onclick="copyClabe()">Copiar</button>
            </span>
          </div>
          <div class="bank-data-row">
            <span class="bank-label">Monto exacto:</span>
            <span class="bank-val" style="color: var(--verde-principal); font-size: 17px;">$1,500.00 MXN</span>
          </div>
          <div class="bank-data-row">
            <span class="bank-label">Concepto / Referencia:</span>
            <span class="bank-val">EDU-8429</span>
          </div>

          <p style="font-size: 13.5px; color: var(--gris-medio); margin-top: 14px;">
            <i class="fi fi-rr-bulb"></i> <em>Conserva tu comprobante. El pago quedará en revisión y tu cuenta se activará cuando un administrador lo confirme.</em>
          </p>
        </div>

        <!-- FORMULARIO TARJETA (OCULTO POR DEFECTO) -->
        <div class="card-box" id="cardBox" style="display: none;">
          <div class="form-group">
            <label>Nombre del titular de la tarjeta</label>
            <input type="text" placeholder="Ej. Juan Pérez López">
          </div>
          <div class="form-group">
            <label>Número de tarjeta</label>
            <input type="text" placeholder="•••• •••• •••• ••••">
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <div class="form-group">
              <label>Vencimiento (MM/AA)</label>
              <input type="text" placeholder="12/28">
            </div>
            <div class="form-group">
              <label>CVV (3 dígitos)</label>
              <input type="text" placeholder="123">
            </div>
          </div>
        </div>

        <div class="form-group" style="margin-top:16px;">
          <label for="payReference">Referencia o folio de tu pago *</label>
          <input type="text" id="payReference" maxlength="100" placeholder="Ej. EDU-8429-123456" autocomplete="off">
          <small style="display:block;margin-top:6px;color:var(--gris-medio);">
            Usa la referencia SPEI o el número de autorización de tu tarjeta. Sin este dato no podemos revisar tu pago.
          </small>
        </div>

        <?php if ($pagoPendiente): ?>
          <div class="checkout-login-gate is-ready" style="margin-top:16px;border-color:#f59e0b;background:#fffbeb;">
            <h4><i class="fi fi-rr-clock"></i> Pago registrado, en revisión</h4>
            <p>Recibimos tu referencia. Un administrador debe confirmar el pago antes de activar la membresía y desbloquear la unidad. Vuelve a cargar esta página para ver el estado actualizado.</p>
          </div>
        <?php endif; ?>

        <?php if ($requiereLogin): ?>
          <div class="checkout-login-gate">
            <h4><i class="fi fi-sr-lock"></i> Paso 1: inicia sesión</h4>
            <p>Necesitas una cuenta de estudiante para registrar tu pago y desbloquear la siguiente unidad.</p>
            <div class="checkout-gate-actions">
              <button type="button" class="btn-gate-login" onclick="openLoginModal()">
                <i class="fi fi-sr-sign-in-alt"></i> Iniciar sesión
              </button>
              <button type="button" class="btn-gate-signup" onclick="openSignupModal()">
                <i class="fi fi-rr-user-add"></i> Crear cuenta gratis
              </button>
            </div>
          </div>
        <?php elseif ($esRegistroNuevo): ?>
          <div class="checkout-login-gate is-ready" style="border-color:#00a86b;background:#ecfdf5;">
            <h4><i class="fi fi-rr-credit-card"></i> ¡Cuenta creada! Paga tu membresía para continuar</h4>
            <p>Tu cuenta ya está registrada con acceso gratuito únicamente a la Unidad 1. Para desbloquear la siguiente unidad y el resto del programa, registra tu pago aquí (el acceso se habilitará cuando sea aprobado).</p>
          </div>
        <?php elseif ($pagarUnidadEspecifica): ?>
          <div class="checkout-login-gate is-ready">
            <h4><i class="fi fi-rr-credit-card"></i> Pago de <?= htmlspecialchars($nombreUnidadCheckout) ?></h4>
            <p>Sesión iniciada. Registra tu pago para desbloquear <?= htmlspecialchars($nombreUnidadCheckout) ?> cuando sea aprobado.</p>
          </div>
        <?php else: ?>
          <div class="checkout-login-gate is-ready">
            <h4><i class="fi fi-rr-check-circle"></i> Paso 1 completado</h4>
            <p>Sesión activa. Ahora registra tu pago para revisión; la membresía se activará cuando se confirme.</p>
          </div>
        <?php endif; ?>

        <button class="btn-complete-pay" onclick="handlePayAction()">
          Paso 2: Registrar pago para revisión ($1,500 MXN)
        </button>
        <div id="pagoMsg" class="form-message" style="margin-top:12px;"></div>

        <div class="secure-note">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <span>Conexión cifrada de 256 bits • Garantía de satisfacción de 30 días</span>
        </div>
      </div>

    </div>
  </main>

  </div><!-- fin main-wrapper -->
<footer class="site-footer">
    <div class="container">
      <p><strong>Educación Financiera</strong> — Plataforma Educativa de Formación Integral.</p>
    </div>
  </footer>

  <?php if ($requiereLogin): ?>
  <div class="modal-overlay" id="loginModal" role="dialog" aria-modal="true">
    <div class="modal-card">
      <button class="modal-close-btn" onclick="closeLoginModal()">×</button>
      <h3>Iniciar sesión</h3>
      <p>Accede con tu cuenta de estudiante para continuar con el pago.</p>
      <div id="loginMsg" class="form-message"></div>
      <form id="loginForm" onsubmit="handleLoginSubmit(event)" style="display:flex;flex-direction:column;gap:12px;text-align:left;">
        <div>
          <label style="font-size:14px;font-weight:600;">Correo electrónico</label>
          <input type="email" id="loginEmail" required placeholder="tu@correo.com" style="width:100%;padding:10px 14px;border:1px solid #d4e7de;border-radius:10px;font-family:inherit;font-size:15px;margin-top:4px;box-sizing:border-box;">
          <span id="loginEmailErr" style="display:none;color:#e11d48;font-size:13px;">Ingresa un correo válido.</span>
        </div>
        <div>
          <label style="font-size:14px;font-weight:600;">Contraseña</label>
          <div class="password-field">
            <input type="password" id="loginPassword" required placeholder="••••••••">
            <button type="button" class="btn-toggle-eye" onclick="togglePasswordVisibility('loginPassword', this)" aria-label="Mostrar contraseña" title="Mostrar contraseña">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          <span id="loginPasswordErr" style="display:none;color:#e11d48;font-size:13px;">Ingresa tu contraseña.</span>
        </div>
        <button type="submit" class="btn-cta-yellow" style="width:100%;justify-content:center;margin-top:8px;">Iniciar sesión</button>
      </form>
    </div>
  </div>

  <div class="modal-overlay" id="signupModal" role="dialog" aria-modal="true">
    <div class="modal-card">
      <button class="modal-close-btn" onclick="closeSignupModal()">×</button>
      <h3>Crear cuenta</h3>
      <p>Regístrate gratis y después registra tu pago para activar la unidad.</p>
      <div id="signupMsg" class="form-message"></div>
      <form id="signupForm" onsubmit="handleSignupSubmit(event)" style="display:flex;flex-direction:column;gap:12px;text-align:left;">
        <div>
          <label style="font-size:14px;font-weight:600;">Nombre completo</label>
          <input type="text" id="signupName" required placeholder="Tu nombre completo" style="width:100%;padding:10px 14px;border:1px solid #d4e7de;border-radius:10px;font-family:inherit;font-size:15px;margin-top:4px;box-sizing:border-box;">
          <span id="signupNameErr" style="display:none;color:#e11d48;font-size:13px;">Ingresa tu nombre.</span>
        </div>
        <div>
          <label style="font-size:14px;font-weight:600;">Correo electrónico</label>
          <input type="email" id="signupEmail" required placeholder="tu@correo.com" style="width:100%;padding:10px 14px;border:1px solid #d4e7de;border-radius:10px;font-family:inherit;font-size:15px;margin-top:4px;box-sizing:border-box;">
          <span id="signupEmailErr" style="display:none;color:#e11d48;font-size:13px;">Ingresa un correo válido.</span>
        </div>
        <div>
          <label style="font-size:14px;font-weight:600;">Contraseña</label>
          <div class="password-field">
            <input type="password" id="signupPassword" required minlength="8" placeholder="Mín. 8: minúsculas, números y símbolos">
            <button type="button" class="btn-toggle-eye" onclick="togglePasswordVisibility('signupPassword', this)" aria-label="Mostrar contraseña" title="Mostrar contraseña">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          <span id="signupPasswordErr" style="display:none;color:#e11d48;font-size:13px;">Mín. 8 caracteres: solo minúsculas, números y símbolos.</span>
        </div>
        <div>
          <label style="font-size:14px;font-weight:600;">Confirmar contraseña</label>
          <div class="password-field">
            <input type="password" id="signupConfirm" required minlength="8" placeholder="Repite tu contraseña">
            <button type="button" class="btn-toggle-eye" onclick="togglePasswordVisibility('signupConfirm', this)" aria-label="Mostrar contraseña" title="Mostrar contraseña">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          <span id="signupConfirmErr" style="display:none;color:#e11d48;font-size:13px;">Las contraseñas no coinciden.</span>
        </div>
        <button type="submit" class="btn-cta-yellow" style="width:100%;justify-content:center;margin-top:8px;">Registrarme y continuar</button>
      </form>
      <p class="modal-switch-text">¿Ya tienes cuenta? <button type="button" onclick="openLoginModal()">Iniciar sesión</button></p>
    </div>
  </div>
  <?php endif; ?>

  <script>
    const unidadCheckout = <?= (int)$unidadCheckout ?>;

    function selectMethod(method) {
      const speiLabel = document.getElementById('methodSpeiLabel');
      const cardLabel = document.getElementById('methodCardLabel');
      const bankBox = document.getElementById('bankBox');
      const cardBox = document.getElementById('cardBox');

      if (method === 'spei') {
        speiLabel.classList.add('selected');
        cardLabel.classList.remove('selected');
        document.getElementById('paySpei').checked = true;
        bankBox.style.display = 'block';
        cardBox.style.display = 'none';
      } else {
        cardLabel.classList.add('selected');
        speiLabel.classList.remove('selected');
        document.getElementById('payCard').checked = true;
        bankBox.style.display = 'none';
        cardBox.style.display = 'block';
      }
    }

    function copyClabe() {
      const clabe = document.getElementById('clabeVal').innerText.replace(/\s+/g, '');
      navigator.clipboard.writeText(clabe).then(() => {
        alert("¡CLABE copiada al portapapeles! Ya puedes pegarla en la app de tu banco.");
      }).catch(() => {
        alert("CLABE: " + clabe);
      });
    }

    function mostrarMensajePago(texto, esError) {
      const caja = document.getElementById('pagoMsg');
      if (!caja) return;
      caja.className = 'form-message' + (esError ? ' error' : ' success');
      caja.textContent = texto;
    }

    async function handlePayAction() {
      let quien = '';
      try {
        const usuario = (typeof getCurrentUser === 'function' ? getCurrentUser() : null);
        if (usuario && usuario.email) quien = String(usuario.email).toLowerCase();
      } catch (e) {}
      if (!quien) {
        const emailServidor = <?= !empty($user['email']) ? json_encode($user['email']) : "''" ?>;
        if (emailServidor) quien = String(emailServidor).toLowerCase();
      }
      if (!quien) {
        mostrarMensajePago('Inicia sesión para registrar tu pago.', true);
        if (typeof openLoginModal === 'function') openLoginModal();
        return;
      }

      const metodoPago = document.getElementById('payCard').checked ? 'tarjeta' : 'spei';
      const referenciaInput = document.getElementById('payReference');
      const referencia = referenciaInput ? referenciaInput.value.trim() : '';
      if (!/^[A-Za-z0-9\-_. ]{6,100}$/.test(referencia)) {
        mostrarMensajePago('Ingresa la referencia o folio de tu pago (entre 6 y 100 caracteres).', true);
        if (referenciaInput) referenciaInput.focus();
        return;
      }

      const unidadPendiente = localStorage.getItem('ef_unidad_pendiente_desbloqueo') || String(unidadCheckout || 2);
      const botonPago = document.querySelector('.btn-complete-pay');
      mostrarMensajePago('', false);
      if (botonPago) {
        botonPago.disabled = true;
        botonPago.textContent = 'Registrando pago...';
      }

      try {
        await loadCsrfToken();
        const res = await fetch(API_BASE + '/index.php?endpoint=membresia', {
          method: 'POST',
          headers: Object.assign({ 'Content-Type': 'application/json' }, getCsrfHeaders()),
          credentials: 'include',
          body: JSON.stringify({
            tipo: 'pro',
            metodo_pago: metodoPago,
            referencia: referencia,
            monto: 1500,
            unidad: Number(unidadPendiente) || 2,
            csrf_token: CSRF_TOKEN
          })
        });
        const out = await res.json().catch(function() { return {}; });
        if (out && out.csrf_token) CSRF_TOKEN = out.csrf_token;
        if (!res.ok || !out.success) {
          mostrarMensajePago(out.message || 'No se pudo registrar el pago. Intenta de nuevo.', true);
          return;
        }
        window.location.href = 'index.php?page=suscripcion&checkout=1&unidad='
          + encodeURIComponent(unidadPendiente) + '&pago=pendiente';
        return;
      } catch (e) {
        mostrarMensajePago('No se pudo registrar el pago. Revisa tu conexión e inténtalo de nuevo.', true);
      } finally {
        if (botonPago) {
          botonPago.disabled = false;
          botonPago.textContent = 'Paso 2: Registrar pago para revisión ($1,500 MXN)';
        }
      }
    }
  </script>
  <script src="public/js/script.js?v=<?= time() ?>"></script>

  <!-- MODAL: REPRODUCTOR DE VIDEO REAL -->
  <div class="modal-overlay" id="videoPlayerModal" role="dialog" aria-modal="true">
    <div class="modal-card" style="text-align: left; max-width: 760px; padding: 22px; width: 95%;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
        <h4 id="videoPlayerTitle" style="margin: 0; font-size: 19px; color: var(--gris-oscuro); display: flex; align-items: center; gap: 8px;">
          <span><i class="fi fi-rr-play-alt"></i></span> <span>Clase en Video</span>
        </h4>
        <button class="modal-close-btn" onclick="closeVideoPlayerModal()" style="position: static;" aria-label="Cerrar reproductor"><i class="fi fi-rr-cross-small"></i></button>
      </div>
      <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 12px; background: #000; box-shadow: 0 8px 24px rgba(0,0,0,0.18);">
        <iframe id="videoPlayerIframe" style="position: absolute; top:0; left:0; width:100%; height:100%; border:0;" src="" title="Reproductor de Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      </div>
      <div style="margin-top: 12px; display: flex; justify-content: flex-end;">
        <button type="button" class="btn-cta-yellow" onclick="closeVideoPlayerModal()" style="padding: 8px 18px; font-size: 15.5px;">Cerrar Video</button>
      </div>
    </div>
  </div>

  <!-- MODAL: REPRODUCTOR DE AUDIO / PODCAST -->
  <div class="modal-overlay" id="audioPlayerModal" role="dialog" aria-modal="true">
    <div class="modal-card" style="text-align: left; max-width: 580px; padding: 24px; width: 95%; background: #ffffff;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <span style="font-size: 13px; font-weight: 700; text-transform: uppercase; background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 999px;">
          <i class="fi fi-rr-headphones"></i> PODCAST & AUDIO-LECCIÓN OFICIAL
        </span>
        <button class="modal-close-btn" onclick="closeAudioPlayerModal()" style="position: static;" aria-label="Cerrar audio"><i class="fi fi-rr-cross-small"></i></button>
      </div>

      <div style="background: linear-gradient(135deg, #053724 0%, #06402d 100%); color: #ffffff; padding: 22px; border-radius: 14px; margin-bottom: 18px;">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 14px;">
          <div style="width: 54px; height: 54px; border-radius: 14px; background: var(--amarillo-dorado); display: grid; place-items: center; font-size: 28.5px; color: #06402d; flex-shrink: 0;">
            <i class="fi fi-rr-microphone"></i>
          </div>
          <div>
            <h4 id="audioModalTitle" style="font-size: 19px; margin: 0 0 4px; font-weight: 700; color: #ffffff;">Título del Audio</h4>
            <div id="audioModalDuration" style="font-size: 14.5px; opacity: 0.85;">Duración: 18 min</div>
          </div>
        </div>

        <p id="audioModalDesc" style="font-size: 15px; opacity: 0.9; line-height: 1.5; margin-bottom: 16px;">
          Escucha esta síntesis comentada por el profesor mientras realizas tus actividades cotidianas.
        </p>

        <!-- Visualizador de ondas sonoras animadas -->
        <div class="audio-wave-visual" id="audioWaveVisual" style="display: flex; align-items: flex-end; justify-content: center; gap: 4px; height: 36px; margin-bottom: 16px;">
          <span class="wave-bar" style="height: 12px;"></span>
          <span class="wave-bar" style="height: 24px;"></span>
          <span class="wave-bar" style="height: 32px;"></span>
          <span class="wave-bar" style="height: 18px;"></span>
          <span class="wave-bar" style="height: 28px;"></span>
          <span class="wave-bar" style="height: 36px;"></span>
          <span class="wave-bar" style="height: 20px;"></span>
          <span class="wave-bar" style="height: 30px;"></span>
          <span class="wave-bar" style="height: 14px;"></span>
        </div>

        <!-- Barra de progreso -->
        <div style="background: rgba(255,255,255,0.2); height: 6px; border-radius: 999px; overflow: hidden; margin-bottom: 8px;">
          <div id="audioModalProgressBar" style="background: var(--amarillo-dorado); height: 100%; width: 0%; transition: width 0.3s ease;"></div>
        </div>
        <div style="display: flex; justify-content: space-between; font-size: 13px; opacity: 0.8;">
          <span id="audioModalCurrentTime">00:00</span>
          <span>Reproducción continua en HD</span>
        </div>
      </div>

      <div style="display: flex; gap: 12px; justify-content: space-between; align-items: center;">
        <button type="button" id="btnPlayAudioModal" onclick="toggleAudioPlayback()" class="btn-cta-yellow" style="flex: 1; padding: 12px; font-weight: 700; font-size: 16px; display: flex; align-items: center; justify-content: center; gap: 8px;">
          <i class="fi fi-sr-play"></i> Iniciar reproducción
        </button>
        <button type="button" onclick="closeAudioPlayerModal()" style="background: #f1f5f9; color: var(--gris-oscuro); border: 1px solid #cbd5e1; padding: 12px 18px; border-radius: 10px; font-weight: 600; cursor: pointer;">
          Cerrar
        </button>
      </div>
    </div>
  </div>

  <!-- MODAL: LECTOR Y DESCARGADOR DE LIBROS / GUÍAS -->
  <div class="modal-overlay" id="bookReaderModal" role="dialog" aria-modal="true">
    <div class="modal-card" style="text-align: left; max-width: 620px; padding: 24px; width: 95%; max-height: 90vh; overflow-y: auto;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <span style="font-size: 13px; font-weight: 700; text-transform: uppercase; background: #fef08a; color: #854d0e; padding: 4px 10px; border-radius: 999px;">
          <i class="fi fi-rr-book-alt"></i> LECTURA & GUÍA OFICIAL
        </span>
        <button class="modal-close-btn" onclick="closeBookReaderModal()" style="position: static;" aria-label="Cerrar libro"><i class="fi fi-rr-cross-small"></i></button>
      </div>

      <div style="display: flex; gap: 16px; margin-bottom: 16px; align-items: flex-start;">
        <div style="width: 58px; height: 76px; background: linear-gradient(135deg, #00703C, #06402d); border-radius: 8px; display: grid; place-items: center; font-size: 34.5px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); flex-shrink: 0; color: #ffffff;">
          <i class="fi fi-rr-book-open-cover"></i>
        </div>
        <div>
          <h3 id="bookModalTitle" style="font-size: 20px; margin: 0 0 4px; font-weight: 700; color: var(--gris-oscuro);">Título del Libro</h3>
          <div id="bookModalAuthor" style="font-size: 15.5px; color: var(--verde-bosque); font-weight: 600; margin-bottom: 6px;">Por Autor</div>
          <p id="bookModalDesc" style="font-size: 15px; color: var(--gris-medio); line-height: 1.45; margin: 0;">Descripción oficial del material formativo.</p>
        </div>
      </div>

      <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 18px;">
        <h5 style="font-size: 16px; font-weight: 700; color: var(--verde-principal); margin: 0 0 10px; display: flex; align-items: center; gap: 6px;">
          <span><i class="fi fi-rr-bulb"></i></span> <span>5 Principios y Lecciones de este libro:</span>
        </h5>
        <ul id="bookModalLessons" style="margin: 0; padding-left: 20px; font-size: 15px; color: #334155; line-height: 1.6;">
          <li><strong>Principio 1:</strong> La diferencia entre ingresos activos y generación de flujo pasivo.</li>
          <li><strong>Principio 2:</strong> Auditar y proteger el 20% de cada peso que ganas.</li>
          <li><strong>Principio 3:</strong> El costo oculto de la deuda y cómo eliminar intereses abusivos.</li>
          <li><strong>Principio 4:</strong> Inversión recurrente automatizada para aprovechar el interés compuesto.</li>
          <li><strong>Principio 5:</strong> Definir tu fecha y número exacto de libertad financiera.</li>
        </ul>
      </div>

      <div style="display: flex; gap: 12px; justify-content: flex-end; align-items: center;">
        <button type="button" onclick="descargarGuiaPdfActual()" class="btn-cta-yellow" style="padding: 10px 18px; font-size: 15.5px; display: flex; align-items: center; gap: 8px;">
          <span><i class="fi fi-rr-download"></i></span> <span>Descargar Guía Oficial (PDF / HTML)</span>
        </button>
        <button type="button" onclick="closeBookReaderModal()" style="background: #f1f5f9; color: var(--gris-oscuro); border: 1px solid #cbd5e1; padding: 10px 18px; border-radius: 10px; font-weight: 600; cursor: pointer;">
          Cerrar
        </button>
      </div>
    </div>
  </div>

  <!-- MODAL: EJERCICIOS Y CASOS PRÁCTICOS -->
  <div class="modal-overlay" id="exercisePlayerModal" role="dialog" aria-modal="true">
    <div class="modal-card" style="text-align: left; max-width: 620px; padding: 24px; width: 95%;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
        <span style="font-size: 13px; font-weight: 700; text-transform: uppercase; background: #e0e7ff; color: #4338ca; padding: 4px 10px; border-radius: 999px;">
          <i class="fi fi-rr-edit"></i> ACTIVIDAD PRÁCTICA DEL MÓDULO
        </span>
        <button class="modal-close-btn" onclick="closeExercisePlayerModal()" style="position: static;" aria-label="Cerrar ejercicio"><i class="fi fi-rr-cross-small"></i></button>
      </div>
      <h3 id="exerciseModalTitle" style="font-size: 19px; margin: 0 0 6px; font-weight: 700; color: var(--gris-oscuro);">Título del Ejercicio</h3>
      <p id="exerciseModalDesc" style="color: var(--gris-medio); font-size: 15.5px; line-height: 1.5; margin-bottom: 16px;">Instrucciones para resolver el ejercicio.</p>

      <div id="exerciseModalOptions" style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 16px;"></div>

      <div id="exerciseModalFeedback" style="display: none; padding: 12px 14px; border-radius: 10px; font-size: 15.5px; margin-bottom: 16px; line-height: 1.5;"></div>

      <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
        <button type="button" class="btn-cta-yellow" onclick="comprobarEjercicioModal()" style="padding: 10px 20px; font-size: 16px; font-weight: 700;">
          Comprobar respuesta
        </button>
        <button type="button" onclick="closeExercisePlayerModal()" style="background: #f1f5f9; color: var(--gris-oscuro); border: 1px solid #cbd5e1; padding: 10px 18px; border-radius: 10px; font-weight: 600; cursor: pointer;">
          Cerrar
        </button>
      </div>
    </div>
  </div>
