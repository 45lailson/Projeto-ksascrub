<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? APP_NAME;
$siteName = setting($pdo, 'site_name', APP_NAME);
$siteLogo = branding_image_url($pdo, 'site_logo');
$whatsappDefault = whatsapp_url($pdo, 'Olá! Gostaria de conhecer os scrubs disponíveis.');
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Catálogo digital de scrubs, jalecos e crocs com conforto, praticidade e acabamento elegante.">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/site.css')) ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg site-navbar" aria-label="Navegação principal">
    <div class="container py-2">
        <a class="brand" href="<?= e(base_url()) ?>" aria-label="Página inicial <?= e($siteName) ?>">
            <?php if ($siteLogo !== ''): ?>
                <img class="brand-logo-image" src="<?= e($siteLogo) ?>" alt="<?= e($siteName) ?>">
            <?php else: ?>
                <span class="brand-text"><span class="brand-main">KSA</span><span class="brand-sub">SCRUBS</span></span>
            <?php endif; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="siteNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?= e(base_url('#categorias')) ?>">Categorias</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(base_url('#catalogo')) ?>">Catálogo</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(base_url('#diferenciais')) ?>">Diferenciais</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(base_url('#sobre')) ?>">Sobre</a></li>
                <li class="nav-item"><a class="btn btn-outline-brand rounded-pill px-3 ms-lg-2" href="<?= e($whatsappDefault) ?>" target="_blank" rel="noopener"><?= ui_icon('whatsapp') ?> Atendimento</a></li>
            </ul>
        </div>
    </div>
</nav>
