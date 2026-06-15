<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);

$search = get_string('q');
$status = get_string('status');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 8;
$offset = ($page - 1) * $perPage;
$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(s.name LIKE :search OR s.color_name LIKE :search OR s.material LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
if ($status === 'published') {
    $where[] = 's.active = 1';
} elseif ($status === 'hidden') {
    $where[] = 's.active = 0';
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM scrubs s' . $whereSql);
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));
$stmt = $pdo->prepare(
    'SELECT s.*,
            (SELECT filename FROM scrub_images si WHERE si.scrub_id = s.id ORDER BY si.sort_order, si.id LIMIT 1) AS cover,
            (SELECT COUNT(*) FROM scrub_images si WHERE si.scrub_id = s.id) AS photo_count
     FROM scrubs s' . $whereSql . '
     ORDER BY s.updated_at DESC, s.id DESC
     LIMIT ' . $perPage . ' OFFSET ' . $offset
);
$stmt->execute($params);
$scrubs = $stmt->fetchAll();
$pageTitle = 'Scrubs';
require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4 page-header-actions">
    <div><span class="page-kicker"><?= ui_icon('scrub') ?> Catálogo</span><h1 class="page-title">Scrubs</h1><p class="page-subtitle">Cadastre, edite, publique e remova modelos da sua landing page.</p></div>
    <a class="btn btn-admin align-self-lg-center" href="<?= e(base_url('admin/scrubs/create.php')) ?>"><?= ui_icon('plus') ?> Cadastrar scrub</a>
</div>
<form class="card-clean form-card mb-4" method="get">
    <div class="row g-3 align-items-end">
        <div class="col-lg-7"><label class="form-label" for="q">Buscar modelo</label><input class="form-control" id="q" name="q" value="<?= e($search) ?>" placeholder="Nome, cor ou material"></div>
        <div class="col-lg-3"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">Todos</option><option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Publicado</option><option value="hidden" <?= $status === 'hidden' ? 'selected' : '' ?>>Oculto</option></select></div>
        <div class="col-lg-2"><button class="btn btn-outline-secondary w-100 d-flex gap-1 align-items-center justify-content-center" type="submit"><?= ui_icon('filter') ?> Filtrar</button></div>
    </div>
</form>
<section class="card-clean overflow-hidden">
    <div class="section-card-header"><div><h2>Modelos cadastrados</h2><p><?= $total ?> <?= $total === 1 ? 'registro encontrado' : 'registros encontrados' ?></p></div></div>
    <div class="table-responsive">
        <table class="table admin-table responsive-admin-table align-middle">
            <thead><tr><th>Modelo</th><th>Cor</th><th>Status</th><th>Fotos</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($scrubs as $scrub): ?>
                <tr>
                    <td class="mobile-main"><div class="d-flex align-items-center gap-2">
                        <?php $coverUrl = is_string($scrub['cover'] ?? null) ? safe_image_url((string) $scrub['cover']) : ''; ?>
                        <?php if ($coverUrl !== ''): ?><img class="table-thumb" src="<?= e($coverUrl) ?>" alt="">
                        <?php else: ?><div class="table-thumb table-thumb-placeholder"><?= ui_icon('image') ?></div><?php endif; ?>
                        <div><strong><?= e($scrub['name']) ?></strong><div class="small text-secondary mt-1"><?= e($scrub['material']) ?></div></div>
                    </div></td>
                    <td data-label="Cor"><?= e($scrub['color_name']) ?></td>
                    <td data-label="Status"><span class="status-pill <?= (int) $scrub['active'] === 1 ? 'status-on' : 'status-off' ?>"><?= (int) $scrub['active'] === 1 ? 'Publicado' : 'Oculto' ?></span></td>
                    <td data-label="Fotos"><?= (int) $scrub['photo_count'] ?></td>
                    <td data-label="Ações" class="text-end"><span class="action-group">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(base_url('scrub.php?slug=' . rawurlencode((string) $scrub['slug']))) ?>" target="_blank" rel="noopener"><?= ui_icon('eye') ?> Ver</a>
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('admin/scrubs/edit.php?id=' . (int) $scrub['id'])) ?>"><?= ui_icon('edit') ?> Editar</a>
                        <form class="d-inline" method="post" action="<?= e(base_url('admin/scrubs/delete.php')) ?>" onsubmit="return confirm('Excluir este scrub e suas fotos?')"><?= csrf_input() ?><input type="hidden" name="id" value="<?= (int) $scrub['id'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit"><?= ui_icon('trash') ?> Excluir</button></form>
                    </span></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($scrubs === []): ?><tr><td colspan="5"><div class="empty-state"><?= ui_icon('scrub') ?><h3 class="h6 fw-bold mt-2">Nenhum scrub encontrado</h3><p class="small text-secondary mb-0">Ajuste os filtros ou cadastre um novo modelo.</p></div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php if ($totalPages > 1): ?>
<nav class="mt-4" aria-label="Paginação"><ul class="pagination flex-wrap">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?><li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="?<?= e(http_build_query(['q' => $search, 'status' => $status, 'page' => $i])) ?>"><?= $i ?></a></li><?php endfor; ?>
</ul></nav>
<?php endif; ?>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
