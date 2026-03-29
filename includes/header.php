<?php
// includes/header.php
// Variables expected from the calling page:
//   $activePage : string — 'home'|'about'|'methodology'|'how'|'services'|'insights'|'contact'
//   $assetBase  : string — '' for root pages, '../' for subfolder pages (default: '')
//   $t          : array  — loaded by includes/lang.php
//   $lang       : string — 'es'|'en'
$assetBase = (isset($assetBase) && !empty($assetBase)) ? $assetBase : '';
$pages = [
    'home'        => ['file' => 'index.php',              'label' => $t['nav_home']],
    'about'       => ['file' => 'nosotros.php',           'label' => $t['nav_about']],
    'methodology' => ['file' => 'metodologia.php',        'label' => $t['nav_methodology']],
    'how'         => ['file' => 'como-te-ayudamos.php',   'label' => $t['nav_how']],
    'services'    => ['file' => 'servicios.php',          'label' => $t['nav_services']],
    'insights'    => ['file' => 'insights.php',           'label' => $t['nav_insights']],
    'contact'     => ['file' => 'contacto.php',           'label' => $t['nav_contact']],
];
$navIcons = [
    'home'        => 'fa-home',
    'about'       => 'fa-users',
    'methodology' => 'fa-route',
    'how'         => 'fa-hands-helping',
    'services'    => 'fa-th-large',
    'insights'    => 'fa-lightbulb',
    'contact'     => 'fa-comment-dots',
];
// SEO — canonical and hreflang base URLs
$baseUrl = 'https://agilidaddigital.com/';
if (!isset($canonicalUrl)) {
    $currentPath  = ltrim($_SERVER['PHP_SELF'], '/');
    $canonicalUrl = ($currentPath === 'index.php') ? $baseUrl : $baseUrl . $currentPath;
}
$hrefEs = $canonicalUrl . '?lang=es';
$hrefEn = $canonicalUrl . '?lang=en';
?>
<!DOCTYPE html>
<html lang="<?= $t['lang_html'] ?>" class="light">
<head>
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-YBJ6KLCT6S"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'G-YBJ6KLCT6S', {
		'language': '<?= $lang ?>'
	  });
	</script>

	<!-- Basic -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">

	<title><?= $pageTitle ?? 'Agilidad Digital' ?></title>
	<meta name="description" content="<?= $pageDesc ?? '' ?>">
	<meta name="keywords" content="digital transformation, agile development, IT consulting, software development, agile, scrum, LATAM">
	<meta name="author" content="Agilidad Digital">

	<!-- Canonical -->
	<link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">

	<!-- hreflang for bilingual SEO -->
	<link rel="alternate" hreflang="es" href="<?= htmlspecialchars($hrefEs) ?>">
	<link rel="alternate" hreflang="en" href="<?= htmlspecialchars($hrefEn) ?>">
	<link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($hrefEs) ?>">

	<!-- Open Graph -->
	<meta property="og:title" content="<?= $pageTitle ?? 'Agilidad Digital' ?>">
	<meta property="og:description" content="<?= $pageDesc ?? '' ?>">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">

	<!-- Structured Data -->
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "Organization",
		"name": "Agilidad Digital",
		"url": "https://agilidaddigital.com/",
		"description": "Firma boutique de consultoría tecnológica para PyMEs enfocada en procesos, integración, nube, automatización e inteligencia artificial aplicada."
	}
	</script>

	<!-- Web Fonts -->
	<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400&family=Lora:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

	<!-- Vendor CSS -->
	<link rel="stylesheet" href="<?= $assetBase ?>vendor/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?= $assetBase ?>vendor/fontawesome-free/css/all.min.css">
	<link rel="stylesheet" href="<?= $assetBase ?>vendor/animate/animate.compat.css">
	<link rel="stylesheet" href="<?= $assetBase ?>vendor/simple-line-icons/css/simple-line-icons.min.css">
	<link rel="stylesheet" href="<?= $assetBase ?>vendor/owl.carousel/assets/owl.carousel.min.css">
	<link rel="stylesheet" href="<?= $assetBase ?>vendor/owl.carousel/assets/owl.theme.default.min.css">
	<link rel="stylesheet" href="<?= $assetBase ?>vendor/magnific-popup/magnific-popup.min.css">

	<!-- Theme CSS -->
	<link rel="stylesheet" href="<?= $assetBase ?>theme-css/theme.css">
	<link rel="stylesheet" href="<?= $assetBase ?>theme-css/theme-elements.css">
	<link rel="stylesheet" href="<?= $assetBase ?>theme-css/theme-blog.css">
	<link rel="stylesheet" href="<?= $assetBase ?>theme-css/theme-shop.css">

	<!-- Demo CSS -->
	<link rel="stylesheet" href="<?= $assetBase ?>theme-css/demos/demo-digital-agency-2.css">

	<!-- Skin CSS -->
	<link rel="stylesheet" href="<?= $assetBase ?>theme-css/skins/skin-digital-agency-2.css">
	<link rel="stylesheet" href="<?= $assetBase ?>theme-css/skins/default.css">

	<!-- Site Custom CSS -->
	<link rel="stylesheet" href="<?= $assetBase ?>css/custom.css">

	<style>
		/* Language switcher */
		.lang-switcher { display:flex; align-items:center; gap:4px; margin-left:1rem; }
		.lang-switcher a {
			font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px;
			padding:2px 7px; border-radius:3px; text-decoration:none; transition:all 0.2s;
		}
		.lang-switcher a.active {
			background:#0088CC; color:#fff;
		}
		.lang-switcher a:not(.active) {
			color: #777; border: 1px solid #ccc;
		}
		.lang-switcher a:not(.active):hover {
			color: #0088CC; border-color: #0088CC;
		}
	</style>

</head>
<body>

<div class="body">

	<!-- ================================================================
	     HEADER
	     ================================================================ -->
	<header id="header"
		class="header-effect-shrink"
		data-plugin-options="{'stickyEnabled': true, 'stickyEffect': 'shrink', 'stickyEnableOnBoxed': true, 'stickyEnableOnMobile': false, 'stickyChangeLogo': false, 'stickyStartAt': 120, 'stickyHeaderContainerHeight': 70}">
		<div class="header-body border-top-0">

			<!-- Top bar -->
			<div class="header-top">
				<div class="container">
					<div class="header-row py-2">
						<div class="header-column justify-content-end">
							<div class="header-row align-items-center">
								<span class="ws-nowrap text-3 me-3"><i class="fas fa-phone me-1"></i> +(506) 8845 7225</span>
								<ul class="header-social-icons social-icons social-icons-clean mb-0">
									<li class="social-icons-linkedin"><a href="https://www.linkedin.com/in/jonathan-vargas-villegas/" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
								<!-- Language switcher -->
								<div class="lang-switcher">
									<a href="<?= lang_switch_url('es') ?>" class="<?= $lang === 'es' ? 'active' : '' ?>">ES</a>
									<a href="<?= lang_switch_url('en') ?>" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Main nav -->
			<div class="header-container container">
				<div class="header-row">

					<div class="header-column">
						<div class="header-row">
							<div class="header-logo">
								<a href="<?= $assetBase ?>index.php">
									<span class="ad-logo-text">Agilidad <span class="text-color-primary">Digital</span></span>
								</a>
							</div>
						</div>
					</div>

					<div class="header-column justify-content-end">
						<div class="header-row">
							<div class="header-nav header-nav-line header-nav-top-line header-nav-top-line-with-border order-2 order-lg-1">
								<div class="header-nav-main header-nav-main-square header-nav-main-effect-2 header-nav-main-sub-effect-1">
									<nav class="collapse">
										<ul class="nav nav-pills" id="mainNav">
											<?php foreach ($pages as $key => $page): ?>
											<li>
												<a class="dropdown-item<?= $activePage === $key ? ' active' : '' ?>" href="<?= $assetBase . $page['file'] ?>">
													<i class="fas <?= $navIcons[$key] ?> me-1"></i> <?= $page['label'] ?>
												</a>
											</li>
											<?php endforeach; ?>
										</ul>
									</nav>
								</div>
								<button class="btn header-btn-collapse-nav" data-bs-toggle="collapse" data-bs-target=".header-nav-main nav">
									<i class="fas fa-bars"></i>
								</button>
							</div>
						</div>
					</div>

				</div>
			</div>

		</div>
	</header>

	<div role="main" class="main">
