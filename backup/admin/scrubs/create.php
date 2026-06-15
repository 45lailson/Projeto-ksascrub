<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);

$scrub = [
    'name' => post_string('name'),
    'color_name' => post_string('color_name'),
    'material' => post_string('material'),
    'short_description' => post_string('short_description'),
    'description' => post_string('description'),
    'active' => is_post() ? (isset($_POST['active']) ? 1 : 0) : 1,
    'featured' => isset($_POST['featured']) ? 1 : 0,
    'images' => [],
];

if (is_post()) {
    $storedFiles = [];
    try {
        csrf_validate();
        foreach (['name', 'color_name', 'material', 'short_description', 'description'] as $field) {
            if ($scrub[$field] === '') {
                throw new RuntimeException('Preencha todos os campos obrigatórios.');
            }
        }

        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO scrubs (name, slug, color_name, material, short_description, description, active, featured) VALUES (:name,:slug,:color_name,:material,:short_description,:description,:active,:featured)');
        $stmt->execute([
            'name' => $scrub['name'],
            'slug' => unique_scrub_slug($pdo, (string) $scrub['name']),
            'color_name' => $scrub['color_name'],
            'material' => $scrub['material'],
            'short_description' => $scrub['short_description'],
            'description' => $scrub['description'],
            'active' => $scrub['active'],
            'featured' => $scrub['featured'],
        ]);
        $id = (int) $pdo->lastInsertId();
        $storedFiles = store_scrub_images($pdo, $id, normalize_uploads('photos'));
        $pdo->commit();

        log_activity($pdo, 'Scrub cadastrado: ' . $scrub['name']);
        flash('success', 'Scrub cadastrado com sucesso.');
        redirect(base_url('admin/scrubs/index.php'));
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        cleanup_uploaded_files($storedFiles);
        flash('danger', exception_message($exception, 'Não foi possível cadastrar o scrub. Tente novamente.'));
    }
}

$pageTitle = 'Cadastrar scrub';
require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4 page-header-actions">
    <div><span class="page-kicker"><?= ui_icon('plus') ?> Catálogo</span><h1 class="page-title">Cadastrar scrub</h1><p class="page-subtitle">Adicione as informações, defina a visibilidade e envie as fotos do novo modelo.</p></div>
    <a class="btn btn-outline-secondary align-self-lg-center" href="<?= e(base_url('admin/scrubs/index.php')) ?>">← Voltar para a listagem</a>
</div>
<?php require __DIR__ . '/_form.php'; ?>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
