<?php // includes/footer.php
$assetBase = $assetBase ?? ''; ?>

	</div><!-- //.main -->

	<!-- ================================================================
	     FOOTER
	     ================================================================ -->
	<footer id="footer" class="mt-0">
		<div class="container py-5">

			<div class="row justify-content-between gy-5 pt-4">

				<!-- Brand -->
				<div class="col-sm-12 col-lg-5">
					<div class="mb-4">
						<a href="<?= $assetBase ?>index.php" style="text-decoration:none;">
							<span style="font-family:'Poppins',sans-serif;font-size:1.45rem;font-weight:800;color:#fff;letter-spacing:-0.5px;">Agilidad <span style="color:#0088CC;">Digital</span></span>
						</a>
					</div>
					<p style="color:rgba(255,255,255,0.45);font-size:0.9rem;line-height:1.8;max-width:340px;margin-bottom:1.75rem;">
						<?= $t['footer_tagline'] ?>
					</p>
					<a href="https://www.linkedin.com/in/jonathan-vargas-villegas/" target="_blank" title="LinkedIn"
					   style="width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,0.07);display:inline-flex;align-items:center;justify-content:center;color:#fff;text-decoration:none;"
					   onmouseover="this.style.background='#0088CC'" onmouseout="this.style.background='rgba(255,255,255,0.07)'">
						<i class="fab fa-linkedin-in" style="font-size:0.85rem;"></i>
					</a>
				</div>

				<!-- Navigation -->
				<div class="col-sm-6 col-lg-3">
					<h6 style="color:#fff;font-weight:700;font-size:0.75rem;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:1.25rem;"><?= $t['footer_nav_label'] ?></h6>
					<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:0.65rem;">
						<li><a href="<?= $assetBase ?>nosotros.php"           style="color:rgba(255,255,255,0.45);font-size:0.875rem;text-decoration:none;" onmouseover="this.style.color='#0088CC'" onmouseout="this.style.color='rgba(255,255,255,0.45)'"><?= $t['nav_about'] ?></a></li>
						<li><a href="<?= $assetBase ?>metodologia.php"        style="color:rgba(255,255,255,0.45);font-size:0.875rem;text-decoration:none;" onmouseover="this.style.color='#0088CC'" onmouseout="this.style.color='rgba(255,255,255,0.45)'"><?= $t['nav_methodology'] ?></a></li>
						<li><a href="<?= $assetBase ?>como-te-ayudamos.php"   style="color:rgba(255,255,255,0.45);font-size:0.875rem;text-decoration:none;" onmouseover="this.style.color='#0088CC'" onmouseout="this.style.color='rgba(255,255,255,0.45)'"><?= $t['nav_how'] ?></a></li>
						<li><a href="<?= $assetBase ?>servicios.php"          style="color:rgba(255,255,255,0.45);font-size:0.875rem;text-decoration:none;" onmouseover="this.style.color='#0088CC'" onmouseout="this.style.color='rgba(255,255,255,0.45)'"><?= $t['nav_services'] ?></a></li>
						<li><a href="<?= $assetBase ?>insights.php"           style="color:rgba(255,255,255,0.45);font-size:0.875rem;text-decoration:none;" onmouseover="this.style.color='#0088CC'" onmouseout="this.style.color='rgba(255,255,255,0.45)'"><?= $t['nav_insights'] ?></a></li>
						<li><a href="<?= $assetBase ?>contacto.php"           style="color:rgba(255,255,255,0.45);font-size:0.875rem;text-decoration:none;" onmouseover="this.style.color='#0088CC'" onmouseout="this.style.color='rgba(255,255,255,0.45)'"><?= $t['nav_contact'] ?></a></li>
					</ul>
				</div>

				<!-- Contact -->
				<div class="col-sm-6 col-lg-3">
					<h6 style="color:#fff;font-weight:700;font-size:0.75rem;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:1.25rem;"><?= $t['footer_contact_label'] ?></h6>
					<ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:1rem;">
						<li class="d-flex align-items-start gap-3">
							<i class="fas fa-envelope" style="color:#0088CC;margin-top:3px;font-size:0.8rem;flex-shrink:0;"></i>
							<a href="mailto:jonathan@agilidaddigital.com" style="color:rgba(255,255,255,0.45);font-size:0.875rem;text-decoration:none;word-break:break-all;" onmouseover="this.style.color='#0088CC'" onmouseout="this.style.color='rgba(255,255,255,0.45)'">jonathan@agilidaddigital.com</a>
						</li>
						<li class="d-flex align-items-start gap-3">
							<i class="fas fa-phone" style="color:#0088CC;margin-top:3px;font-size:0.8rem;flex-shrink:0;"></i>
							<a href="tel:+50688457225" style="color:rgba(255,255,255,0.45);font-size:0.875rem;text-decoration:none;" onmouseover="this.style.color='#0088CC'" onmouseout="this.style.color='rgba(255,255,255,0.45)'">+(506) 8845 7225</a>
						</li>
						<li class="d-flex align-items-start gap-3">
							<i class="fas fa-map-marker-alt" style="color:#0088CC;margin-top:3px;font-size:0.8rem;flex-shrink:0;"></i>
							<span style="color:rgba(255,255,255,0.45);font-size:0.875rem;"><?= $t['footer_location'] ?></span>
						</li>
					</ul>
				</div>

			</div>

			<hr style="border-color:rgba(255,255,255,0.08);margin:3rem 0 1.5rem;">

			<div class="row align-items-center">
				<div class="col-md-6">
					<p style="color:rgba(255,255,255,0.25);font-size:0.8rem;margin:0;"><?= $t['footer_copy'] ?></p>
				</div>
				<div class="col-md-6 text-md-end mt-3 mt-md-0">
					<a href="#" style="color:rgba(255,255,255,0.25);font-size:0.8rem;text-decoration:none;margin-right:1.25rem;" onmouseover="this.style.color='#0088CC'" onmouseout="this.style.color='rgba(255,255,255,0.25)'"><?= $t['footer_privacy'] ?></a>
					<a href="#" style="color:rgba(255,255,255,0.25);font-size:0.8rem;text-decoration:none;" onmouseover="this.style.color='#0088CC'" onmouseout="this.style.color='rgba(255,255,255,0.25)'"><?= $t['footer_terms'] ?></a>
				</div>
			</div>

		</div>
	</footer>

</div><!-- //.body -->

<script src="<?= $assetBase ?>vendor/plugins/js/plugins.min.js"></script>
<script src="<?= $assetBase ?>theme-js/theme.js"></script>
<script src="<?= $assetBase ?>theme-js/views/view.contact.js"></script>
<script src="<?= $assetBase ?>js/custom.js"></script>
<script src="<?= $assetBase ?>theme-js/theme.init.js"></script>

</body>
</html>
