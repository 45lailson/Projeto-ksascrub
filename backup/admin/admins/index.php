<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);
$admins = $pdo->query('SELECT id, name, email, active, created_at, updated_at FROM admins ORDER BY name, id')->fetchAll();
$current = auth_admin();
$pageTitle = 'Administradores';
require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4 page-header-actions">
    <div><span class="page-kicker"><?= ui_icon('users') ?> Segurança</span><h1 class="page-title">Administradores</h1><p class="page-subtitle">Gerencie os usuários autorizados a acessar o painel administrativo.</p></div>
    <a class="btn btn-admin align-self-lg-center" href="<?= e(base_url('admin/admins/create.php')) ?>"><?= ui_icon('plus') ?> Novo administrador</a>
</div>
<section class="card-clean overflow-hidden">
    <div class="section-card-header"><div><h2>Usuários cadastrados</h2><p><?= count($admins) ?> <?= count($admins) === 1 ? 'administrador cadastrado' : 'administradores cadastrados' ?></p></div></div>
    <div class="table-responsive">
        <table class="table admin-table responsive-admin-table align-middle">
            <thead><tr><th>Nome</th><th>E-mail</th><th>Status</th><th>Cadastro</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($admins as $admin): ?>
                <tr>
                    <td class="mobile-main"><div class="d-flex align-items-center gap-2"><span class="table-thumb table-thumb-placeholder"><?= ui_icon('users') ?></span><div><strong><?= e($admin['name']) ?></strong><?php if ((int) $admin['id'] === (int) ($current['id'] ?? 0)): ?><div class="small text-secondary mt-1">Sua conta atual</div><?php endif; ?></div></div></td>
                    <td data-label="E-mail"><?= e($admin['email']) ?></td>
                    <td data-label="Status"><span class="status-pill <?= (int) $admin['active'] === 1 ? 'status-on' : 'status-off' ?>"><?= (int) $admin['active'] === 1 ? 'Ativo' : 'Inativo' ?></span></td>
                    <td data-label="Cadastro" class="small text-secondary"><?= e(date('d/m/Y', strtotime((string) $admin['created_at']))) ?></td>
                    <td data-label="Ações" class="text-end"><span class="action-group">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('admin/admins/edit.php?id=' . (int) $admin['id'])) ?>"><?= ui_icon('edit') ?> Editar</a>
                        <?php if ((int) $admin['id'] !== (int) ($current['id'] ?? 0)): ?>
                        <form class="d-inline" method="post" action="<?= e(base_url('admin/admins/delete.php')) ?>" onsubmit="return confirm('Excluir este administrador?')"><?= csrf_input() ?><input type="hidden" name="id" value="<?= (int) $admin['id'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit"><?= ui_icon('trash') ?> Excluir</button></form>
                        <?php endif; ?>
                    </span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
