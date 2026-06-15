<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if (auth_admin() !== null) {
    redirect(base_url('admin/index.php'));
}
if (admin_count($pdo) === 0) {
    redirect(base_url('setup/create-admin.php'));
}

$error = null;
if (is_post()) {
    try {
        csrf_validate();
        $email = post_string('email');
        $password = post_string('password');
        if (!auth_login($pdo, $email, $password)) {
            throw new RuntimeException('E-mail ou senha inválidos.');
        }
        redirect(base_url('admin/index.php'));
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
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
    <title>Entrar | <?= e($siteName) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/admin.css')) ?>">
</head>
<body class="auth-page">
<main class="auth-shell">
    <section class="auth-presentation" aria-label="Apresentação do painel">
        <div class="auth-presentation-content">
            <span class="auth-eyebrow"><?= ui_icon('sparkles') ?> Gestão organizada</span>
            <h1>Seu catálogo profissional em um só lugar.</h1>
            <p>Atualize scrubs, jalecos, crocs, imagens, logos e textos da landing page com uma experiência simples e segura.</p>
            <div class="auth-feature-grid">
                <div class="auth-feature"><span><?= ui_icon('scrub') ?></span><strong>Catálogo</strong><small>Cadastre e publique modelos.</small></div>
                <div class="auth-feature"><span><?= ui_icon('image') ?></span><strong>Galeria</strong><small>Gerencie fotos com facilidade.</small></div>
                <div class="auth-feature"><span><?= ui_icon('palette') ?></span><strong>Identidade</strong><small>Personalize logos e conteúdo.</small></div>
            </div>
        </div>
        <div class="auth-presentation-orb auth-orb-one"></div>
        <div class="auth-presentation-orb auth-orb-two"></div>
    </section>
    <section class="auth-panel">
        <div class="auth-panel-inner">
            <a class="auth-brand" href="<?= e(base_url()) ?>" aria-label="Voltar para <?= e($siteName) ?>">
                <?php if ($loginLogo !== ''): ?>
                    <img src="<?= e($loginLogo) ?>" alt="<?= e($siteName) ?>">
                <?php else: ?>
                    <span class="auth-brand-fallback">KSA</span>
                <?php endif; ?>
            </a>
            <span class="page-kicker"><?= ui_icon('lock') ?> Acesso protegido</span>
            <h2 class="auth-title">Área administrativa</h2>
            <p class="auth-copy">Entre com seus dados para gerenciar o catálogo e a landing page.</p>
            <?php if ($error !== null): ?><div class="alert alert-danger auth-alert"><?= e($error) ?></div><?php endif; ?>
            <form method="post" novalidate>
                <?= csrf_input() ?>
                <div class="mb-3">
                    <label class="form-label" for="email">E-mail</label>
                    <input class="form-control form-control-lg" id="email" name="email" type="email" required autocomplete="email" value="<?= e(post_string('email')) ?>" placeholder="seuemail@exemplo.com">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Senha</label>
                    <div class="password-field">
                        <input class="form-control form-control-lg" id="password" name="password" type="password" required autocomplete="current-password" placeholder="Digite sua senha">
                        <button class="password-toggle" type="button" data-password-toggle="#password" aria-label="Mostrar ou ocultar senha"><?= ui_icon('eye') ?></button>
                    </div>
                </div>
                <button class="btn btn-admin btn-lg w-100 auth-submit" type="submit"><?= ui_icon('lock') ?> Entrar no painel</button>
            </form>
            <a class="auth-back-link" href="<?= e(base_url()) ?>">← Voltar para a landing page</a>
        </div>
    </section>
</main>
<script src="<?= e(asset_url('js/admin.js')) ?>"></script>
</body>
</html>
