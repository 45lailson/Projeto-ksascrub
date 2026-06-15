<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin($pdo);

$stats = $pdo->query(
    'SELECT COUNT(*) AS total,
            SUM(CASE WHEN active = 1 THEN 1 ELSE 0 END) AS published,
            SUM(CASE WHEN active = 0 THEN 1 ELSE 0 END) AS hidden,
            SUM(CASE WHEN featured = 1 THEN 1 ELSE 0 END) AS featured
     FROM scrubs'
)->fetch() ?: [];
$totalPhotos = (int) $pdo->query('SELECT COUNT(*) FROM scrub_images')->fetchColumn();
$totalAdmins = active_admin_count($pdo);
$recent = $pdo->query(
    'SELECT s.*,
            (SELECT filename FROM scrub_images si WHERE si.scrub_id = s.id ORDER BY si.sort_order, si.id LIMIT 1) AS cover,
            (SELECT COUNT(*) FROM scrub_images si WHERE si.scrub_id = s.id) AS photo_count
     FROM scrubs s ORDER BY s.updated_at DESC, s.id DESC LIMIT 6'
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
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4 page-header-actions">
    <div><span class="page-kicker"><?= ui_icon('dashboard') ?> Visão geral</span><h1 class="page-title">Dashboard</h1><p class="page-subtitle">Acompanhe os modelos publicados, as fotos e as atualizações recentes do catálogo em um só lugar.</p></div>
    <a class="btn btn-admin align-self-lg-center" href="<?= e(base_url('admin/scrubs/create.php')) ?>"><?= ui_icon('plus') ?> Novo scrub</a>
</div>
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Scrubs cadastrados', (int) ($stats['total'] ?? 0), 'scrub'],
        ['Publicados', (int) ($stats['published'] ?? 0), 'check'],
        ['Ocultos', (int) ($stats['hidden'] ?? 0), 'eye'],
        ['Fotos na galeria', $totalPhotos, 'image'],
        ['Administradores ativos', $totalAdmins, 'users'],
    ];
    foreach ($cards as [$label, $value, $icon]):
    ?>
        <div class="col-6 col-lg"><div class="card-clean stat-card"><span><?= e($label) ?></span><strong><?= (int) $value ?></strong><span class="stat-icon"><?= ui_icon((string) $icon) ?></span></div></div>
    <?php endforeach; ?>
</div>
<div class="row g-4">
    <div class="col-xl-8">
        <section class="card-clean overflow-hidden">
            <div class="section-card-header"><div><h2>Scrubs cadastrados</h2><p>Últimos modelos atualizados</p></div><a class="small fw-bold" href="<?= e(base_url('admin/scrubs/index.php')) ?>">Ver todos</a></div>
            <div class="table-responsive">
                <table class="table admin-table responsive-admin-table align-middle">
                    <thead><tr><th>Modelo</th><th>Status</th><th>Fotos</th><th>Atualização</th></tr></thead>
                    <tbody>
                    <?php foreach ($recent as $scrub): ?>
                        <tr>
                            <td class="mobile-main"><div class="d-flex align-items-center gap-2">
                                <?php $coverUrl = is_string($scrub['cover'] ?? null) ? safe_image_url((string) $scrub['cover']) : ''; ?>
                                <?php if ($coverUrl !== ''): ?><img class="table-thumb" src="<?= e($coverUrl) ?>" alt="">
                                <?php else: ?><div class="table-thumb table-thumb-placeholder"><?= ui_icon('image') ?></div><?php endif; ?>
                                <div><strong><?= e($scrub['name']) ?></strong><div class="small text-secondary mt-1"><?= e($scrub['color_name']) ?></div></div>
                            </div></td>
                            <td data-label="Status"><span class="status-pill <?= (int) $scrub['active'] === 1 ? 'status-on' : 'status-off' ?>"><?= (int) $scrub['active'] === 1 ? 'Publicado' : 'Oculto' ?></span></td>
                            <td data-label="Fotos"><?= (int) $scrub['photo_count'] ?></td>
                            <td data-label="Atualização" class="small text-secondary"><?= e(date('d/m/Y H:i', strtotime((string) $scrub['updated_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($recent === []): ?><tr><td colspan="4"><div class="empty-state"><?= ui_icon('scrub') ?><h3 class="h6 fw-bold mt-2">Nenhum scrub cadastrado</h3><p class="small text-secondary mb-0">Cadastre o primeiro modelo para iniciar seu catálogo.</p></div></td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="card-clean h-100 overflow-hidden">
            <div class="section-card-header"><div><h2>Atividades recentes</h2><p>Histórico das últimas alterações</p></div></div>
            <div class="px-3 pb-2">
                <?php foreach ($activities as $activity): ?>
                    <div class="activity-item"><div class="small fw-semibold"><?= e($activity['description']) ?></div><div class="small text-secondary mt-1"><?= e(date('d/m/Y H:i', strtotime((string) $activity['created_at']))) ?></div></div>
                <?php endforeach; ?>
                <?php if ($activities === []): ?><div class="empty-state py-4"><?= ui_icon('info') ?><p class="small text-secondary mb-0 mt-2">As atividades aparecerão aqui.</p></div><?php endif; ?>
            </div>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
