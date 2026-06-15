<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$scrubs = public_scrubs($pdo);
$colors = [];
foreach ($scrubs as $item) {
    $colors[] = (string) $item['color_name'];
}
$colors = array_values(array_unique($colors));
sort($colors);

$heroTitle = setting($pdo, 'hero_title', 'Scrubs que vestem confiança em cada detalhe.');
$heroText = setting($pdo, 'hero_text', 'Conheça modelos pensados para unir mobilidade, acabamento elegante e praticidade durante todo o dia.');
$instagram = setting($pdo, 'instagram', 'https://www.instagram.com/');
$firstScrub = $scrubs[0] ?? null;
$secondScrub = $scrubs[1] ?? null;
$heroMain = is_array($firstScrub) ? ($firstScrub['images'][0]['filename'] ?? null) : null;
$heroSmall = is_array($secondScrub) ? ($secondScrub['images'][0]['filename'] ?? null) : (is_array($firstScrub) ? ($firstScrub['images'][1]['filename'] ?? null) : null);
$pageTitle = setting($pdo, 'site_name', APP_NAME) . ' | Catálogo de scrubs';
require_once __DIR__ . '/includes/site_header.php';
?>
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7 hero-copy">
                <span class="eyebrow"><?= ui_icon('sparkles') ?> Conforto que acompanha sua rotina</span>
                <h1><?= e($heroTitle) ?></h1>
                <p class="mt-4"><?= e($heroText) ?></p>
                <div class="hero-actions d-flex flex-wrap gap-3 mt-4">
                    <a class="btn btn-brand btn-lg rounded-pill px-4" href="#catalogo"><?= ui_icon('scrub') ?> Ver coleção</a>
                    <a class="btn btn-outline-brand btn-lg rounded-pill px-4" href="<?= e($instagram) ?>" target="_blank" rel="noopener"><?= ui_icon('instagram') ?> Instagram</a>
                </div>
                <div class="hero-mobile-showcase" aria-hidden="true">
                    <?php if (is_string($heroMain)): ?>
                        <img src="<?= e(image_url($heroMain)) ?>" alt="">
                    <?php else: ?>
                        <div class="hero-mobile-placeholder"><?= ui_icon('image') ?></div>
                    <?php endif; ?>
                    <div class="hero-mobile-showcase-copy"><strong>Conforto e presença</strong><span>Modelos pensados para a rotina profissional.</span></div>
                </div>
                <div class="hero-points">
                    <div class="hero-point"><span class="hero-point-icon"><?= ui_icon('sparkles') ?></span><span><strong>Premium</strong><span>Tecidos selecionados</span></span></div>
                    <div class="hero-point"><span class="hero-point-icon"><?= ui_icon('check') ?></span><span><strong>Flexível</strong><span>Liberdade ao vestir</span></span></div>
                    <div class="hero-point"><span class="hero-point-icon"><?= ui_icon('scrub') ?></span><span><strong>Funcional</strong><span>Bolsos no dia a dia</span></span></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-visual">
                    <span class="hero-orbit"></span>
                    <?php if (is_string($heroMain)): ?>
                        <img class="hero-image-main" src="<?= e(image_url($heroMain)) ?>" alt="Scrub em destaque">
                    <?php else: ?>
                        <div class="hero-image-main scrub-placeholder"><?= ui_icon('image') ?></div>
                    <?php endif; ?>
                    <?php if (is_string($heroSmall)): ?>
                        <img class="hero-image-small" src="<?= e(image_url($heroSmall)) ?>" alt="Detalhe de scrub">
                    <?php endif; ?>
                    <div class="hero-badge"><span class="hero-badge-icon"><?= ui_icon('check') ?></span><span><strong>Leve e confortável</strong><span>Para acompanhar seu dia</span></span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-space" id="catalogo">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow"><?= ui_icon('sparkles') ?> Coleção</span>
            <h2>Escolha seu próximo scrub</h2>
            <p>Filtre, navegue pelas páginas e amplie cada imagem para observar melhor o acabamento.</p>
        </div>
        <div class="filter-shell">
            <div class="row g-3 align-items-end filter-box">
                <div class="col-lg-4">
                    <label class="filter-label" for="catalogSearch"><?= ui_icon('search') ?> Buscar modelo</label>
                    <input class="form-control form-control-lg" id="catalogSearch" type="search" placeholder="Ex.: azul petróleo" autocomplete="off">
                </div>
                <div class="col-12 d-lg-none">
                    <button class="btn btn-outline-brand w-100 catalog-filter-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#catalogExtraFilters" aria-controls="catalogExtraFilters" aria-expanded="false">
                        <?= ui_icon('filter') ?> Ajustar filtros
                    </button>
                </div>
                <div class="col-lg-8">
                    <div class="collapse d-lg-block" id="catalogExtraFilters">
                        <div class="row g-3 pt-1 pt-lg-0">
                            <div class="col-6 col-md-3">
                                <label class="filter-label" for="colorFilter"><?= ui_icon('filter') ?> Cor</label>
                                <select class="form-select" id="colorFilter">
                                    <option value="">Todas</option>
                                    <?php foreach ($colors as $color): ?><option value="<?= e($color) ?>"><?= e($color) ?></option><?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="filter-label" for="featuredFilter"><?= ui_icon('sparkles') ?> Destaque</label>
                                <select class="form-select" id="featuredFilter">
                                    <option value="">Todos</option>
                                    <option value="1">Somente destaques</option>
                                </select>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="filter-label" for="sortFilter"><?= ui_icon('settings') ?> Ordenar</label>
                                <select class="form-select" id="sortFilter">
                                    <option value="featured">Destaques primeiro</option>
                                    <option value="az">Nome A–Z</option>
                                    <option value="za">Nome Z–A</option>
                                </select>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="filter-label" for="perPage"><?= ui_icon('dashboard') ?> Por página</label>
                                <select class="form-select" id="perPage">
                                    <option value="3">3</option>
                                    <option value="6" selected>6</option>
                                    <option value="9">9</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="catalog-summary" aria-live="polite"><strong id="visibleCatalogCount"><?= count($scrubs) ?></strong><span id="visibleCatalogLabel"><?= count($scrubs) === 1 ? 'modelo disponível' : 'modelos disponíveis' ?></span></div>
        <div class="row g-4 mt-2" id="catalogGrid">
            <?php foreach ($scrubs as $position => $scrub): ?>
                <?php
                    $images = $scrub['images'];
                    $urls = [];
                    foreach ($images as $galleryImage) {
                        $urls[] = image_url((string) $galleryImage['filename']);
                    }
                    $gallery = json_encode($urls, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '[]';
                    $searchText = implode(' ', [$scrub['name'], $scrub['color_name'], $scrub['material'], $scrub['short_description']]);
                ?>
                <div class="col-md-6 col-xl-4 catalog-item"
                     data-search="<?= e($searchText) ?>"
                     data-color="<?= e($scrub['color_name']) ?>"
                     data-name="<?= e((string) $scrub['name']) ?>"
                     data-featured="<?= (int) $scrub['featured'] ?>"
                     data-order="<?= $position ?>">
                    <article class="scrub-card">
                        <div id="carousel<?= (int) $scrub['id'] ?>" class="carousel slide" data-bs-ride="false">
                            <div class="carousel-inner">
                                <?php foreach ($images as $index => $image): ?>
                                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                        <div class="scrub-image-wrap">
                                            <img class="scrub-image" src="<?= e(image_url((string) $image['filename'])) ?>" alt="<?= e($scrub['name']) ?>" loading="lazy">
                                            <span class="photo-count"><?= count($images) ?> <?= count($images) === 1 ? 'foto' : 'fotos' ?></span>
                                            <button class="zoom-button" type="button" data-gallery="<?= e($gallery) ?>" data-index="<?= $index ?>" data-title="<?= e($scrub['name']) ?>"><?= ui_icon('zoom') ?> Ampliar</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <?php if ($images === []): ?><div class="scrub-image scrub-placeholder"><?= ui_icon('image') ?></div><?php endif; ?>
                            </div>
                            <?php if (count($images) > 1): ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?= (int) $scrub['id'] ?>" data-bs-slide="prev" aria-label="Foto anterior"><span class="carousel-control-prev-icon"></span></button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carousel<?= (int) $scrub['id'] ?>" data-bs-slide="next" aria-label="Próxima foto"><span class="carousel-control-next-icon"></span></button>
                            <?php endif; ?>
                        </div>
                        <div class="scrub-body">
                            <?php if ((int) $scrub['featured'] === 1): ?><span class="badge badge-soft rounded-pill mb-2">Destaque</span><?php endif; ?>
                            <h3><?= e($scrub['name']) ?></h3>
                            <p class="scrub-color mb-0 mt-1">◉ <?= e($scrub['color_name']) ?></p>
                            <p class="scrub-description mt-3 mb-3"><?= e($scrub['short_description']) ?></p>
                            <div class="material-row"><?= ui_icon('check') ?><span><?= e($scrub['material']) ?></span></div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4">
                                <a class="fw-bold text-decoration-none d-inline-flex align-items-center gap-1" href="<?= e(base_url('scrub.php?slug=' . rawurlencode((string) $scrub['slug']))) ?>">Ver detalhes <?= ui_icon('arrow-right') ?></a>
                                <a class="btn btn-sm btn-outline-brand rounded-pill" href="<?= e(whatsapp_url($pdo, 'Olá! Gostaria de saber mais sobre o ' . $scrub['name'] . '.')) ?>" target="_blank" rel="noopener"><?= ui_icon('whatsapp') ?> Consultar</a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="catalog-pagination-wrap d-none" id="catalogPaginationWrap">
            <nav class="catalog-pagination-nav" aria-label="Paginação do catálogo">
                <ul class="pagination catalog-pagination justify-content-center mb-0" id="catalogPagination"></ul>
            </nav>
        </div>
        <div class="text-center py-5 d-none" id="emptyCatalog" aria-live="polite"><h3 class="h5">Nenhum modelo encontrado</h3><p class="text-secondary">Tente ajustar a busca ou os filtros.</p></div>
        <?php if ($scrubs === []): ?><div class="text-center py-5"><h3 class="h5">Catálogo em preparação</h3><p class="text-secondary">Novos modelos serão publicados em breve.</p></div><?php endif; ?>
    </div>
</section>

<section class="benefits section-space" id="diferenciais">
    <div class="container">
        <div class="section-heading mb-4"><span class="eyebrow"><?= ui_icon('sparkles') ?> Diferenciais</span><h2>Detalhes que fazem diferença</h2></div>
        <div class="row g-4">
            <div class="col-md-4"><article class="benefit-card"><span class="benefit-icon"><?= ui_icon('sparkles') ?></span><h3>Conforto durante todo o dia</h3><p>Tecidos leves e modelagens pensadas para acompanhar a rotina profissional.</p></article></div>
            <div class="col-md-4"><article class="benefit-card"><span class="benefit-icon"><?= ui_icon('scrub') ?></span><h3>Detalhes funcionais</h3><p>Bolsos e acabamentos que unem praticidade e apresentação elegante.</p></article></div>
            <div class="col-md-4"><article class="benefit-card"><span class="benefit-icon"><?= ui_icon('zoom') ?></span><h3>Veja cada detalhe</h3><p>Amplie as fotos, navegue pela galeria e observe o acabamento dos modelos.</p></article></div>
        </div>
    </div>
</section>

<section class="section-space" id="sobre">
    <div class="container">
        <div class="cta p-4 p-lg-5 text-center">
            <span class="eyebrow">KSA Scrubs</span>
            <h2 class="display-6 fw-bold mt-2">Conforto que veste, confiança que fica.</h2>
            <p class="text-secondary mx-auto" style="max-width:680px">Conheça a coleção, escolha os modelos que combinam com sua rotina e fale diretamente conosco para receber atendimento personalizado.</p>
            <a class="btn btn-brand btn-lg rounded-pill px-4 mt-2" href="<?= e(whatsapp_url($pdo, 'Olá! Gostaria de atendimento sobre os scrubs.')) ?>" target="_blank" rel="noopener"><?= ui_icon('whatsapp') ?> Falar pelo WhatsApp</a>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
