<?php
require_once 'includes/lang.php';
// =============================================================
//  Agilidad Digital — Contacto
//  Form processing: validates, sanitizes, and sends via mail()
// =============================================================
session_start();

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$success   = false;
$errors    = [];
$form      = ['nombre' => '', 'empresa' => '', 'email' => '', 'telefono' => '', 'mensaje' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // -- CSRF validation --
    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $errors['general'] = $lang === 'en'
            ? 'Invalid request. Please reload the page and try again.'
            : 'Solicitud no válida. Por favor recarga la página e intenta de nuevo.';
    }

    // -- Honeypot (bots fill this, humans leave it empty) --
    if (!empty($_POST['website'])) {
        // Silent discard
        header('Location: contacto.php?enviado=1');
        exit;
    }

    if (empty($errors)) {
        // -- Sanitize & validate --
        $form['nombre']   = trim(htmlspecialchars($_POST['nombre']   ?? '', ENT_QUOTES, 'UTF-8'));
        $form['empresa']  = trim(htmlspecialchars($_POST['empresa']  ?? '', ENT_QUOTES, 'UTF-8'));
        $form['email']    = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
        $form['telefono'] = trim(htmlspecialchars($_POST['telefono'] ?? '', ENT_QUOTES, 'UTF-8'));
        $form['mensaje']  = trim(htmlspecialchars($_POST['mensaje']  ?? '', ENT_QUOTES, 'UTF-8'));

        if (empty($form['nombre'])) {
            $errors['nombre'] = $t['err_nombre'] ?? ($lang === 'en' ? 'Please enter your name.' : 'Por favor ingresa tu nombre.');
        }
        if (empty($form['email'])) {
            $errors['email'] = $t['err_email_required'] ?? ($lang === 'en' ? 'Email address is required.' : 'El correo electrónico es obligatorio.');
        } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = $t['err_email_invalid'] ?? ($lang === 'en' ? 'Please enter a valid email address.' : 'Por favor ingresa un correo válido.');
        }
        if (empty($form['mensaje'])) {
            $errors['mensaje'] = $t['err_mensaje_required'] ?? ($lang === 'en' ? 'Please tell us how we can help you.' : 'Por favor cuéntanos en qué podemos ayudarte.');
        } elseif (mb_strlen($form['mensaje']) < 20) {
            $errors['mensaje'] = $t['err_mensaje_short'] ?? ($lang === 'en' ? 'Your message must be at least 20 characters.' : 'El mensaje debe tener al menos 20 caracteres.');
        }
    }

    if (empty($errors)) {
        // -- Build email --
        $to      = 'jonathan@agilidaddigital.com';
        $email_subject_text = $t['email_subject'] ?? 'Nueva consulta — Agilidad Digital';
        $subject = '=?UTF-8?B?' . base64_encode($email_subject_text) . '?=';

        $empresa_label  = $lang === 'en' ? 'Company'  : 'Empresa';
        $telefono_label = $lang === 'en' ? 'Phone'    : 'Teléfono';
        $nombre_label   = $lang === 'en' ? 'Name'     : 'Nombre';
        $email_label    = $lang === 'en' ? 'Email'    : 'Correo';
        $msg_label      = $lang === 'en' ? 'Message'  : 'Mensaje';
        $sent_via       = $lang === 'en'
            ? 'Sent from the contact form at agilidaddigital.com'
            : 'Enviado desde el formulario de contacto de agilidaddigital.com';
        $new_inquiry    = $lang === 'en'
            ? 'New inquiry from agilidaddigital.com'
            : 'Nueva consulta desde agilidaddigital.com';

        $empresa_line  = !empty($form['empresa'])  ? "<tr><td style=\"padding:6px 0;color:#888;font-size:13px;width:120px;\">{$empresa_label}</td><td style=\"padding:6px 0;font-size:14px;\">{$form['empresa']}</td></tr>" : '';
        $telefono_line = !empty($form['telefono']) ? "<tr><td style=\"padding:6px 0;color:#888;font-size:13px;\">{$telefono_label}</td><td style=\"padding:6px 0;font-size:14px;\">{$form['telefono']}</td></tr>" : '';

        $body = "
        <!DOCTYPE html>
        <html lang=\"es\">
        <head><meta charset=\"UTF-8\"></head>
        <body style=\"font-family:Arial,sans-serif;background:#f5f5f5;padding:30px;\">
          <div style=\"max-width:600px;margin:0 auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,0.08);\" >
            <div style=\"background:#0088CC;padding:24px 30px;\">
              <p style=\"color:#fff;font-size:18px;font-weight:700;margin:0;\">{$new_inquiry}</p>
            </div>
            <div style=\"padding:30px;\">
              <table style=\"width:100%;border-collapse:collapse;\">
                <tr><td style=\"padding:6px 0;color:#888;font-size:13px;width:120px;\">{$nombre_label}</td><td style=\"padding:6px 0;font-size:14px;font-weight:600;\">{$form['nombre']}</td></tr>
                {$empresa_line}
                <tr><td style=\"padding:6px 0;color:#888;font-size:13px;\">{$email_label}</td><td style=\"padding:6px 0;font-size:14px;\"><a href=\"mailto:{$form['email']}\" style=\"color:#0088CC;\">{$form['email']}</a></td></tr>
                {$telefono_line}
              </table>
              <hr style=\"border:none;border-top:1px solid #eee;margin:20px 0;\">
              <p style=\"color:#888;font-size:12px;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;\">{$msg_label}</p>
              <p style=\"font-size:14px;line-height:1.75;color:#333;white-space:pre-line;\">{$form['mensaje']}</p>
            </div>
            <div style=\"background:#f9f9f9;padding:16px 30px;border-top:1px solid #eee;\">
              <p style=\"color:#bbb;font-size:11px;margin:0;\">{$sent_via}</p>
            </div>
          </div>
        </body>
        </html>";

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: Agilidad Digital <noreply@agilidaddigital.com>\r\n";
        $headers .= "Reply-To: {$form['nombre']} <{$form['email']}>\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        mail($to, $subject, $body, $headers);

        // Regenerate token and redirect (PRG pattern)
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: contacto.php?enviado=1');
        exit;
    }
}

// Success state (after redirect)
if (isset($_GET['enviado']) && $_GET['enviado'] === '1') {
    $success = true;
}

// Helper: re-populate fields and show inline errors
function field_val(string $key, array $form): string {
    return htmlspecialchars($form[$key] ?? '', ENT_QUOTES, 'UTF-8');
}
function field_error(string $key, array $errors): string {
    if (!empty($errors[$key])) {
        return '<p class="text-danger text-2 mt-1 mb-0"><i class="fas fa-exclamation-circle me-1"></i>' . htmlspecialchars($errors[$key]) . '</p>';
    }
    return '';
}

$activePage = 'contact';
$pageTitle  = $t['contact_title'];
$pageDesc   = $t['contact_meta_desc'];
require 'includes/header.php';
?>

		<div role="main" class="main">

			<!-- ================================================================
			     PAGE HEADER
			     ================================================================ -->
			<section class="page-header page-header-classic page-header-md">
				<div class="container">
					<div class="row">
						<div class="col-md-8 order-2 order-md-1 align-self-center p-static">
							<?php if ($lang === 'en'): ?>
							<h1 data-title-border>Let's Talk About Your Project</h1>
							<?php else: ?>
							<h1 data-title-border>Hablemos de tu proyecto</h1>
							<?php endif; ?>
						</div>
						<div class="col-md-4 order-1 order-md-2 align-self-center">
							<ul class="breadcrumb d-block text-md-end">
								<?php if ($lang === 'en'): ?>
								<li><a href="index.php">Home</a></li>
								<li class="active">Contact</li>
								<?php else: ?>
								<li><a href="index.php">Inicio</a></li>
								<li class="active">Contacto</li>
								<?php endif; ?>
							</ul>
						</div>
					</div>
				</div>
			</section>

			<!-- ================================================================
			     CONTACT SECTION
			     ================================================================ -->
			<section class="section section-no-border bg-color-grey pt-0 pb-5 m-0">
				<div class="container pt-5">

					<?php if (!empty($errors['general'])): ?>
					<div class="row justify-content-center mb-4">
						<div class="col-lg-10">
							<div class="alert alert-danger d-flex align-items-center gap-3">
								<i class="fas fa-exclamation-triangle flex-shrink-0"></i>
								<span><?= htmlspecialchars($errors['general']) ?></span>
							</div>
						</div>
					</div>
					<?php endif; ?>

					<div class="row gy-5 align-items-start">

						<!-- ================================================
						     LEFT — Intro + contact info
						     ================================================ -->
						<div class="col-lg-5 appear-animation" data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="200">

							<?php if ($lang === 'en'): ?>
							<p class="text-color-primary text-3 font-weight-semibold text-uppercase ls-3 mb-2">We're here to listen</p>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-4 line-height-2">Let's Talk</h2>

							<p class="text-color-default text-4 line-height-2 mb-5">
								Tell us briefly what technology challenge, process, or business need you want to solve.
								If your company needs to organize its operations, integrate systems, modernize its
								digital environment, or explore automation, cloud, and applied AI, we can help
								you find the best starting point.
							</p>
							<?php else: ?>
							<p class="text-color-primary text-3 font-weight-semibold text-uppercase ls-3 mb-2">Estamos para escucharte</p>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-4 line-height-2">Conversemos</h2>

							<p class="text-color-default text-4 line-height-2 mb-5">
								Cuéntanos brevemente qué reto, proceso o necesidad tecnológica quieres resolver.
								Si tu empresa necesita ordenar su operación, integrar sistemas, modernizar su
								entorno digital o explorar automatización, cloud e IA aplicada, podemos ayudarte
								a encontrar el mejor punto de partida.
							</p>
							<?php endif; ?>

							<!-- Contact info pills -->
							<div style="display:flex;flex-direction:column;gap:1rem;margin-bottom:2rem;">

								<a href="mailto:jonathan@agilidaddigital.com"
								   style="display:flex;align-items:center;gap:1rem;background:#fff;border-radius:10px;padding:1rem 1.25rem;text-decoration:none;box-shadow:0 2px 12px rgba(0,0,0,0.06);transition:box-shadow 0.2s;"
								   onmouseover="this.style.boxShadow='0 4px 20px rgba(0,136,204,0.15)'" onmouseout="this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)'">
									<div style="width:42px;height:42px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-envelope" style="color:#0088CC;font-size:0.9rem;"></i>
									</div>
									<div>
										<?php if ($lang === 'en'): ?>
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin:0 0 2px;">Email</p>
										<?php else: ?>
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin:0 0 2px;">Correo</p>
										<?php endif; ?>
										<p style="font-size:0.88rem;color:#333;font-weight:500;margin:0;">jonathan@agilidaddigital.com</p>
									</div>
								</a>

								<a href="tel:+50688457225"
								   style="display:flex;align-items:center;gap:1rem;background:#fff;border-radius:10px;padding:1rem 1.25rem;text-decoration:none;box-shadow:0 2px 12px rgba(0,0,0,0.06);transition:box-shadow 0.2s;"
								   onmouseover="this.style.boxShadow='0 4px 20px rgba(0,136,204,0.15)'" onmouseout="this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)'">
									<div style="width:42px;height:42px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-phone" style="color:#0088CC;font-size:0.9rem;"></i>
									</div>
									<div>
										<?php if ($lang === 'en'): ?>
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin:0 0 2px;">Phone / WhatsApp</p>
										<?php else: ?>
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin:0 0 2px;">Teléfono / WhatsApp</p>
										<?php endif; ?>
										<p style="font-size:0.88rem;color:#333;font-weight:500;margin:0;">+(506) 8845 7225</p>
									</div>
								</a>

								<a href="https://www.linkedin.com/in/jonathan-vargas-villegas/" target="_blank"
								   style="display:flex;align-items:center;gap:1rem;background:#fff;border-radius:10px;padding:1rem 1.25rem;text-decoration:none;box-shadow:0 2px 12px rgba(0,0,0,0.06);transition:box-shadow 0.2s;"
								   onmouseover="this.style.boxShadow='0 4px 20px rgba(0,136,204,0.15)'" onmouseout="this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)'">
									<div style="width:42px;height:42px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fab fa-linkedin-in" style="color:#0088CC;font-size:0.9rem;"></i>
									</div>
									<div>
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin:0 0 2px;">LinkedIn</p>
										<p style="font-size:0.88rem;color:#333;font-weight:500;margin:0;">Jonathan Vargas Villegas</p>
									</div>
								</a>

								<div style="display:flex;align-items:center;gap:1rem;background:#fff;border-radius:10px;padding:1rem 1.25rem;box-shadow:0 2px 12px rgba(0,0,0,0.06);">
									<div style="width:42px;height:42px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-map-marker-alt" style="color:#0088CC;font-size:0.9rem;"></i>
									</div>
									<div>
										<?php if ($lang === 'en'): ?>
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin:0 0 2px;">Location</p>
										<p style="font-size:0.88rem;color:#333;font-weight:500;margin:0;">Costa Rica — Serving LATAM &amp; USA</p>
										<?php else: ?>
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin:0 0 2px;">Ubicación</p>
										<p style="font-size:0.88rem;color:#333;font-weight:500;margin:0;">Costa Rica — Servicio a LATAM y EE.UU.</p>
										<?php endif; ?>
									</div>
								</div>

							</div>

							<!-- Confidentiality note -->
							<div style="background:rgba(0,136,204,0.06);border:1px solid rgba(0,136,204,0.15);border-radius:8px;padding:1rem 1.25rem;display:flex;align-items:flex-start;gap:0.75rem;">
								<i class="fas fa-lock" style="color:#0088CC;font-size:0.85rem;margin-top:3px;flex-shrink:0;"></i>
								<?php if ($lang === 'en'): ?>
								<p style="font-size:0.82rem;color:#555;line-height:1.7;margin:0;">
									We treat every inquiry with <strong>confidentiality and seriousness</strong>.
									Your information is never shared with third parties.
								</p>
								<?php else: ?>
								<p style="font-size:0.82rem;color:#555;line-height:1.7;margin:0;">
									Tratamos cada consulta con <strong>confidencialidad y seriedad</strong>.
									Tu información no se comparte con terceros.
								</p>
								<?php endif; ?>
							</div>

						</div>

						<!-- ================================================
						     RIGHT — Contact form
						     ================================================ -->
						<div class="col-lg-7 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="300">

							<?php if ($success): ?>

							<!-- SUCCESS STATE -->
							<div style="background:#fff;border-radius:14px;padding:3rem 2.5rem;box-shadow:0 4px 30px rgba(0,0,0,0.08);text-align:center;">
								<div style="width:72px;height:72px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
									<i class="fas fa-check" style="font-size:1.75rem;color:#0088CC;"></i>
								</div>
								<h3 class="text-color-dark font-weight-extra-bold text-6 mb-3">
									<?= htmlspecialchars($t['form_success_title'] ?? ($lang === 'en' ? 'Message sent!' : '¡Mensaje enviado!')) ?>
								</h3>
								<p class="text-color-default text-4 line-height-2 mb-4">
									<?= htmlspecialchars($t['form_success_text'] ?? ($lang === 'en'
										? 'Thank you for reaching out. We will review your inquiry and get back to you as soon as possible, usually within 1 business day.'
										: 'Gracias por contactarnos. Revisaremos tu consulta y te responderemos a la brevedad posible, generalmente dentro de 1 día hábil.')) ?>
								</p>
								<a href="contacto.php" class="btn btn-outline btn-modern text-uppercase font-weight-semibold text-3 px-4 py-2">
									<?php if ($lang === 'en'): ?>
									<i class="fas fa-arrow-left me-2"></i> Back to form
									<?php else: ?>
									<i class="fas fa-arrow-left me-2"></i> Volver al formulario
									<?php endif; ?>
								</a>
							</div>

							<?php else: ?>

							<!-- FORM -->
							<div style="background:#fff;border-radius:14px;padding:2.5rem;box-shadow:0 4px 30px rgba(0,0,0,0.08);">

								<?php if ($lang === 'en'): ?>
								<h3 class="text-color-dark font-weight-bold text-5 mb-4">Send us your inquiry</h3>
								<?php else: ?>
								<h3 class="text-color-dark font-weight-bold text-5 mb-4">Envíanos tu consulta</h3>
								<?php endif; ?>

								<form action="contacto.php" method="POST" novalidate>

									<!-- CSRF -->
									<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

									<!-- Honeypot (hidden from humans, bots fill it) -->
									<div style="position:absolute;left:-9999px;top:-9999px;opacity:0;" aria-hidden="true">
										<input type="text" name="website" tabindex="-1" autocomplete="off">
									</div>

									<!-- Row 1: Nombre + Empresa -->
									<div class="row gy-3 mb-3">
										<div class="col-sm-6">
											<label class="form-label text-3 font-weight-semibold text-color-dark" for="nombre">
												<?php if ($lang === 'en'): ?>
												Name <span class="text-color-primary">*</span>
												<?php else: ?>
												Nombre <span class="text-color-primary">*</span>
												<?php endif; ?>
											</label>
											<input type="text" id="nombre" name="nombre"
												class="form-control text-3 h-auto py-2<?= !empty($errors['nombre']) ? ' is-invalid' : '' ?>"
												placeholder="<?= htmlspecialchars($t['form_name_placeholder'] ?? ($lang === 'en' ? 'Your name' : 'Tu nombre')) ?>"
												value="<?= field_val('nombre', $form) ?>"
												required>
											<?= field_error('nombre', $errors) ?>
										</div>
										<div class="col-sm-6">
											<label class="form-label text-3 font-weight-semibold text-color-dark" for="empresa">
												<?php if ($lang === 'en'): ?>
												Company <span style="font-weight:400;color:#aaa;">(optional)</span>
												<?php else: ?>
												Empresa <span style="font-weight:400;color:#aaa;">(opcional)</span>
												<?php endif; ?>
											</label>
											<input type="text" id="empresa" name="empresa"
												class="form-control text-3 h-auto py-2"
												placeholder="<?= htmlspecialchars($t['form_company_placeholder'] ?? ($lang === 'en' ? 'Your company name' : 'Nombre de tu empresa')) ?>"
												value="<?= field_val('empresa', $form) ?>">
										</div>
									</div>

									<!-- Row 2: Email + Teléfono -->
									<div class="row gy-3 mb-3">
										<div class="col-sm-6">
											<label class="form-label text-3 font-weight-semibold text-color-dark" for="email">
												<?php if ($lang === 'en'): ?>
												Email <span class="text-color-primary">*</span>
												<?php else: ?>
												Correo electrónico <span class="text-color-primary">*</span>
												<?php endif; ?>
											</label>
											<input type="email" id="email" name="email"
												class="form-control text-3 h-auto py-2<?= !empty($errors['email']) ? ' is-invalid' : '' ?>"
												placeholder="tu@empresa.com"
												value="<?= field_val('email', $form) ?>"
												required>
											<?= field_error('email', $errors) ?>
										</div>
										<div class="col-sm-6">
											<label class="form-label text-3 font-weight-semibold text-color-dark" for="telefono">
												<?php if ($lang === 'en'): ?>
												Phone / WhatsApp <span style="font-weight:400;color:#aaa;">(optional)</span>
												<?php else: ?>
												Teléfono / WhatsApp <span style="font-weight:400;color:#aaa;">(opcional)</span>
												<?php endif; ?>
											</label>
											<input type="tel" id="telefono" name="telefono"
												class="form-control text-3 h-auto py-2"
												placeholder="<?= htmlspecialchars($t['form_phone_placeholder'] ?? '+506 8888 0000') ?>"
												value="<?= field_val('telefono', $form) ?>">
										</div>
									</div>

									<!-- Mensaje -->
									<div class="mb-4">
										<label class="form-label text-3 font-weight-semibold text-color-dark" for="mensaje">
											<?php if ($lang === 'en'): ?>
											Message <span class="text-color-primary">*</span>
											<?php else: ?>
											Mensaje <span class="text-color-primary">*</span>
											<?php endif; ?>
										</label>
										<textarea id="mensaje" name="mensaje" rows="5"
											class="form-control text-3<?= !empty($errors['mensaje']) ? ' is-invalid' : '' ?>"
											placeholder="<?= htmlspecialchars($t['form_message_placeholder'] ?? ($lang === 'en' ? 'Tell us briefly about the challenge, process, or technology need you want to solve...' : 'Cuéntanos brevemente qué reto, proceso o necesidad tecnológica quieres resolver...')) ?>"
											required><?= field_val('mensaje', $form) ?></textarea>
										<?= field_error('mensaje', $errors) ?>
									</div>

									<!-- Submit -->
									<div class="d-flex align-items-center gap-3 flex-wrap">
										<button type="submit" class="btn btn-primary btn-modern text-uppercase font-weight-bold text-3 px-5 py-3">
											<i class="fas fa-paper-plane me-2"></i>
											<?= htmlspecialchars($t['form_submit'] ?? ($lang === 'en' ? 'Let\'s Talk' : 'Conversemos')) ?>
										</button>
										<p style="font-size:0.78rem;color:#aaa;margin:0;line-height:1.5;">
											<?php if ($lang === 'en'): ?>
											<i class="fas fa-lock me-1"></i> We treat your inquiry with confidentiality
											<?php else: ?>
											<i class="fas fa-lock me-1"></i> Tratamos tu consulta con confidencialidad
											<?php endif; ?>
										</p>
									</div>

								</form>

							</div>

							<?php endif; ?>

						</div>

					</div>

				</div>
			</section>

		</div><!-- //.main -->

<?php require 'includes/footer.php'; ?>
