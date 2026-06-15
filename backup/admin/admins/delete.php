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
    $current = auth_admin();
    if ($id === (int) ($current['id'] ?? 0)) {
        throw new RuntimeException('Você não pode excluir a própria conta.');
    }

    $stmt = $pdo->prepare('SELECT email, active FROM admins WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
    if (!$record) {
        throw new RuntimeException('Administrador não encontrado.');
    }
    if ((int) $record['active'] === 1 && active_admin_count($pdo) <= 1) {
        throw new RuntimeException('O sistema precisa manter ao menos um administrador ativo.');
    }

    $delete = $pdo->prepare('DELETE FROM admins WHERE id = :id');
    $delete->execute(['id' => $id]);
    log_activity($pdo, 'Administrador excluído: ' . $record['email']);
    flash('success', 'Administrador excluído com sucesso.');
} catch (Throwable $exception) {
    flash('danger', exception_message($exception, 'Não foi possível excluir o administrador.'));
}
redirect(base_url('admin/admins/index.php'));
