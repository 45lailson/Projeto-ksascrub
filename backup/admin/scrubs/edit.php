<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);

$id = (int) ($_GET['id'] ?? 0);
$scrub = find_scrub($pdo, $id);
if ($scrub === null) {
    http_response_code(404);
    exit('Scrub não encontrado.');
}

if (is_post()) {
    $storedFiles = [];
    try {
        csrf_validate();
        $data = [
            'name' => post_string('name'),
            'color_name' => post_string('color_name'),
            'material' => post_string('material'),
            'short_description' => post_string('short_description'),
            'description' => post_string('description'),
            'active' => isset($_POST['active']) ? 1 : 0,
            'featured' => isset($_POST['featured']) ? 1 : 0,
        ];
        foreach (['name', 'color_name', 'material', 'short_description', 'description'] as $field) {
            if ($data[$field] === '') {
                throw new RuntimeException('Preencha todos os campos obrigatórios.');
            }
        }

        $pdo->beginTransaction();
        $stmt = $pdo->prepare('UPDATE scrubs SET name=:name, slug=:slug, color_name=:color_name, material=:material, short_description=:short_description, description=:description, active=:active, featured=:featured WHERE id=:id');
        $stmt->execute($data + ['slug' => unique_scrub_slug($pdo, $data['name'], $id), 'id' => $id]);
        $storedFiles = store_scrub_images($pdo, $id, normalize_uploads('photos'));
        $pdo->commit();

        log_activity($pdo, 'Scrub atualizado: ' . $data['name']);
        flash('success', 'Scrub atualizado com sucesso.');
        redirect(base_url('admin/scrubs/edit.php?id=' . $id));
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        cleanup_uploaded_files($storedFiles);
        flash('danger', exception_message($exception, 'Não foi possível atualizar o scrub. Tente novamente.'));
    }
    $scrub = find_scrub($pdo, $id) ?? $scrub;
}

$pageTitle = 'Editar scrub';
require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4 page-header-actions">
    <div><span class="page-kicker"><?= ui_icon('edit') ?> Catálogo</span><h1 class="page-title">Editar scrub</h1><p class="page-subtitle">Atualize os dados do modelo e gerencie as fotos apresentadas na landing page.</p></div>
    <a class="btn btn-outline-secondary align-self-lg-center" href="<?= e(base_url('scrub.php?slug=' . rawurlencode((string) $scrub['slug']))) ?>" target="_blank" rel="noopener"><?= ui_icon('external') ?> Ver no catálogo</a>
</div>
<?php require __DIR__ . '/_form.php'; ?>
<?php if (($scrub['images'] ?? []) !== []): ?>
<section class="card-clean form-card mt-4">
    <div class="section-card-header px-0 pt-0"><div><h2>Fotos cadastradas</h2><p>A primeira imagem é utilizada como capa do modelo.</p></div></div>
    <div class="photo-preview-grid mt-3">
    <?php foreach ($scrub['images'] as $index => $image): ?>
        <div class="photo-preview-card photo-current-card">
            <?php if ($index === 0): ?><span class="photo-current-cover">Capa</span><?php endif; ?>
            <?php $storedImageUrl = safe_image_url((string) $image['filename']); ?>
            <?php if ($storedImageUrl !== ''): ?>
                <img src="<?= e($storedImageUrl) ?>" alt="Foto de <?= e($scrub['name']) ?>">
            <?php else: ?>
                <div class="photo-missing-placeholder"><?= ui_icon('image') ?><span>Arquivo não encontrado</span></div>
            <?php endif; ?>
            <div class="photo-preview-label"><?= e($image['original_name']) ?></div>
            <form class="p-2 pt-0" method="post" action="<?= e(base_url('admin/scrubs/delete-photo.php')) ?>" onsubmit="return confirm('Remover esta foto?')">
                <?= csrf_input() ?>
                <input type="hidden" name="scrub_id" value="<?= $id ?>">
                <input type="hidden" name="image_id" value="<?= (int) $image['id'] ?>">
                <button class="btn btn-sm btn-outline-danger w-100" type="submit"><?= ui_icon('trash') ?> Remover</button>
            </form>
        </div>
    <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
