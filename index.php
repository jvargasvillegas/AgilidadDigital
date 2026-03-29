<?php
require_once 'includes/lang.php';
$activePage = 'home';
$pageTitle  = $t['index_title'];
$pageDesc   = $t['index_meta_desc'];
require 'includes/header.php';
?>

		<div role="main" class="main">

			<!-- ================================================================
			     PAGE HEADER
			     ================================================================ -->
			<section class="page-header page-header-classic page-header-md" id="inicio">
				<div class="container">
					<div class="row">
						<div class="col-md-8 order-2 order-md-1 align-self-center p-static">
							<?php if ($lang === 'en'): ?>
							<h1 data-title-border>Cloud, automation and AI for a stronger SMB</h1>
							<?php else: ?>
							<h1 data-title-border>Cloud, automatización e IA para una PyME más fuerte</h1>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>

			<!-- ================================================================
			     PAIN POINTS — Empathy-first storytelling before services
			     ================================================================ -->
			<section class="section bg-color-grey border-0 m-0 pt-0 pb-5" id="realidades">
				<div class="container pt-3 pb-5">

					<!-- Hook -->
					<div class="row">
						<div class="col-lg-10">
							<div class="overflow-hidden mb-3">
								<p class="lead mb-0 appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="100">
									<?php if ($lang === 'en'): ?>
									Before talking about technology, we listen. Because most of the problems that hold back an SMB are not technical — they are operational, human and <span class="alternative-font">everyday.</span>
									<?php else: ?>
									Antes de hablar de tecnología, escuchamos. Porque la mayoría de los problemas que frenan a una PyME no son técnicos — son operativos, humanos y <span class="alternative-font">cotidianos.</span>
									<?php endif; ?>
								</p>
							</div>
						</div>
					</div>
					<div class="row mb-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
						<div class="col">
							<?php if ($lang === 'en'): ?>
							<span class="text-color-primary text-3 font-weight-semibold text-uppercase">What we see every day</span>
							<?php else: ?>
							<span class="text-color-primary text-3 font-weight-semibold text-uppercase">Lo que vemos todos los días</span>
							<?php endif; ?>
						</div>
					</div>

					<!-- Pain point grid — 6 most universal -->
					<div class="row mt-5 gy-4">

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
							<div class="d-flex align-items-start p-4 h-100" style="background: #ffffff; border-left: 3px solid #0088CC; border-radius: 4px;">
								<i class="fas fa-folder-open text-color-primary text-6 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Your information is scattered across too many places</h5>
									<p class="text-color-default text-3 mb-0">Data in Excel, WhatsApp, emails and old systems that don't talk to each other. Limited visibility, slow decisions and constant duplication.</p>
									<?php else: ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Información dispersa en demasiados lugares</h5>
									<p class="text-color-default text-3 mb-0">Datos en Excel, WhatsApp, correos y sistemas viejos que no conversan. Poca visibilidad, decisiones lentas y duplicidad constante.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
							<div class="d-flex align-items-start p-4 h-100" style="background: #ffffff; border-left: 3px solid #0088CC; border-radius: 4px;">
								<i class="fas fa-hand-paper text-color-primary text-6 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Manual processes that consume time and generate errors</h5>
									<p class="text-color-default text-3 mb-0">Quotes, billing, inventory and reports done by hand. Work that could flow on its own, trapped in unnecessary human intervention.</p>
									<?php else: ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Procesos manuales que consumen tiempo y generan errores</h5>
									<p class="text-color-default text-3 mb-0">Cotizaciones, facturación, inventario y reportes hechos a mano. Trabajo que podría fluir solo, atrapado en intervención humana innecesaria.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
							<div class="d-flex align-items-start p-4 h-100" style="background: #ffffff; border-left: 3px solid #0088CC; border-radius: 4px;">
								<i class="fas fa-unlink text-color-primary text-6 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Systems that don't integrate with each other</h5>
									<p class="text-color-default text-3 mb-0">Sales in one place, billing in another, inventory in another. Rework, inconsistencies and loss of traceability as the inevitable result.</p>
									<?php else: ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Sistemas que no se integran entre sí</h5>
									<p class="text-color-default text-3 mb-0">Ventas en un lugar, facturación en otro, inventario en otro. Retrabajo, inconsistencias y pérdida de trazabilidad como resultado inevitable.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="400">
							<div class="d-flex align-items-start p-4 h-100" style="background: #ffffff; border-left: 3px solid #0088CC; border-radius: 4px;">
								<i class="fas fa-user-lock text-color-primary text-6 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Everything depends on one person who "knows it all"</h5>
									<p class="text-color-default text-3 mb-0">Undocumented processes, knowledge trapped in individuals. If that person leaves, the business loses continuity — and everyone knows it.</p>
									<?php else: ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Todo depende de una sola persona que "se sabe todo"</h5>
									<p class="text-color-default text-3 mb-0">Procesos no documentados, conocimiento atrapado en individuos. Si esa persona se va, el negocio pierde continuidad — y todos lo saben.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="500">
							<div class="d-flex align-items-start p-4 h-100" style="background: #ffffff; border-left: 3px solid #0088CC; border-radius: 4px;">
								<i class="fas fa-chart-bar text-color-primary text-6 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Management operating on intuition, not on data</h5>
									<p class="text-color-default text-3 mb-0">Without reliable real-time dashboards and indicators, important decisions are made in the dark — or too late.</p>
									<?php else: ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Gerencia que opera por intuición, no por datos</h5>
									<p class="text-color-default text-3 mb-0">Sin dashboards ni indicadores confiables en tiempo real, las decisiones importantes se toman a ciegas — o demasiado tarde.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="600">
							<div class="d-flex align-items-start p-4 h-100" style="background: #ffffff; border-left: 3px solid #0088CC; border-radius: 4px;">
								<i class="fas fa-map text-color-primary text-6 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Technology purchased without a clear strategy</h5>
									<p class="text-color-default text-3 mb-0">Tools, licenses and platforms without a roadmap. The result: more complexity, more expense and less value than expected.</p>
									<?php else: ?>
									<h5 class="text-color-dark font-weight-semibold mb-2">Tecnología comprada sin estrategia clara</h5>
									<p class="text-color-default text-3 mb-0">Herramientas, licencias y plataformas sin una hoja de ruta. El resultado: más complejidad, más gasto y menos valor del esperado.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

					</div><!-- /pain point grid -->

					<!-- Bridge to services -->
					<div class="row justify-content-center text-center mt-5 pt-3 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
						<div class="col-lg-7">
							<?php if ($lang === 'en'): ?>
							<h2 class="text-color-dark font-weight-bold text-8 mt-2 mb-3">Do any of these sound familiar?</h2>
							<p class="text-color-dark text-5 line-height-7 mb-4">
								We understand you, because these are the same problems we find in every company that comes to us — and we have solved them time and time again.
							</p>
							<p class="text-color-default text-4">
								That is why what we do does not start from a service catalog, but from understanding <em class="text-color-dark">where your operation hurts today.</em>
							</p>
							<?php else: ?>
							<h2 class="text-color-dark font-weight-bold text-8 mt-2 mb-3">¿Te suena familiar?</h2>
							<p class="text-color-dark text-5 line-height-7 mb-4">
								Por eso te comprendemos, porque son los mismos problemas que encontramos en cada empresa que nos busca — y los hemos resuelto una y otra vez.
							</p>
							<p class="text-color-default text-4">
								Por eso lo que hacemos no parte de un catálogo de servicios, sino de entender <em class="text-color-dark">dónde duele tu operación hoy.</em>
							</p>
							<?php endif; ?>
						</div>
					</div>

					<!-- Down arrow visual cue -->
					<div class="row justify-content-center mt-4 appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="400">
						<div class="col-auto text-center">
							<i class="fas fa-chevron-down text-color-primary" style="font-size: 1.6rem; opacity: 0.7;"></i>
						</div>
					</div>

				</div>
			</section>

			<!-- ================================================================
			     INTRO + FEATURED SERVICE BOXES
			     ================================================================ -->
			<div class="container pb-1" id="servicios">

				<div class="row pt-4">
					<div class="col">
						<div class="overflow-hidden mb-3">
							<?php if ($lang === 'en'): ?>
							<h2 class="font-weight-bold text-8 mb-0 appear-animation" data-appear-animation="maskUp">
								Technology, cloud, and artificial intelligence applied to the real needs of your SME.
							</h2>
							<?php else: ?>
							<h2 class="font-weight-bold text-8 mb-0 appear-animation" data-appear-animation="maskUp">
								Tecnología, cloud e inteligencia artificial aplicada a las necesidades reales de tu PyME
							</h2>
							<?php endif; ?>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-lg-10">
						<div class="overflow-hidden">
							<p class="lead mb-0 appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="200">
								<?php if ($lang === 'en'): ?>
								We integrate strategy, processes and technology so that your SMB avoids operational improvisation and builds a more solid, efficient and <span class="alternative-font">scalable</span> structure.
								<?php else: ?>
								Integramos estrategia, procesos y tecnología para que tu PyME evite la improvisación operativa y construya una estructura más sólida, eficiente y <span class="alternative-font">escalable.</span>
								<?php endif; ?>
							</p>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col py-3">
						<hr class="solid mt-5 mb-2">
					</div>
				</div>

				<!-- 6 service boxes in a 3×2 grid -->
				<div class="row">
					<div class="featured-boxes featured-boxes-style-2">
						<div class="row">

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="900">
								<div class="featured-box featured-box-effect-4">
									<div class="box-content">
										<i class="icon-featured fas fa-search text-color-light bg-color-primary"></i>
										<?php if ($lang === 'en'): ?>
										<h4 class="font-weight-bold">Digital and operational diagnosis</h4>
										<p class="px-3">We analyze how your company operates today to detect bottlenecks, scattered information, manual tasks and technological priorities that are holding back your growth.</p>
										<?php else: ?>
										<h4 class="font-weight-bold">Diagnóstico digital y operativo</h4>
										<p class="px-3">Analizamos cómo opera tu empresa hoy para detectar cuellos de botella, información dispersa, tareas manuales y prioridades tecnológicas que están frenando tu crecimiento.</p>
										<?php endif; ?>
									</div>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="1100">
								<div class="featured-box featured-box-effect-4">
									<div class="box-content">
										<i class="icon-featured fas fa-sitemap text-color-primary bg-color-grey"></i>
										<?php if ($lang === 'en'): ?>
										<h4 class="font-weight-bold">Systems and data integration</h4>
										<p class="px-3">We help you connect systems, files and scattered information sources to reduce duplication, improve traceability and give your company a more organized and visible operation.</p>
										<?php else: ?>
										<h4 class="font-weight-bold">Integración de sistemas y datos</h4>
										<p class="px-3">Te ayudamos a conectar sistemas, archivos y fuentes de información dispersas para reducir duplicidad, mejorar la trazabilidad y darle a tu empresa una operación más ordenada y visible.</p>
										<?php endif; ?>
									</div>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="1100">
								<div class="featured-box featured-box-effect-4">
									<div class="box-content">
										<i class="icon-featured fas fa-cogs text-color-light bg-color-primary"></i>
										<?php if ($lang === 'en'): ?>
										<h4 class="font-weight-bold">Process automation</h4>
										<p class="px-3">We transform manual and repetitive tasks into more agile and controlled flows through automation applied to the reality of your business.</p>
										<?php else: ?>
										<h4 class="font-weight-bold">Automatización de procesos</h4>
										<p class="px-3">Transformamos tareas manuales y repetitivas en flujos más ágiles y controlados mediante automatización aplicada a la realidad de tu empresa.</p>
										<?php endif; ?>
									</div>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="1300">
								<div class="featured-box featured-box-effect-4">
									<div class="box-content">
										<i class="icon-featured fas fa-chart-bar text-color-primary bg-color-grey"></i>
										<?php if ($lang === 'en'): ?>
										<h4 class="font-weight-bold">Dashboards and business intelligence</h4>
										<p class="px-3">We turn operational data into useful information to make decisions with more visibility, control and insight.</p>
										<?php else: ?>
										<h4 class="font-weight-bold">Dashboards e inteligencia de negocio</h4>
										<p class="px-3">Convertimos datos operativos en información útil para tomar decisiones con más visibilidad, control y criterio.</p>
										<?php endif; ?>
									</div>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="700">
								<div class="featured-box featured-box-effect-4">
									<div class="box-content">
										<i class="icon-featured fas fa-code text-color-primary bg-color-grey"></i>
										<?php if ($lang === 'en'): ?>
										<h4 class="font-weight-bold">Custom enterprise software</h4>
										<p class="px-3">We design and develop solutions (software) tailored to your operation when generic tools do not cover what your business really needs.</p>
										<?php else: ?>
										<h4 class="font-weight-bold">Software empresarial a medida</h4>
										<p class="px-3">Diseñamos y desarrollamos soluciones (software) adaptadas a tu operación cuando las herramientas genéricas no cubren lo que tu negocio realmente necesita.</p>
										<?php endif; ?>
									</div>
								</div>
							</div>

							<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="1500">
								<div class="featured-box featured-box-effect-4">
									<div class="box-content">
										<i class="icon-featured fas fa-cloud text-color-light bg-color-primary"></i>
										<?php if ($lang === 'en'): ?>
										<h4 class="font-weight-bold">Cloud strategy and modernization</h4>
										<p class="px-3">We help you design, migrate and strengthen your cloud operations, making responsible decisions about platforms, security, continuity and integrations so your business grows on a stronger technological foundation.</p>
										<?php else: ?>
										<h4 class="font-weight-bold">Estrategia cloud y modernización</h4>
										<p class="px-3">Te ayudamos a diseñar, migrar y fortalecer tu operación en la nube, tomando decisiones responsables sobre plataformas, seguridad, continuidad e integraciones para que tu empresa crezca con una base tecnológica más sólida.</p>
										<?php endif; ?>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>

			</div>

			<!-- ================================================================
			     METHODOLOGY
			     ================================================================ -->
			<section class="section bg-color-grey section-height-3 border-0 mt-5 mb-0" id="metodologia">
				<div class="container">
					<div class="row">
						<div class="col">

							<!-- Title + lead -->
							<div class="row pt-4 appear-animation" data-appear-animation="fadeInUpShorter">
								<div class="col-12 col-lg-7 mb-4">
									<?php if ($lang === 'en'): ?>
									<h2 class="font-weight-normal text-6 mb-4"><strong class="font-weight-extra-bold">Our</strong> Methodology</h2>
									<p class="text-4 text-color-default line-height-7">
										At Agilidad Digital we work with an agile, practical and results-oriented methodology. We first understand the business reality, prioritize what generates the most value, implement with order and support adoption. And we stay — because sustainable growth requires a partner who accompanies the operation over time, not just for the initial project.
									</p>
									<?php else: ?>
									<h2 class="font-weight-normal text-6 mb-4"><strong class="font-weight-extra-bold">Nuestra</strong> Metodología</h2>
									<p class="text-4 text-color-default line-height-7">
										En Agilidad Digital trabajamos con una metodología ágil, práctica y orientada a resultados. Entendemos primero la realidad del negocio, priorizamos lo que más valor genera, implementamos con orden y acompañamos la adopción. Y nos quedamos — porque el crecimiento sostenible requiere un aliado que acompañe la operación en el tiempo, no solo en el proyecto inicial.
									</p>
									<?php endif; ?>
								</div>
								<div class="col-12 col-lg-4 offset-lg-1 d-flex align-items-center mb-4 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="200">
									<div class="w-100 text-center py-4 px-3" style="background:#0088CC; border-radius:6px; box-shadow:0 6px 24px rgba(0,136,204,0.25);">
										<i class="fas fa-handshake text-color-light mb-3 d-block" style="font-size:2.2rem;"></i>
										<?php if ($lang === 'en'): ?>
										<p class="text-color-light font-weight-bold text-5 mb-1">Boutique firm</p>
										<p class="mb-0 text-3" style="color:rgba(255,255,255,0.8);">Long-term partnerships, not isolated projects.</p>
										<?php else: ?>
										<p class="text-color-light font-weight-bold text-5 mb-1">Firma boutique</p>
										<p class="mb-0 text-3" style="color:rgba(255,255,255,0.8);">Alianzas de largo plazo, no proyectos aislados.</p>
										<?php endif; ?>
									</div>
								</div>
							</div>

							<!-- Two pillars row -->
							<div class="row gy-3 mb-4">

								<div class="col-md-6 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
									<div class="d-flex align-items-start p-4 h-100" style="background:#fff; border-radius:6px; box-shadow:0 2px 12px rgba(0,0,0,0.05);">
										<i class="fas fa-file-alt text-color-primary flex-shrink-0 me-4 mt-1" style="font-size:1.6rem;"></i>
										<div>
											<?php if ($lang === 'en'): ?>
											<h6 class="font-weight-bold text-color-dark text-4 mb-2">Transparency and documentation</h6>
											<p class="text-color-default text-3 mb-0">We quote clearly, define realistic scopes and deliver detailed documentation. We also train the people who will use the solution to facilitate real and sustainable adoption.</p>
											<?php else: ?>
											<h6 class="font-weight-bold text-color-dark text-4 mb-2">Transparencia y documentación</h6>
											<p class="text-color-default text-3 mb-0">Cotizamos con claridad, definimos alcances realistas y entregamos documentación detallada. También entrenamos a las personas que utilizarán la solución para facilitar una adopción real y sostenible.</p>
											<?php endif; ?>
										</div>
									</div>
								</div>

								<div class="col-md-6 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
									<div class="d-flex align-items-start p-4 h-100" style="background:#fff; border-radius:6px; box-shadow:0 2px 12px rgba(0,0,0,0.05);">
										<i class="fas fa-shield-alt text-color-primary flex-shrink-0 me-4 mt-1" style="font-size:1.6rem;"></i>
										<div>
											<?php if ($lang === 'en'): ?>
											<h6 class="font-weight-bold text-color-dark text-4 mb-2">Confidentiality and security</h6>
											<p class="text-color-default text-3 mb-0">We treat our clients' information with the utmost seriousness. We place special importance on data protection and responsible decisions about infrastructure and cloud.</p>
											<?php else: ?>
											<h6 class="font-weight-bold text-color-dark text-4 mb-2">Confidencialidad y seguridad</h6>
											<p class="text-color-default text-3 mb-0">Tratamos la información de nuestros clientes con la máxima seriedad. Damos especial importancia al resguardo de datos y a decisiones responsables sobre infraestructura y nube.</p>
											<?php endif; ?>
										</div>
									</div>
								</div>

							</div>

							<!-- Alliance callout -->
							<div class="row mb-5 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="150">
								<div class="col-12">
									<div class="d-flex align-items-center gap-4 p-4" style="background:rgba(0,136,204,0.06); border-left:3px solid #0088CC; border-radius:4px;">
										<i class="fas fa-rocket text-color-primary flex-shrink-0" style="font-size:1.4rem;"></i>
										<p class="text-color-dark font-weight-semibold text-4 mb-0">
											<?php if ($lang === 'en'): ?>
											We support our clients in software, cloud, automation and artificial intelligence initiatives — applied with judgment, clarity and focus on <span class="alternative-font">real results.</span>
											<?php else: ?>
											Acompañamos a nuestros clientes en iniciativas de software, cloud, automatización e inteligencia artificial — aplicada con criterio, claridad y foco en resultados <span class="alternative-font">reales.</span>
											<?php endif; ?>
										</p>
									</div>
								</div>
							</div>

							<!-- 4-step process strip -->
							<div class="row align-items-stretch gy-3 pb-2 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="250">

								<!-- Step 1 -->
								<div class="col-6 col-md">
									<div class="text-center p-3 p-lg-4 h-100" style="background:#fff; border-top:3px solid #0088CC; border-radius:4px; box-shadow:0 2px 14px rgba(0,0,0,0.06); position:relative; overflow:hidden;">
										<span style="position:absolute;top:-10px;right:6px;font-size:5.5rem;font-weight:900;color:rgba(0,136,204,0.06);line-height:1;pointer-events:none;user-select:none;">01</span>
										<i class="fas fa-search text-color-primary d-block mb-3" style="font-size:1.8rem;"></i>
										<?php if ($lang === 'en'): ?>
										<h5 class="font-weight-bold text-color-dark text-4 mb-1">Understand</h5>
										<p class="text-color-default text-2 mb-0">Your operation, your processes, your reality.</p>
										<?php else: ?>
										<h5 class="font-weight-bold text-color-dark text-4 mb-1">Entender</h5>
										<p class="text-color-default text-2 mb-0">Tu operación, tus procesos, tu realidad.</p>
										<?php endif; ?>
									</div>
								</div>

								<!-- Connector -->
								<div class="col-auto d-none d-md-flex align-items-center px-0">
									<i class="fas fa-chevron-right text-color-primary" style="font-size:0.85rem;opacity:0.35;"></i>
								</div>

								<!-- Step 2 -->
								<div class="col-6 col-md">
									<div class="text-center p-3 p-lg-4 h-100" style="background:#fff; border-top:3px solid #0088CC; border-radius:4px; box-shadow:0 2px 14px rgba(0,0,0,0.06); position:relative; overflow:hidden;">
										<span style="position:absolute;top:-10px;right:6px;font-size:5.5rem;font-weight:900;color:rgba(0,136,204,0.06);line-height:1;pointer-events:none;user-select:none;">02</span>
										<i class="fas fa-tasks text-color-primary d-block mb-3" style="font-size:1.8rem;"></i>
										<?php if ($lang === 'en'): ?>
										<h5 class="font-weight-bold text-color-dark text-4 mb-1">Prioritize</h5>
										<p class="text-color-default text-2 mb-0">What generates the most impact, first.</p>
										<?php else: ?>
										<h5 class="font-weight-bold text-color-dark text-4 mb-1">Priorizar</h5>
										<p class="text-color-default text-2 mb-0">Lo que más impacto genera, primero.</p>
										<?php endif; ?>
									</div>
								</div>

								<!-- Connector -->
								<div class="col-auto d-none d-md-flex align-items-center px-0">
									<i class="fas fa-chevron-right text-color-primary" style="font-size:0.85rem;opacity:0.35;"></i>
								</div>

								<!-- Step 3 -->
								<div class="col-6 col-md">
									<div class="text-center p-3 p-lg-4 h-100" style="background:#fff; border-top:3px solid #0088CC; border-radius:4px; box-shadow:0 2px 14px rgba(0,0,0,0.06); position:relative; overflow:hidden;">
										<span style="position:absolute;top:-10px;right:6px;font-size:5.5rem;font-weight:900;color:rgba(0,136,204,0.06);line-height:1;pointer-events:none;user-select:none;">03</span>
										<i class="fas fa-rocket text-color-primary d-block mb-3" style="font-size:1.8rem;"></i>
										<?php if ($lang === 'en'): ?>
										<h5 class="font-weight-bold text-color-dark text-4 mb-1">Implement</h5>
										<p class="text-color-default text-2 mb-0">Execute with focus, clarity and speed.</p>
										<?php else: ?>
										<h5 class="font-weight-bold text-color-dark text-4 mb-1">Implementar</h5>
										<p class="text-color-default text-2 mb-0">Ejecutar con foco, claridad y velocidad.</p>
										<?php endif; ?>
									</div>
								</div>

								<!-- Connector -->
								<div class="col-auto d-none d-md-flex align-items-center px-0">
									<i class="fas fa-chevron-right text-color-primary" style="font-size:0.85rem;opacity:0.35;"></i>
								</div>

								<!-- Step 4 -->
								<div class="col-6 col-md">
									<div class="text-center p-3 p-lg-4 h-100" style="background:#0088CC; border-top:3px solid #006fa3; border-radius:4px; box-shadow:0 4px 18px rgba(0,136,204,0.3); position:relative; overflow:hidden;">
										<span style="position:absolute;top:-10px;right:6px;font-size:5.5rem;font-weight:900;color:rgba(255,255,255,0.1);line-height:1;pointer-events:none;user-select:none;">04</span>
										<i class="fas fa-sync-alt text-color-light d-block mb-3" style="font-size:1.8rem;"></i>
										<?php if ($lang === 'en'): ?>
										<h5 class="font-weight-bold text-color-light text-4 mb-1">Improve</h5>
										<p class="mb-0 text-2" style="color:rgba(255,255,255,0.8);">Measure, learn and start again.</p>
										<?php else: ?>
										<h5 class="font-weight-bold text-color-light text-4 mb-1">Mejorar</h5>
										<p class="mb-0 text-2" style="color:rgba(255,255,255,0.8);">Medir, aprender y volver a empezar.</p>
										<?php endif; ?>
									</div>
								</div>

							</div><!-- /4-step strip -->

						</div><!-- /col -->
					</div><!-- /row -->
				</div><!-- /container -->
			</section><!-- /metodologia -->

			<!-- ================================================================
			     CONTACT CTA
			     ================================================================ -->
			<!-- ================================================================
			     INSIGHTS TEASER
			     ================================================================ -->
			<section class="section bg-color-grey border-0 m-0 py-5">
				<div class="container py-4">
					<div class="row justify-content-center text-center mb-5">
						<div class="col-lg-7 appear-animation" data-appear-animation="fadeInUpShorter">
							<span class="text-color-primary font-weight-bold text-2 text-uppercase letter-spacing-2 d-block mb-3">Knowledge Hub</span>
							<?php if ($lang === 'en'): ?>
							<h2 class="font-weight-bold text-7 mb-3">Judgment Before Technology</h2>
							<p class="text-4 text-color-default">Analysis and decision frameworks for SMBs that want to build a solid technology foundation — without hype, without detours.</p>
							<?php else: ?>
							<h2 class="font-weight-bold text-7 mb-3">Criterio antes que tecnología</h2>
							<p class="text-4 text-color-default">Análisis y marcos de decisión para PyMEs que quieren construir una base tecnológica sólida — sin hype, sin rodeos.</p>
							<?php endif; ?>
						</div>
					</div>
					<div class="row gy-4 mb-5">
						<div class="col-md-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
							<div class="text-center p-4 h-100" style="background:#fff;border-radius:8px;box-shadow:0 2px 14px rgba(0,0,0,0.06);">
								<div style="width:54px;height:54px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
									<i class="fas fa-search" style="color:#0088CC;font-size:1.2rem;"></i>
								</div>
								<?php if ($lang === 'en'): ?>
								<h4 class="font-weight-bold text-color-dark text-4 mb-2">Deep Analysis</h4>
								<p class="text-color-default text-3 mb-0">Articles that go beyond the surface to address the real decisions behind technology.</p>
								<?php else: ?>
								<h4 class="font-weight-bold text-color-dark text-4 mb-2">Análisis profundo</h4>
								<p class="text-color-default text-3 mb-0">Artículos que van más allá de la superficie para abordar las decisiones reales detrás de la tecnología.</p>
								<?php endif; ?>
							</div>
						</div>
						<div class="col-md-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
							<div class="text-center p-4 h-100" style="background:#fff;border-radius:8px;box-shadow:0 2px 14px rgba(0,0,0,0.06);">
								<div style="width:54px;height:54px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
									<i class="fas fa-compass" style="color:#0088CC;font-size:1.2rem;"></i>
								</div>
								<?php if ($lang === 'en'): ?>
								<h4 class="font-weight-bold text-color-dark text-4 mb-2">Decision Frameworks</h4>
								<p class="text-color-default text-3 mb-0">Practical tools to evaluate, compare, and decide with clarity — without relying on vendor promises.</p>
								<?php else: ?>
								<h4 class="font-weight-bold text-color-dark text-4 mb-2">Marcos de decisión</h4>
								<p class="text-color-default text-3 mb-0">Herramientas prácticas para evaluar, comparar y decidir con claridad — sin depender de promesas de vendedores.</p>
								<?php endif; ?>
							</div>
						</div>
						<div class="col-md-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
							<div class="text-center p-4 h-100" style="background:#fff;border-radius:8px;box-shadow:0 2px 14px rgba(0,0,0,0.06);">
								<div style="width:54px;height:54px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
									<i class="fas fa-lightbulb" style="color:#0088CC;font-size:1.2rem;"></i>
								</div>
								<?php if ($lang === 'en'): ?>
								<h4 class="font-weight-bold text-color-dark text-4 mb-2">Applied Criterion</h4>
								<p class="text-color-default text-3 mb-0">Insights grounded in real consulting experience — not theoretical or generic.</p>
								<?php else: ?>
								<h4 class="font-weight-bold text-color-dark text-4 mb-2">Criterio aplicado</h4>
								<p class="text-color-default text-3 mb-0">Análisis basados en experiencia real de consultoría — no teóricos ni genéricos.</p>
								<?php endif; ?>
							</div>
						</div>
					</div>
					<div class="row justify-content-center appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="150">
						<div class="col-auto text-center">
							<a href="insights.php" class="btn btn-primary btn-lg font-weight-semibold px-5 py-3">
								<i class="fas fa-lightbulb me-2"></i>
								<?php if ($lang === 'en'): ?>Explore our Insights<?php else: ?>Explorar Análisis<?php endif; ?>
							</a>
						</div>
					</div>
				</div>
			</section>

<section class="call-to-action call-to-action-strong-grey content-align-center call-to-action-in-footer" id="contacto">
				<div class="container py-5">
					<div class="row py-3">
						<div class="col-md-9 col-lg-9">
							<div class="call-to-action-content">
								<?php if ($lang === 'en'): ?>
								<h2 class="font-weight-normal text-7 mb-0">Let’s build a more <strong>organized,</strong> connected, and <strong>growth-ready</strong> operation.</h2>
								<p class="mb-0">Tell us about your project and let's start working together.</p>
								<?php else: ?>
								<h2 class="font-weight-normal text-7 mb-0">Construyamos una operación más <strong>ordenada,</strong> conectada y <strong>preparada</strong> para crecer.</h2>
								<p class="mb-0">Cuéntanos sobre tu proyecto y comencemos a trabajar juntos.</p>
								<?php endif; ?>
							</div>
						</div>
						<div class="col-md-3 col-lg-3">
							<div class="call-to-action-btn">
								<?php if ($lang === 'en'): ?>
								<a href="mailto:jonathan@agilidaddigital.com" class="btn btn-dark btn-lg text-3 font-weight-semibold px-4 py-3 mt-5">Let's talk!</a>
								<?php else: ?>
								<a href="mailto:jonathan@agilidaddigital.com" class="btn btn-dark btn-lg text-3 font-weight-semibold px-4 py-3 mt-5">¡Conversemos!</a>
								<?php endif; ?>
								<span class="arrow hlb d-none d-md-block" data-appear-animation="rotateInUpLeft" style="top: -90px; left: 70%;"></span>
							</div>
						</div>
					</div>
				</div>
			</section>

		</div><!-- //.main -->

<?php require 'includes/footer.php'; ?>
