<?php
require_once 'includes/lang.php';
require_once 'insights/_articles.php';
$activePage = 'insights';
$pageTitle  = $t['insights_title'];
$pageDesc   = $t['insights_meta_desc'];
require 'includes/header.php';
?>

		<!-- ================================================================
		     PAGE HEADER
		     ================================================================ -->
		<section class="page-header page-header-classic page-header-md">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<ul class="breadcrumb">
							<li><a href="index.php"><?= $t['breadcrumb_home'] ?></a></li>
							<li class="active"><?= $t['insights_breadcrumb'] ?></li>
						</ul>
					</div>
				</div>
				<div class="row align-items-center">
					<div class="col-lg-8">
						<span class="text-color-primary font-weight-bold text-2 text-uppercase letter-spacing-2 d-block mb-2"><?= $t['insights_label'] ?></span>
						<h1 class="font-weight-bold text-8 mb-3"><?= $t['insights_page_header'] ?></h1>
						<p style="color:rgba(255,255,255,0.7);font-size:1.05rem;line-height:1.7;max-width:560px;"><?= $t['insights_hero_sub'] ?></p>
					</div>
				</div>
			</div>
		</section>

		<!-- ================================================================
		     ARTICLES GRID
		     ================================================================ -->
		<section class="section bg-color-grey border-0 m-0 py-5">
			<div class="container py-4">

				<?php
				$published = array_filter($articles, fn($a) => $a['published'] === true);
				?>

				<?php if (empty($published)): ?>
				<!-- Empty state -->
				<div class="row justify-content-center">
					<div class="col-lg-6 text-center py-5 appear-animation" data-appear-animation="fadeInUpShorter">
						<div style="width:80px;height:80px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
							<i class="fas fa-pen-nib" style="color:#0088CC;font-size:1.8rem;"></i>
						</div>
						<h3 class="font-weight-bold text-color-dark text-6 mb-3"><?= $t['insights_hero_title'] ?></h3>
						<p class="text-color-default text-4 mb-4"><?= $t['insights_no_articles'] ?></p>
						<a href="contacto.php" class="btn btn-primary font-weight-semibold px-4 py-3"><?= $t['btn_talk'] ?></a>
					</div>
				</div>

				<?php else: ?>
				<!-- Articles grid -->
				<div class="row justify-content-center mb-4 appear-animation" data-appear-animation="fadeInUpShorter">
					<div class="col-lg-7 text-center">
						<h2 class="font-weight-bold text-7 mb-2"><?= $t['insights_hero_title'] ?></h2>
						<p class="text-color-default text-4"><?= $t['insights_hero_sub'] ?></p>
					</div>
				</div>
				<div class="row gy-4">
					<?php foreach ($published as $article): ?>
					<div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="100">
						<a href="<?= htmlspecialchars($article['file']) ?>" style="text-decoration:none;" class="d-block h-100">
							<div class="h-100 p-4" style="background:#fff;border-radius:8px;box-shadow:0 2px 16px rgba(0,0,0,0.07);transition:transform 0.2s,box-shadow 0.2s;"
							     onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 10px 30px rgba(0,136,204,0.15)'"
							     onmouseout="this.style.transform='';this.style.boxShadow='0 2px 16px rgba(0,0,0,0.07)'">
								<div class="mb-3">
									<span style="background:rgba(0,136,204,0.1);color:#0088CC;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;padding:3px 10px;border-radius:20px;">
										<?= htmlspecialchars($lang === 'en' ? $article['category_en'] : $article['category_es']) ?>
									</span>
								</div>
								<h3 class="font-weight-bold text-color-dark text-5 mb-3" style="line-height:1.35;">
									<?= htmlspecialchars($lang === 'en' ? $article['title_en'] : $article['title_es']) ?>
								</h3>
								<p class="text-color-default text-3 mb-4" style="line-height:1.7;">
									<?= htmlspecialchars($lang === 'en' ? $article['excerpt_en'] : $article['excerpt_es']) ?>
								</p>
								<div class="d-flex align-items-center justify-content-between" style="border-top:1px solid #f0f0f0;padding-top:0.75rem;">
									<small class="text-color-default" style="font-size:0.78rem;">
										<?= $t['insights_posted'] ?>: <?= $lang === 'en' ? $article['date_en'] : $article['date_es'] ?>
									</small>
									<small style="color:#0088CC;font-weight:600;font-size:0.78rem;">
										<?= $article['read_min'] ?> <?= $t['insights_min_read'] ?>
									</small>
								</div>
							</div>
						</a>
					</div>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>

			</div>
		</section>

		<!-- ================================================================
		     AUTHOR BIO
		     ================================================================ -->
		<section class="section bg-color-light border-0 m-0 py-5">
			<div class="container py-3">
				<div class="row justify-content-center">
					<div class="col-lg-8 appear-animation" data-appear-animation="fadeInUpShorter">
						<div class="d-flex align-items-start gap-4 p-4 p-lg-5" style="background:#fff;border-radius:10px;box-shadow:0 4px 20px rgba(0,0,0,0.07);border-left:4px solid #0088CC;">
							<div style="width:68px;height:68px;border-radius:50%;background:#0088CC;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
								<i class="fas fa-user-tie" style="color:#fff;font-size:1.5rem;"></i>
							</div>
							<div>
								<p class="text-color-primary font-weight-bold text-2 text-uppercase letter-spacing-2 mb-1"><?= $t['insights_author_about'] ?></p>
								<h4 class="font-weight-bold text-color-dark text-5 mb-2">Jonathan Vargas Villegas</h4>
								<?php if ($lang === 'en'): ?>
								<p class="text-color-default text-3 mb-3">MBA &amp; Software Architect. Specialist in technology sovereignty, cloud strategy, and digital transformation for SMBs across LATAM and the USA. Founder of Agilidad Digital.</p>
								<?php else: ?>
								<p class="text-color-default text-3 mb-3">MBA &amp; Software Architect. Especialista en soberanía tecnológica, estrategia cloud y transformación digital para PyMEs en LATAM y EE.UU. Fundador de Agilidad Digital.</p>
								<?php endif; ?>
								<a href="https://www.linkedin.com/in/jonathan-vargas-villegas/" target="_blank"
								   style="display:inline-flex;align-items:center;gap:6px;color:#0088CC;text-decoration:none;font-weight:600;font-size:0.875rem;">
									<i class="fab fa-linkedin-in"></i> LinkedIn
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- ================================================================
		     CTA
		     ================================================================ -->
		<section class="call-to-action call-to-action-strong-grey content-align-center call-to-action-in-footer">
			<div class="container py-5">
				<div class="row py-3">
					<div class="col-md-9">
						<div class="call-to-action-content">
							<?php if ($lang === 'en'): ?>
							<h2 class="font-weight-normal text-7 mb-0">Ready to apply these principles to your <strong>operation?</strong></h2>
							<p class="mb-0">Let's talk about your specific case.</p>
							<?php else: ?>
							<h2 class="font-weight-normal text-7 mb-0">¿Listo para aplicar estos principios en tu <strong>operación?</strong></h2>
							<p class="mb-0">Conversemos sobre tu caso específico.</p>
							<?php endif; ?>
						</div>
					</div>
					<div class="col-md-3">
						<div class="call-to-action-btn">
							<a href="contacto.php" class="btn btn-dark btn-lg text-3 font-weight-semibold px-4 py-3 mt-5"><?= $t['btn_talk'] ?></a>
						</div>
					</div>
				</div>
			</div>
		</section>

	</div><!-- //.main -->

<?php require 'includes/footer.php'; ?>
