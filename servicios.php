<?php
require_once 'includes/lang.php';
$activePage = 'services';
$pageTitle  = $t['svc_title'];
$pageDesc   = $t['svc_meta_desc'];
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
							<h1 data-title-border>Technology Services for SMBs</h1>
							<?php else: ?>
							<h1 data-title-border>Servicios tecnológicos para PyMEs</h1>
							<?php endif; ?>
						</div>
						<div class="col-md-4 order-1 order-md-2 align-self-center">
							<ul class="breadcrumb d-block text-md-end">
								<?php if ($lang === 'en'): ?>
								<li><a href="index.php">Home</a></li>
								<li class="active">Services</li>
								<?php else: ?>
								<li><a href="index.php">Inicio</a></li>
								<li class="active">Servicios</li>
								<?php endif; ?>
							</ul>
						</div>
					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 1 — POSITIONING LEAD
			     ================================================================ -->
			<section class="section section-no-border bg-color-grey pt-0 pb-5 m-0">
				<div class="container pt-5">
					<div class="row align-items-center gy-5">

						<div class="col-lg-7 appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="100">
							<?php if ($lang === 'en'): ?>
							<p class="text-color-primary text-3 font-weight-semibold text-uppercase ls-3 mb-2">Service Portfolio</p>
							<h2 class="text-color-dark font-weight-extra-bold text-8 line-height-2 mb-4">
								Services for SMBs That Need<br class="d-none d-lg-block">
								a <span class="text-color-primary">Real Technology Partner</span>
							</h2>
							<p class="text-color-default text-4 line-height-2 mb-4">
								At Agilidad Digital we help SMBs solve operational and technology challenges
								through software, modernization, cloud, integration, automation, and applied artificial intelligence.
								More than executing isolated projects, we aim to become a long-term technology partner:
								someone who understands your operation, designs realistic solutions, and accompanies the evolution
								of your digital environment with a focus on security, continuity, and growth.
							</p>
							<div class="d-flex flex-wrap gap-3">
								<a href="contacto.php" class="btn btn-primary btn-modern text-uppercase font-weight-bold text-3 px-4 py-2">
									<i class="fas fa-comment-dots me-2"></i> Let's Talk
								</a>
								<a href="#servicios-grid" class="btn btn-outline btn-modern text-uppercase font-weight-bold text-3 px-4 py-2">
									<i class="fas fa-th-large me-2"></i> View Services
								</a>
							</div>
							<?php else: ?>
							<p class="text-color-primary text-3 font-weight-semibold text-uppercase ls-3 mb-2">Portafolio de Servicios</p>
							<h2 class="text-color-dark font-weight-extra-bold text-8 line-height-2 mb-4">
								Servicios para PyMEs que necesitan<br class="d-none d-lg-block">
								un <span class="text-color-primary">partner tecnológico real</span>
							</h2>
							<p class="text-color-default text-4 line-height-2 mb-4">
								En Agilidad Digital ayudamos a PyMEs a resolver problemas operativos y tecnológicos
								mediante software, modernización, cloud, integración, automatización e inteligencia artificial aplicada.
								Más que ejecutar proyectos aislados, buscamos convertirnos en un partner tecnológico de largo plazo:
								alguien que entiende tu operación, diseña soluciones realistas y acompaña la evolución
								de tu entorno digital con foco en seguridad, continuidad y crecimiento.
							</p>
							<div class="d-flex flex-wrap gap-3">
								<a href="contacto.php" class="btn btn-primary btn-modern text-uppercase font-weight-bold text-3 px-4 py-2">
									<i class="fas fa-comment-dots me-2"></i> Conversemos
								</a>
								<a href="#servicios-grid" class="btn btn-outline btn-modern text-uppercase font-weight-bold text-3 px-4 py-2">
									<i class="fas fa-th-large me-2"></i> Ver Servicios
								</a>
							</div>
							<?php endif; ?>
						</div>

						<div class="col-lg-5 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="350">
							<div style="background:#fff;border-radius:14px;padding:2rem;box-shadow:0 6px 30px rgba(0,0,0,0.07);">
								<?php if ($lang === 'en'): ?>
								<p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:2px;color:#bbb;margin-bottom:1.25rem;">What we do</p>
								<div style="display:flex;flex-direction:column;gap:0.85rem;">
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-search" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Digital &amp; Operational Diagnosis</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-project-diagram" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Systems &amp; Data Integration</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-cogs" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Process Automation</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-chart-bar" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Executive Dashboards &amp; Reports</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-laptop-code" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Custom Business Software</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-cloud" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Cloud Strategy &amp; Technology Modernization</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-brain" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Applied AI for Business</span>
									</div>
								</div>
								<?php else: ?>
								<p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:2px;color:#bbb;margin-bottom:1.25rem;">Lo que hacemos</p>
								<div style="display:flex;flex-direction:column;gap:0.85rem;">
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-search" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Diagnóstico Digital y Operativo</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-project-diagram" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Integración de Sistemas y Datos</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-cogs" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Automatización de Procesos</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-chart-bar" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Dashboards y Reportes Gerenciales</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-laptop-code" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Software Empresarial a Medida</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-cloud" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">Cloud Strategy y Modernización</span>
									</div>
									<div class="d-flex align-items-center gap-3">
										<div style="width:34px;height:34px;background:rgba(0,136,204,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
											<i class="fas fa-brain" style="color:#0088CC;font-size:0.8rem;"></i>
										</div>
										<span style="font-size:0.88rem;color:#555;font-weight:500;">IA Aplicada al Negocio</span>
									</div>
								</div>
								<?php endif; ?>
							</div>
						</div>

					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 2 — SERVICES GRID (7 services)
			     ================================================================ -->
			<section id="servicios-grid" class="section section-no-border bg-light pb-5 m-0">
				<div class="container pt-5">

					<div class="row justify-content-center mb-5">
						<div class="col-lg-7 text-center">
							<?php if ($lang === 'en'): ?>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-3">Core Services</h2>
							<p class="text-color-default text-4 line-height-2">Each service addresses a real problem. Designed for SMBs, applied with purpose.</p>
							<?php else: ?>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-3">Servicios Principales</h2>
							<p class="text-color-default text-4 line-height-2">Cada servicio responde a un problema real. Diseñados para PyMEs, aplicados con criterio.</p>
							<?php endif; ?>
						</div>
					</div>

					<!-- Row 1: 4 services -->
					<div class="row gy-4 mb-4">

						<!-- A: Diagnóstico -->
						<div class="col-md-6 col-lg-3 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
							<div class="featured-box featured-box-primary featured-box-no-borders h-100">
								<div class="box-content h-100 d-flex flex-column p-4">
									<div style="width:54px;height:54px;background:rgba(0,136,204,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;flex-shrink:0;">
										<i class="fas fa-search-plus" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Digital &amp; Operational Diagnosis</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										We analyze how your business operates to identify bottlenecks, manual tasks,
										scattered information, and real technology priorities.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Solves</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Information silos · Hidden costs · Improvised decisions</p>
									</div>
									<?php else: ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Diagnóstico Digital y Operativo</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										Analizamos cómo opera tu empresa para detectar cuellos de botella, tareas manuales,
										información dispersa y prioridades tecnológicas reales.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Resuelve</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Silos de información · Costos invisibles · Decisiones improvisadas</p>
									</div>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<!-- B: Integración -->
						<div class="col-md-6 col-lg-3 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
							<div class="featured-box featured-box-primary featured-box-no-borders h-100">
								<div class="box-content h-100 d-flex flex-column p-4">
									<div style="width:54px;height:54px;background:rgba(0,136,204,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;flex-shrink:0;">
										<i class="fas fa-project-diagram" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Systems &amp; Data Integration</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										We connect systems, spreadsheets, and dispersed data sources
										to reduce duplication and improve operational traceability.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Solves</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">High human error · Outdated information · Knowledge leakage</p>
									</div>
									<?php else: ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Integración de Sistemas y Datos</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										Conectamos sistemas, hojas de cálculo y fuentes de información dispersas
										para reducir duplicidad y mejorar la trazabilidad operativa.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Resuelve</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Error humano elevado · Información desactualizada · Fuga de conocimiento</p>
									</div>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<!-- C: Automatización -->
						<div class="col-md-6 col-lg-3 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
							<div class="featured-box featured-box-primary featured-box-no-borders h-100">
								<div class="box-content h-100 d-flex flex-column p-4">
									<div style="width:54px;height:54px;background:rgba(0,136,204,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;flex-shrink:0;">
										<i class="fas fa-cogs" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Process Automation</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										We transform manual and repetitive tasks into more agile, consistent,
										and controlled flows to save time and reduce errors.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Solves</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Redundant processes · Slow billing cycles · Low productivity</p>
									</div>
									<?php else: ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Automatización de Procesos</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										Transformamos tareas manuales y repetitivas en flujos más ágiles, consistentes
										y controlados para ahorrar tiempo y reducir errores.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Resuelve</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Procesos redundantes · Ciclos lentos de cobro · Baja productividad</p>
									</div>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<!-- D: Dashboards -->
						<div class="col-md-6 col-lg-3 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="400">
							<div class="featured-box featured-box-primary featured-box-no-borders h-100">
								<div class="box-content h-100 d-flex flex-column p-4">
									<div style="width:54px;height:54px;background:rgba(0,136,204,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;flex-shrink:0;">
										<i class="fas fa-chart-bar" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Executive Dashboards &amp; Reports</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										We turn operational data into clear information so management
										can make decisions with greater visibility, control, and insight.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Solves</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Gut-feel decisions · Stale data · Hidden costs</p>
									</div>
									<?php else: ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Dashboards y Reportes Gerenciales</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										Convertimos datos operativos en información clara para que la gerencia
										tome decisiones con más visibilidad, control y criterio.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Resuelve</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Decisiones por intuición · Información desactualizada · Costos invisibles</p>
									</div>
									<?php endif; ?>
								</div>
							</div>
						</div>

					</div>

					<!-- Row 2: 3 services — centered -->
					<div class="row gy-4 justify-content-center">

						<!-- E: Software a Medida -->
						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
							<div class="featured-box featured-box-primary featured-box-no-borders h-100">
								<div class="box-content h-100 d-flex flex-column p-4">
									<div style="width:54px;height:54px;background:rgba(0,136,204,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;flex-shrink:0;">
										<i class="fas fa-laptop-code" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Custom Business Software</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										We design and develop tailored solutions for when generic tools
										don't cover what your business truly needs.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Solves</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Inventory chaos · Poor tracking · Running on spreadsheets</p>
									</div>
									<?php else: ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Software Empresarial a Medida</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										Diseñamos y desarrollamos soluciones adaptadas cuando las herramientas
										genéricas no cubren lo que tu negocio realmente necesita.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Resuelve</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Descontrol de inventarios · Seguimiento deficiente · Operación en Excel</p>
									</div>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<!-- F: Cloud -->
						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
							<div class="featured-box featured-box-primary featured-box-no-borders h-100" style="position:relative;">
								<div style="position:absolute;top:1rem;right:1rem;z-index:1;">
									<?php if ($lang === 'en'): ?>
									<span style="background:#0088CC;color:#fff;font-size:0.65rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;text-transform:uppercase;letter-spacing:1px;">Key</span>
									<?php else: ?>
									<span style="background:#0088CC;color:#fff;font-size:0.65rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;text-transform:uppercase;letter-spacing:1px;">Clave</span>
									<?php endif; ?>
								</div>
								<div class="box-content h-100 d-flex flex-column p-4">
									<div style="width:54px;height:54px;background:rgba(0,136,204,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;flex-shrink:0;">
										<i class="fas fa-cloud" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Cloud Strategy &amp; Technology Modernization</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										We help you evaluate, design, migrate, and strengthen cloud environments
										to operate with greater security, continuity, flexibility, and growth capacity.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Solves</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Data vulnerability · No operational continuity · Obsolete infrastructure</p>
									</div>
									<?php else: ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Cloud Strategy y Modernización Tecnológica</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										Te ayudamos a evaluar, diseñar, migrar y fortalecer entornos en la nube
										para operar con más seguridad, continuidad, flexibilidad y capacidad de crecimiento.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Resuelve</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Vulnerabilidad de datos · Sin continuidad operativa · Infraestructura obsoleta</p>
									</div>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<!-- G: IA -->
						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
							<div class="featured-box featured-box-primary featured-box-no-borders h-100">
								<div class="box-content h-100 d-flex flex-column p-4">
									<div style="width:54px;height:54px;background:rgba(0,136,204,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;flex-shrink:0;">
										<i class="fas fa-brain" style="font-size:1.35rem;color:#0088CC;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">Applied AI for Business</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										We incorporate artificial intelligence in a practical and purposeful way,
										where it truly generates value: organization, automation, analysis, and operational support.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Solves</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Operational overload · Slow turnaround · Untapped data</p>
									</div>
									<?php else: ?>
									<h4 class="font-weight-bold text-4 mb-2 text-color-dark">IA Aplicada al Negocio</h4>
									<p class="text-3 text-color-default line-height-2 flex-grow-1">
										Incorporamos inteligencia artificial de forma práctica y no forzada,
										donde realmente genera valor: organización, automatización, análisis y apoyo operativo.
									</p>
									<div class="mt-3 pt-2" style="border-top:1px solid #f0f0f0;">
										<p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:0.4rem;">Resuelve</p>
										<p style="font-size:0.78rem;color:#777;line-height:1.6;margin:0;">Sobrecarga operativa · Tiempos lentos · Datos sin aprovechar</p>
									</div>
									<?php endif; ?>
								</div>
							</div>
						</div>

					</div>

					<!-- AI disclaimer note -->
					<div class="row justify-content-center mt-5">
						<div class="col-lg-9 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="400">
							<div class="alert alert-primary d-flex align-items-start gap-3 py-3 px-4">
								<i class="fas fa-lightbulb text-color-primary mt-1" style="font-size:1.1rem;flex-shrink:0;"></i>
								<?php if ($lang === 'en'): ?>
								<p class="mb-0 text-3 line-height-2 text-color-dark">
									<strong>On AI:</strong>
									Not every problem is solved with artificial intelligence, but many modern solutions
									can leverage it as part of a more agile, efficient, and intelligent operation.
									We implement it where it makes sense, not where it's trendy.
								</p>
								<?php else: ?>
								<p class="mb-0 text-3 line-height-2 text-color-dark">
									<strong>Sobre IA:</strong>
									No todo problema se resuelve con inteligencia artificial, pero muchas soluciones modernas
									sí pueden aprovecharla como parte de una operación más ágil, eficiente e inteligente.
									La implementamos donde tiene sentido, no donde está de moda.
								</p>
								<?php endif; ?>
							</div>
						</div>
					</div>

				</div>
			</section>

			<!-- ================================================================
			     SECTION 3 — PROBLEMS (angled dark)
			     ================================================================ -->
			<section class="section section-angled section-no-border bg-color-dark pb-5 m-0">
				<div class="section-angled-layer-top bg-light"></div>
				<div class="section-angled-content">
					<div class="container pt-5 mt-4">

						<div class="row justify-content-center mb-5">
							<div class="col-lg-8 text-center appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
								<?php if ($lang === 'en'): ?>
								<p class="text-color-primary text-3 font-weight-semibold text-uppercase ls-3 mb-2">Do you relate?</p>
								<h2 class="text-color-light font-weight-extra-bold text-7 mb-4">Problems we help you solve</h2>
								<p class="text-4 line-height-2" style="color:rgba(255,255,255,0.65);">
									Our services are designed to address real challenges faced by
									many SMBs across Latin America and the United States.
								</p>
								<?php else: ?>
								<p class="text-color-primary text-3 font-weight-semibold text-uppercase ls-3 mb-2">¿Te identificas?</p>
								<h2 class="text-color-light font-weight-extra-bold text-7 mb-4">Problemas que ayudamos a resolver</h2>
								<p class="text-4 line-height-2" style="color:rgba(255,255,255,0.65);">
									Nuestros servicios están diseñados para responder a desafíos reales
									que enfrentan muchas PyMEs en Latinoamérica y Estados Unidos.
								</p>
								<?php endif; ?>
							</div>
						</div>

						<div class="row gy-3">

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.09);border-radius:10px;padding:1.25rem 1.5rem;display:flex;align-items:flex-start;gap:1rem;height:100%;">
									<i class="fas fa-exclamation-circle text-color-primary mt-1" style="font-size:1rem;flex-shrink:0;"></i>
									<?php if ($lang === 'en'): ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Information scattered across spreadsheets, emails, or systems that <strong style="color:#fff;">don't integrate</strong>
									</p>
									<?php else: ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Información dispersa en Excel, correos o sistemas que <strong style="color:#fff;">no se integran</strong>
									</p>
									<?php endif; ?>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="150">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.09);border-radius:10px;padding:1.25rem 1.5rem;display:flex;align-items:flex-start;gap:1rem;height:100%;">
									<i class="fas fa-exclamation-circle text-color-primary mt-1" style="font-size:1rem;flex-shrink:0;"></i>
									<?php if ($lang === 'en'): ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Manual processes that <strong style="color:#fff;">consume time and generate errors</strong>
									</p>
									<?php else: ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Procesos manuales que <strong style="color:#fff;">consumen tiempo y generan errores</strong>
									</p>
									<?php endif; ?>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.09);border-radius:10px;padding:1.25rem 1.5rem;display:flex;align-items:flex-start;gap:1rem;height:100%;">
									<i class="fas fa-exclamation-circle text-color-primary mt-1" style="font-size:1rem;flex-shrink:0;"></i>
									<?php if ($lang === 'en'): ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Lack of visibility to <strong style="color:#fff;">make timely decisions</strong>
									</p>
									<?php else: ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Falta de visibilidad para <strong style="color:#fff;">tomar decisiones oportunas</strong>
									</p>
									<?php endif; ?>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="250">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.09);border-radius:10px;padding:1.25rem 1.5rem;display:flex;align-items:flex-start;gap:1rem;height:100%;">
									<i class="fas fa-exclamation-circle text-color-primary mt-1" style="font-size:1rem;flex-shrink:0;"></i>
									<?php if ($lang === 'en'): ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Limited ability to scale without <strong style="color:#fff;">proportionally growing the team</strong>
									</p>
									<?php else: ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Baja capacidad de escalar sin <strong style="color:#fff;">aumentar proporcionalmente el equipo</strong>
									</p>
									<?php endif; ?>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.09);border-radius:10px;padding:1.25rem 1.5rem;display:flex;align-items:flex-start;gap:1rem;height:100%;">
									<i class="fas fa-exclamation-circle text-color-primary mt-1" style="font-size:1rem;flex-shrink:0;"></i>
									<?php if ($lang === 'en'): ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Poor tracking of <strong style="color:#fff;">customers, sales, or operations</strong>
									</p>
									<?php else: ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Seguimiento deficiente de <strong style="color:#fff;">clientes, ventas u operaciones</strong>
									</p>
									<?php endif; ?>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="350">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.09);border-radius:10px;padding:1.25rem 1.5rem;display:flex;align-items:flex-start;gap:1rem;height:100%;">
									<i class="fas fa-exclamation-circle text-color-primary mt-1" style="font-size:1rem;flex-shrink:0;"></i>
									<?php if ($lang === 'en'): ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Disorganized inventory, <strong style="color:#fff;">billing, or administrative flows</strong>
									</p>
									<?php else: ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Descontrol de inventarios, <strong style="color:#fff;">cobros o flujos administrativos</strong>
									</p>
									<?php endif; ?>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="400">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.09);border-radius:10px;padding:1.25rem 1.5rem;display:flex;align-items:flex-start;gap:1rem;height:100%;">
									<i class="fas fa-exclamation-circle text-color-primary mt-1" style="font-size:1rem;flex-shrink:0;"></i>
									<?php if ($lang === 'en'): ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Data vulnerability and <strong style="color:#fff;">poor readiness for remote work</strong>
									</p>
									<?php else: ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Vulnerabilidad de datos y <strong style="color:#fff;">poca preparación para trabajo remoto</strong>
									</p>
									<?php endif; ?>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="450">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.09);border-radius:10px;padding:1.25rem 1.5rem;display:flex;align-items:flex-start;gap:1rem;height:100%;">
									<i class="fas fa-exclamation-circle text-color-primary mt-1" style="font-size:1rem;flex-shrink:0;"></i>
									<?php if ($lang === 'en'): ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Obsolete infrastructure or <strong style="color:#fff;">no strategy to migrate to the cloud</strong>
									</p>
									<?php else: ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Infraestructura obsoleta o <strong style="color:#fff;">sin estrategia para migrar a la nube</strong>
									</p>
									<?php endif; ?>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="500">
								<div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.09);border-radius:10px;padding:1.25rem 1.5rem;display:flex;align-items:flex-start;gap:1rem;height:100%;">
									<i class="fas fa-exclamation-circle text-color-primary mt-1" style="font-size:1rem;flex-shrink:0;"></i>
									<?php if ($lang === 'en'): ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Difficulty leveraging <strong style="color:#fff;">automation and AI in a meaningful way</strong>
									</p>
									<?php else: ?>
									<p style="color:rgba(255,255,255,0.8);font-size:0.88rem;line-height:1.7;margin:0;">
										Dificultad para aprovechar <strong style="color:#fff;">automatización e IA de forma útil</strong>
									</p>
									<?php endif; ?>
								</div>
							</div>

						</div>
					</div>
				</div>
				<div class="section-angled-layer-bottom section-angled-layer-increase-angle bg-light"></div>
			</section>

			<!-- ================================================================
			     SECTION 4 — PARTNER APPROACH
			     ================================================================ -->
			<section class="section section-no-border bg-light pb-5 m-0">
				<div class="container pt-5">

					<div class="row align-items-start gy-5">

						<!-- Left: text block -->
						<div class="col-lg-5 appear-animation" data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="200">
							<?php if ($lang === 'en'): ?>
							<p class="text-color-primary text-3 font-weight-semibold text-uppercase ls-3 mb-2">Our way of working</p>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-4 line-height-2">
								More than a vendor,<br><span class="text-color-primary">a technology partner</span>
							</h2>
							<p class="text-color-default text-4 line-height-2 mb-4">
								We don't seek transactional relationships or massive projects. At Agilidad Digital
								we work as a boutique firm that supports its clients closely,
								with technical expertise and a long-term vision.
							</p>
							<p class="text-color-default text-4 line-height-2 mb-5">
								That can include diagnosis, design, implementation, documentation,
								training, continuous evolution, and support in decisions about software,
								cloud, automation, and applied AI.
							</p>
							<div style="background:#f8f9fa;border-left:4px solid #0088CC;padding:1.25rem 1.5rem;border-radius:0 8px 8px 0;">
								<p style="font-size:0.88rem;color:#555;line-height:1.75;margin:0;">
									<strong style="color:#333;">When a client entrusts us with their operation, systems, or information,
									we take that responsibility seriously, with confidentiality and a focus
									on sustainable solutions.</strong>
								</p>
							</div>
							<?php else: ?>
							<p class="text-color-primary text-3 font-weight-semibold text-uppercase ls-3 mb-2">Nuestra forma de trabajar</p>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-4 line-height-2">
								Más que un proveedor,<br><span class="text-color-primary">un partner tecnológico</span>
							</h2>
							<p class="text-color-default text-4 line-height-2 mb-4">
								No buscamos relaciones transaccionales ni proyectos masivos. En Agilidad Digital
								trabajamos como una firma boutique que acompaña a sus clientes de forma cercana,
								con criterio técnico y visión de largo plazo.
							</p>
							<p class="text-color-default text-4 line-height-2 mb-5">
								Eso puede incluir diagnóstico, diseño, implementación, documentación,
								entrenamiento, evolución continua y apoyo en decisiones sobre software,
								cloud, automatización e IA aplicada.
							</p>
							<div style="background:#f8f9fa;border-left:4px solid #0088CC;padding:1.25rem 1.5rem;border-radius:0 8px 8px 0;">
								<p style="font-size:0.88rem;color:#555;line-height:1.75;margin:0;">
									<strong style="color:#333;">Cuando un cliente nos confía su operación, sus sistemas o su información,
									asumimos esa responsabilidad con seriedad, confidencialidad y foco
									en soluciones sostenibles.</strong>
								</p>
							</div>
							<?php endif; ?>
						</div>

						<!-- Right: Porto process steps -->
						<div class="col-lg-7 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="300">
							<div class="process process-vertical">

								<div class="process-step">
									<div class="process-step-circle">
										<strong class="number">01</strong>
									</div>
									<div class="process-step-content">
										<?php if ($lang === 'en'): ?>
										<h4 class="mb-1 text-color-dark font-weight-bold">Diagnosis &amp; Discovery</h4>
										<p class="text-color-default text-3 line-height-2 mb-0">
											We start by understanding your real operation: what works, what doesn't,
											what you want to achieve, and what resources you have. No assumptions.
										</p>
										<?php else: ?>
										<h4 class="mb-1 text-color-dark font-weight-bold">Diagnóstico y Escucha</h4>
										<p class="text-color-default text-3 line-height-2 mb-0">
											Empezamos entendiendo tu operación real: qué funciona, qué no funciona,
											qué quieres lograr y qué recursos tienes. Sin supuestos.
										</p>
										<?php endif; ?>
									</div>
								</div>

								<div class="process-step">
									<div class="process-step-circle">
										<strong class="number">02</strong>
									</div>
									<div class="process-step-content">
										<?php if ($lang === 'en'): ?>
										<h4 class="mb-1 text-color-dark font-weight-bold">Realistic Solution Design</h4>
										<p class="text-color-default text-3 line-height-2 mb-0">
											We propose a clear, prioritized roadmap adapted to your context.
											Nothing oversized, nothing generic. Only what makes sense for your business.
										</p>
										<?php else: ?>
										<h4 class="mb-1 text-color-dark font-weight-bold">Diseño de Solución Realista</h4>
										<p class="text-color-default text-3 line-height-2 mb-0">
											Proponemos una ruta clara, priorizada y adaptada a tu contexto.
											Nada sobredimensionado, nada genérico. Solo lo que tiene sentido para tu empresa.
										</p>
										<?php endif; ?>
									</div>
								</div>

								<div class="process-step">
									<div class="process-step-circle">
										<strong class="number">03</strong>
									</div>
									<div class="process-step-content">
										<?php if ($lang === 'en'): ?>
										<h4 class="mb-1 text-color-dark font-weight-bold">Implementation &amp; Guidance</h4>
										<p class="text-color-default text-3 line-height-2 mb-0">
											We execute, document, train your team, and ensure
											that what was implemented is actually used and generates real impact.
										</p>
										<?php else: ?>
										<h4 class="mb-1 text-color-dark font-weight-bold">Implementación y Acompañamiento</h4>
										<p class="text-color-default text-3 line-height-2 mb-0">
											Ejecutamos, documentamos, capacitamos a tu equipo y nos aseguramos
											de que lo implementado realmente se use y genere impacto.
										</p>
										<?php endif; ?>
									</div>
								</div>

								<div class="process-step">
									<div class="process-step-circle">
										<strong class="number">04</strong>
									</div>
									<div class="process-step-content">
										<?php if ($lang === 'en'): ?>
										<h4 class="mb-1 text-color-dark font-weight-bold">Continuous Evolution</h4>
										<p class="text-color-default text-3 line-height-2 mb-0">
											Your business changes — your technology must change with it.
											We stay with you to adjust, improve, and scale based on your new needs.
										</p>
										<?php else: ?>
										<h4 class="mb-1 text-color-dark font-weight-bold">Evolución Continua</h4>
										<p class="text-color-default text-3 line-height-2 mb-0">
											Tu negocio cambia, tu tecnología debe cambiar contigo.
											Seguimos contigo para ajustar, mejorar y escalar según tus nuevas necesidades.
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
			     SECTION 5 — SERVICE MAPPING
			     ================================================================ -->
			<section class="section section-no-border bg-color-grey pb-5 m-0">
				<div class="container pt-5">

					<div class="row justify-content-center mb-5">
						<div class="col-lg-7 text-center">
							<?php if ($lang === 'en'): ?>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-3">Which service do you need?</h2>
							<p class="text-color-default text-4 line-height-2">Every problem has a clear path. Find yours.</p>
							<?php else: ?>
							<h2 class="text-color-dark font-weight-extra-bold text-7 mb-3">¿Qué servicio necesitas?</h2>
							<p class="text-color-default text-4 line-height-2">Cada problema tiene una ruta clara. Encuentra el tuyo.</p>
							<?php endif; ?>
						</div>
					</div>

					<div class="row gy-3">

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
							<div style="background:#fff;border-radius:10px;padding:1.5rem;box-shadow:0 2px 15px rgba(0,0,0,0.05);">
								<div class="d-flex align-items-center gap-3 mb-3">
									<div style="width:42px;height:42px;background:rgba(0,136,204,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-table" style="color:#0088CC;font-size:1rem;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Scattered information</p>
									<?php else: ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Información dispersa</p>
									<?php endif; ?>
								</div>
								<div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
									<?php if ($lang === 'en'): ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Systems Integration</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Dashboards</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Custom Software</span>
									<?php else: ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Integración de Sistemas</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Dashboards</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Software a Medida</span>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="150">
							<div style="background:#fff;border-radius:10px;padding:1.5rem;box-shadow:0 2px 15px rgba(0,0,0,0.05);">
								<div class="d-flex align-items-center gap-3 mb-3">
									<div style="width:42px;height:42px;background:rgba(0,136,204,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-redo" style="color:#0088CC;font-size:1rem;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Manual processes and errors</p>
									<?php else: ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Procesos manuales y errores</p>
									<?php endif; ?>
								</div>
								<div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
									<?php if ($lang === 'en'): ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Automation</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Custom Software</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Applied AI</span>
									<?php else: ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Automatización</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Software a Medida</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">IA Aplicada</span>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
							<div style="background:#fff;border-radius:10px;padding:1.5rem;box-shadow:0 2px 15px rgba(0,0,0,0.05);">
								<div class="d-flex align-items-center gap-3 mb-3">
									<div style="width:42px;height:42px;background:rgba(0,136,204,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-expand-arrows-alt" style="color:#0088CC;font-size:1rem;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Lack of scalability</p>
									<?php else: ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Falta de escalabilidad</p>
									<?php endif; ?>
								</div>
								<div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
									<?php if ($lang === 'en'): ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Cloud Strategy</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Automation</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Modernization</span>
									<?php else: ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Cloud Strategy</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Automatización</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Modernización</span>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="250">
							<div style="background:#fff;border-radius:10px;padding:1.5rem;box-shadow:0 2px 15px rgba(0,0,0,0.05);">
								<div class="d-flex align-items-center gap-3 mb-3">
									<div style="width:42px;height:42px;background:rgba(0,136,204,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-eye-slash" style="color:#0088CC;font-size:1rem;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Decisions without data</p>
									<?php else: ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Decisiones sin datos</p>
									<?php endif; ?>
								</div>
								<div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
									<?php if ($lang === 'en'): ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Dashboards</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Integration</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Applied AI</span>
									<?php else: ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Dashboards</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Integración</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">IA Aplicada</span>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
							<div style="background:#fff;border-radius:10px;padding:1.5rem;box-shadow:0 2px 15px rgba(0,0,0,0.05);">
								<div class="d-flex align-items-center gap-3 mb-3">
									<div style="width:42px;height:42px;background:rgba(0,136,204,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-shield-alt" style="color:#0088CC;font-size:1rem;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Vulnerability and continuity</p>
									<?php else: ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Vulnerabilidad y continuidad</p>
									<?php endif; ?>
								</div>
								<div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
									<?php if ($lang === 'en'): ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Cloud Strategy</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Modernization</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Diagnosis</span>
									<?php else: ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Cloud Strategy</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Modernización</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Diagnóstico</span>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="350">
							<div style="background:#fff;border-radius:10px;padding:1.5rem;box-shadow:0 2px 15px rgba(0,0,0,0.05);">
								<div class="d-flex align-items-center gap-3 mb-3">
									<div style="width:42px;height:42px;background:rgba(0,136,204,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
										<i class="fas fa-microchip" style="color:#0088CC;font-size:1rem;"></i>
									</div>
									<?php if ($lang === 'en'): ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Technology obsolescence</p>
									<?php else: ?>
									<p style="font-size:0.85rem;font-weight:700;color:#333;margin:0;">Obsolescencia tecnológica</p>
									<?php endif; ?>
								</div>
								<div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
									<?php if ($lang === 'en'): ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Modernization</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Cloud Strategy</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Custom Software</span>
									<?php else: ?>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Modernización</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Cloud Strategy</span>
									<span style="font-size:0.72rem;background:#e8f4fb;color:#0088CC;padding:0.25rem 0.65rem;border-radius:100px;font-weight:600;">Software a Medida</span>
									<?php endif; ?>
								</div>
							</div>
						</div>

					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 6 — CLOSING CTA
			     ================================================================ -->
			<section class="section section-no-border bg-light pb-5 m-0">
				<div class="container pt-5">
					<div class="row justify-content-center">
						<div class="col-lg-8 text-center appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
							<i class="fas fa-route text-color-primary" style="font-size:2.5rem;margin-bottom:1.5rem;display:block;"></i>
							<?php if ($lang === 'en'): ?>
							<h2 class="text-color-dark font-weight-extra-bold alternative-font text-7 mb-4 line-height-2">
								You don't need to implement everything at once
							</h2>
							<p class="text-color-default text-4 line-height-2 mb-5">
								We can help you identify what to solve first and how to build
								a stronger technology foundation, step by step, without unnecessary risk
								and with real impact from the very first deliverable.
							</p>
							<div class="d-flex justify-content-center gap-3 flex-wrap">
								<a href="contacto.php" class="btn btn-primary btn-modern text-uppercase font-weight-bold text-3 px-5 py-3">
									<i class="fas fa-comment-dots me-2"></i> Let's Talk
								</a>
								<a href="como-te-ayudamos.php" class="btn btn-outline btn-modern text-uppercase font-weight-bold text-3 px-5 py-3">
									<i class="fas fa-hands-helping me-2"></i> How We Help You
								</a>
							</div>
							<?php else: ?>
							<h2 class="text-color-dark font-weight-extra-bold alternative-font text-7 mb-4 line-height-2">
								No necesitas implementar todo al mismo tiempo
							</h2>
							<p class="text-color-default text-4 line-height-2 mb-5">
								Podemos ayudarte a identificar qué resolver primero y cómo construir
								una base tecnológica más sólida, paso a paso, sin riesgos innecesarios
								y con impacto real desde el primer entregable.
							</p>
							<div class="d-flex justify-content-center gap-3 flex-wrap">
								<a href="contacto.php" class="btn btn-primary btn-modern text-uppercase font-weight-bold text-3 px-5 py-3">
									<i class="fas fa-comment-dots me-2"></i> Conversemos
								</a>
								<a href="como-te-ayudamos.php" class="btn btn-outline btn-modern text-uppercase font-weight-bold text-3 px-5 py-3">
									<i class="fas fa-hands-helping me-2"></i> Cómo te Ayudamos
								</a>
							</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>

		</div><!-- //.main -->

<?php require 'includes/footer.php'; ?>
