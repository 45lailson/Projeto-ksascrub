<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);
ensure_catalog_options_tables($pdo);

$catalogCategory = normalize_product_category(post_string('product_category', get_string('type', 'scrub')));
$categoryInfo = product_category_info($catalogCategory);
$selectedColorIds = post_int_list('color_ids');
$selectedSizeIds = post_int_list('size_ids');
$scrub = [
    'name' => post_string('name'),
    'material' => post_string('material'),
    'short_description' => post_string('short_description'),
    'description' => post_string('description'),
    'active' => is_post() ? (isset($_POST['active']) ? 1 : 0) : 1,
    'featured' => isset($_POST['featured']) ? 1 : 0,
    'images' => [],
    'color_ids' => $selectedColorIds,
    'size_ids' => $selectedSizeIds,
    'product_category' => $catalogCategory,
];

if (is_post()) {
    $storedFiles = [];
    try {
        csrf_validate();
        if (!product_categories_enabled($pdo)) {
            throw new RuntimeException('Atualize o banco antes de cadastrar categorias: execute php scripts/atualizar-banco.php.');
        }
        foreach (['name', 'material', 'short_description', 'description'] as $field) {
            if ($scrub[$field] === '') {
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
        $stmt = $pdo->prepare('INSERT INTO scrubs (name, slug, product_category, color_name, material, short_description, description, active, featured) VALUES (:name,:slug,:product_category,:color_name,:material,:short_description,:description,:active,:featured)');
        $stmt->execute([
            'name' => $scrub['name'],
            'slug' => unique_scrub_slug($pdo, (string) $scrub['name']),
            'product_category' => $catalogCategory,
            'color_name' => implode(', ', $colorNames),
            'material' => $scrub['material'],
            'short_description' => $scrub['short_description'],
            'description' => $scrub['description'],
            'active' => $scrub['active'],
            'featured' => $scrub['featured'],
        ]);
        $id = (int) $pdo->lastInsertId();
        sync_scrub_options($pdo, $id, $selectedColorIds, $selectedSizeIds);
        $storedFiles = store_scrub_images($pdo, $id, normalize_uploads('photos'));
        $pdo->commit();

        log_activity($pdo, $categoryInfo['singular'] . ' cadastrado: ' . $scrub['name']);
        flash('success', $categoryInfo['singular'] . ' cadastrado com sucesso.');
        redirect(base_url('admin/scrubs/index.php?type=' . $catalogCategory));
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        cleanup_uploaded_files($storedFiles);
        flash('danger', exception_message($exception, 'Não foi possível cadastrar o produto. Tente novamente.'));
    }
}

$pageTitle = 'Cadastrar ' . text_lower($categoryInfo['singular']);
require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4 page-header-actions">
    <div><span class="page-kicker"><?= ui_icon('plus') ?> Catálogo · <?= e($categoryInfo['plural']) ?></span><h1 class="page-title">Cadastrar <?= e(text_lower($categoryInfo['singular'])) ?></h1><p class="page-subtitle">Adicione as informações, selecione cores e tamanhos, defina a visibilidade e envie as fotos do novo modelo.</p></div>
    <a class="btn btn-outline-secondary align-self-lg-center" href="<?= e(base_url('admin/scrubs/index.php?type=' . $catalogCategory)) ?>">← Voltar para <?= e(text_lower($categoryInfo['plural'])) ?></a>
</div>
<?php if (!product_categories_enabled($pdo)): ?><div class="alert alert-warning">Execute <code>php scripts/atualizar-banco.php</code> antes de salvar produtos separados por categoria.</div><?php endif; ?>
<?php require __DIR__ . '/_form.php'; ?>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
