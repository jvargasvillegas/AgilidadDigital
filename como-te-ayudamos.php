<?php
require_once 'includes/lang.php';
$activePage = 'how';
$pageTitle  = $t['how_title'];
$pageDesc   = $t['how_meta_desc'];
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
							<h1 data-title-border><?php if ($lang === 'en'): ?>How We Help Your SMB<?php else: ?>Cómo ayudamos a tu PyME<?php endif; ?></h1>
						</div>
						<div class="col-md-4 order-1 order-md-2 align-self-center">
							<ul class="breadcrumb d-block text-md-end">
								<li><a href="index.php"><?php if ($lang === 'en'): ?>Home<?php else: ?>Inicio<?php endif; ?></a></li>
								<li class="active"><?php if ($lang === 'en'): ?>How We Help<?php else: ?>Cómo te Ayudamos<?php endif; ?></li>
							</ul>
						</div>
					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 1 — LEAD INTRO
			     ================================================================ -->
			<section class="section section-no-border bg-color-grey pt-0 pb-5 m-0">
				<div class="container pt-5">
					<div class="row justify-content-center mb-4">
						<div class="col-lg-9 text-center">
							<div class="appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="100">
								<?php if ($lang === 'en'): ?>
								<p class="text-color-primary text-3 font-weight-semibold text-uppercase ls-3 mb-2">Concrete Solutions</p>
								<h2 class="text-color-dark font-weight-extra-bold text-8 mb-4 line-height-2">
									We help your company <span class="text-color-primary">organize, integrate</span><br class="d-none d-lg-block"> and evolve with technology and AI
								</h2>
								<?php else: ?>
								<p class="text-color-primary text-3 font-weight-semibold text-uppercase ls-3 mb-2">Soluciones Concretas</p>
								<h2 class="text-color-dark font-weight-extra-bold text-8 mb-4 line-height-2">
									Ayudamos a tu empresa a <span class="text-color-primary">ordenar, integrar</span><br class="d-none d-lg-block"> y evolucionar con tecnología e IA
								</h2>
								<?php endif; ?>
							</div>
							<div class="appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
								<p class="text-5 text-color-default line-height-2">
									<?php if ($lang === 'en'): ?>
									We partner with SMBs that want to stop improvising with their tools
									and start designing systems (software, intelligent agents) that truly connect their business —
									from the very first client to the last internal process.
									<?php else: ?>
									Acompañamos a PyMEs que quieren dejar de improvisar con sus herramientas
									y empezar a diseñar sistemas (softwares, agentes inteligentes) que realmente conectan su negocio —
									desde el primer cliente hasta el último proceso interno.
									<?php endif; ?>
								</p>
							</div>
						</div>
					</div>

					<!-- Philosophy triptych — Porto native featured-boxes -->
					<div class="featured-boxes featured-boxes-flat mt-2">
						<div class="row gy-0">

							<div class="col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="350">
								<div class="featured-box featured-box-primary featured-box-effect-2">
									<div class="box-content box-content-border-bottom">
										<i class="icon-featured fas fa-compass"></i>
										<?php if ($lang === 'en'): ?>
										<h4 class="font-weight-normal text-4 mt-3">Clarity <strong class="font-weight-extra-bold">before technology</strong></h4>
										<p class="mb-2 mt-2 text-3 text-color-default">
											First we understand what is broken and what makes sense to improve.
											Then, and only then, we recommend tools.
										</p>
										<?php else: ?>
										<h4 class="font-weight-normal text-4 mt-3">Claridad <strong class="font-weight-extra-bold">antes que tecnología</strong></h4>
										<p class="mb-2 mt-2 text-3 text-color-default">
											Primero entendemos qué está roto y qué tiene sentido mejorar.
											Después, y solo después, recomendamos herramientas.
										</p>
										<?php endif; ?>
									</div>
								</div>
							</div>

							<div class="col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="450">
								<div class="featured-box featured-box-primary featured-box-effect-2">
									<div class="box-content box-content-border-bottom">
										<i class="icon-featured fas fa-people-carry"></i>
										<?php if ($lang === 'en'): ?>
										<h4 class="font-weight-normal text-4 mt-3">Your team <strong class="font-weight-extra-bold">at the center</strong></h4>
										<p class="mb-2 mt-2 text-3 text-color-default">
											The best technical solution is useless if your team doesn't adopt it.
											We design for people, not just for systems.
										</p>
										<?php else: ?>
										<h4 class="font-weight-normal text-4 mt-3">Tu equipo <strong class="font-weight-extra-bold">en el centro</strong></h4>
										<p class="mb-2 mt-2 text-3 text-color-default">
											La mejor solución técnica es inútil si tu equipo no la adopta.
											Diseñamos para las personas, no solo para los sistemas.
										</p>
										<?php endif; ?>
									</div>
								</div>
							</div>

							<div class="col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="550">
								<div class="featured-box featured-box-primary featured-box-effect-2">
									<div class="box-content box-content-border-bottom">
										<i class="icon-featured fas fa-chart-line"></i>
										<?php if ($lang === 'en'): ?>
										<h4 class="font-weight-normal text-4 mt-3">Measurable impact <strong class="font-weight-extra-bold">always</strong></h4>
										<p class="mb-2 mt-2 text-3 text-color-default">
											Every solution is evaluated by the real change it generates in your operation,
											not by the number of features it has.
										</p>
										<?php else: ?>
										<h4 class="font-weight-normal text-4 mt-3">Impacto <strong class="font-weight-extra-bold">medible siempre</strong></h4>
										<p class="mb-2 mt-2 text-3 text-color-default">
											Cada solución se evalúa por el cambio real que genera en tu operación,
											no por la cantidad de features que tiene.
										</p>
										<?php endif; ?>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 2 — 5 ÁREAS CONCRETAS DE AYUDA
			     ================================================================ -->
			<section class="section section-no-border bg-light pb-5 m-0">
				<div class="container pt-5">

					<div class="row justify-content-center mb-5">
						<div class="col-lg-7 text-center">
							<?php if ($lang === 'en'): ?>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-3">5 concrete areas where we help you</h2>
							<p class="text-color-default text-4 line-height-2">These are the five levers where we generate the most impact in companies like yours.</p>
							<?php else: ?>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-3">¿En qué áreas te ayudamos concretamente?</h2>
							<p class="text-color-default text-4 line-height-2">Estas son las cinco palancas donde más impacto generamos en empresas como la tuya.</p>
							<?php endif; ?>
						</div>
					</div>

					<div class="row gy-4">

						<!-- Card 1: Client tracking -->
						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
							<div class="featured-box featured-box-style-3 h-100" style="border-left:4px solid #0088CC;padding:2rem;background:#fff;border-radius:8px;box-shadow:0 2px 20px rgba(0,0,0,0.06);">
								<div class="box-content">
									<div style="width:52px;height:52px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;">
										<i class="fas fa-user-check" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="text-color-dark font-weight-bold mb-3" style="font-size:1rem;">Client and prospect tracking</h4>
									<p class="text-color-default text-3 line-height-2 mb-3">
										We implement simple or advanced CRMs depending on your stage. No more spreadsheets that get lost,
										no more conversations that fall through the cracks.
									</p>
									<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:0.4rem;">
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Visible sales pipeline</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Complete history for each client</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Automatic alerts and reminders</li>
									</ul>
									<?php else: ?>
									<h4 class="text-color-dark font-weight-bold mb-3" style="font-size:1rem;">Seguimiento de clientes y prospectos</h4>
									<p class="text-color-default text-3 line-height-2 mb-3">
										Implementamos CRMs simples o avanzados según tu etapa. Sin hojas de cálculo que se pierden,
										sin conversaciones que caen en el olvido.
									</p>
									<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:0.4rem;">
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Pipeline de ventas visible</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Historial completo de cada cliente</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Alertas y recordatorios automáticos</li>
									</ul>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<!-- Card 2: Information centralization -->
						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
							<div class="featured-box featured-box-style-3 h-100" style="border-left:4px solid #0088CC;padding:2rem;background:#fff;border-radius:8px;box-shadow:0 2px 20px rgba(0,0,0,0.06);">
								<div class="box-content">
									<div style="width:52px;height:52px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;">
										<i class="fas fa-layer-group" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="text-color-dark font-weight-bold mb-3" style="font-size:1rem;">Information and process centralization</h4>
									<p class="text-color-default text-3 line-height-2 mb-3">
										We unify the systems you already use so information flows between departments
										without duplicates, endless emails or multiple versions no one can track.
									</p>
									<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:0.4rem;">
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Integration between existing tools</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>A single source of truth</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Reduction of repetitive manual work</li>
									</ul>
									<?php else: ?>
									<h4 class="text-color-dark font-weight-bold mb-3" style="font-size:1rem;">Centralización de información y procesos</h4>
									<p class="text-color-default text-3 line-height-2 mb-3">
										Unificamos los sistemas que ya usas para que la información fluya entre áreas
										sin duplicados, sin correos eternos, sin versiones que nadie sabe cuál es la última.
									</p>
									<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:0.4rem;">
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Integración entre herramientas existentes</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Una sola fuente de verdad</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Reducción de trabajo manual repetitivo</li>
									</ul>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<!-- Card 3: Team collaboration -->
						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
							<div class="featured-box featured-box-style-3 h-100" style="border-left:4px solid #0088CC;padding:2rem;background:#fff;border-radius:8px;box-shadow:0 2px 20px rgba(0,0,0,0.06);">
								<div class="box-content">
									<div style="width:52px;height:52px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;">
										<i class="fas fa-people-arrows" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="text-color-dark font-weight-bold mb-3" style="font-size:1rem;">Effective team collaboration</h4>
									<p class="text-color-default text-3 line-height-2 mb-3">
										We configure work environments where everyone knows what to do, when and who is responsible.
										Goodbye to confusion and endless meetings.
									</p>
									<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:0.4rem;">
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Clear task and project management</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Organized internal communication</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Status visibility for every initiative</li>
									</ul>
									<?php else: ?>
									<h4 class="text-color-dark font-weight-bold mb-3" style="font-size:1rem;">Colaboración efectiva del equipo</h4>
									<p class="text-color-default text-3 line-height-2 mb-3">
										Configuramos entornos de trabajo donde todos saben qué hacer, cuándo y quién es responsable.
										Adiós a la confusión y las reuniones infinitas.
									</p>
									<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:0.4rem;">
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Gestión de tareas y proyectos clara</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Comunicación interna organizada</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Visibilidad del estado de cada iniciativa</li>
									</ul>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<!-- Card 4: Indicators -->
						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="400">
							<div class="featured-box featured-box-style-3 h-100" style="border-left:4px solid #0088CC;padding:2rem;background:#fff;border-radius:8px;box-shadow:0 2px 20px rgba(0,0,0,0.06);">
								<div class="box-content">
									<div style="width:52px;height:52px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;">
										<i class="fas fa-chart-line" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="text-color-dark font-weight-bold mb-3" style="font-size:1rem;">Business indicators and visibility</h4>
									<p class="text-color-default text-3 line-height-2 mb-3">
										We build dashboards and reports that show you what matters in real time:
										sales, operations, clients — without needing an analyst every time.
									</p>
									<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:0.4rem;">
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>KPIs defined by department</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Automatic and accessible reports</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Decisions based on real data</li>
									</ul>
									<?php else: ?>
									<h4 class="text-color-dark font-weight-bold mb-3" style="font-size:1rem;">Indicadores y visibilidad del negocio</h4>
									<p class="text-color-default text-3 line-height-2 mb-3">
										Construimos dashboards y reportes que te muestran en tiempo real lo que importa:
										ventas, operación, clientes — sin necesitar a un analista cada vez.
									</p>
									<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:0.4rem;">
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>KPIs definidos por área</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Reportes automáticos y accesibles</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Decisiones basadas en datos reales</li>
									</ul>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<!-- Card 5: Confidentiality and continuity -->
						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="500">
							<div class="featured-box featured-box-style-3 h-100" style="border-left:4px solid #0088CC;padding:2rem;background:#fff;border-radius:8px;box-shadow:0 2px 20px rgba(0,0,0,0.06);">
								<div class="box-content">
									<div style="width:52px;height:52px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;">
										<i class="fas fa-shield-alt" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="text-color-dark font-weight-bold mb-3" style="font-size:1rem;">Confidentiality and operational continuity</h4>
									<p class="text-color-default text-3 line-height-2 mb-3">
										Your data, processes and tools with the right controls. Backups, access management,
										permissions and protocols that protect your operation from unexpected events.
									</p>
									<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:0.4rem;">
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Role-based access control</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Automated backups</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Contingency protocols</li>
									</ul>
									<?php else: ?>
									<h4 class="text-color-dark font-weight-bold mb-3" style="font-size:1rem;">Confidencialidad y continuidad operativa</h4>
									<p class="text-color-default text-3 line-height-2 mb-3">
										Tus datos, procesos y herramientas con los controles adecuados. Backups, accesos,
										permisos y protocolos que protegen tu operación ante imprevistos.
									</p>
									<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:0.4rem;">
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Control de accesos por rol</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Copias de seguridad automatizadas</li>
										<li style="font-size:0.82rem;color:#777;"><i class="fas fa-check text-color-primary me-2"></i>Protocolos ante contingencias</li>
									</ul>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<!-- Card: integrated result -->
						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="600">
							<div class="h-100" style="background:linear-gradient(135deg,#0088CC 0%,#005f8e 100%);border-radius:8px;padding:2rem;display:flex;flex-direction:column;justify-content:center;">
								<i class="fas fa-infinity" style="font-size:2.2rem;color:rgba(255,255,255,0.7);margin-bottom:1.25rem;"></i>
								<?php if ($lang === 'en'): ?>
								<h4 style="color:#fff;font-weight:700;font-size:1rem;margin-bottom:0.75rem;">Everything connected, everything visible</h4>
								<p style="color:rgba(255,255,255,0.85);font-size:0.88rem;line-height:1.75;margin:0;">
									Far from working area by area in silos. The real impact comes when clients,
									data, team and metrics speak the same language in a single integrated operation.
								</p>
								<?php else: ?>
								<h4 style="color:#fff;font-weight:700;font-size:1rem;margin-bottom:0.75rem;">Todo conectado, todo visible</h4>
								<p style="color:rgba(255,255,255,0.85);font-size:0.88rem;line-height:1.75;margin:0;">
									Lejos de trabajar área por área en silos. El verdadero impacto viene cuando clientes,
									datos, equipo y métricas hablan el mismo idioma en una sola operación integrada.
								</p>
								<?php endif; ?>
							</div>
						</div>

					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 3 — AI: USEFUL, NOT FORCED
			     ================================================================ -->
			<section class="section section-angled section-no-border bg-color-dark pb-5 m-0">
				<div class="section-angled-layer-top bg-light"></div>
				<div class="section-angled-content">
					<div class="container pt-5 mt-4">

						<div class="row justify-content-center mb-5">
							<div class="col-lg-8 text-center">
								<div class="appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
									<span style="display:inline-block;background:rgba(0,136,204,0.25);color:#4db8ff;font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:2px;padding:0.4rem 1rem;border-radius:100px;margin-bottom:1.25rem;"><?php if ($lang === 'en'): ?>Artificial Intelligence<?php else: ?>Inteligencia Artificial<?php endif; ?></span>
									<?php if ($lang === 'en'): ?>
									<h2 class="text-color-light font-weight-extra-bold text-7 mb-4">
										How to start using AI in your company,<br class="d-none d-lg-block">
										<span style="color:#4db8ff;">in a useful and unforceful way</span>
									</h2>
									<p class="text-4 line-height-2" style="color:rgba(255,255,255,0.7);">
										AI is not magic, nor does it replace people. It is an intelligence layer
										that amplifies what your team already does well — when implemented at the
										right time and in the right context.
									</p>
									<?php else: ?>
									<h2 class="text-color-light font-weight-extra-bold text-7 mb-4">
										Cómo comenzar a usar IA en tu empresa,<br class="d-none d-lg-block">
										<span style="color:#4db8ff;">de forma útil y no forzada</span>
									</h2>
									<p class="text-4 line-height-2" style="color:rgba(255,255,255,0.7);">
										La IA no es magia, ni reemplaza a las personas. Es una capa de inteligencia
										que amplifica lo que tu equipo ya hace bien — cuando se implementa en el momento
										y el contexto correctos.
									</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="row gy-4">

							<div class="col-md-6 col-lg-3 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="150">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:10px;padding:1.75rem;height:100%;">
									<i class="fas fa-robot" style="font-size:1.75rem;color:#4db8ff;margin-bottom:1rem;display:block;"></i>
									<?php if ($lang === 'en'): ?>
									<h5 style="color:#fff;font-weight:700;font-size:0.9rem;margin-bottom:0.6rem;">Automation of repetitive tasks</h5>
									<p style="color:rgba(255,255,255,0.6);font-size:0.83rem;line-height:1.7;margin:0;">
										Automatic responses, request classification, report generation —
										without your team having to do it manually every time.
									</p>
									<?php else: ?>
									<h5 style="color:#fff;font-weight:700;font-size:0.9rem;margin-bottom:0.6rem;">Automatización de tareas repetitivas</h5>
									<p style="color:rgba(255,255,255,0.6);font-size:0.83rem;line-height:1.7;margin:0;">
										Respuestas automáticas, clasificación de solicitudes, generación de reportes —
										sin que tu equipo lo haga manualmente cada vez.
									</p>
									<?php endif; ?>
								</div>
							</div>

							<div class="col-md-6 col-lg-3 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="250">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:10px;padding:1.75rem;height:100%;">
									<i class="fas fa-search-dollar" style="font-size:1.75rem;color:#4db8ff;margin-bottom:1rem;display:block;"></i>
									<?php if ($lang === 'en'): ?>
									<h5 style="color:#fff;font-weight:700;font-size:0.9rem;margin-bottom:0.6rem;">Data analysis without being an analyst</h5>
									<p style="color:rgba(255,255,255,0.6);font-size:0.83rem;line-height:1.7;margin:0;">
										Extract patterns, detect anomalies and get insights about your operation
										using natural language — no code, no SQL required.
									</p>
									<?php else: ?>
									<h5 style="color:#fff;font-weight:700;font-size:0.9rem;margin-bottom:0.6rem;">Análisis de datos sin ser analista</h5>
									<p style="color:rgba(255,255,255,0.6);font-size:0.83rem;line-height:1.7;margin:0;">
										Extrae patrones, detecta anomalías y obtén insights de tu operación
										con lenguaje natural — sin código, sin SQL.
									</p>
									<?php endif; ?>
								</div>
							</div>

							<div class="col-md-6 col-lg-3 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="350">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:10px;padding:1.75rem;height:100%;">
									<i class="fas fa-comments" style="font-size:1.75rem;color:#4db8ff;margin-bottom:1rem;display:block;"></i>
									<?php if ($lang === 'en'): ?>
									<h5 style="color:#fff;font-weight:700;font-size:0.9rem;margin-bottom:0.6rem;">Internal assistants for your team</h5>
									<p style="color:rgba(255,255,255,0.6);font-size:0.83rem;line-height:1.7;margin:0;">
										Chatbots trained on your company's knowledge:
										onboarding, internal support, responses to frequent client inquiries.
									</p>
									<?php else: ?>
									<h5 style="color:#fff;font-weight:700;font-size:0.9rem;margin-bottom:0.6rem;">Asistentes internos para tu equipo</h5>
									<p style="color:rgba(255,255,255,0.6);font-size:0.83rem;line-height:1.7;margin:0;">
										Chatbots entrenados con el conocimiento de tu empresa:
										onboarding, soporte interno, respuestas a clientes frecuentes.
									</p>
									<?php endif; ?>
								</div>
							</div>

							<div class="col-md-6 col-lg-3 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="450">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:10px;padding:1.75rem;height:100%;">
									<i class="fas fa-bolt" style="font-size:1.75rem;color:#4db8ff;margin-bottom:1rem;display:block;"></i>
									<?php if ($lang === 'en'): ?>
									<h5 style="color:#fff;font-weight:700;font-size:0.9rem;margin-bottom:0.6rem;">Intelligent workflows between systems</h5>
									<p style="color:rgba(255,255,255,0.6);font-size:0.83rem;line-height:1.7;margin:0;">
										AI embedded in your integrations: routes data, makes simple decisions
										and notifies the right people at the right moment.
									</p>
									<?php else: ?>
									<h5 style="color:#fff;font-weight:700;font-size:0.9rem;margin-bottom:0.6rem;">Flujos inteligentes entre sistemas</h5>
									<p style="color:rgba(255,255,255,0.6);font-size:0.83rem;line-height:1.7;margin:0;">
										IA embebida en tus integraciones: enruta datos, toma decisiones simples
										y notifica a las personas correctas en el momento correcto.
									</p>
									<?php endif; ?>
								</div>
							</div>

						</div>

						<!-- AI Note -->
						<div class="row justify-content-center mt-5">
							<div class="col-lg-9 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="550">
								<div style="background:rgba(0,136,204,0.15);border-left:4px solid #0088CC;border-radius:0 8px 8px 0;padding:1.5rem 2rem;">
									<p style="color:rgba(255,255,255,0.9);font-size:0.95rem;line-height:1.8;margin:0;">
										<?php if ($lang === 'en'): ?>
										<strong style="color:#4db8ff;">Our promise with AI:</strong>
										We only implement AI where there is a real problem to solve and where the team is
										ready to adopt it. We don't force technology just because it's trendy.
										<?php else: ?>
										<strong style="color:#4db8ff;">Nuestra promesa con la IA:</strong>
										Solo implementamos IA donde hay un problema real que resolver y donde el equipo está
										listo para adoptarla. No forzamos tecnología por estar de moda.
										<?php endif; ?>
									</p>
								</div>
							</div>
						</div>

					</div>
				</div>
				<div class="section-angled-layer-bottom section-angled-layer-increase-angle bg-light"></div>
			</section>

			<!-- ================================================================
			     SECTION 4 — AI-ENABLED ENTERPRISE INTEGRATOR
			     ================================================================ -->
			<section class="section section-no-border bg-light pb-5 m-0">
				<div class="container pt-5">

					<div class="row align-items-center gy-5">

						<!-- Text left -->
						<div class="col-lg-6 appear-animation" data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="200">
							<?php if ($lang === 'en'): ?>
							<span style="display:inline-block;background:rgba(0,136,204,0.1);color:#0088CC;font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:2px;padding:0.4rem 1rem;border-radius:100px;margin-bottom:1.25rem;">Our Approach</span>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-4 line-height-2">
								We are your<br><span class="text-color-primary">AI-Enabled Enterprise Integrator</span>
							</h2>
							<p class="text-color-default text-4 line-height-2 mb-4">
								We are not a software agency that delivers code and disappears.
								We are the technology partner that connects all the dots of your operation:
								people, data, tools and processes — powered by artificial intelligence
								when it makes sense.
							</p>
							<p class="text-color-default text-4 line-height-2 mb-4">
								Our differentiator is understanding the business first and then choosing technology
								— not the other way around. That allows us to build solutions your team actually adopts,
								that scale with your growth and generate measurable impact.
							</p>
							<div style="display:flex;flex-direction:column;gap:0.85rem;">
								<div class="d-flex align-items-center gap-3">
									<div style="width:36px;height:36px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-sitemap" style="color:#0088CC;font-size:0.85rem;"></i>
									</div>
									<p style="color:#555;font-size:0.9rem;margin:0;line-height:1.6;"><strong>Comprehensive diagnosis</strong> before recommending any tool</p>
								</div>
								<div class="d-flex align-items-center gap-3">
									<div style="width:36px;height:36px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-plug" style="color:#0088CC;font-size:0.85rem;"></i>
									</div>
									<p style="color:#555;font-size:0.9rem;margin:0;line-height:1.6;"><strong>Real integration</strong> of the systems you use with those you need</p>
								</div>
								<div class="d-flex align-items-center gap-3">
									<div style="width:36px;height:36px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-graduation-cap" style="color:#0088CC;font-size:0.85rem;"></i>
									</div>
									<p style="color:#555;font-size:0.9rem;margin:0;line-height:1.6;"><strong>Training and adoption</strong> so your team actually uses what we implement</p>
								</div>
								<div class="d-flex align-items-center gap-3">
									<div style="width:36px;height:36px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-chart-bar" style="color:#0088CC;font-size:0.85rem;"></i>
									</div>
									<p style="color:#555;font-size:0.9rem;margin:0;line-height:1.6;"><strong>Ongoing follow-up</strong> with metrics that measure real impact</p>
								</div>
							</div>
							<?php else: ?>
							<span style="display:inline-block;background:rgba(0,136,204,0.1);color:#0088CC;font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:2px;padding:0.4rem 1rem;border-radius:100px;margin-bottom:1.25rem;">Nuestro Enfoque</span>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-4 line-height-2">
								Somos tu integrador<br><span class="text-color-primary">empresarial con IA</span>
							</h2>
							<p class="text-color-default text-4 line-height-2 mb-4">
								No somos una agencia de software que entrega código y desaparece.
								Somos el aliado tecnológico que une todos los puntos de tu operación:
								personas, datos, herramientas y procesos — potenciados con inteligencia artificial
								cuando tiene sentido.
							</p>
							<p class="text-color-default text-4 line-height-2 mb-4">
								Nuestro diferencial está en entender primero el negocio y luego elegir la tecnología
								— no al revés. Eso nos permite construir soluciones que tu equipo adopta,
								que escalan con tu crecimiento y que generan impacto medible.
							</p>
							<div style="display:flex;flex-direction:column;gap:0.85rem;">
								<div class="d-flex align-items-center gap-3">
									<div style="width:36px;height:36px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-sitemap" style="color:#0088CC;font-size:0.85rem;"></i>
									</div>
									<p style="color:#555;font-size:0.9rem;margin:0;line-height:1.6;"><strong>Diagnóstico integral</strong> antes de recomendar cualquier herramienta</p>
								</div>
								<div class="d-flex align-items-center gap-3">
									<div style="width:36px;height:36px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-plug" style="color:#0088CC;font-size:0.85rem;"></i>
									</div>
									<p style="color:#555;font-size:0.9rem;margin:0;line-height:1.6;"><strong>Integración real</strong> de sistemas que ya usas con los que necesitas</p>
								</div>
								<div class="d-flex align-items-center gap-3">
									<div style="width:36px;height:36px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-graduation-cap" style="color:#0088CC;font-size:0.85rem;"></i>
									</div>
									<p style="color:#555;font-size:0.9rem;margin:0;line-height:1.6;"><strong>Capacitación y adopción</strong> para que el equipo use lo que implementamos</p>
								</div>
								<div class="d-flex align-items-center gap-3">
									<div style="width:36px;height:36px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-chart-bar" style="color:#0088CC;font-size:0.85rem;"></i>
									</div>
									<p style="color:#555;font-size:0.9rem;margin:0;line-height:1.6;"><strong>Seguimiento continuo</strong> con métricas que miden el impacto real</p>
								</div>
							</div>
							<?php endif; ?>
						</div>

						<!-- Visual right -->
						<div class="col-lg-6 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="300">
							<div style="background:#fff;border-radius:16px;padding:2.5rem;box-shadow:0 8px 40px rgba(0,0,0,0.08);">

								<?php if ($lang === 'en'): ?>
								<p style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:2px;color:#aaa;margin-bottom:1.5rem;">Integration vs. Decentralization</p>

								<!-- After -->
								<div style="margin-bottom:1.75rem;"></div>
									<p style="font-size:0.78rem;font-weight:700;color:#0088CC;text-transform:uppercase;letter-spacing:1px;margin-bottom:0.85rem;">With Agilidad Digital</p>
									<div style="display:flex;flex-direction:column;gap:0.5rem;">
										<div style="background:#f0faff;border:1px solid #c0e5f8;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-check-circle" style="color:#0088CC;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#555;">Everything centralized, accessible from anywhere</span>
										</div>
										<div style="background:#f0faff;border:1px solid #c0e5f8;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-check-circle" style="color:#0088CC;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#555;">Full business visibility in real time</span>
										</div>
										<div style="background:#f0faff;border:1px solid #c0e5f8;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-check-circle" style="color:#0088CC;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#555;">AI that automates without losing human control</span>
										</div>
									</div>

								<!-- Before -->
								<div style="margin-top: 20px;">
									<p style="font-size:0.78rem;font-weight:700;color:#ccc;text-transform:uppercase;letter-spacing:1px;margin-bottom:0.85rem;">Without integration</p>
									<div style="display:flex;flex-direction:column;gap:0.5rem;">
										<div style="background:#fff3f3;border:1px solid #ffd0d0;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-times-circle" style="color:#e05555;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#888;">Data scattered across Excel, email and WhatsApp</span>
										</div>
										<div style="background:#fff3f3;border:1px solid #ffd0d0;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-times-circle" style="color:#e05555;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#888;">Nobody knows the status of each client</span>
										</div>
										<div style="background:#fff3f3;border:1px solid #ffd0d0;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-times-circle" style="color:#e05555;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#888;">Reports that take days to build</span>
										</div>
									</div>
								</div>
								<?php else: ?>
								<p style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:2px;color:#aaa;margin-bottom:1.5rem;">Integración vs. Descentralización</p>

								<!-- After -->
								<div style="margin-bottom:1.75rem;"></div>
									<p style="font-size:0.78rem;font-weight:700;color:#0088CC;text-transform:uppercase;letter-spacing:1px;margin-bottom:0.85rem;">Con Agilidad Digital</p>
									<div style="display:flex;flex-direction:column;gap:0.5rem;">
										<div style="background:#f0faff;border:1px solid #c0e5f8;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-check-circle" style="color:#0088CC;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#555;">Todo centralizado, accesible desde cualquier lugar</span>
										</div>
										<div style="background:#f0faff;border:1px solid #c0e5f8;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-check-circle" style="color:#0088CC;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#555;">Visibilidad total del negocio en tiempo real</span>
										</div>
										<div style="background:#f0faff;border:1px solid #c0e5f8;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-check-circle" style="color:#0088CC;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#555;">IA que automatiza sin perder el control humano</span>
										</div>
									</div>

								<!-- Before -->
								<div style="margin-top: 20px;">
									<p style="font-size:0.78rem;font-weight:700;color:#ccc;text-transform:uppercase;letter-spacing:1px;margin-bottom:0.85rem;">Sin integración</p>
									<div style="display:flex;flex-direction:column;gap:0.5rem;">
										<div style="background:#fff3f3;border:1px solid #ffd0d0;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-times-circle" style="color:#e05555;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#888;">Datos dispersos en Excel, email y WhatsApp</span>
										</div>
										<div style="background:#fff3f3;border:1px solid #ffd0d0;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-times-circle" style="color:#e05555;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#888;">Nadie sabe en qué estado está cada cliente</span>
										</div>
										<div style="background:#fff3f3;border:1px solid #ffd0d0;border-radius:6px;padding:0.65rem 1rem;display:flex;align-items:center;gap:0.75rem;">
											<i class="fas fa-times-circle" style="color:#e05555;font-size:0.85rem;flex-shrink:0;"></i>
											<span style="font-size:0.82rem;color:#888;">Reportes que tardan días en construirse</span>
										</div>
									</div>
								</div>
								<?php endif; ?>
							</div>
						</div>

					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 5 — CLOSING CTA
			     ================================================================ -->
			<section class="section section-no-border bg-color-grey pb-5 m-0">
				<div class="container pt-5">
					<div class="row justify-content-center">
						<div class="col-lg-8 text-center appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
							<i class="fas fa-handshake text-color-primary" style="font-size:2.5rem;margin-bottom:1.5rem;display:block;"></i>
							<?php if ($lang === 'en'): ?>
							<h2 class="text-color-dark font-weight-extra-bold alternative-font text-7 mb-4 line-height-2">
								Ready to have a real technology partner?
							</h2>
							<p class="text-color-default text-4 line-height-2 mb-5">
								It doesn't matter whether you're just beginning to organize your operation or you already have systems that don't talk to each other.
								We start with an honest conversation about where you are and where you want to go.
								No commitment, no smoke and mirrors.
							</p>
							<div class="d-flex justify-content-center gap-3 flex-wrap">
								<a href="contacto.php" class="btn btn-primary btn-modern text-uppercase font-weight-bold text-3 px-5 py-3">
									<i class="fas fa-comment-dots me-2"></i> Let's Talk
								</a>
								<a href="servicios.php" class="btn btn-outline btn-modern text-uppercase font-weight-bold text-3 px-5 py-3">
									<i class="fas fa-th-large me-2"></i> View Services
								</a>
							</div>
							<?php else: ?>
							<h2 class="text-color-dark font-weight-extra-bold alternative-font text-7 mb-4 line-height-2">
								¿Listo para tener un partner tecnológico de verdad?
							</h2>
							<p class="text-color-default text-4 line-height-2 mb-5">
								No importa si estás empezando a ordenar tu operación o si ya tienes sistemas que no se hablan entre sí.
								Empezamos con una conversación honesta sobre dónde estás y a dónde quieres llegar.
								Sin compromiso, sin venta de humo.
							</p>
							<div class="d-flex justify-content-center gap-3 flex-wrap">
								<a href="contacto.php" class="btn btn-primary btn-modern text-uppercase font-weight-bold text-3 px-5 py-3">
									<i class="fas fa-comment-dots me-2"></i> Conversemos
								</a>
								<a href="servicios.php" class="btn btn-outline btn-modern text-uppercase font-weight-bold text-3 px-5 py-3">
									<i class="fas fa-th-large me-2"></i> Ver Servicios
								</a>
							</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>

		</div><!-- //.main -->

<?php require 'includes/footer.php'; ?>
