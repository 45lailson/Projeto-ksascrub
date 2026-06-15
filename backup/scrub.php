<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$slug = get_string('slug');
$scrub = public_scrub_by_slug($pdo, $slug);
if ($scrub === null) {
    http_response_code(404);
    exit('Scrub não encontrado.');
}
$images = $scrub['images'];
$urls = [];
foreach ($images as $image) {
    $urls[] = image_url((string) $image['filename']);
}
$gallery = json_encode($urls, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '[]';
$pageTitle = $scrub['name'] . ' | ' . setting($pdo, 'site_name', APP_NAME);
require_once __DIR__ . '/includes/site_header.php';
?>
<main class="detail-page section-space">
    <div class="container">
        <a class="fw-bold text-decoration-none d-inline-flex gap-1 align-items-center" href="<?= e(base_url('#catalogo')) ?>"><?= ui_icon('chevron-left') ?> Voltar ao catálogo</a>
        <div class="row g-5 mt-1 align-items-start">
            <div class="col-lg-6">
                <?php if ($images !== []): ?>
                    <button class="border-0 bg-transparent p-0 w-100" id="detailMainTrigger" type="button" data-gallery="<?= e($gallery) ?>" data-index="0" data-title="<?= e($scrub['name']) ?>" aria-label="Ampliar imagem principal">
                        <img class="detail-main-image" id="detailMainImage" src="<?= e(image_url((string) $images[0]['filename'])) ?>" alt="<?= e($scrub['name']) ?>">
                    </button>
                    <div class="d-flex flex-wrap gap-2 mt-3" aria-label="Miniaturas das fotos">
                        <?php foreach ($images as $index => $image): ?>
                            <button class="detail-thumb <?= $index === 0 ? 'active' : '' ?>" type="button" data-detail-image="<?= e(image_url((string) $image['filename'])) ?>" data-detail-index="<?= $index ?>" aria-label="Visualizar foto <?= $index + 1 ?>">
                                <img src="<?= e(image_url((string) $image['filename'])) ?>" alt="Detalhe <?= $index + 1 ?> de <?= e($scrub['name']) ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="detail-main-image scrub-placeholder"><?= ui_icon('image') ?></div>
                <?php endif; ?>
            </div>
            <div class="col-lg-6">
                <div class="detail-panel">
                    <?php if ((int) $scrub['featured'] === 1): ?><span class="badge badge-soft rounded-pill">Destaque</span><?php endif; ?>
                    <h1 class="display-5 fw-bold mt-3"><?= e($scrub['name']) ?></h1>
                    <p class="text-secondary fs-5">◉ <?= e($scrub['color_name']) ?></p>
                    <p class="text-secondary lh-lg"><?= nl2br(e($scrub['description'])) ?></p>
                    <div class="detail-material"><span class="detail-material-icon"><?= ui_icon('check') ?></span><span><strong>Material</strong><span class="d-block text-secondary mt-1"><?= e($scrub['material']) ?></span></span></div>
                    <a class="btn btn-brand btn-lg rounded-pill px-4 mt-4" href="<?= e(whatsapp_url($pdo, 'Olá! Gostaria de saber mais sobre o ' . $scrub['name'] . '.')) ?>" target="_blank" rel="noopener"><?= ui_icon('whatsapp') ?> Consultar pelo WhatsApp</a>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
