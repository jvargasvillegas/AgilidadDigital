<?php
// =============================================================
//  Article: Soberanía Tecnológica — 11 Preguntas
//  Slug: soberania-tecnologica
// =============================================================
$assetBase = '../';
require_once '../includes/lang.php';
require_once '_articles.php';

// Find this article in the registry
$slug    = 'soberania-tecnologica';
$article = null;
foreach ($articles as $a) { if ($a['slug'] === $slug) { $article = $a; break; } }
if (!$article) { header('Location: ../insights.php'); exit; }

$activePage   = 'insights';
$pageTitle    = ($lang === 'en')
    ? $article['title_en'] . ' | Agilidad Digital'
    : $article['title_es'] . ' | Agilidad Digital';
$pageDesc     = ($lang === 'en') ? $article['excerpt_en'] : $article['excerpt_es'];
$canonicalUrl = 'https://agilidaddigital.com/insights/soberania-tecnologica.php';

require '../includes/header.php';

// ── Table of Contents ──────────────────────────────────────
// Update these anchors to match your actual section IDs once content is added
$toc = ($lang === 'en') ? [
    ['anchor' => '#intro',          'label' => 'Introduction'],
] : [
    ['anchor' => '#intro',          'label' => 'Introducción'],
];

// ── Article Content ────────────────────────────────────────
ob_start();
?>

<!-- PLACEHOLDER — Replace with full article content -->
<div id="intro" style="padding:3rem 0;text-align:center;">
    <i class="fas fa-pen-nib" style="font-size:2.5rem;color:#0088CC;margin-bottom:1rem;display:block;opacity:0.6;"></i>
    <?php if ($lang === 'en'): ?>
    <p style="font-size:1.1rem;color:#666;">Article content coming soon.</p>
    <?php else: ?>
    <p style="font-size:1.1rem;color:#666;">Contenido del artículo en preparación.</p>
    <?php endif; ?>
</div>

<?php
$articleContent = ob_get_clean();

require '_layout.php';

require '../includes/footer.php';
?>
