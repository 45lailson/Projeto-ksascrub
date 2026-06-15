<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Execute este arquivo apenas pelo terminal.');
}

require_once __DIR__ . '/../includes/bootstrap.php';

ensure_settings_table($pdo);
ensure_activity_logs_table($pdo);
ensure_catalog_options_tables($pdo);
ensure_product_category_column($pdo);

$defaults = [
    'site_name' => 'KSA Scrubs',
    'whatsapp' => '5583999999999',
    'instagram' => 'https://www.instagram.com/ksascrubs/',
    'hero_title' => 'Conforto, cuidado e estilo para sua rotina.',
    'hero_text' => 'Explore scrubs, jalecos e crocs pensados para unir praticidade, leveza e uma apresentação profissional em todos os momentos.',
];

foreach ($defaults as $key => $value) {
    $stmt = $pdo->prepare(
        'INSERT INTO settings (setting_key, setting_value) VALUES (:setting_key, :setting_value)
         ON DUPLICATE KEY UPDATE setting_value = setting_value'
    );
    $stmt->execute(['setting_key' => $key, 'setting_value' => $value]);
}

$sizeStmt = $pdo->prepare(
    'INSERT INTO catalog_sizes (name, sort_order, active) VALUES (:name, :sort_order, 1)
     ON DUPLICATE KEY UPDATE sort_order = VALUES(sort_order)'
);
foreach ([['PP', 10], ['P', 20], ['M', 30], ['G', 40], ['GG', 50], ['XG', 60]] as [$name, $sortOrder]) {
    $sizeStmt->execute(['name' => $name, 'sort_order' => $sortOrder]);
}

$pdo->exec("INSERT IGNORE INTO catalog_colors (name, active)
            SELECT DISTINCT TRIM(color_name), 1 FROM scrubs WHERE TRIM(color_name) <> ''");
$pdo->exec("INSERT IGNORE INTO scrub_colors (scrub_id, color_id)
            SELECT s.id, c.id
            FROM scrubs s
            INNER JOIN catalog_colors c ON c.name = TRIM(s.color_name)
            WHERE TRIM(s.color_name) <> ''");

$pdo->exec("UPDATE scrub_images SET filename = 'demo/petroleo-capa.jpg' WHERE filename = 'demo/petroleo-cover.jpg'");
$pdo->exec("UPDATE scrub_images SET filename = 'demo/azul-claro-capa.jpg' WHERE filename = 'demo/azul-claro-cover.jpg'");

echo "Banco atualizado com sucesso.\n";
echo "Estruturas atualizadas: categorias de produtos, catalog_colors, catalog_sizes, scrub_colors e scrub_sizes.\n";
echo "Produtos antigos foram mantidos na categoria Scrubs. Revise cores e tamanhos quando necessário.\n";
