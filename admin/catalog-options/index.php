<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);
ensure_catalog_options_tables($pdo);

$type = get_string('type', 'color');
if (!in_array($type, ['color', 'size'], true)) {
    $type = 'color';
}
$editId = max(0, (int) ($_GET['edit'] ?? 0));

if (is_post()) {
    try {
        csrf_validate();
        $action = post_string('action');
        $postType = post_string('type');
        if (!in_array($postType, ['color', 'size'], true)) {
            throw new RuntimeException('Tipo de cadastro inválido.');
        }
        $table = $postType === 'color' ? 'catalog_colors' : 'catalog_sizes';
        $label = $postType === 'color' ? 'cor' : 'tamanho';
        $id = max(0, (int) ($_POST['id'] ?? 0));

        if ($action === 'save') {
            $name = post_string('name');
            $active = isset($_POST['active']) ? 1 : 0;
            $sortOrder = max(0, (int) ($_POST['sort_order'] ?? 0));
            if ($name === '') {
                throw new RuntimeException('Informe o nome do cadastro.');
            }
            if (text_length($name) > ($postType === 'color' ? 100 : 50)) {
                throw new RuntimeException('O nome informado é muito longo.');
            }

            if ($id > 0) {
                if ($postType === 'color') {
                    $stmt = $pdo->prepare('UPDATE catalog_colors SET name = :name, active = :active WHERE id = :id');
                    $stmt->execute(['name' => $name, 'active' => $active, 'id' => $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE catalog_sizes SET name = :name, sort_order = :sort_order, active = :active WHERE id = :id');
                    $stmt->execute(['name' => $name, 'sort_order' => $sortOrder, 'active' => $active, 'id' => $id]);
                }
                log_activity($pdo, ucfirst($label) . ' atualizada: ' . $name);
                flash('success', ucfirst($label) . ' atualizada com sucesso.');
            } else {
                if ($postType === 'color') {
                    $stmt = $pdo->prepare('INSERT INTO catalog_colors (name, active) VALUES (:name, :active)');
                    $stmt->execute(['name' => $name, 'active' => $active]);
                } else {
                    $stmt = $pdo->prepare('INSERT INTO catalog_sizes (name, sort_order, active) VALUES (:name, :sort_order, :active)');
                    $stmt->execute(['name' => $name, 'sort_order' => $sortOrder, 'active' => $active]);
                }
                log_activity($pdo, ucfirst($label) . ' cadastrada: ' . $name);
                flash('success', ucfirst($label) . ' cadastrada com sucesso.');
            }
            redirect(base_url('admin/catalog-options/index.php?type=' . $postType));
        }

        if ($action === 'delete') {
            if ($id <= 0) {
                throw new RuntimeException('Cadastro inválido.');
            }
            $relationTable = $postType === 'color' ? 'scrub_colors' : 'scrub_sizes';
            $relationColumn = $postType === 'color' ? 'color_id' : 'size_id';
            $countStmt = $pdo->prepare('SELECT COUNT(*) FROM ' . $relationTable . ' WHERE ' . $relationColumn . ' = :id');
            $countStmt->execute(['id' => $id]);
            if ((int) $countStmt->fetchColumn() > 0) {
                throw new RuntimeException('Este cadastro está vinculado a um ou mais produtos. Desative-o em vez de excluir.');
            }
            $stmt = $pdo->prepare('DELETE FROM ' . $table . ' WHERE id = :id');
            $stmt->execute(['id' => $id]);
            flash('success', ucfirst($label) . ' excluída com sucesso.');
            redirect(base_url('admin/catalog-options/index.php?type=' . $postType));
        }

        throw new RuntimeException('Ação inválida.');
    } catch (PDOException $exception) {
        $message = str_contains($exception->getMessage(), 'Duplicate')
            ? 'Já existe um cadastro com esse nome.'
            : 'Não foi possível salvar. Verifique os dados e tente novamente.';
        flash('danger', $message);
    } catch (Throwable $exception) {
        flash('danger', exception_message($exception, 'Não foi possível concluir a operação.'));
    }
}

$colors = catalog_colors($pdo, false);
$sizes = catalog_sizes($pdo, false);
$currentItems = $type === 'color' ? $colors : $sizes;
$editing = null;
if ($editId > 0) {
    foreach ($currentItems as $item) {
        if ((int) $item['id'] === $editId) {
            $editing = $item;
            break;
        }
    }
}
$pageTitle = 'Cores e tamanhos';
require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4 page-header-actions">
    <div><span class="page-kicker"><?= ui_icon('palette') ?> Catálogo</span><h1 class="page-title">Cores e tamanhos</h1><p class="page-subtitle">Cadastre opções reutilizáveis e selecione várias delas ao criar ou editar qualquer produto.</p></div>
    <a class="btn btn-outline-secondary align-self-lg-center" href="<?= e(base_url('admin/scrubs/create.php?type=scrub')) ?>"><?= ui_icon('plus') ?> Cadastrar scrub</a>
</div>

<div class="row g-4">
    <div class="col-xl-4">
        <section class="form-section card-clean">
            <div class="form-section-title"><span class="form-section-icon"><?= ui_icon($type === 'color' ? 'palette' : 'scrub') ?></span><span><h2><?= $editing ? 'Editar' : 'Nova' ?> <?= $type === 'color' ? 'cor' : 'opção de tamanho' ?></h2><p>O cadastro ficará disponível nos formulários de scrubs, jalecos e crocs.</p></span></div>
            <div class="option-tabs mb-3">
                <a class="btn btn-sm <?= $type === 'color' ? 'btn-admin' : 'btn-outline-secondary' ?>" href="?type=color">Cores</a>
                <a class="btn btn-sm <?= $type === 'size' ? 'btn-admin' : 'btn-outline-secondary' ?>" href="?type=size">Tamanhos</a>
            </div>
            <form method="post">
                <?= csrf_input() ?>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="type" value="<?= e($type) ?>">
                <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">
                <div class="mb-3"><label class="form-label" for="name">Nome *</label><input class="form-control" id="name" name="name" required maxlength="<?= $type === 'color' ? 100 : 50 ?>" value="<?= e($editing['name'] ?? '') ?>" placeholder="<?= $type === 'color' ? 'Ex.: Azul petróleo' : 'Ex.: GG' ?>"></div>
                <?php if ($type === 'size'): ?><div class="mb-3"><label class="form-label" for="sort_order">Ordem de exibição</label><input class="form-control" id="sort_order" name="sort_order" type="number" min="0" value="<?= (int) ($editing['sort_order'] ?? 0) ?>"><div class="form-text">Use números menores para exibir primeiro.</div></div><?php endif; ?>
                <div class="form-check form-switch mb-3"><input class="form-check-input" id="active" name="active" value="1" type="checkbox" <?= !isset($editing['active']) || (int) $editing['active'] === 1 ? 'checked' : '' ?>><label class="form-check-label" for="active">Disponível para seleção</label></div>
                <div class="d-grid gap-2"><button class="btn btn-admin" type="submit"><?= ui_icon('check') ?> <?= $editing ? 'Salvar alteração' : 'Cadastrar' ?></button><?php if ($editing): ?><a class="btn btn-outline-secondary" href="?type=<?= e($type) ?>">Cancelar edição</a><?php endif; ?></div>
            </form>
        </section>
    </div>
    <div class="col-xl-8">
        <section class="card-clean overflow-hidden">
            <div class="section-card-header"><div><h2><?= $type === 'color' ? 'Cores cadastradas' : 'Tamanhos cadastrados' ?></h2><p><?= count($currentItems) ?> <?= count($currentItems) === 1 ? 'registro' : 'registros' ?></p></div></div>
            <div class="table-responsive">
                <table class="table admin-table responsive-admin-table align-middle">
                    <thead><tr><th>Nome</th><?php if ($type === 'size'): ?><th>Ordem</th><?php endif; ?><th>Status</th><th class="text-end">Ações</th></tr></thead>
                    <tbody>
                    <?php foreach ($currentItems as $item): ?>
                        <tr>
                            <td class="mobile-main"><strong><?= e($item['name']) ?></strong></td>
                            <?php if ($type === 'size'): ?><td data-label="Ordem"><?= (int) $item['sort_order'] ?></td><?php endif; ?>
                            <td data-label="Status"><span class="status-pill <?= (int) $item['active'] === 1 ? 'status-on' : 'status-off' ?>"><?= (int) $item['active'] === 1 ? 'Ativo' : 'Inativo' ?></span></td>
                            <td data-label="Ações" class="text-end"><span class="action-group"><a class="btn btn-sm btn-outline-primary" href="?type=<?= e($type) ?>&edit=<?= (int) $item['id'] ?>"><?= ui_icon('edit') ?> Editar</a><form class="d-inline" method="post" onsubmit="return confirm('Excluir este cadastro?')"><?= csrf_input() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="type" value="<?= e($type) ?>"><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit"><?= ui_icon('trash') ?> Excluir</button></form></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($currentItems === []): ?><tr><td colspan="4"><div class="empty-state"><?= ui_icon('palette') ?><h3 class="h6 fw-bold mt-2">Nenhum cadastro encontrado</h3><p class="small text-secondary mb-0">Crie a primeira opção para utilizá-la nos produtos.</p></div></td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
