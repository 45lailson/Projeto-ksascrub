<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);
ensure_catalog_options_tables($pdo);

$id = (int) ($_GET['id'] ?? 0);
$scrub = find_scrub($pdo, $id);
if ($scrub === null) {
    http_response_code(404);
    exit('Produto não encontrado.');
}
$catalogCategory = normalize_product_category((string) ($scrub['product_category'] ?? 'scrub'));
$categoryInfo = product_category_info($catalogCategory);

if (is_post()) {
    $storedFiles = [];
    try {
        csrf_validate();
        if (!product_categories_enabled($pdo)) {
            throw new RuntimeException('Atualize o banco antes de editar categorias: execute php scripts/atualizar-banco.php.');
        }
        $selectedColorIds = post_int_list('color_ids');
        $selectedSizeIds = post_int_list('size_ids');
        $catalogCategory = normalize_product_category(post_string('product_category', $catalogCategory));
        $categoryInfo = product_category_info($catalogCategory);
        $data = [
            'name' => post_string('name'),
            'material' => post_string('material'),
            'short_description' => post_string('short_description'),
            'description' => post_string('description'),
            'active' => isset($_POST['active']) ? 1 : 0,
            'featured' => isset($_POST['featured']) ? 1 : 0,
            'color_ids' => $selectedColorIds,
            'size_ids' => $selectedSizeIds,
            'product_category' => $catalogCategory,
        ];
        foreach (['name', 'material', 'short_description', 'description'] as $field) {
            if ($data[$field] === '') {
                throw new RuntimeException('Preencha todos os campos obrigatórios.');
            }
        }
        if ($selectedColorIds === []) {
            throw new RuntimeException('Selecione ao menos uma cor para o produto.');
        }
        if ($selectedSizeIds === []) {
            throw new RuntimeException('Selecione ao menos um tamanho para o produto.');
        }
        $colorNames = catalog_color_names($pdo, $selectedColorIds);
        if (count($colorNames) !== count($selectedColorIds)) {
            throw new RuntimeException('Selecione apenas cores válidas e ativas.');
        }

        $pdo->beginTransaction();
        $stmt = $pdo->prepare('UPDATE scrubs SET name=:name, slug=:slug, product_category=:product_category, color_name=:color_name, material=:material, short_description=:short_description, description=:description, active=:active, featured=:featured WHERE id=:id');
        $stmt->execute([
            'name' => $data['name'],
            'slug' => unique_scrub_slug($pdo, $data['name'], $id),
            'product_category' => $catalogCategory,
            'color_name' => implode(', ', $colorNames),
            'material' => $data['material'],
            'short_description' => $data['short_description'],
            'description' => $data['description'],
            'active' => $data['active'],
            'featured' => $data['featured'],
            'id' => $id,
        ]);
        sync_scrub_options($pdo, $id, $selectedColorIds, $selectedSizeIds);
        $storedFiles = store_scrub_images($pdo, $id, normalize_uploads('photos'));
        $pdo->commit();

        log_activity($pdo, $categoryInfo['singular'] . ' atualizado: ' . $data['name']);
        flash('success', $categoryInfo['singular'] . ' atualizado com sucesso.');
        redirect(base_url('admin/scrubs/edit.php?id=' . $id));
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        cleanup_uploaded_files($storedFiles);
        flash('danger', exception_message($exception, 'Não foi possível atualizar o produto. Tente novamente.'));
        $scrub = array_merge($scrub, [
            'name' => post_string('name'),
            'material' => post_string('material'),
            'short_description' => post_string('short_description'),
            'description' => post_string('description'),
            'active' => isset($_POST['active']) ? 1 : 0,
            'featured' => isset($_POST['featured']) ? 1 : 0,
            'color_ids' => post_int_list('color_ids'),
            'size_ids' => post_int_list('size_ids'),
            'product_category' => $catalogCategory,
        ]);
    }
}

$pageTitle = 'Editar ' . text_lower($categoryInfo['singular']);
require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4 page-header-actions">
    <div><span class="page-kicker"><?= ui_icon('edit') ?> Catálogo · <?= e($categoryInfo['plural']) ?></span><h1 class="page-title">Editar <?= e(text_lower($categoryInfo['singular'])) ?></h1><p class="page-subtitle">Atualize os dados, cores, tamanhos e fotos apresentadas na landing page.</p></div>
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
            <?php if ($storedImageUrl !== ''): ?><img src="<?= e($storedImageUrl) ?>" alt="Foto de <?= e($scrub['name']) ?>"><?php else: ?><div class="photo-missing-placeholder"><?= ui_icon('image') ?><span>Arquivo não encontrado</span></div><?php endif; ?>
            <div class="photo-preview-label"><?= e($image['original_name']) ?></div>
            <form class="p-2 pt-0" method="post" action="<?= e(base_url('admin/scrubs/delete-photo.php')) ?>" onsubmit="return confirm('Remover esta foto?')">
                <?= csrf_input() ?><input type="hidden" name="scrub_id" value="<?= $id ?>"><input type="hidden" name="image_id" value="<?= (int) $image['id'] ?>"><button class="btn btn-sm btn-outline-danger w-100" type="submit"><?= ui_icon('trash') ?> Remover</button>
            </form>
        </div>
    <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
