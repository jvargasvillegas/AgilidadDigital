<?php
require_once 'includes/lang.php';
$activePage = 'methodology';
$pageTitle  = $t['meto_page_title'];
$pageDesc   = $t['meto_page_meta'];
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
							<h1 data-title-border><?php if ($lang === 'en'): ?>Our work methodology<?php else: ?>Nuestra metodología de trabajo<?php endif; ?></h1>
						</div>
						<div class="col-md-4 order-1 order-md-2 align-self-center">
							<ul class="breadcrumb d-block text-md-end">
								<li><a href="index.php"><?php if ($lang === 'en'): ?>Home<?php else: ?>Inicio<?php endif; ?></a></li>
								<li class="active"><?php if ($lang === 'en'): ?>Methodology<?php else: ?>Metodología<?php endif; ?></li>
							</ul>
						</div>
					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 1 — Lead intro
			     ================================================================ -->
			<section class="section border-0 m-0 pt-5 pb-4">
				<div class="container pt-3">
					<div class="row">
						<div class="col-lg-9">
							<div class="overflow-hidden mb-4">
								<p class="lead mb-0 appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="100">
									<?php if ($lang === 'en'): ?>
									At Agilidad Digital we work with an agile, practical and results-oriented methodology — but also with structure, accountability and <span class="alternative-font">long-term vision.</span>
									<?php else: ?>
									En Agilidad Digital trabajamos con una metodología ágil, práctica y orientada a resultados, pero también con orden, responsabilidad y <span class="alternative-font">visión de largo plazo.</span>
									<?php endif; ?>
								</p>
							</div>
						</div>
					</div>
					<div class="row mt-2 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="250">
						<div class="col-lg-7">
							<p class="text-4 text-color-default line-height-7">
								<?php if ($lang === 'en'): ?>
								We don't seek transactional relationships or massive projects: we prefer to build technology partnerships with companies that value a reliable partner to modernize their operations, strengthen their digital foundation and evolve with purpose.
								<?php else: ?>
								No buscamos relaciones transaccionales ni proyectos masivos: preferimos construir alianzas tecnológicas con empresas que valoran un partner confiable para modernizar su operación, fortalecer su base digital y evolucionar con criterio.
								<?php endif; ?>
							</p>
						</div>
						<div class="col-lg-4 offset-lg-1 d-flex align-items-center appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="350">
							<div class="p-4 text-center w-100" style="border-left:3px solid #0088CC; border-radius:0 4px 4px 0;">
								<i class="fas fa-route text-color-primary d-block mb-3" style="font-size:2rem;"></i>
								<?php if ($lang === 'en'): ?>
								<p class="font-weight-bold text-color-dark text-4 mb-1">Technology Partnership</p>
								<p class="text-color-default text-3 mb-0">Not a vendor. A trusted partner.</p>
								<?php else: ?>
								<p class="font-weight-bold text-color-dark text-4 mb-1">Alianza tecnológica</p>
								<p class="text-color-default text-3 mb-0">No un proveedor. Un partner de confianza.</p>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 2 — Process steps (Porto native component)
			     ================================================================ -->
			<section class="section bg-color-grey border-0 m-0 py-5">
				<div class="container py-3">

					<div class="row mb-2 appear-animation" data-appear-animation="fadeInUpShorter">
						<div class="col-lg-7">
							<?php if ($lang === 'en'): ?>
							<span class="text-color-primary text-3 font-weight-semibold text-uppercase d-block mb-2">How we work</span>
							<h2 class="font-weight-normal text-6 mb-2"><strong class="font-weight-extra-bold">Four stages.</strong> One commitment.</h2>
							<p class="text-color-default text-4">Every project begins with understanding and ends with continuity. What happens in between is what sets us apart.</p>
							<?php else: ?>
							<span class="text-color-primary text-3 font-weight-semibold text-uppercase d-block mb-2">Así trabajamos</span>
							<h2 class="font-weight-normal text-6 mb-2"><strong class="font-weight-extra-bold">Cuatro etapas.</strong> Un compromiso.</h2>
							<p class="text-color-default text-4">Cada proyecto inicia con comprensión y termina con continuidad. Lo que ocurre en el medio es lo que nos distingue.</p>
							<?php endif; ?>
						</div>
					</div>

					<div class="row process mt-4">

						<div class="process-step col-md-6 col-lg-3 mb-5 mb-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
							<div class="process-step-circle">
								<strong class="process-step-circle-content">01</strong>
							</div>
							<div class="process-step-content">
								<?php if ($lang === 'en'): ?>
								<h4 class="text-4 font-weight-bold mb-2">Understand</h4>
								<p class="text-color-default text-3">We analyze the business, its processes, priorities and technology context before proposing any solution.</p>
								<?php else: ?>
								<h4 class="text-4 font-weight-bold mb-2">Comprendemos</h4>
								<p class="text-color-default text-3">Analizamos el negocio, sus procesos, sus prioridades y su contexto tecnológico antes de proponer cualquier solución.</p>
								<?php endif; ?>
							</div>
						</div>

						<div class="process-step col-md-6 col-lg-3 mb-5 mb-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="250">
							<div class="process-step-circle">
								<strong class="process-step-circle-content">02</strong>
							</div>
							<div class="process-step-content">
								<?php if ($lang === 'en'): ?>
								<h4 class="text-4 font-weight-bold mb-2">Prioritize</h4>
								<p class="text-color-default text-3">We quote transparently, define realistic scopes and deliver detailed documentation so the client understands and adopts the solution with clarity.</p>
								<?php else: ?>
								<h4 class="text-4 font-weight-bold mb-2">Definimos</h4>
								<p class="text-color-default text-3">Cotizamos con transparencia, definimos alcances realistas y entregamos documentación detallada para que el cliente entienda y adopte la solución con claridad.</p>
								<?php endif; ?>
							</div>
						</div>

						<div class="process-step col-md-6 col-lg-3 mb-5 mb-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="400">
							<div class="process-step-circle">
								<strong class="process-step-circle-content">03</strong>
							</div>
							<div class="process-step-content">
								<?php if ($lang === 'en'): ?>
								<h4 class="text-4 font-weight-bold mb-2">Implement</h4>
								<p class="text-color-default text-3">We execute with focus and quality. We support adoption, train the people who will use the solution and deliver guides that facilitate ongoing use.</p>
								<?php else: ?>
								<h4 class="text-4 font-weight-bold mb-2">Implementamos</h4>
								<p class="text-color-default text-3">Ejecutamos con foco y calidad. Acompañamos la adopción, entrenamos a las personas que usarán la solución y entregamos guías que facilitan su uso continuo.</p>
								<?php endif; ?>
							</div>
						</div>

						<div class="process-step col-md-6 col-lg-3 mb-5 mb-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="550">
							<div class="process-step-circle">
								<strong class="process-step-circle-content">04</strong>
							</div>
							<div class="process-step-content">
								<?php if ($lang === 'en'): ?>
								<h4 class="text-4 font-weight-bold mb-2">Improve</h4>
								<p class="text-color-default text-3">Technology must generate real value within the operation, not become an opaque dependency. That's why we stay present after launch.</p>
								<?php else: ?>
								<h4 class="text-4 font-weight-bold mb-2">Acompañamos</h4>
								<p class="text-color-default text-3">La tecnología debe generar valor real dentro de la operación, no convertirse en una dependencia opaca. Por eso seguimos presentes después del lanzamiento.</p>
								<?php endif; ?>
							</div>
						</div>

					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 3 — Beyond implementation
			     ================================================================ -->
			<section class="section border-0 m-0 py-5">
				<div class="container py-3">
					<div class="row align-items-center gy-5">

						<div class="col-lg-5 appear-animation" data-appear-animation="fadeInLeftShorter">
							<div class="bg-color-grey p-5 text-center" style="border-radius:8px;">
								<i class="fas fa-graduation-cap text-color-primary mb-4 d-block" style="font-size:3.5rem;"></i>
								<?php if ($lang === 'en'): ?>
								<p class="font-weight-bold text-color-dark text-5 mb-1">Beyond delivery</p>
								<p class="text-color-default text-3 mb-3">We train. We document. We support.</p>
								<div class="d-flex justify-content-center gap-3 flex-wrap">
									<span class="badge" style="background:rgba(0,136,204,0.1);color:#0088CC;padding:0.5rem 1rem;font-size:0.75rem;font-weight:600;border-radius:20px;">Training</span>
									<span class="badge" style="background:rgba(0,136,204,0.1);color:#0088CC;padding:0.5rem 1rem;font-size:0.75rem;font-weight:600;border-radius:20px;">Documentation</span>
									<span class="badge" style="background:rgba(0,136,204,0.1);color:#0088CC;padding:0.5rem 1rem;font-size:0.75rem;font-weight:600;border-radius:20px;">Tutorials</span>
									<span class="badge" style="background:rgba(0,136,204,0.1);color:#0088CC;padding:0.5rem 1rem;font-size:0.75rem;font-weight:600;border-radius:20px;">Support</span>
								</div>
								<?php else: ?>
								<p class="font-weight-bold text-color-dark text-5 mb-1">Más allá de la entrega</p>
								<p class="text-color-default text-3 mb-3">Entrenamos. Documentamos. Acompañamos.</p>
								<div class="d-flex justify-content-center gap-3 flex-wrap">
									<span class="badge" style="background:rgba(0,136,204,0.1);color:#0088CC;padding:0.5rem 1rem;font-size:0.75rem;font-weight:600;border-radius:20px;">Capacitación</span>
									<span class="badge" style="background:rgba(0,136,204,0.1);color:#0088CC;padding:0.5rem 1rem;font-size:0.75rem;font-weight:600;border-radius:20px;">Documentación</span>
									<span class="badge" style="background:rgba(0,136,204,0.1);color:#0088CC;padding:0.5rem 1rem;font-size:0.75rem;font-weight:600;border-radius:20px;">Tutoriales</span>
									<span class="badge" style="background:rgba(0,136,204,0.1);color:#0088CC;padding:0.5rem 1rem;font-size:0.75rem;font-weight:600;border-radius:20px;">Soporte</span>
								</div>
								<?php endif; ?>
							</div>
						</div>

						<div class="col-lg-6 offset-lg-1 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="150">
							<?php if ($lang === 'en'): ?>
							<span class="text-color-primary text-3 font-weight-semibold text-uppercase d-block mb-3">Real adoption</span>
							<h2 class="font-weight-normal text-6 mb-4"><strong class="font-weight-extra-bold">Implementation</strong> is just the beginning.</h2>
							<p class="text-4 text-color-default line-height-7 mb-4">
								Our way of working doesn't end with implementation. We also support adoption, train the people who will use the solution and, where applicable, deliver guides or tutorials to facilitate its use.
							</p>
							<p class="text-4 text-color-default line-height-7">
								We want technology to generate real value within the operation — not become an opaque or hard-to-sustain dependency.
							</p>
							<?php else: ?>
							<span class="text-color-primary text-3 font-weight-semibold text-uppercase d-block mb-3">Adopción real</span>
							<h2 class="font-weight-normal text-6 mb-4"><strong class="font-weight-extra-bold">La implementación</strong> es el comienzo.</h2>
							<p class="text-4 text-color-default line-height-7 mb-4">
								Nuestra forma de trabajo no termina con la implementación. También acompañamos la adopción, entrenamos a las personas que utilizarán la solución y, cuando aplica, entregamos guías o tutoriales que faciliten su uso.
							</p>
							<p class="text-4 text-color-default line-height-7">
								Queremos que la tecnología genere valor real dentro de la operación, no que se convierta en una dependencia opaca o difícil de sostener.
							</p>
							<?php endif; ?>
						</div>

					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 4 — Trust & confidentiality (angled dark)
			     ================================================================ -->
			<section class="section section-angled bg-color-dark border-0 m-0 pb-0">
				<div class="section-angled-layer-top" style="background:#f7f7f8;"></div>
				<div class="section-angled-content container py-5 my-3">

					<div class="row justify-content-center text-center appear-animation" data-appear-animation="fadeInUpShorter">
						<div class="col-lg-7">
							<i class="fas fa-shield-alt text-color-primary mb-4 d-block" style="font-size:3rem;"></i>
							<?php if ($lang === 'en'): ?>
							<h2 class="text-color-light font-weight-normal text-6 mb-4">
								We treat your information with <strong class="font-weight-extra-bold">seriousness and confidentiality.</strong>
							</h2>
							<p class="text-color-default text-4 line-height-7">
								We understand that by trusting us, you are also placing in our hands the processes, data and systems critical to your business. That is why we place special importance on security, proper safeguarding of information and responsible decisions around infrastructure and cloud.
							</p>
							<?php else: ?>
							<h2 class="text-color-light font-weight-normal text-6 mb-4">
								Tratamos tu información con <strong class="font-weight-extra-bold">seriedad y confidencialidad.</strong>
							</h2>
							<p class="text-color-default text-4 line-height-7">
								Entendemos que, al confiar en nosotros, también depositan en nuestras manos procesos, datos y sistemas críticos para su negocio. Por eso damos especial importancia a la seguridad, al resguardo adecuado de la información y a decisiones responsables sobre infraestructura y nube.
							</p>
							<?php endif; ?>
						</div>
					</div>

					<div class="row justify-content-center mt-5 pb-5 gy-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
						<div class="col-md-4 text-center">
							<div style="background:rgba(255,255,255,0.05);border-radius:8px;padding:2rem 1.5rem;">
								<i class="fas fa-user-secret text-color-primary mb-3 d-block" style="font-size:1.8rem;"></i>
								<?php if ($lang === 'en'): ?>
								<p class="text-color-light font-weight-semibold text-4 mb-2">Full confidentiality</p>
								<p class="text-color-default text-3 mb-0">Your business information never leaves the boundaries of the project. Always.</p>
								<?php else: ?>
								<p class="text-color-light font-weight-semibold text-4 mb-2">Confidencialidad total</p>
								<p class="text-color-default text-3 mb-0">La información de tu negocio no sale de los límites del proyecto. Siempre.</p>
								<?php endif; ?>
							</div>
						</div>
						<div class="col-md-4 text-center">
							<div style="background:rgba(255,255,255,0.05);border-radius:8px;padding:2rem 1.5rem;">
								<i class="fas fa-server text-color-primary mb-3 d-block" style="font-size:1.8rem;"></i>
								<?php if ($lang === 'en'): ?>
								<p class="text-color-light font-weight-semibold text-4 mb-2">Responsible infrastructure</p>
								<p class="text-color-default text-3 mb-0">Every infrastructure and cloud decision is made with security and sustainability in mind.</p>
								<?php else: ?>
								<p class="text-color-light font-weight-semibold text-4 mb-2">Infraestructura responsable</p>
								<p class="text-color-default text-3 mb-0">Cada decisión de infraestructura y nube se toma con criterio de seguridad y sostenibilidad.</p>
								<?php endif; ?>
							</div>
						</div>
						<div class="col-md-4 text-center">
							<div style="background:rgba(255,255,255,0.05);border-radius:8px;padding:2rem 1.5rem;">
								<i class="fas fa-file-contract text-color-primary mb-3 d-block" style="font-size:1.8rem;"></i>
								<?php if ($lang === 'en'): ?>
								<p class="text-color-light font-weight-semibold text-4 mb-2">Documentary transparency</p>
								<p class="text-color-default text-3 mb-0">Detailed documentation so you can understand, audit and ensure continuity of every solution.</p>
								<?php else: ?>
								<p class="text-color-light font-weight-semibold text-4 mb-2">Transparencia documental</p>
								<p class="text-color-default text-3 mb-0">Documentación detallada para que puedas entender, auditar y dar continuidad a cada solución.</p>
								<?php endif; ?>
							</div>
						</div>
					</div>

				</div>
				<div class="section-angled-layer-bottom section-angled-layer-increase-angle" style="background:#f7f7f8;"></div>
			</section>

			<!-- ================================================================
			     SECTION 5 — Technology with purpose
			     ================================================================ -->
			<section class="section bg-color-grey border-0 m-0 py-5">
				<div class="container py-3">

					<div class="row mb-5 appear-animation" data-appear-animation="fadeInUpShorter">
						<div class="col-lg-8">
							<?php if ($lang === 'en'): ?>
							<span class="text-color-primary text-3 font-weight-semibold text-uppercase d-block mb-2">Purposeful technology</span>
							<h2 class="font-weight-normal text-6 mb-3"><strong class="font-weight-extra-bold">Only when it genuinely helps.</strong></h2>
							<p class="text-color-default text-4 line-height-7">
								We incorporate software, automation, cloud, artificial intelligence and agents only when they truly help solve problems, reduce operational friction and open new capabilities for the business.
							</p>
							<?php else: ?>
							<span class="text-color-primary text-3 font-weight-semibold text-uppercase d-block mb-2">Tecnología útil</span>
							<h2 class="font-weight-normal text-6 mb-3"><strong class="font-weight-extra-bold">Solo cuando ayuda</strong> de verdad.</h2>
							<p class="text-color-default text-4 line-height-7">
								Incorporamos software, automatización, cloud, inteligencia artificial y agentes solo cuando ayudan de verdad a resolver problemas, reducir fricción operativa y abrir nuevas capacidades para el negocio.
							</p>
							<?php endif; ?>
						</div>
					</div>

					<div class="row gy-4">

						<div class="col-md-6 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
							<div class="feature-box feature-box-style-3 p-4 h-100" style="background:#fff; border-radius:6px;">
								<div class="feature-box-icon">
									<i class="fas fa-cogs text-color-primary"></i>
								</div>
								<div class="feature-box-info">
									<?php if ($lang === 'en'): ?>
									<h5 class="font-weight-bold text-color-dark text-4 mb-2">Automation</h5>
									<p class="text-color-default text-3 mb-0">We eliminate repetitive manual tasks to free up team time and reduce human error in critical processes.</p>
									<?php else: ?>
									<h5 class="font-weight-bold text-color-dark text-4 mb-2">Automatización</h5>
									<p class="text-color-default text-3 mb-0">Eliminamos tareas manuales repetitivas para liberar tiempo del equipo y reducir el error humano en procesos críticos.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
							<div class="feature-box feature-box-style-3 p-4 h-100" style="background:#fff; border-radius:6px;">
								<div class="feature-box-icon">
									<i class="fas fa-cloud text-color-primary"></i>
								</div>
								<div class="feature-box-info">
									<?php if ($lang === 'en'): ?>
									<h5 class="font-weight-bold text-color-dark text-4 mb-2">Cloud</h5>
									<p class="text-color-default text-3 mb-0">Cloud infrastructure migration and management with purpose: scalability, cost and security aligned to the business.</p>
									<?php else: ?>
									<h5 class="font-weight-bold text-color-dark text-4 mb-2">Cloud</h5>
									<p class="text-color-default text-3 mb-0">Migración y gestión de infraestructura en la nube con criterio: escalabilidad, costo y seguridad alineados al negocio.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
							<div class="feature-box feature-box-style-3 p-4 h-100" style="background:#fff; border-radius:6px;">
								<div class="feature-box-icon">
									<i class="fas fa-brain text-color-primary"></i>
								</div>
								<div class="feature-box-info">
									<?php if ($lang === 'en'): ?>
									<h5 class="font-weight-bold text-color-dark text-4 mb-2">Artificial Intelligence</h5>
									<p class="text-color-default text-3 mb-0">We apply AI where it generates real operational value: classification, generation, data analysis and decision support.</p>
									<?php else: ?>
									<h5 class="font-weight-bold text-color-dark text-4 mb-2">Inteligencia Artificial</h5>
									<p class="text-color-default text-3 mb-0">Aplicamos IA donde genera valor operativo real: clasificación, generación, análisis de datos y apoyo a decisiones.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="400">
							<div class="feature-box feature-box-style-3 p-4 h-100" style="background:#fff; border-radius:6px;">
								<div class="feature-box-icon">
									<i class="fas fa-robot text-color-primary"></i>
								</div>
								<div class="feature-box-info">
									<?php if ($lang === 'en'): ?>
									<h5 class="font-weight-bold text-color-dark text-4 mb-2">Agents &amp; intelligent workflows</h5>
									<p class="text-color-default text-3 mb-0">We design agents that operate within the business to coordinate, respond and execute tasks without manual intervention.</p>
									<?php else: ?>
									<h5 class="font-weight-bold text-color-dark text-4 mb-2">Agentes y flujos inteligentes</h5>
									<p class="text-color-default text-3 mb-0">Diseñamos agentes que actúan dentro de la operación para coordinar, responder y ejecutar tareas sin intervención manual.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

					</div>

					<div class="row mt-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
						<div class="col-12">
							<div class="p-4 d-flex align-items-center gap-4" style="background:rgba(0,136,204,0.06); border-left:3px solid #0088CC; border-radius:4px;">
								<i class="fas fa-lightbulb text-color-primary flex-shrink-0" style="font-size:1.5rem;"></i>
								<p class="text-color-dark text-4 mb-0 font-weight-semibold">
									<?php if ($lang === 'en'): ?>
									Our goal is not to sell complexity, but to build clear, sustainable solutions aligned with the growth of each client.
									<?php else: ?>
									Nuestro objetivo no es vender complejidad, sino construir soluciones claras, sostenibles y alineadas con el crecimiento de cada cliente.
									<?php endif; ?>
								</p>
							</div>
						</div>
					</div>

				</div>
			</section>

			<!-- ================================================================
			     SECTION 6 — Closing philosophy
			     ================================================================ -->
			<section class="section border-0 m-0 py-5">
				<div class="container py-3">
					<div class="row justify-content-center text-center">
						<div class="col-lg-8 appear-animation" data-appear-animation="fadeInUpShorter">
							<?php if ($lang === 'en'): ?>
							<p class="text-color-primary text-3 font-weight-semibold text-uppercase mb-3">Our promise</p>
							<h2 class="font-weight-normal text-7 mb-4">
								Technology that endures, <strong class="font-weight-extra-bold">results that last.</strong>
							</h2>
							<p class="text-4 text-color-default line-height-7 mb-5">
								When a project ends, what remains is not just code or a platform. What remains is a clearer operation, a more capable team and a technological foundation on which your business can keep <span class="alternative-font">growing.</span>
							</p>
							<a href="contacto.php" class="btn btn-primary btn-lg font-weight-semibold px-5 py-3">Let's talk about your project</a>
							<?php else: ?>
							<p class="text-color-primary text-3 font-weight-semibold text-uppercase mb-3">Nuestra promesa</p>
							<h2 class="font-weight-normal text-7 mb-4">
								Tecnología que se sostiene, <strong class="font-weight-extra-bold">resultados que perduran.</strong>
							</h2>
							<p class="text-4 text-color-default line-height-7 mb-5">
								Cuando termina un proyecto, lo que queda no es solo código o una plataforma. Queda una operación más clara, un equipo más capaz y una base tecnológica sobre la que tu negocio puede seguir <span class="alternative-font">creciendo.</span>
							</p>
							<a href="contacto.php" class="btn btn-primary btn-lg font-weight-semibold px-5 py-3">Conversemos sobre tu proyecto</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>

		</div><!-- //.main -->

<?php require 'includes/footer.php'; ?>
