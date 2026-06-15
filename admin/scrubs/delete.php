<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);
if (!is_post()) {
    http_response_code(405);
    exit('Método não permitido.');
}
$returnType = normalize_product_category(post_string('return_type', 'scrub'));
try {
    csrf_validate();
    $id = (int) ($_POST['id'] ?? 0);
    $scrub = find_scrub($pdo, $id);
    if ($scrub === null) {
        throw new RuntimeException('Produto não encontrado.');
    }
    $returnType = normalize_product_category((string) ($scrub['product_category'] ?? $returnType));
    $categoryInfo = product_category_info($returnType);
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('DELETE FROM scrubs WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $pdo->commit();
    foreach ($scrub['images'] as $image) {
        delete_scrub_image_file((string) $image['filename']);
    }
    log_activity($pdo, $categoryInfo['singular'] . ' excluído: ' . $scrub['name']);
    flash('success', $categoryInfo['singular'] . ' excluído com sucesso.');
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('danger', exception_message($exception, 'Não foi possível excluir o produto.'));
}
redirect(base_url('admin/scrubs/index.php?type=' . $returnType));
