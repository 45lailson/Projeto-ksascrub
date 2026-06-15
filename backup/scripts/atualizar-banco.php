<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Execute este arquivo apenas pelo terminal.');
}

require_once __DIR__ . '/../includes/bootstrap.php';

ensure_settings_table($pdo);
ensure_activity_logs_table($pdo);

$defaults = [
    'site_name' => 'KSA Scrubs',
    'whatsapp' => '5583999999999',
    'instagram' => 'https://www.instagram.com/ksascrubs/',
    'hero_title' => 'Scrubs que vestem confiança em cada detalhe.',
    'hero_text' => 'Conheça modelos pensados para unir mobilidade, acabamento elegante e praticidade durante todo o dia.',
];

foreach ($defaults as $key => $value) {
    $stmt = $pdo->prepare(
        'INSERT INTO settings (setting_key, setting_value) VALUES (:setting_key, :setting_value)
         ON DUPLICATE KEY UPDATE setting_value = setting_value'
    );
    $stmt->execute(['setting_key' => $key, 'setting_value' => $value]);
}

$pdo->exec("UPDATE scrub_images SET filename = 'demo/petroleo-capa.jpg' WHERE filename = 'demo/petroleo-cover.jpg'");
$pdo->exec("UPDATE scrub_images SET filename = 'demo/azul-claro-capa.jpg' WHERE filename = 'demo/azul-claro-cover.jpg'");

echo "Banco atualizado com sucesso.\n";
