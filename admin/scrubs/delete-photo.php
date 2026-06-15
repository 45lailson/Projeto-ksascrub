<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);
if (!is_post()) {
    http_response_code(405);
    exit('Método não permitido.');
}

$scrubId = (int) ($_POST['scrub_id'] ?? 0);
try {
    csrf_validate();
    $imageId = (int) ($_POST['image_id'] ?? 0);
    $stmt = $pdo->prepare('SELECT si.*, s.name AS scrub_name FROM scrub_images si INNER JOIN scrubs s ON s.id = si.scrub_id WHERE si.id = :id AND si.scrub_id = :scrub_id LIMIT 1');
    $stmt->execute(['id' => $imageId, 'scrub_id' => $scrubId]);
    $image = $stmt->fetch();
    if (!$image) {
        throw new RuntimeException('Foto não encontrada.');
    }
    $delete = $pdo->prepare('DELETE FROM scrub_images WHERE id = :id');
    $delete->execute(['id' => $imageId]);
    delete_scrub_image_file((string) $image['filename']);
    log_activity($pdo, 'Foto removida do produto: ' . $image['scrub_name']);
    flash('success', 'Foto removida com sucesso.');
} catch (Throwable $exception) {
    flash('danger', exception_message($exception, 'Não foi possível remover a foto.'));
}
redirect(base_url('admin/scrubs/edit.php?id=' . $scrubId));
