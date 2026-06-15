<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id, name, email, active FROM admins WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    http_response_code(404);
    exit('Administrador não encontrado.');
}
$current = auth_admin();
$wasActive = (int) $record['active'] === 1;

if (is_post()) {
    try {
        csrf_validate();
        $record['name'] = post_string('name');
        $record['email'] = text_lower(post_string('email'));
        $record['active'] = isset($_POST['active']) ? 1 : 0;
        $password = post_string('password');
        $confirmation = post_string('password_confirmation');

        if (text_length((string) $record['name']) < 3) {
            throw new RuntimeException('Informe um nome com pelo menos 3 caracteres.');
        }
        if (!filter_var($record['email'], FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Informe um e-mail válido.');
        }
        if ($password !== '' && strlen($password) < 10) {
            throw new RuntimeException('A senha deve possuir pelo menos 10 caracteres.');
        }
        if ($password !== $confirmation) {
            throw new RuntimeException('A confirmação da senha não confere.');
        }
        if ((int) $record['id'] === (int) ($current['id'] ?? 0) && (int) $record['active'] !== 1) {
            throw new RuntimeException('Você não pode desativar a própria conta.');
        }
        if ($wasActive && (int) $record['active'] !== 1 && active_admin_count($pdo) <= 1) {
            throw new RuntimeException('O sistema precisa manter ao menos um administrador ativo.');
        }

        $sql = 'UPDATE admins SET name=:name, email=:email, active=:active';
        $params = ['name' => $record['name'], 'email' => $record['email'], 'active' => $record['active'], 'id' => $id];
        if ($password !== '') {
            $sql .= ', password_hash=:password_hash';
            $params['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $sql .= ' WHERE id=:id';
        $update = $pdo->prepare($sql);
        $update->execute($params);

        if ((int) $record['id'] === (int) ($current['id'] ?? 0)) {
            $_SESSION['admin']['name'] = (string) $record['name'];
            $_SESSION['admin']['email'] = (string) $record['email'];
        }
        log_activity($pdo, 'Administrador atualizado: ' . $record['email']);
        flash('success', 'Administrador atualizado com sucesso.');
        redirect(base_url('admin/admins/edit.php?id=' . $id));
    } catch (Throwable $exception) {
        flash('danger', exception_message($exception, 'Não foi possível atualizar o administrador. Confira se o e-mail já existe.'));
    }
}

$isEdit = true;
$pageTitle = 'Editar administrador';
require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="mb-4"><span class="page-kicker"><?= ui_icon('edit') ?> Segurança</span><h1 class="page-title">Editar administrador</h1><p class="page-subtitle">Atualize o perfil e o acesso ao painel.</p></div>
<?php require __DIR__ . '/_form.php'; ?>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
