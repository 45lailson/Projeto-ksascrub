<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin($pdo);

$categoryEnabled = product_categories_enabled($pdo);
$stats = $pdo->query(
    'SELECT COUNT(*) AS total,
            SUM(CASE WHEN active = 1 THEN 1 ELSE 0 END) AS published,
            SUM(CASE WHEN active = 0 THEN 1 ELSE 0 END) AS hidden,
            SUM(CASE WHEN featured = 1 THEN 1 ELSE 0 END) AS featured
     FROM scrubs'
)->fetch() ?: [];
$categoryCounts = ['scrub' => 0, 'jaleco' => 0, 'crocs' => 0];
if ($categoryEnabled) {
    $rows = $pdo->query('SELECT product_category, COUNT(*) AS total FROM scrubs GROUP BY product_category')->fetchAll();
    foreach ($rows as $row) {
        $key = normalize_product_category((string) ($row['product_category'] ?? 'scrub'));
        $categoryCounts[$key] = (int) ($row['total'] ?? 0);
    }
} else {
    $categoryCounts['scrub'] = (int) ($stats['total'] ?? 0);
}
$totalPhotos = (int) $pdo->query('SELECT COUNT(*) FROM scrub_images')->fetchColumn();
$totalAdmins = active_admin_count($pdo);
$recent = $pdo->query(
    'SELECT s.*,
            (SELECT filename FROM scrub_images si WHERE si.scrub_id = s.id ORDER BY si.sort_order, si.id LIMIT 1) AS cover,
            (SELECT COUNT(*) FROM scrub_images si WHERE si.scrub_id = s.id) AS photo_count
     FROM scrubs s ORDER BY s.updated_at DESC, s.id DESC LIMIT 7'
)->fetchAll();
$activities = [];
try {
    if (table_exists($pdo, 'activity_logs')) {
        $activities = $pdo->query('SELECT * FROM activity_logs ORDER BY id DESC LIMIT 7')->fetchAll();
    }
} catch (PDOException $exception) {
    app_log_exception($exception);
}

$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-4 page-header-actions">
    <div><span class="page-kicker"><?= ui_icon('dashboard') ?> Visão geral</span><h1 class="page-title">Dashboard</h1><p class="page-subtitle">Gerencie scrubs, jalecos, crocs, fotos e conteúdos da sua vitrine digital em um só lugar.</p></div>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach (product_categories() as $key => $category): ?>
            <a class="btn <?= $key === 'scrub' ? 'btn-admin' : 'btn-outline-secondary' ?>" href="<?= e(base_url('admin/scrubs/create.php?type=' . $key)) ?>"><?= ui_icon($category['icon']) ?> Novo <?= e(text_lower($category['singular'])) ?></a>
        <?php endforeach; ?>
    </div>
</div>
<?php if (!$categoryEnabled): ?><div class="alert alert-warning">Execute <code>php scripts/atualizar-banco.php</code> para habilitar as categorias Scrubs, Jalecos e Crocs.</div><?php endif; ?>
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Produtos cadastrados', (int) ($stats['total'] ?? 0), 'layers'],
        ['Scrubs', $categoryCounts['scrub'], 'scrub'],
        ['Jalecos', $categoryCounts['jaleco'], 'coat'],
        ['Crocs', $categoryCounts['crocs'], 'shoe'],
        ['Fotos na galeria', $totalPhotos, 'image'],
    ];
    foreach ($cards as [$label, $value, $icon]):
    ?>
        <div class="col-6 col-md-4 col-xl"><div class="card-clean stat-card"><span><?= e($label) ?></span><strong><?= (int) $value ?></strong><span class="stat-icon"><?= ui_icon((string) $icon) ?></span></div></div>
    <?php endforeach; ?>
</div>
<div class="row g-4">
    <div class="col-xl-8">
        <section class="card-clean overflow-hidden">
            <div class="section-card-header"><div><h2>Produtos atualizados recentemente</h2><p>Últimos itens alterados no catálogo</p></div><a class="small fw-bold" href="<?= e(base_url('admin/scrubs/index.php?type=scrub')) ?>">Abrir catálogo</a></div>
            <div class="table-responsive">
                <table class="table admin-table responsive-admin-table align-middle">
                    <thead><tr><th>Produto</th><th>Categoria</th><th>Status</th><th>Fotos</th><th>Atualização</th></tr></thead>
                    <tbody>
                    <?php foreach ($recent as $product): ?>
                        <?php $categoryKey = normalize_product_category((string) ($product['product_category'] ?? 'scrub')); $category = product_category_info($categoryKey); ?>
                        <tr>
                            <td class="mobile-main"><div class="d-flex align-items-center gap-2">
                                <?php $coverUrl = is_string($product['cover'] ?? null) ? safe_image_url((string) $product['cover']) : ''; ?>
                                <?php if ($coverUrl !== ''): ?><img class="table-thumb" src="<?= e($coverUrl) ?>" alt=""><?php else: ?><div class="table-thumb table-thumb-placeholder"><?= ui_icon('image') ?></div><?php endif; ?>
                                <div><strong><?= e($product['name']) ?></strong><div class="small text-secondary mt-1"><?= e($product['color_name']) ?></div></div>
                            </div></td>
                            <td data-label="Categoria"><span class="admin-chip"><?= ui_icon($category['icon']) ?> <?= e($category['singular']) ?></span></td>
                            <td data-label="Status"><span class="status-pill <?= (int) $product['active'] === 1 ? 'status-on' : 'status-off' ?>"><?= (int) $product['active'] === 1 ? 'Publicado' : 'Oculto' ?></span></td>
                            <td data-label="Fotos"><?= (int) $product['photo_count'] ?></td>
                            <td data-label="Atualização" class="small text-secondary"><?= e(date('d/m/Y H:i', strtotime((string) $product['updated_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($recent === []): ?><tr><td colspan="5"><div class="empty-state"><?= ui_icon('layers') ?><h3 class="h6 fw-bold mt-2">Nenhum produto cadastrado</h3><p class="small text-secondary mb-0">Cadastre o primeiro modelo para iniciar seu catálogo.</p></div></td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="card-clean h-100 overflow-hidden">
            <div class="section-card-header"><div><h2>Atividades recentes</h2><p>Histórico das últimas alterações</p></div></div>
            <div class="px-3 pb-2">
                <?php foreach ($activities as $activity): ?><div class="activity-item"><div class="small fw-semibold"><?= e($activity['description']) ?></div><div class="small text-secondary mt-1"><?= e(date('d/m/Y H:i', strtotime((string) $activity['created_at']))) ?></div></div><?php endforeach; ?>
                <?php if ($activities === []): ?><div class="empty-state py-4"><?= ui_icon('info') ?><p class="small text-secondary mb-0 mt-2">As atividades aparecerão aqui.</p></div><?php endif; ?>
            </div>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
