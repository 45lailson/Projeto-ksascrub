<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);
ensure_catalog_options_tables($pdo);

$catalogCategory = normalize_product_category(get_string('type', 'scrub'));
$categoryInfo = product_category_info($catalogCategory);
$search = get_string('q');
$status = get_string('status');
$colorId = max(0, (int) ($_GET['color_id'] ?? 0));
$sizeId = max(0, (int) ($_GET['size_id'] ?? 0));
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 8;
$offset = ($page - 1) * $perPage;
$where = [];
$params = [];

if (product_categories_enabled($pdo)) {
    $where[] = 's.product_category = :product_category';
    $params['product_category'] = $catalogCategory;
} elseif ($catalogCategory !== 'scrub') {
    $where[] = '1 = 0';
}
if ($search !== '') {
    $where[] = '(s.name LIKE :search OR s.color_name LIKE :search OR s.material LIKE :search OR s.short_description LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
if ($status === 'published') {
    $where[] = 's.active = 1';
} elseif ($status === 'hidden') {
    $where[] = 's.active = 0';
}
if ($colorId > 0) {
    $where[] = 'EXISTS (SELECT 1 FROM scrub_colors sc_filter WHERE sc_filter.scrub_id = s.id AND sc_filter.color_id = :color_id)';
    $params['color_id'] = $colorId;
}
if ($sizeId > 0) {
    $where[] = 'EXISTS (SELECT 1 FROM scrub_sizes ss_filter WHERE ss_filter.scrub_id = s.id AND ss_filter.size_id = :size_id)';
    $params['size_id'] = $sizeId;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM scrubs s' . $whereSql);
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}
$stmt = $pdo->prepare(
    'SELECT s.*,
            (SELECT filename FROM scrub_images si WHERE si.scrub_id = s.id ORDER BY si.sort_order, si.id LIMIT 1) AS cover,
            (SELECT COUNT(*) FROM scrub_images si WHERE si.scrub_id = s.id) AS photo_count
     FROM scrubs s' . $whereSql . '
     ORDER BY s.updated_at DESC, s.id DESC
     LIMIT ' . $perPage . ' OFFSET ' . $offset
);
$stmt->execute($params);
$products = $stmt->fetchAll();
foreach ($products as &$product) {
    $product = enrich_scrub_options($pdo, $product);
}
unset($product);
$colors = catalog_colors($pdo, false);
$sizes = catalog_sizes($pdo, false);
$pageTitle = $categoryInfo['plural'];
require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4 page-header-actions">
    <div><span class="page-kicker"><?= ui_icon($categoryInfo['icon']) ?> Catálogo</span><h1 class="page-title"><?= e($categoryInfo['plural']) ?></h1><p class="page-subtitle">Cadastre, edite, publique e remova <?= e(text_lower($categoryInfo['plural'])) ?> exibidos na landing page.</p></div>
    <a class="btn btn-admin align-self-lg-center" href="<?= e(base_url('admin/scrubs/create.php?type=' . $catalogCategory)) ?>"><?= ui_icon('plus') ?> Cadastrar <?= e(text_lower($categoryInfo['singular'])) ?></a>
</div>

<nav class="category-admin-tabs card-clean mb-4" aria-label="Categorias do catálogo">
    <?php foreach (product_categories() as $categoryKey => $category): ?>
        <a class="category-admin-tab <?= $catalogCategory === $categoryKey ? 'active' : '' ?>" href="<?= e(base_url('admin/scrubs/index.php?type=' . $categoryKey)) ?>"><?= ui_icon($category['icon']) ?><span><?= e($category['plural']) ?></span></a>
    <?php endforeach; ?>
</nav>

<?php if (!product_categories_enabled($pdo)): ?><div class="alert alert-warning">Execute <code>php scripts/atualizar-banco.php</code> para habilitar as categorias Scrubs, Jalecos e Crocs.</div><?php endif; ?>
<form class="card-clean form-card mb-4" method="get">
    <input type="hidden" name="type" value="<?= e($catalogCategory) ?>">
    <div class="row g-3 align-items-end">
        <div class="col-lg-4"><label class="form-label" for="q">Buscar modelo</label><input class="form-control" id="q" name="q" value="<?= e($search) ?>" placeholder="Nome, descrição ou material"></div>
        <div class="col-sm-6 col-lg-2"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">Todos</option><option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Publicado</option><option value="hidden" <?= $status === 'hidden' ? 'selected' : '' ?>>Oculto</option></select></div>
        <div class="col-sm-6 col-lg-2"><label class="form-label" for="color_id">Cor</label><select class="form-select" id="color_id" name="color_id"><option value="0">Todas</option><?php foreach ($colors as $color): ?><option value="<?= (int) $color['id'] ?>" <?= $colorId === (int) $color['id'] ? 'selected' : '' ?>><?= e($color['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-sm-6 col-lg-2"><label class="form-label" for="size_id">Tamanho</label><select class="form-select" id="size_id" name="size_id"><option value="0">Todos</option><?php foreach ($sizes as $size): ?><option value="<?= (int) $size['id'] ?>" <?= $sizeId === (int) $size['id'] ? 'selected' : '' ?>><?= e($size['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-sm-6 col-lg-2"><button class="btn btn-outline-secondary w-100 d-flex gap-1 align-items-center justify-content-center" type="submit"><?= ui_icon('filter') ?> Filtrar</button></div>
    </div>
</form>
<section class="card-clean overflow-hidden">
    <div class="section-card-header"><div><h2><?= e($categoryInfo['plural']) ?> cadastrados</h2><p><?= $total ?> <?= $total === 1 ? 'registro encontrado' : 'registros encontrados' ?></p></div></div>
    <div class="table-responsive">
        <table class="table admin-table responsive-admin-table align-middle">
            <thead><tr><th>Modelo</th><th>Cores</th><th>Tamanhos</th><th>Status</th><th>Fotos</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td class="mobile-main"><div class="d-flex align-items-center gap-2">
                        <?php $coverUrl = $product['cover'] ? safe_image_url((string) $product['cover']) : ''; ?>
                        <?php if ($coverUrl !== ''): ?><img class="table-thumb" src="<?= e($coverUrl) ?>" alt=""><?php else: ?><div class="table-thumb table-thumb-placeholder"><?= ui_icon('image') ?></div><?php endif; ?>
                        <div><strong><?= e($product['name']) ?></strong><div class="small text-secondary mt-1"><?= e($product['material']) ?></div></div>
                    </div></td>
                    <td data-label="Cores"><div class="admin-chip-list"><?php foreach (($product['color_names'] ?? []) as $name): ?><span class="admin-chip"><?= e($name) ?></span><?php endforeach; ?></div></td>
                    <td data-label="Tamanhos"><div class="admin-chip-list"><?php foreach (($product['size_names'] ?? []) as $name): ?><span class="admin-chip admin-chip-size"><?= e($name) ?></span><?php endforeach; ?></div></td>
                    <td data-label="Status"><span class="status-pill <?= (int) $product['active'] === 1 ? 'status-on' : 'status-off' ?>"><?= (int) $product['active'] === 1 ? 'Publicado' : 'Oculto' ?></span></td>
                    <td data-label="Fotos"><?= (int) $product['photo_count'] ?></td>
                    <td data-label="Ações" class="text-end"><span class="action-group">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(base_url('scrub.php?slug=' . rawurlencode((string) $product['slug']))) ?>" target="_blank" rel="noopener"><?= ui_icon('eye') ?> Ver</a>
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('admin/scrubs/edit.php?id=' . (int) $product['id'])) ?>"><?= ui_icon('edit') ?> Editar</a>
                        <form class="d-inline" method="post" action="<?= e(base_url('admin/scrubs/delete.php')) ?>" onsubmit="return confirm('Excluir este produto e suas fotos?')"><?= csrf_input() ?><input type="hidden" name="id" value="<?= (int) $product['id'] ?>"><input type="hidden" name="return_type" value="<?= e($catalogCategory) ?>"><button class="btn btn-sm btn-outline-danger" type="submit"><?= ui_icon('trash') ?> Excluir</button></form>
                    </span></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($products === []): ?><tr><td colspan="6"><div class="empty-state"><?= ui_icon($categoryInfo['icon']) ?><h3 class="h6 fw-bold mt-2">Nenhum <?= e(text_lower($categoryInfo['singular'])) ?> encontrado</h3><p class="small text-secondary mb-0">Ajuste os filtros ou cadastre o primeiro modelo.</p></div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php if ($totalPages > 1): ?>
<nav class="mt-4" aria-label="Paginação"><ul class="pagination flex-wrap">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?><li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="?<?= e(http_build_query(['type' => $catalogCategory, 'q' => $search, 'status' => $status, 'color_id' => $colorId, 'size_id' => $sizeId, 'page' => $i])) ?>"><?= $i ?></a></li><?php endfor; ?>
</ul></nav>
<?php endif; ?>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
