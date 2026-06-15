<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'Painel';
$currentPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$admin = auth_admin();
$flashes = pull_flashes();
$adminLogo = branding_image_url($pdo, 'admin_logo');
$siteLogoForAdmin = branding_image_url($pdo, 'site_logo');
$brandDisplayLogo = $adminLogo !== '' ? $adminLogo : $siteLogoForAdmin;
$activeCatalogCategory = normalize_product_category((string) ($catalogCategory ?? get_string('type', 'scrub')));
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/admin.css')) ?>">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar" aria-label="Menu administrativo">
        <a class="admin-brand" href="<?= e(base_url('admin/index.php')) ?>">
            <?php if ($brandDisplayLogo !== ''): ?>
                <span class="admin-brand-mark admin-brand-mark-image"><img src="<?= e($brandDisplayLogo) ?>" alt="<?= e(setting($pdo, 'site_name', APP_NAME)) ?>"></span>
            <?php else: ?>
                <span class="admin-brand-mark">KSA</span>
            <?php endif; ?>
            <span><strong><?= e(setting($pdo, 'site_name', APP_NAME)) ?></strong><small>Painel administrativo</small></span>
        </a>
        <span class="admin-menu-label">Navegação</span>
        <nav class="admin-menu">
            <a class="admin-link <?= str_ends_with($currentPath, '/admin/index.php') ? 'active' : '' ?>" href="<?= e(base_url('admin/index.php')) ?>"><?= ui_icon('dashboard') ?><span>Dashboard</span></a>
            <a class="admin-link <?= str_contains($currentPath, '/admin/scrubs/') && $activeCatalogCategory === 'scrub' ? 'active' : '' ?>" href="<?= e(base_url('admin/scrubs/index.php?type=scrub')) ?>"><?= ui_icon('scrub') ?><span>Scrubs</span></a>
            <a class="admin-link <?= str_contains($currentPath, '/admin/scrubs/') && $activeCatalogCategory === 'jaleco' ? 'active' : '' ?>" href="<?= e(base_url('admin/scrubs/index.php?type=jaleco')) ?>"><?= ui_icon('coat') ?><span>Jalecos</span></a>
            <a class="admin-link <?= str_contains($currentPath, '/admin/scrubs/') && $activeCatalogCategory === 'crocs' ? 'active' : '' ?>" href="<?= e(base_url('admin/scrubs/index.php?type=crocs')) ?>"><?= ui_icon('shoe') ?><span>Crocs</span></a>
            <a class="admin-link <?= str_contains($currentPath, '/admin/catalog-options/') ? 'active' : '' ?>" href="<?= e(base_url('admin/catalog-options/index.php')) ?>"><?= ui_icon('palette') ?><span>Cores e tamanhos</span></a>
            <a class="admin-link <?= str_contains($currentPath, '/admin/admins/') ? 'active' : '' ?>" href="<?= e(base_url('admin/admins/index.php')) ?>"><?= ui_icon('users') ?><span>Administradores</span></a>
            <a class="admin-link <?= str_ends_with($currentPath, '/admin/settings.php') ? 'active' : '' ?>" href="<?= e(base_url('admin/settings.php')) ?>"><?= ui_icon('settings') ?><span>Configurações</span></a>
        </nav>
        <div class="admin-sidebar-bottom">
            <a class="admin-link" href="<?= e(base_url()) ?>" target="_blank" rel="noopener"><?= ui_icon('external') ?><span>Ver landing page</span></a>
            <div class="admin-user">
                <small>Administrador conectado</small>
                <strong><?= e($admin['name'] ?? '') ?></strong>
                <form class="mt-2" method="post" action="<?= e(base_url('logout.php')) ?>">
                    <?= csrf_input() ?>
                    <button class="btn btn-sm btn-outline-light w-100 d-flex gap-2 align-items-center justify-content-center" type="submit"><?= ui_icon('logout') ?> Sair</button>
                </form>
            </div>
        </div>
    </aside>
    <div class="sidebar-overlay" data-sidebar-close></div>
    <div class="admin-main">
        <header class="admin-topbar">
            <button class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1" type="button" data-sidebar-open aria-label="Abrir menu"><?= ui_icon('menu') ?> Menu</button>
            <span class="admin-topbar-brand">
                <span class="admin-topbar-dot <?= $brandDisplayLogo !== '' ? 'admin-topbar-dot-image' : '' ?>">
                    <?php if ($brandDisplayLogo !== ''): ?><img src="<?= e($brandDisplayLogo) ?>" alt="<?= e(setting($pdo, 'site_name', APP_NAME)) ?>"><?php else: ?>KSA<?php endif; ?>
                </span>
                <span><?= e(setting($pdo, 'site_name', APP_NAME)) ?></span>
            </span>
            <a class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1" href="<?= e(base_url()) ?>" target="_blank" rel="noopener"><?= ui_icon('external') ?><span class="d-none d-sm-inline">Ver site</span></a>
        </header>
        <main class="admin-content">
            <?php foreach ($flashes as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            <?php endforeach; ?>
