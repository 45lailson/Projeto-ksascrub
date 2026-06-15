<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$products = public_scrubs($pdo);
$categories = product_categories();
$categoryCounts = array_fill_keys(array_keys($categories), 0);
$colorNames = [];
$sizeNames = [];
foreach ($products as $item) {
    $categoryKey = normalize_product_category((string) ($item['product_category'] ?? 'scrub'));
    $categoryCounts[$categoryKey] = ($categoryCounts[$categoryKey] ?? 0) + 1;
    foreach (($item['color_names'] ?? []) as $colorName) {
        if ($colorName !== '') $colorNames[$colorName] = $colorName;
    }
    foreach (($item['size_names'] ?? []) as $sizeName) {
        if ($sizeName !== '') $sizeNames[$sizeName] = $sizeName;
    }
}
$colors = array_values($colorNames);
$sizes = array_values($sizeNames);
sort($colors, SORT_NATURAL | SORT_FLAG_CASE);
sort($sizes, SORT_NATURAL | SORT_FLAG_CASE);

$heroTitle = setting($pdo, 'hero_title', 'Conforto, cuidado e estilo para sua rotina.');
$heroText = setting($pdo, 'hero_text', 'Explore scrubs, jalecos e crocs pensados para unir praticidade, leveza e uma apresentação profissional em todos os momentos.');
$instagram = setting($pdo, 'instagram', 'https://www.instagram.com/');
$firstProduct = $products[0] ?? null;
$secondProduct = $products[1] ?? null;
$heroMain = is_array($firstProduct) ? ($firstProduct['images'][0]['filename'] ?? null) : null;
$heroSmall = is_array($secondProduct) ? ($secondProduct['images'][0]['filename'] ?? null) : (is_array($firstProduct) ? ($firstProduct['images'][1]['filename'] ?? null) : null);
$pageTitle = setting($pdo, 'site_name', APP_NAME) . ' | Catálogo profissional';
require_once __DIR__ . '/includes/site_header.php';
?>
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7 hero-copy reveal-on-scroll">
                <span class="eyebrow"><?= ui_icon('sparkles') ?> Cuidado que acompanha sua rotina</span>
                <h1><?= e($heroTitle) ?></h1>
                <p class="mt-4"><?= e($heroText) ?></p>
                <div class="hero-actions d-flex flex-wrap gap-3 mt-4">
                    <a class="btn btn-brand btn-lg rounded-pill px-4" href="#categorias"><?= ui_icon('layers') ?> Ver categorias</a>
                    <a class="btn btn-outline-brand btn-lg rounded-pill px-4" href="<?= e($instagram) ?>" target="_blank" rel="noopener"><?= ui_icon('instagram') ?> Instagram</a>
                </div>
                <div class="hero-mobile-showcase" aria-hidden="true">
                    <?php if (is_string($heroMain)): ?><img src="<?= e(image_url($heroMain)) ?>" alt=""><?php else: ?><div class="hero-mobile-placeholder"><?= ui_icon('image') ?></div><?php endif; ?>
                    <div class="hero-mobile-showcase-copy"><strong>Conforto e presença</strong><span>Modelos pensados para uma rotina profissional.</span></div>
                </div>
                <div class="hero-points">
                    <div class="hero-point"><span class="hero-point-icon"><?= ui_icon('sparkles') ?></span><span><strong>Selecionados</strong><span>Modelos com cuidado nos detalhes</span></span></div>
                    <div class="hero-point"><span class="hero-point-icon"><?= ui_icon('check') ?></span><span><strong>Confortáveis</strong><span>Leveza para o dia a dia</span></span></div>
                    <div class="hero-point"><span class="hero-point-icon"><?= ui_icon('layers') ?></span><span><strong>Versáteis</strong><span>Scrubs, jalecos e crocs</span></span></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-visual reveal-on-scroll">
                    <span class="hero-orbit"></span>
                    <?php if (is_string($heroMain)): ?><img class="hero-image-main" src="<?= e(image_url($heroMain)) ?>" alt="Produto em destaque"><?php else: ?><div class="hero-image-main scrub-placeholder"><?= ui_icon('image') ?></div><?php endif; ?>
                    <?php if (is_string($heroSmall)): ?><img class="hero-image-small" src="<?= e(image_url($heroSmall)) ?>" alt="Detalhe de produto"><?php endif; ?>
                    <div class="hero-badge"><span class="hero-badge-icon"><?= ui_icon('check') ?></span><span><strong>Escolhas para sua rotina</strong><span>Conforto, cuidado e estilo</span></span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="category-showcase section-space-sm" id="categorias">
    <div class="container">
        <div class="section-heading reveal-on-scroll">
            <span class="eyebrow"><?= ui_icon('layers') ?> Vitrine organizada</span>
            <h2>Explore por categoria</h2>
            <p>Encontre rapidamente o produto ideal para sua rotina profissional.</p>
        </div>
        <div class="category-selector-grid mt-4">
            <button class="category-selector-card active reveal-on-scroll" type="button" data-category-tab="" aria-pressed="true">
                <span class="category-selector-icon"><?= ui_icon('layers') ?></span><span><strong>Todos os produtos</strong><small><?= count($products) ?> modelos disponíveis</small></span>
            </button>
            <?php foreach ($categories as $key => $category): ?>
                <button class="category-selector-card category-selector-<?= e($category['accent']) ?> reveal-on-scroll" type="button" data-category-tab="<?= e($key) ?>" aria-pressed="false">
                    <span class="category-selector-icon"><?= ui_icon($category['icon']) ?></span><span><strong><?= e($category['plural']) ?></strong><small><?= (int) ($categoryCounts[$key] ?? 0) ?> modelos · <?= e($category['description']) ?></small></span>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-space catalog-section" id="catalogo">
    <div class="container">
        <div class="section-heading reveal-on-scroll">
            <span class="eyebrow"><?= ui_icon('sparkles') ?> Coleção</span>
            <h2 id="catalogHeading">Todos os produtos</h2>
            <p id="catalogDescription">Filtre por categoria, cor ou tamanho e amplie as fotos para observar cada detalhe.</p>
        </div>
        <div class="filter-shell reveal-on-scroll">
            <div class="row g-3 align-items-end filter-box">
                <div class="col-lg-4"><label class="filter-label" for="catalogSearch"><?= ui_icon('search') ?> Buscar modelo</label><input class="form-control form-control-lg" id="catalogSearch" type="search" placeholder="Ex.: jaleco branco" autocomplete="off"></div>
                <div class="col-12 d-lg-none"><button class="btn btn-outline-brand w-100 catalog-filter-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#catalogExtraFilters" aria-controls="catalogExtraFilters" aria-expanded="false"><?= ui_icon('filter') ?> Ajustar filtros</button></div>
                <div class="col-lg-8"><div class="collapse d-lg-block" id="catalogExtraFilters"><div class="row g-3 pt-1 pt-lg-0">
                    <div class="col-6 col-md"><label class="filter-label" for="categoryFilter"><?= ui_icon('layers') ?> Categoria</label><select class="form-select" id="categoryFilter"><option value="">Todas</option><?php foreach ($categories as $key => $category): ?><option value="<?= e($key) ?>"><?= e($category['plural']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6 col-md"><label class="filter-label" for="colorFilter"><?= ui_icon('palette') ?> Cor</label><select class="form-select" id="colorFilter"><option value="">Todas</option><?php foreach ($colors as $color): ?><option value="<?= e($color) ?>"><?= e($color) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6 col-md"><label class="filter-label" for="sizeFilter"><?= ui_icon('tag') ?> Tamanho</label><select class="form-select" id="sizeFilter"><option value="">Todos</option><?php foreach ($sizes as $size): ?><option value="<?= e($size) ?>"><?= e($size) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6 col-md"><label class="filter-label" for="featuredFilter"><?= ui_icon('sparkles') ?> Destaque</label><select class="form-select" id="featuredFilter"><option value="">Todos</option><option value="1">Somente destaques</option></select></div>
                    <div class="col-6 col-md"><label class="filter-label" for="sortFilter"><?= ui_icon('settings') ?> Ordenar</label><select class="form-select" id="sortFilter"><option value="featured">Destaques</option><option value="az">Nome A–Z</option><option value="za">Nome Z–A</option></select></div>
                    <div class="col-6 col-md"><label class="filter-label" for="perPage"><?= ui_icon('dashboard') ?> Por página</label><select class="form-select" id="perPage"><option value="3">3</option><option value="6" selected>6</option><option value="9">9</option></select></div>
                </div></div></div>
            </div>
        </div>
        <div class="catalog-summary" aria-live="polite"><strong id="visibleCatalogCount"><?= count($products) ?></strong><span id="visibleCatalogLabel"><?= count($products) === 1 ? 'modelo disponível' : 'modelos disponíveis' ?></span></div>
        <div class="row g-4 mt-2" id="catalogGrid">
            <?php foreach ($products as $position => $product): ?>
                <?php
                $images = $product['images'];
                $urls = [];
                foreach ($images as $galleryImage) $urls[] = image_url((string) $galleryImage['filename']);
                $gallery = json_encode($urls, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '[]';
                $cardColorNames = array_values($product['color_names'] ?? []);
                $cardSizeNames = array_values($product['size_names'] ?? []);
                $categoryKey = normalize_product_category((string) ($product['product_category'] ?? 'scrub'));
                $category = product_category_info($categoryKey);
                $searchText = implode(' ', [$product['name'], $category['plural'], implode(' ', $cardColorNames), implode(' ', $cardSizeNames), $product['material'], $product['short_description']]);
                ?>
                <div class="col-md-6 col-xl-4 catalog-item reveal-on-scroll" data-category="<?= e($categoryKey) ?>" data-search="<?= e($searchText) ?>" data-colors="<?= e(json_encode($cardColorNames, JSON_UNESCAPED_UNICODE) ?: '[]') ?>" data-sizes="<?= e(json_encode($cardSizeNames, JSON_UNESCAPED_UNICODE) ?: '[]') ?>" data-name="<?= e((string) $product['name']) ?>" data-featured="<?= (int) $product['featured'] ?>" data-order="<?= $position ?>">
                    <article class="scrub-card product-card-<?= e($category['accent']) ?>">
                        <div id="carousel<?= (int) $product['id'] ?>" class="carousel slide" data-bs-ride="false"><div class="carousel-inner">
                            <?php foreach ($images as $index => $image): ?><div class="carousel-item <?= $index === 0 ? 'active' : '' ?>"><div class="scrub-image-wrap"><img class="scrub-image" src="<?= e(image_url((string) $image['filename'])) ?>" alt="<?= e($product['name']) ?>" loading="lazy" decoding="async"><span class="photo-count"><?= count($images) ?> <?= count($images) === 1 ? 'foto' : 'fotos' ?></span><button class="zoom-button" type="button" data-gallery="<?= e($gallery) ?>" data-index="<?= $index ?>" data-title="<?= e($product['name']) ?>"><?= ui_icon('zoom') ?> Ampliar</button></div></div><?php endforeach; ?>
                            <?php if ($images === []): ?><div class="scrub-image scrub-placeholder"><?= ui_icon('image') ?></div><?php endif; ?>
                        </div><?php if (count($images) > 1): ?><button class="carousel-control-prev" type="button" data-bs-target="#carousel<?= (int) $product['id'] ?>" data-bs-slide="prev" aria-label="Foto anterior"><span class="carousel-control-prev-icon"></span></button><button class="carousel-control-next" type="button" data-bs-target="#carousel<?= (int) $product['id'] ?>" data-bs-slide="next" aria-label="Próxima foto"><span class="carousel-control-next-icon"></span></button><?php endif; ?></div>
                        <div class="scrub-body">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2"><span class="product-category-badge product-category-<?= e($category['accent']) ?>"><?= ui_icon($category['icon']) ?> <?= e($category['singular']) ?></span><?php if ((int) $product['featured'] === 1): ?><span class="badge badge-soft rounded-pill">Destaque</span><?php endif; ?></div>
                            <h3><?= e($product['name']) ?></h3>
                            <div class="catalog-option-line mt-2"><span class="catalog-option-title">Cores</span><span class="catalog-chip-list"><?php foreach ($cardColorNames as $name): ?><span class="catalog-chip"><?= e($name) ?></span><?php endforeach; ?></span></div>
                            <?php if ($cardSizeNames !== []): ?><div class="catalog-option-line"><span class="catalog-option-title">Tamanhos</span><span class="catalog-chip-list"><?php foreach ($cardSizeNames as $name): ?><span class="catalog-chip catalog-chip-size"><?= e($name) ?></span><?php endforeach; ?></span></div><?php endif; ?>
                            <p class="scrub-description mt-3 mb-3"><?= e($product['short_description']) ?></p><div class="material-row"><?= ui_icon('check') ?><span><?= e($product['material']) ?></span></div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4"><a class="fw-bold text-decoration-none d-inline-flex align-items-center gap-1" href="<?= e(base_url('scrub.php?slug=' . rawurlencode((string) $product['slug']))) ?>">Ver detalhes <?= ui_icon('arrow-right') ?></a><a class="btn btn-sm btn-outline-brand rounded-pill" href="<?= e(whatsapp_url($pdo, 'Olá! Gostaria de saber mais sobre o ' . $product['name'] . '.')) ?>" target="_blank" rel="noopener"><?= ui_icon('whatsapp') ?> Consultar</a></div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="catalog-pagination-wrap d-none" id="catalogPaginationWrap"><nav class="catalog-pagination-nav" aria-label="Paginação do catálogo"><ul class="pagination catalog-pagination justify-content-center mb-0" id="catalogPagination"></ul></nav></div>
        <div class="text-center py-5 d-none" id="emptyCatalog" aria-live="polite"><h3 class="h5">Nenhum modelo encontrado</h3><p class="text-secondary">Tente ajustar a categoria ou os filtros.</p></div>
    </div>
</section>

<section class="benefits section-space" id="diferenciais"><div class="container"><div class="section-heading mb-4 reveal-on-scroll"><span class="eyebrow"><?= ui_icon('sparkles') ?> Diferenciais</span><h2>Uma vitrine bonita sem ficar pesada</h2><p>Efeitos discretos, fotos valorizadas e navegação rápida em qualquer tamanho de tela.</p></div><div class="row g-4"><div class="col-md-4"><article class="benefit-card reveal-on-scroll"><span class="benefit-icon"><?= ui_icon('sparkles') ?></span><h3>Visual leve e profissional</h3><p>Design elegante com animações sutis e sem bibliotecas pesadas.</p></article></div><div class="col-md-4"><article class="benefit-card reveal-on-scroll"><span class="benefit-icon"><?= ui_icon('layers') ?></span><h3>Categorias organizadas</h3><p>Scrubs, jalecos e crocs separados para facilitar a escolha.</p></article></div><div class="col-md-4"><article class="benefit-card reveal-on-scroll"><span class="benefit-icon"><?= ui_icon('zoom') ?></span><h3>Detalhes em destaque</h3><p>Amplie as imagens e observe o acabamento de cada modelo.</p></article></div></div></div></section>
<section class="section-space" id="sobre"><div class="container"><div class="cta p-4 p-lg-5 text-center reveal-on-scroll"><span class="eyebrow">KSA Scrubs</span><h2 class="display-6 fw-bold mt-2">Conforto que veste, confiança que fica.</h2><p class="text-secondary mx-auto" style="max-width:680px">Explore a coleção por categoria e fale diretamente conosco para receber atendimento personalizado.</p><a class="btn btn-brand btn-lg rounded-pill px-4 mt-2" href="<?= e(whatsapp_url($pdo, 'Olá! Gostaria de atendimento sobre os produtos.')) ?>" target="_blank" rel="noopener"><?= ui_icon('whatsapp') ?> Falar pelo WhatsApp</a></div></div></section>
<?php require_once __DIR__ . '/includes/site_footer.php'; ?>
