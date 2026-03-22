<?php
require_once 'includes/lang.php';
$activePage = 'about';
$pageTitle  = $t['about_title'];
$pageDesc   = $t['about_meta_desc'];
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
							<h1 data-title-border>Who We Are and How We Work</h1>
							<?php else: ?>
							<h1 data-title-border>Quiénes Somos y Cómo Trabajamos</h1>
							<?php endif; ?>
						</div>
						<div class="col-md-4 order-1 order-md-2 align-self-center">
							<ul class="breadcrumb d-block text-md-end">
								<li><a href="index.php"><?php if ($lang === 'en'): ?>Home<?php else: ?>Inicio<?php endif; ?></a></li>
								<li class="active"><?php if ($lang === 'en'): ?>About Us<?php else: ?>Quiénes Somos<?php endif; ?></li>
							</ul>
						</div>
					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 1 — Intro lead
			     ================================================================ -->
			<section class="section border-0 m-0 pb-4 pt-5">
				<div class="container pt-3">
					<div class="row">
						<div class="col-lg-9">
							<div class="overflow-hidden mb-4">
								<p class="lead mb-0 appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="100">
									<?php if ($lang === 'en'): ?>
									We are a boutique digital agency specializing in digital transformation, agile software development, and IT consulting for SMBs in Latin America and the United States.
									<?php else: ?>
									En Agilidad Digital ayudamos a empresas a resolver problemas operativos y tecnológicos con una visión moderna, práctica y orientada a <span class="alternative-font">resultados.</span>
									<?php endif; ?>
								</p>
							</div>
						</div>
					</div>
					<div class="row appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="250">
						<div class="col-lg-8">
							<p class="text-4 text-color-default line-height-7">
								<?php if ($lang === 'en'): ?>
								We are a boutique firm that combines consulting, technical expertise and execution capacity to design and build solutions adapted to each client's reality.
								<?php else: ?>
								Somos una firma boutique que combina consultoría, criterio técnico y capacidad de ejecución para diseñar y construir soluciones adaptadas a la realidad de cada cliente.
								<?php endif; ?>
							</p>
						</div>
					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 2 — Specializations
			     ================================================================ -->
			<section class="section bg-color-grey border-0 m-0 py-5">
				<div class="container py-3">

					<div class="row mb-5 appear-animation" data-appear-animation="fadeInUpShorter">
						<div class="col-lg-7">
							<?php if ($lang === 'en'): ?>
							<h2 class="font-weight-normal text-6 mb-3"><strong class="font-weight-extra-bold">Specialties</strong> we apply</h2>
							<p class="text-color-default text-4">We specialize in areas where technology generates concrete and measurable operational impact.</p>
							<?php else: ?>
							<h2 class="font-weight-normal text-6 mb-3"><strong class="font-weight-extra-bold">Especialidades</strong> que aplicamos</h2>
							<p class="text-color-default text-4">Nos especializamos en áreas donde la tecnología genera impacto operativo concreto y medible.</p>
							<?php endif; ?>
						</div>
					</div>

					<div class="row gy-4">

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
							<div class="d-flex align-items-start p-4 h-100" style="background:#fff; border-left:3px solid #0088CC; border-radius:4px;">
								<i class="fas fa-laptop-code text-color-primary text-5 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Process digitization</h6>
									<p class="text-color-default text-3 mb-0">We transform manual operations into efficient, traceable and scalable digital flows.</p>
									<?php else: ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Digitalización de procesos</h6>
									<p class="text-color-default text-3 mb-0">Transformamos operaciones manuales en flujos digitales eficientes, trazables y escalables.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
							<div class="d-flex align-items-start p-4 h-100" style="background:#fff; border-left:3px solid #0088CC; border-radius:4px;">
								<i class="fas fa-sitemap text-color-primary text-5 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Systems integration</h6>
									<p class="text-color-default text-3 mb-0">We connect platforms, databases and information sources to eliminate duplication and improve visibility.</p>
									<?php else: ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Integración de sistemas</h6>
									<p class="text-color-default text-3 mb-0">Conectamos plataformas, bases de datos y fuentes de información para eliminar la duplicidad y mejorar la visibilidad.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
							<div class="d-flex align-items-start p-4 h-100" style="background:#fff; border-left:3px solid #0088CC; border-radius:4px;">
								<i class="fas fa-cogs text-color-primary text-5 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Automation</h6>
									<p class="text-color-default text-3 mb-0">We reduce human intervention in repetitive tasks so teams can focus on what really matters.</p>
									<?php else: ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Automatización</h6>
									<p class="text-color-default text-3 mb-0">Reducimos intervención humana en tareas repetitivas para que los equipos se concentren en lo que realmente importa.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="400">
							<div class="d-flex align-items-start p-4 h-100" style="background:#fff; border-left:3px solid #0088CC; border-radius:4px;">
								<i class="fas fa-code text-color-primary text-5 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Custom software development</h6>
									<p class="text-color-default text-3 mb-0">We design and build proprietary solutions when generic tools do not cover the business reality.</p>
									<?php else: ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Desarrollo de software a medida</h6>
									<p class="text-color-default text-3 mb-0">Diseñamos y construimos soluciones propias cuando las herramientas genéricas no cubren la realidad del negocio.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="500">
							<div class="d-flex align-items-start p-4 h-100" style="background:#fff; border-left:3px solid #0088CC; border-radius:4px;">
								<i class="fas fa-chart-bar text-color-primary text-5 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Dashboards and business intelligence</h6>
									<p class="text-color-default text-3 mb-0">We turn operational data into clear information to make decisions with visibility and insight.</p>
									<?php else: ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Dashboards e inteligencia de negocio</h6>
									<p class="text-color-default text-3 mb-0">Convertimos datos operativos en información clara para tomar decisiones con visibilidad y criterio.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="600">
							<div class="d-flex align-items-start p-4 h-100" style="background:#fff; border-left:3px solid #0088CC; border-radius:4px;">
								<i class="fas fa-cloud text-color-primary text-5 me-4 mt-1 flex-shrink-0"></i>
								<div>
									<?php if ($lang === 'en'): ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Technology modernization and cloud</h6>
									<p class="text-color-default text-3 mb-0">We guide the transition to modern infrastructures and make decisions about platforms, cloud and integrations.</p>
									<?php else: ?>
									<h6 class="font-weight-bold text-color-dark mb-1">Modernización tecnológica y nube</h6>
									<p class="text-color-default text-3 mb-0">Acompañamos la transición a infraestructuras modernas y tomamos decisiones sobre plataformas, nube e integraciones.</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 3 — Partner approach
			     ================================================================ -->
			<section class="section border-0 m-0 py-5">
				<div class="container py-3">
					<div class="row align-items-center gy-5">

						<div class="col-lg-5 appear-animation" data-appear-animation="fadeInLeftShorter">
							<div class="text-center bg-color-grey p-5 d-flex flex-column align-items-center justify-content-center" style="border-radius:8px; min-height:280px;">
								<i class="fas fa-handshake text-color-primary mb-4" style="font-size:3.5rem;"></i>
								<?php if ($lang === 'en'): ?>
								<p class="font-weight-bold text-color-dark text-5 mb-1">Technology partner</p>
								<p class="text-color-default text-3 mb-0">Not a distant vendor</p>
								<?php else: ?>
								<p class="font-weight-bold text-color-dark text-5 mb-1">Partner tecnológico</p>
								<p class="text-color-default text-3 mb-0">No un proveedor distante</p>
								<?php endif; ?>
							</div>
						</div>

						<div class="col-lg-6 offset-lg-1 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="150">
							<?php if ($lang === 'en'): ?>
							<h2 class="font-weight-normal text-6 mb-4"><strong class="font-weight-extra-bold">Your business</strong> is our responsibility.</h2>
							<p class="text-4 text-color-default line-height-7 mb-4">
								We work as a technology partner to our clients, not as a distant vendor. That means understanding how their business works, identifying what is holding back their progress and proposing solutions that can actually be implemented and generate impact.
							</p>
							<p class="text-4 text-color-default line-height-7">
								In many cases, this also means taking responsibility for cloud systems, integrations, information flows and digital assets critical to the operation.
							</p>
							<?php else: ?>
							<h2 class="font-weight-normal text-6 mb-4"><strong class="font-weight-extra-bold">Tu negocio</strong> es nuestra responsabilidad.</h2>
							<p class="text-4 text-color-default line-height-7 mb-4">
								Trabajamos como partner tecnológico de nuestros clientes, no como un proveedor distante. Eso significa entender cómo funciona su negocio, identificar lo que frena su avance y proponer soluciones que realmente puedan implementarse y generar impacto.
							</p>
							<p class="text-4 text-color-default line-height-7">
								En muchos casos, eso también implica asumir la responsabilidad sobre sistemas en la nube, integraciones, flujos de información y activos digitales críticos para la operación.
							</p>
							<?php endif; ?>
						</div>

					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 4 — Trust & data sensitivity (dark)
			     ================================================================ -->
			<section class="section bg-color-dark border-0 m-0 py-5">
				<div class="container py-3">
					<div class="row justify-content-center">
						<div class="col-lg-8 text-center appear-animation" data-appear-animation="fadeInUpShorter">
							<i class="fas fa-shield-alt text-color-primary mb-4 d-block" style="font-size:3rem;"></i>
							<?php if ($lang === 'en'): ?>
							<h2 class="text-color-light font-weight-normal text-6 mb-4">
								Trust in every <strong class="font-weight-extra-bold">technology decision</strong>
							</h2>
							<p class="text-color-default text-4 line-height-7 mb-0">
								We understand that when a company entrusts us with its systems and data, it is also entrusting us with a sensitive part of its operation. That is why we place importance on information confidentiality, proper data protection and technology decisions that contribute stability, control and confidence.
							</p>
							<?php else: ?>
							<h2 class="text-color-light font-weight-normal text-6 mb-4">
								Confianza en cada <strong class="font-weight-extra-bold">decisión tecnológica</strong>
							</h2>
							<p class="text-color-default text-4 line-height-7 mb-0">
								Entendemos que cuando una empresa nos confía sus sistemas y sus datos, también nos está confiando una parte sensible de su operación. Por eso damos importancia a la confidencialidad de la información, al resguardo adecuado de los datos y a decisiones tecnológicas que aporten estabilidad, control y confianza.
							</p>
							<?php endif; ?>
						</div>
					</div>

					<div class="row justify-content-center mt-5 gy-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
						<div class="col-md-4 text-center">
							<i class="fas fa-lock text-color-primary mb-3 d-block" style="font-size:1.6rem;"></i>
							<?php if ($lang === 'en'): ?>
							<p class="text-color-light font-weight-semibold text-4 mb-1">Confidentiality</p>
							<p class="text-color-default text-3 mb-0">Your business information is handled with the utmost care and discretion.</p>
							<?php else: ?>
							<p class="text-color-light font-weight-semibold text-4 mb-1">Confidencialidad</p>
							<p class="text-color-default text-3 mb-0">La información de tu negocio se trata con el máximo cuidado y discreción.</p>
							<?php endif; ?>
						</div>
						<div class="col-md-4 text-center">
							<i class="fas fa-database text-color-primary mb-3 d-block" style="font-size:1.6rem;"></i>
							<?php if ($lang === 'en'): ?>
							<p class="text-color-light font-weight-semibold text-4 mb-1">Data protection</p>
							<p class="text-color-default text-3 mb-0">We apply responsible practices in the handling and storage of critical data.</p>
							<?php else: ?>
							<p class="text-color-light font-weight-semibold text-4 mb-1">Resguardo de datos</p>
							<p class="text-color-default text-3 mb-0">Aplicamos prácticas responsables en el manejo y almacenamiento de datos críticos.</p>
							<?php endif; ?>
						</div>
						<div class="col-md-4 text-center">
							<i class="fas fa-check-double text-color-primary mb-3 d-block" style="font-size:1.6rem;"></i>
							<?php if ($lang === 'en'): ?>
							<p class="text-color-light font-weight-semibold text-4 mb-1">Solid decisions</p>
							<p class="text-color-default text-3 mb-0">Every technology recommendation seeks to provide long-term stability and control.</p>
							<?php else: ?>
							<p class="text-color-light font-weight-semibold text-4 mb-1">Decisiones sólidas</p>
							<p class="text-color-default text-3 mb-0">Cada recomendación tecnológica busca aportar estabilidad y control a largo plazo.</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>

			<!-- ================================================================
			     SECTION 5 — AI with purpose
			     ================================================================ -->
			<section class="section bg-color-grey border-0 m-0 py-5">
				<div class="container py-3">
					<div class="row align-items-center gy-5">

						<div class="col-lg-6 appear-animation" data-appear-animation="fadeInLeftShorter">
							<?php if ($lang === 'en'): ?>
							<span class="text-color-primary text-3 font-weight-semibold text-uppercase d-block mb-3">Artificial Intelligence</span>
							<h2 class="font-weight-normal text-6 mb-4"><strong class="font-weight-extra-bold">AI with purpose,</strong> not as a trend</h2>
							<p class="text-4 text-color-default line-height-7">
								We believe in a way of working where artificial intelligence is integrated with judgment, in an agile and useful way, within the business operation. Not as a trend, nor as a forced layer.
							</p>
							<p class="text-4 text-color-default line-height-7">
								We seek to apply AI where it truly adds value: automating tasks, organizing information, supporting decisions and strengthening operational efficiency.
							</p>
							<?php else: ?>
							<span class="text-color-primary text-3 font-weight-semibold text-uppercase d-block mb-3">Inteligencia Artificial</span>
							<h2 class="font-weight-normal text-6 mb-4"><strong class="font-weight-extra-bold">IA con criterio,</strong> no como moda</h2>
							<p class="text-4 text-color-default line-height-7">
								Creemos en una forma de trabajo donde la inteligencia artificial se integra con criterio, de manera ágil y útil, dentro de la operación del negocio. No como una moda ni como una capa forzada.
							</p>
							<p class="text-4 text-color-default line-height-7">
								Buscamos aplicar IA allí donde realmente aporta valor: automatizando tareas, organizando información, apoyando decisiones y fortaleciendo la eficiencia operativa.
							</p>
							<?php endif; ?>
						</div>

						<div class="col-lg-5 offset-lg-1 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="150">
							<div class="d-flex flex-column gap-4">
								<div class="d-flex align-items-start gap-3" style="background:#fff; border-radius:6px; padding:1.25rem 1.5rem;">
									<i class="fas fa-robot text-color-primary text-5 flex-shrink-0 mt-1"></i>
									<div>
										<?php if ($lang === 'en'): ?>
										<p class="font-weight-semibold text-color-dark text-4 mb-1">Intelligent automation</p>
										<p class="text-color-default text-3 mb-0">Repetitive tasks solved by systems that learn and adapt.</p>
										<?php else: ?>
										<p class="font-weight-semibold text-color-dark text-4 mb-1">Automatización inteligente</p>
										<p class="text-color-default text-3 mb-0">Tareas repetitivas resueltas por sistemas que aprenden y se adaptan.</p>
										<?php endif; ?>
									</div>
								</div>
								<div class="d-flex align-items-start gap-3" style="background:#fff; border-radius:6px; padding:1.25rem 1.5rem;">
									<i class="fas fa-brain text-color-primary text-5 flex-shrink-0 mt-1"></i>
									<div>
										<?php if ($lang === 'en'): ?>
										<p class="font-weight-semibold text-color-dark text-4 mb-1">Informed decisions</p>
										<p class="text-color-default text-3 mb-0">AI that organizes information and helps the team decide better and faster.</p>
										<?php else: ?>
										<p class="font-weight-semibold text-color-dark text-4 mb-1">Decisiones informadas</p>
										<p class="text-color-default text-3 mb-0">IA que organiza información y apoya al equipo a decidir mejor y más rápido.</p>
										<?php endif; ?>
									</div>
								</div>
								<div class="d-flex align-items-start gap-3" style="background:#fff; border-radius:6px; padding:1.25rem 1.5rem;">
									<i class="fas fa-bolt text-color-primary text-5 flex-shrink-0 mt-1"></i>
									<div>
										<?php if ($lang === 'en'): ?>
										<p class="font-weight-semibold text-color-dark text-4 mb-1">Operational efficiency</p>
										<p class="text-color-default text-3 mb-0">More agile processes, reduced costs and less friction day to day.</p>
										<?php else: ?>
										<p class="font-weight-semibold text-color-dark text-4 mb-1">Eficiencia operativa</p>
										<p class="text-color-default text-3 mb-0">Procesos más ágiles, costos reducidos y menos fricción en el día a día.</p>
										<?php endif; ?>
									</div>
								</div>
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
							<p class="text-color-primary text-3 font-weight-semibold text-uppercase mb-3">Our philosophy</p>
							<h2 class="font-weight-normal text-7 mb-4">
								Custom technology to solve <strong class="font-weight-extra-bold">real problems.</strong>
							</h2>
							<p class="text-4 text-color-default line-height-7 mb-5">
								Rather than selling closed products for clients to adapt to, at Agilidad Digital we build what each company needs. That is our way of understanding technology: a custom tool to solve real problems, with a focus on business, execution capacity and <span class="alternative-font">concrete results.</span>
							</p>
							<a href="contacto.php" class="btn btn-primary btn-lg font-weight-semibold px-5 py-3">Let's talk about your project</a>
							<?php else: ?>
							<p class="text-color-primary text-3 font-weight-semibold text-uppercase mb-3">Nuestra filosofía</p>
							<h2 class="font-weight-normal text-7 mb-4">
								Tecnología a medida para resolver <strong class="font-weight-extra-bold">problemas reales.</strong>
							</h2>
							<p class="text-4 text-color-default line-height-7 mb-5">
								Más que vender productos cerrados para que el cliente se adapte a ellos, en Agilidad Digital construimos lo que cada empresa necesita. Esa es nuestra forma de entender la tecnología: una herramienta a medida para resolver problemas reales, con foco en negocio, capacidad de ejecución y <span class="alternative-font">resultados concretos.</span>
							</p>
							<a href="contacto.php" class="btn btn-primary btn-lg font-weight-semibold px-5 py-3">Hablemos sobre tu proyecto</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>

		</div><!-- //.main -->

<?php require 'includes/footer.php'; ?>
