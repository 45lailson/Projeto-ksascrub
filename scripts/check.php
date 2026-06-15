<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

$checks = [
    'Bootstrap CSS local' => is_file(__DIR__ . '/../assets/css/bootstrap.min.css'),
    'CSS da landing page' => is_file(__DIR__ . '/../assets/css/site.css'),
    'CSS administrativo' => is_file(__DIR__ . '/../assets/css/admin.css'),
    'JavaScript da landing page' => is_file(__DIR__ . '/../assets/js/site.js'),
    'Imagem demonstrativa atual' => is_file(__DIR__ . '/../uploads/demo/petroleo-capa.jpg'),
    'Imagem demonstrativa legada' => is_file(__DIR__ . '/../uploads/demo/petroleo-cover.jpg'),
    'Tabela admins' => table_exists($pdo, 'admins'),
    'Tabela scrubs' => table_exists($pdo, 'scrubs'),
    'Tabela scrub_images' => table_exists($pdo, 'scrub_images'),
    'Tabela settings' => table_exists($pdo, 'settings'),
    'Tabela activity_logs' => table_exists($pdo, 'activity_logs'),
    'Tabela catalog_colors' => table_exists($pdo, 'catalog_colors'),
    'Tabela catalog_sizes' => table_exists($pdo, 'catalog_sizes'),
    'Tabela scrub_colors' => table_exists($pdo, 'scrub_colors'),
    'Tabela scrub_sizes' => table_exists($pdo, 'scrub_sizes'),
    'Coluna scrubs.product_category' => column_exists($pdo, 'scrubs', 'product_category'),
];

header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Diagnóstico | KSA Scrubs</title>
    <link rel="stylesheet" href="<?= e(asset_url('css/bootstrap.min.css')) ?>">
    <style>body{background:#f5f6fa}.card{border:0;border-radius:1rem}.ok{color:#16703a}.fail{color:#a52a2a}code{word-break:break-all}</style>
</head>
<body>
<main class="container py-5" style="max-width:900px">
    <div class="card shadow-sm"><div class="card-body p-4">
        <h1 class="h3 fw-bold">Diagnóstico do projeto</h1>
        <p class="text-secondary">Use esta tela para conferir URLs, arquivos locais e tabelas principais.</p>
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>Item</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($checks as $label => $ok): ?>
                <tr><td><?= e($label) ?></td><td class="fw-bold <?= $ok ? 'ok' : 'fail' ?>"><?= $ok ? 'OK' : 'FALHOU' ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <h2 class="h5 mt-4">URLs calculadas</h2>
        <ul class="mb-0">
            <li>Base: <code><?= e(base_url()) ?></code></li>
            <li>Landing page: <code><?= e(base_url()) ?></code></li>
            <li>Painel: <code><?= e(base_url('admin/index.php')) ?></code></li>
            <li>CSS administrativo: <code><?= e(asset_url('css/admin.css')) ?></code></li>
            <li>Imagem de teste: <code><?= e(image_url('demo/petroleo-capa.jpg')) ?></code></li>
        </ul>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a class="btn btn-primary" href="<?= e(base_url()) ?>">Abrir landing page</a>
            <a class="btn btn-outline-primary" href="<?= e(base_url('login.php')) ?>">Abrir login</a>
        </div>
    </div></div>
</main>
</body>
</html>
