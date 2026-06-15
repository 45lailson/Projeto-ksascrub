<?php
declare(strict_types=1);
$root = dirname(__DIR__);
$required = [
    'index.php', 'login.php', 'scrub.php',
    'config/app.php', 'config/database.php',
    'assets/css/bootstrap.min.css', 'assets/css/site.css', 'assets/css/admin.css',
    'assets/js/bootstrap.bundle.min.js', 'assets/js/site.js', 'assets/js/admin.js',
    'admin/index.php', 'admin/scrubs/index.php', 'admin/scrubs/create.php', 'admin/scrubs/edit.php',
    'admin/catalog-options/index.php', 'admin/admins/index.php', 'setup/create-admin.php',
    'database/schema.sql', 'database/seed.sql', 'database/migrations/001_upgrade_existing_installation.sql',
    'database/migrations/002_add_catalog_colors_sizes.sql',
    'database/migrations/003_add_product_categories.sql',
    'admin/crocs/index.php', 'admin/jalecos/index.php',
    'scripts/atualizar-banco.php', 'uploads/demo/petroleo-capa.jpg', 'uploads/demo/petroleo-cover.jpg',
];
$missing = [];
foreach ($required as $file) {
    if (!is_file($root . '/' . $file)) {
        $missing[] = $file;
    }
}
if ($missing !== []) {
    fwrite(STDERR, "Arquivos ausentes:\n- " . implode("\n- ", $missing) . "\n");
    exit(1);
}
echo "Estrutura conferida com sucesso.\n";
echo "Bootstrap local: assets/css/bootstrap.min.css\n";
echo "CSS da landing: assets/css/site.css\n";
echo "CSS do painel: assets/css/admin.css\n";
