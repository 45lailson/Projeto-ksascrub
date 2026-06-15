<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin($pdo);

$record = [
    'name' => post_string('name'),
    'email' => post_string('email'),
    'active' => is_post() ? (isset($_POST['active']) ? 1 : 0) : 1,
];

if (is_post()) {
    try {
        csrf_validate();
        $password = post_string('password');
        $confirmation = post_string('password_confirmation');
        if (text_length((string) $record['name']) < 3) {
            throw new RuntimeException('Informe um nome com pelo menos 3 caracteres.');
        }
        if (!filter_var($record['email'], FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Informe um e-mail válido.');
        }
        if (strlen($password) < 10) {
            throw new RuntimeException('A senha deve possuir pelo menos 10 caracteres.');
        }
        if ($password !== $confirmation) {
            throw new RuntimeException('A confirmação da senha não confere.');
        }

        $record['email'] = text_lower((string) $record['email']);
        $stmt = $pdo->prepare('INSERT INTO admins (name, email, password_hash, active) VALUES (:name,:email,:password_hash,:active)');
        $stmt->execute([
            'name' => $record['name'],
            'email' => $record['email'],
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'active' => $record['active'],
        ]);
        log_activity($pdo, 'Administrador cadastrado: ' . $record['email']);
        flash('success', 'Administrador cadastrado com sucesso.');
        redirect(base_url('admin/admins/index.php'));
    } catch (Throwable $exception) {
        flash('danger', exception_message($exception, 'Não foi possível cadastrar o administrador. Confira se o e-mail já existe.'));
    }
}

$isEdit = false;
$pageTitle = 'Novo administrador';
require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="mb-4"><span class="page-kicker"><?= ui_icon('plus') ?> Segurança</span><h1 class="page-title">Novo administrador</h1><p class="page-subtitle">Cadastre um novo acesso para o painel.</p></div>
<?php require __DIR__ . '/_form.php'; ?>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
