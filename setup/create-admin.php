<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

if (admin_count($pdo) > 0) {
    redirect(base_url('login.php'));
}

$error = null;
if (is_post()) {
    try {
        csrf_validate();
        $name = post_string('name');
        $email = text_lower(post_string('email'));
        $password = post_string('password');
        $confirmation = post_string('password_confirmation');

        if (text_length($name) < 3) {
            throw new RuntimeException('Informe um nome com pelo menos 3 caracteres.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Informe um e-mail válido.');
        }
        if (strlen($password) < 10) {
            throw new RuntimeException('A senha deve possuir pelo menos 10 caracteres.');
        }
        if ($password !== $confirmation) {
            throw new RuntimeException('A confirmação da senha não confere.');
        }

        $stmt = $pdo->prepare('INSERT INTO admins (name, email, password_hash) VALUES (:name, :email, :password_hash)');
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        log_activity($pdo, 'Primeiro administrador criado: ' . $email);
        flash('success', 'Administrador criado com sucesso. Faça login para continuar.');
        redirect(base_url('login.php'));
    } catch (Throwable $exception) {
        $error = exception_message($exception, 'Não foi possível criar o administrador. Verifique se o e-mail já foi utilizado.');
    }
}

$siteName = setting($pdo, 'site_name', APP_NAME);
$adminLogo = branding_image_url($pdo, 'admin_logo');
$siteLogo = branding_image_url($pdo, 'site_logo');
$loginLogo = $adminLogo !== '' ? $adminLogo : $siteLogo;
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Configuração inicial | <?= e($siteName) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/admin.css')) ?>">
</head>
<body class="auth-page">
<main class="auth-shell auth-shell-setup">
    <section class="auth-presentation" aria-label="Configuração inicial">
        <div class="auth-presentation-content">
            <span class="auth-eyebrow"><?= ui_icon('settings') ?> Primeiro acesso</span>
            <h1>Configure o painel em poucos passos.</h1>
            <p>Crie a conta principal para cadastrar scrubs, jalecos, crocs e personalizar a landing page.</p>
            <div class="auth-setup-note"><?= ui_icon('info') ?><span>Após a criação do primeiro usuário, esta rota será bloqueada automaticamente.</span></div>
        </div>
    </section>
    <section class="auth-panel">
        <div class="auth-panel-inner auth-panel-inner-wide">
            <a class="auth-brand" href="<?= e(base_url()) ?>" aria-label="Voltar para <?= e($siteName) ?>">
                <?php if ($loginLogo !== ''): ?>
                    <img src="<?= e($loginLogo) ?>" alt="<?= e($siteName) ?>">
                <?php else: ?>
                    <span class="auth-brand-fallback">KSA</span>
                <?php endif; ?>
            </a>
            <span class="page-kicker"><?= ui_icon('settings') ?> Configuração inicial</span>
            <h2 class="auth-title">Criar primeiro administrador</h2>
            <p class="auth-copy">Use uma senha com pelo menos 10 caracteres e guarde os dados em local seguro.</p>
            <?php if ($error !== null): ?><div class="alert alert-danger auth-alert"><?= e($error) ?></div><?php endif; ?>
            <form method="post" novalidate>
                <?= csrf_input() ?>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label" for="name">Nome</label><input class="form-control" id="name" name="name" required value="<?= e(post_string('name')) ?>" placeholder="Nome completo"></div>
                    <div class="col-12"><label class="form-label" for="email">E-mail</label><input class="form-control" id="email" name="email" type="email" required value="<?= e(post_string('email')) ?>" placeholder="email@exemplo.com"></div>
                    <div class="col-md-6"><label class="form-label" for="password">Senha</label><div class="password-field"><input class="form-control" id="password" name="password" type="password" required minlength="10" autocomplete="new-password"><button class="password-toggle" type="button" data-password-toggle="#password" aria-label="Mostrar ou ocultar senha"><?= ui_icon('eye') ?></button></div></div>
                    <div class="col-md-6"><label class="form-label" for="password_confirmation">Confirmar senha</label><div class="password-field"><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required minlength="10" autocomplete="new-password"><button class="password-toggle" type="button" data-password-toggle="#password_confirmation" aria-label="Mostrar ou ocultar senha"><?= ui_icon('eye') ?></button></div></div>
                </div>
                <button class="btn btn-admin btn-lg w-100 mt-4 auth-submit" type="submit"><?= ui_icon('check') ?> Criar administrador</button>
            </form>
        </div>
    </section>
</main>
<script src="<?= e(asset_url('js/admin.js')) ?>"></script>
</body>
</html>
