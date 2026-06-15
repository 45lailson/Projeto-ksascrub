<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);
if (!is_post()) {
    http_response_code(405);
    exit('Método não permitido.');
}

try {
    csrf_validate();
    $id = (int) ($_POST['id'] ?? 0);
    $scrub = find_scrub($pdo, $id);
    if ($scrub === null) {
        throw new RuntimeException('Scrub não encontrado.');
    }

    $pdo->beginTransaction();
    $stmt = $pdo->prepare('DELETE FROM scrubs WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $pdo->commit();

    foreach ($scrub['images'] as $image) {
        delete_scrub_image_file((string) $image['filename']);
    }
    log_activity($pdo, 'Scrub excluído: ' . $scrub['name']);
    flash('success', 'Scrub excluído com sucesso.');
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('danger', exception_message($exception, 'Não foi possível excluir o scrub.'));
}
redirect(base_url('admin/scrubs/index.php'));
