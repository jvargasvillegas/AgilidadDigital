<?php
// =============================================================
//  Agilidad Digital — Article Layout Template
//  Required variables from the calling article file:
//    $article        — array from _articles.php registry entry
//    $toc            — array of ['anchor' => '#id', 'label' => 'Section title']
//    $articleContent — string: rendered HTML (use ob_start / ob_get_clean)
//    $lang           — set by lang.php
//    $t              — set by lang.php
// =============================================================
<?php // _layout.php is included after header.php has already opened <div role="main" class="main"> ?>

		<!-- ================================================================
		     PAGE HEADER
		     ================================================================ -->
		<section class="page-header page-header-classic page-header-md">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<ul class="breadcrumb">
							<li><a href="../index.php"><?= $t['breadcrumb_home'] ?></a></li>
							<li><a href="../insights.php"><?= $t['insights_breadcrumb'] ?></a></li>
							<li class="active"><?= htmlspecialchars($lang === 'en' ? $article['category_en'] : $article['category_es']) ?></li>
						</ul>
					</div>
				</div>
				<div class="row align-items-end">
					<div class="col-lg-9">
						<div class="mb-3">
							<span style="background:rgba(0,136,204,0.15);color:#0088CC;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;padding:3px 12px;border-radius:20px;">
								<?= htmlspecialchars($lang === 'en' ? $article['category_en'] : $article['category_es']) ?>
							</span>
						</div>
						<h1 class="font-weight-bold text-8 mb-3" style="line-height:1.2;">
							<?= htmlspecialchars($lang === 'en' ? $article['title_en'] : $article['title_es']) ?>
						</h1>
						<div class="d-flex align-items-center gap-4 flex-wrap" style="font-size:0.85rem;color:rgba(255,255,255,0.6);">
							<span><i class="fas fa-user-circle me-2" style="color:#0088CC;"></i><?= $t['insights_author_about'] ?>: <strong style="color:rgba(255,255,255,0.85);">Jonathan Vargas</strong></span>
							<span><i class="fas fa-calendar-alt me-2" style="color:#0088CC;"></i><?= $t['insights_posted'] ?>: <strong style="color:rgba(255,255,255,0.85);"><?= $lang === 'en' ? $article['date_en'] : $article['date_es'] ?></strong></span>
							<span><i class="fas fa-clock me-2" style="color:#0088CC;"></i><strong style="color:rgba(255,255,255,0.85);"><?= $article['read_min'] ?> <?= $t['insights_min_read'] ?></strong></span>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- ================================================================
		     ARTICLE BODY
		     ================================================================ -->
		<section class="section bg-color-light border-0 m-0 pt-5 pb-0">
			<div class="container">
				<div class="row justify-content-center">

					<!-- ── Main Content Column ───────────────────── -->
					<div class="col-lg-8 col-xl-7">

						<!-- Back link -->
						<a href="../insights.php" class="d-inline-flex align-items-center gap-2 mb-4" style="color:#0088CC;text-decoration:none;font-size:0.85rem;font-weight:600;">
							<i class="fas fa-arrow-left" style="font-size:0.75rem;"></i>
							<?= $t['insights_back'] ?>
						</a>

						<!-- Table of Contents -->
						<?php if (!empty($toc)): ?>
						<div class="mb-5 p-4" style="background:#f8fafb;border-left:4px solid #0088CC;border-radius:0 6px 6px 0;">
							<p class="font-weight-bold text-color-dark text-3 text-uppercase letter-spacing-2 mb-3" style="margin:0 0 0.75rem;">
								<i class="fas fa-list-ul me-2" style="color:#0088CC;"></i><?= $t['insights_toc_title'] ?>
							</p>
							<ol class="mb-0" style="padding-left:1.25rem;display:flex;flex-direction:column;gap:0.4rem;">
								<?php foreach ($toc as $i => $item): ?>
								<li style="font-size:0.875rem;">
									<a href="<?= htmlspecialchars($item['anchor']) ?>" style="color:#0088CC;text-decoration:none;font-weight:500;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
										<?= htmlspecialchars($item['label']) ?>
									</a>
								</li>
								<?php endforeach; ?>
							</ol>
						</div>
						<?php endif; ?>

						<!-- Article content injected here -->
						<div class="article-content" style="font-size:1rem;line-height:1.85;color:#444;">
							<?= $articleContent ?>
						</div>

					</div>

					<!-- ── Sidebar (sticky TOC on desktop) ─────────── -->
					<div class="col-lg-3 col-xl-3 offset-xl-1 d-none d-lg-block">
						<div style="position:sticky;top:100px;">

							<?php if (!empty($toc)): ?>
							<div class="p-4 mb-4" style="background:#fff;border-radius:8px;box-shadow:0 2px 16px rgba(0,0,0,0.07);">
								<p class="font-weight-bold text-color-dark text-2 text-uppercase letter-spacing-2 mb-3" style="color:#0088CC;">
									<?= $t['insights_toc_title'] ?>
								</p>
								<nav>
									<?php foreach ($toc as $i => $item): ?>
									<a href="<?= htmlspecialchars($item['anchor']) ?>"
									   class="d-block mb-2"
									   style="font-size:0.8rem;color:#666;text-decoration:none;padding:4px 0;border-bottom:1px solid #f0f0f0;line-height:1.4;"
									   onmouseover="this.style.color='#0088CC'" onmouseout="this.style.color='#666'">
										<?= htmlspecialchars($item['label']) ?>
									</a>
									<?php endforeach; ?>
								</nav>
							</div>
							<?php endif; ?>

							<!-- Sidebar CTA card -->
							<div class="p-4 text-center" style="background:#0088CC;border-radius:8px;box-shadow:0 4px 20px rgba(0,136,204,0.3);">
								<i class="fas fa-comments" style="color:rgba(255,255,255,0.8);font-size:1.6rem;margin-bottom:0.75rem;display:block;"></i>
								<?php if ($lang === 'en'): ?>
								<p class="font-weight-bold text-color-light text-4 mb-2">Have questions about your case?</p>
								<p class="mb-3" style="color:rgba(255,255,255,0.75);font-size:0.82rem;">Let's talk about how these principles apply to your company.</p>
								<a href="../contacto.php" class="btn btn-light btn-sm font-weight-semibold px-3 py-2" style="font-size:0.8rem;">Contact Us</a>
								<?php else: ?>
								<p class="font-weight-bold text-color-light text-4 mb-2">¿Preguntas sobre tu caso?</p>
								<p class="mb-3" style="color:rgba(255,255,255,0.75);font-size:0.82rem;">Conversemos sobre cómo estos principios aplican a tu empresa.</p>
								<a href="../contacto.php" class="btn btn-light btn-sm font-weight-semibold px-3 py-2" style="font-size:0.8rem;">Conversemos</a>
								<?php endif; ?>
							</div>

						</div>
					</div>

				</div>
			</div>
		</section>

		<!-- ================================================================
		     LEAD MAGNET BANNER
		     ================================================================ -->
		<section class="section border-0 m-0 py-5" style="background:linear-gradient(135deg,#f0f8ff 0%,#e8f4fd 100%);">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-lg-8">
						<div class="d-flex align-items-center gap-4 p-4 p-lg-5 flex-column flex-md-row text-center text-md-start"
						     style="background:#fff;border-radius:10px;box-shadow:0 4px 24px rgba(0,136,204,0.12);border-top:4px solid #0088CC;">
							<div style="width:60px;height:60px;border-radius:50%;background:rgba(0,136,204,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;margin:0 auto;">
								<i class="fas fa-file-download" style="color:#0088CC;font-size:1.4rem;"></i>
							</div>
							<div class="flex-grow-1">
								<h4 class="font-weight-bold text-color-dark text-5 mb-2"><?= $t['insights_lead_title'] ?></h4>
								<p class="text-color-default text-3 mb-3"><?= $t['insights_lead_sub'] ?></p>
								<a href="../contacto.php?ref=guia-diagnostico"
								   class="btn btn-primary font-weight-semibold px-4 py-2">
									<i class="fas fa-download me-2"></i><?= $t['insights_lead_btn'] ?>
								</a>
								<p class="mt-2 mb-0" style="font-size:0.75rem;color:#999;">
									<?php if ($lang === 'en'): ?>Free, no spam, no commitment.<?php else: ?>Gratis, sin spam, sin compromiso.<?php endif; ?>
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- ================================================================
		     AUTHOR BIO
		     ================================================================ -->
		<section class="section bg-color-grey border-0 m-0 py-5">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-lg-8 col-xl-7">
						<div class="d-flex align-items-start gap-4 p-4 p-lg-5"
						     style="background:#fff;border-radius:10px;box-shadow:0 4px 20px rgba(0,0,0,0.07);border-left:4px solid #0088CC;">
							<div style="width:68px;height:68px;border-radius:50%;background:#0088CC;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
								<i class="fas fa-user-tie" style="color:#fff;font-size:1.5rem;"></i>
							</div>
							<div>
								<p class="text-color-primary font-weight-bold text-2 text-uppercase letter-spacing-2 mb-1"><?= $t['insights_author_about'] ?></p>
								<h4 class="font-weight-bold text-color-dark text-5 mb-2">Jonathan Vargas Villegas</h4>
								<?php if ($lang === 'en'): ?>
								<p class="text-color-default text-3 mb-3">MBA & Software Architect. Specialist in technology sovereignty, cloud strategy, and digital transformation for SMBs across LATAM and the USA. Founder of Agilidad Digital.</p>
								<?php else: ?>
								<p class="text-color-default text-3 mb-3">MBA & Software Architect. Especialista en soberanía tecnológica, estrategia cloud y transformación digital para PyMEs en LATAM y EE.UU. Fundador de Agilidad Digital.</p>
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
		     ARTICLE CTA
		     ================================================================ -->
		<section class="call-to-action call-to-action-strong-grey content-align-center call-to-action-in-footer">
			<div class="container py-5">
				<div class="row py-3">
					<div class="col-md-9">
						<div class="call-to-action-content">
							<?php if ($lang === 'en'): ?>
							<h2 class="font-weight-normal text-7 mb-0"><?= $t['insights_cta_title'] ?></h2>
							<p class="mb-0"><?= $t['insights_cta_sub'] ?></p>
							<?php else: ?>
							<h2 class="font-weight-normal text-7 mb-0"><?= $t['insights_cta_title'] ?></h2>
							<p class="mb-0"><?= $t['insights_cta_sub'] ?></p>
							<?php endif; ?>
						</div>
					</div>
					<div class="col-md-3">
						<div class="call-to-action-btn">
							<a href="../contacto.php" class="btn btn-dark btn-lg text-3 font-weight-semibold px-4 py-3 mt-5"><?= $t['btn_talk'] ?></a>
						</div>
					</div>
				</div>
			</div>
		</section>

		<?php // Closing </div><!-- //.main --> is handled by footer.php ?>
