<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function text_lower(string $value): string
{
    return function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
}

function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function ui_icon(string $name, string $class = ''): string
{
    $icons = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'scrub' => '<path d="M9 4 7 7 3 9l3 4v8h12v-8l3-4-4-2-2-3"/><path d="M9 4c.7 1.3 1.7 2 3 2s2.3-.7 3-2"/><path d="M9 13h6"/>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-2.12 2.12-.06-.06a1.7 1.7 0 0 0-1.88-.34 1.7 1.7 0 0 0-1 1.55V20.3h-3v-.09a1.7 1.7 0 0 0-1-1.55 1.7 1.7 0 0 0-1.88.34l-.06.06-2.12-2.12.06-.06A1.7 1.7 0 0 0 7.08 15a1.7 1.7 0 0 0-1.55-1H5.4v-3h.13a1.7 1.7 0 0 0 1.55-1 1.7 1.7 0 0 0-.34-1.88l-.06-.06L8.8 5.94l.06.06a1.7 1.7 0 0 0 1.88.34 1.7 1.7 0 0 0 1-1.55V4.7h3v.09a1.7 1.7 0 0 0 1 1.55 1.7 1.7 0 0 0 1.88-.34l.06-.06 2.12 2.12-.06.06A1.7 1.7 0 0 0 19.4 10a1.7 1.7 0 0 0 1.55 1h.13v3h-.13a1.7 1.7 0 0 0-1.55 1Z"/>',
        'external' => '<path d="M14 3h7v7"/><path d="M10 14 21 3"/><path d="M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/>',
        'logout' => '<path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M21 19V5a2 2 0 0 0-2-2h-6"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'filter' => '<path d="M4 5h16M7 12h10M10 19h4"/>',
        'image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path d="m21 15-5-5L5 20"/>',
        'eye' => '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/>',
        'edit' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
        'trash' => '<path d="M3 6h18M8 6V4h8v2m3 0-1 15H6L5 6m5 4v7m4-7v7"/>',
        'whatsapp' => '<path d="M20.5 11.7a8.3 8.3 0 0 1-12.3 7.2L3 20.3l1.4-5A8.3 8.3 0 1 1 20.5 11.7Z"/><path d="M8.3 8.1c.2-.5.5-.5.8-.5h.5c.2 0 .4.1.5.4l.7 1.6c.1.3.1.5-.1.7l-.5.6c.6 1.1 1.5 2 2.7 2.6l.7-.8c.2-.2.4-.3.7-.1l1.6.7c.3.1.4.3.4.6 0 .5-.2 1.3-.6 1.6-.4.4-1.1.6-1.8.5-1.2-.2-2.8-.8-4.4-2.2-1.5-1.3-2.4-2.8-2.7-4-.2-.7.1-1.3.5-1.7Z"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
        'sparkles' => '<path d="m12 3-1.6 4.4L6 9l4.4 1.6L12 15l1.6-4.4L18 9l-4.4-1.6Z"/><path d="m19 16-.7 2.3L16 19l2.3.7L19 22l.7-2.3L22 19l-2.3-.7Z"/><path d="m4 15-.7 2.3L1 18l2.3.7L4 21l.7-2.3L7 18l-2.3-.7Z"/>',
        'check' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 2.6 2.6L16.5 9"/>',
        'zoom' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5M10.5 7.5v6m-3-3h6"/>',
        'upload' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5M12 3v12"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'chevron-left' => '<path d="m15 18-6-6 6-6"/>',
        'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
        'lock' => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'palette' => '<circle cx="12" cy="12" r="9"/><circle cx="8" cy="10" r="1"/><circle cx="12" cy="7" r="1"/><circle cx="16" cy="10" r="1"/><path d="M14 16c0 1.1.9 2 2 2h1"/>',
        'coat' => '<path d="M9 3h6l1.5 3L20 8l-2 13H6L4 8l3.5-2L9 3Z"/><path d="M9 3c.5 1.4 1.5 2 3 2s2.5-.6 3-2"/><path d="M12 5v16M8 12h2m4 0h2"/>',
        'shoe' => '<path d="M4 14c2.8 0 4.8-1.2 6.5-4.5l2-3.5 3 1.8c.8.5 1.4 1.2 1.8 2l2.2 4.2c.8 1.5-.3 3.3-2 3.3H6.2C4.4 17.3 3 16 3 14.5c0-.3.3-.5 1-.5Z"/><path d="M11 13h6M8.5 15.5h9"/>',
        'layers' => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 16 9 5 9-5"/>',
        'tag' => '<path d="M20 13 13 20l-9-9V4h7l9 9Z"/><circle cx="8.5" cy="8.5" r="1.5"/>',
    ];

    $content = $icons[$name] ?? $icons['info'];
    return '<svg class="ui-icon ' . e($class) . '" width="18" height="18" style="width:1em;height:1em;max-width:1em;max-height:1em;flex:0 0 1em" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $content . '</svg>';
}


/** @return array<string,array{singular:string,plural:string,description:string,icon:string,accent:string}> */
function product_categories(): array
{
    return [
        'scrub' => [
            'singular' => 'Scrub',
            'plural' => 'Scrubs',
            'description' => 'Conjuntos confortáveis e funcionais para a rotina profissional.',
            'icon' => 'scrub',
            'accent' => 'rose',
        ],
        'jaleco' => [
            'singular' => 'Jaleco',
            'plural' => 'Jalecos',
            'description' => 'Proteção, presença e acabamento elegante para o dia a dia.',
            'icon' => 'coat',
            'accent' => 'sage',
        ],
        'crocs' => [
            'singular' => 'Crocs',
            'plural' => 'Crocs',
            'description' => 'Calçados leves e práticos para acompanhar jornadas intensas.',
            'icon' => 'shoe',
            'accent' => 'blue',
        ],
    ];
}

function normalize_product_category(string $category): string
{
    $normalized = trim(text_lower($category));
    return array_key_exists($normalized, product_categories()) ? $normalized : 'scrub';
}

/** @return array{singular:string,plural:string,description:string,icon:string,accent:string} */
function product_category_info(string $category): array
{
    $categories = product_categories();
    return $categories[normalize_product_category($category)];
}

function column_exists(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.columns
         WHERE table_schema = DATABASE() AND table_name = :table_name AND column_name = :column_name'
    );
    $stmt->execute(['table_name' => $table, 'column_name' => $column]);
    return (int) $stmt->fetchColumn() > 0;
}

function index_exists(PDO $pdo, string $table, string $index): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.statistics
         WHERE table_schema = DATABASE() AND table_name = :table_name AND index_name = :index_name'
    );
    $stmt->execute(['table_name' => $table, 'index_name' => $index]);
    return (int) $stmt->fetchColumn() > 0;
}

function ensure_product_category_column(PDO $pdo): void
{
    if (!table_exists($pdo, 'scrubs')) {
        return;
    }
    if (!column_exists($pdo, 'scrubs', 'product_category')) {
        $pdo->exec("ALTER TABLE scrubs ADD COLUMN product_category VARCHAR(20) NOT NULL DEFAULT 'scrub' AFTER slug");
    }
    $pdo->exec("UPDATE scrubs SET product_category = 'scrub' WHERE product_category NOT IN ('scrub', 'jaleco', 'crocs') OR product_category IS NULL OR product_category = ''");
    if (!index_exists($pdo, 'scrubs', 'idx_scrubs_category_active_featured')) {
        $pdo->exec('CREATE INDEX idx_scrubs_category_active_featured ON scrubs (product_category, active, featured)');
    }
}

function product_categories_enabled(PDO $pdo): bool
{
    return table_exists($pdo, 'scrubs') && column_exists($pdo, 'scrubs', 'product_category');
}

function ensure_settings_table(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
}

function ensure_activity_logs_table(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS activity_logs (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            description VARCHAR(255) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
}


function ensure_catalog_options_tables(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS catalog_colors (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS catalog_sizes (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(50) NOT NULL UNIQUE,
            sort_order INT UNSIGNED NOT NULL DEFAULT 0,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS scrub_colors (
            scrub_id INT UNSIGNED NOT NULL,
            color_id INT UNSIGNED NOT NULL,
            PRIMARY KEY (scrub_id, color_id),
            CONSTRAINT fk_scrub_colors_scrub FOREIGN KEY (scrub_id) REFERENCES scrubs(id) ON DELETE CASCADE,
            CONSTRAINT fk_scrub_colors_color FOREIGN KEY (color_id) REFERENCES catalog_colors(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS scrub_sizes (
            scrub_id INT UNSIGNED NOT NULL,
            size_id INT UNSIGNED NOT NULL,
            PRIMARY KEY (scrub_id, size_id),
            CONSTRAINT fk_scrub_sizes_scrub FOREIGN KEY (scrub_id) REFERENCES scrubs(id) ON DELETE CASCADE,
            CONSTRAINT fk_scrub_sizes_size FOREIGN KEY (size_id) REFERENCES catalog_sizes(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
}

/** @return list<int> */
function post_int_list(string $key): array
{
    $values = $_POST[$key] ?? [];
    if (!is_array($values)) {
        $values = [$values];
    }
    $result = [];
    foreach ($values as $value) {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        if (is_int($id) && $id > 0) {
            $result[$id] = $id;
        }
    }
    return array_values($result);
}

/** @return list<array<string,mixed>> */
function catalog_colors(PDO $pdo, bool $activeOnly = true): array
{
    if (!table_exists($pdo, 'catalog_colors')) {
        return [];
    }
    $sql = 'SELECT * FROM catalog_colors' . ($activeOnly ? ' WHERE active = 1' : '') . ' ORDER BY name ASC, id ASC';
    return $pdo->query($sql)->fetchAll();
}

/** @return list<array<string,mixed>> */
function catalog_sizes(PDO $pdo, bool $activeOnly = true): array
{
    if (!table_exists($pdo, 'catalog_sizes')) {
        return [];
    }
    $sql = 'SELECT * FROM catalog_sizes' . ($activeOnly ? ' WHERE active = 1' : '') . ' ORDER BY sort_order ASC, name ASC, id ASC';
    return $pdo->query($sql)->fetchAll();
}

/** @return list<array<string,mixed>> */
function scrub_colors(PDO $pdo, int $scrubId): array
{
    if (!table_exists($pdo, 'catalog_colors') || !table_exists($pdo, 'scrub_colors')) {
        return [];
    }
    $stmt = $pdo->prepare(
        'SELECT c.* FROM catalog_colors c
         INNER JOIN scrub_colors sc ON sc.color_id = c.id
         WHERE sc.scrub_id = :scrub_id
         ORDER BY c.name ASC, c.id ASC'
    );
    $stmt->execute(['scrub_id' => $scrubId]);
    return $stmt->fetchAll();
}

/** @return list<array<string,mixed>> */
function scrub_sizes(PDO $pdo, int $scrubId): array
{
    if (!table_exists($pdo, 'catalog_sizes') || !table_exists($pdo, 'scrub_sizes')) {
        return [];
    }
    $stmt = $pdo->prepare(
        'SELECT s.* FROM catalog_sizes s
         INNER JOIN scrub_sizes ss ON ss.size_id = s.id
         WHERE ss.scrub_id = :scrub_id
         ORDER BY s.sort_order ASC, s.name ASC, s.id ASC'
    );
    $stmt->execute(['scrub_id' => $scrubId]);
    return $stmt->fetchAll();
}

/** @param array<string,mixed> $scrub @return array<string,mixed> */
function enrich_scrub_options(PDO $pdo, array $scrub): array
{
    $colors = scrub_colors($pdo, (int) $scrub['id']);
    $sizes = scrub_sizes($pdo, (int) $scrub['id']);
    $legacyColor = trim((string) ($scrub['color_name'] ?? ''));
    if ($colors === [] && $legacyColor !== '') {
        $colors = [['id' => 0, 'name' => $legacyColor, 'active' => 1]];
    }
    $scrub['colors'] = $colors;
    $scrub['sizes'] = $sizes;
    $scrub['color_ids'] = array_values(array_filter(array_map(static fn(array $color): int => (int) ($color['id'] ?? 0), $colors)));
    $scrub['size_ids'] = array_values(array_filter(array_map(static fn(array $size): int => (int) ($size['id'] ?? 0), $sizes)));
    $scrub['color_names'] = array_values(array_map(static fn(array $color): string => (string) ($color['name'] ?? ''), $colors));
    $scrub['size_names'] = array_values(array_map(static fn(array $size): string => (string) ($size['name'] ?? ''), $sizes));
    return $scrub;
}

/** @param list<int> $ids @return list<array<string,mixed>> */
function valid_catalog_options(PDO $pdo, string $table, array $ids): array
{
    if (!in_array($table, ['catalog_colors', 'catalog_sizes'], true)) {
        throw new InvalidArgumentException('Tabela de opção inválida.');
    }
    $ids = array_values(array_unique(array_filter($ids, static fn(int $id): bool => $id > 0)));
    if ($ids === []) {
        return [];
    }
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare('SELECT * FROM ' . $table . ' WHERE active = 1 AND id IN (' . $placeholders . ')');
    $stmt->execute($ids);
    return $stmt->fetchAll();
}

/** @param list<int> $colorIds @param list<int> $sizeIds */
function sync_scrub_options(PDO $pdo, int $scrubId, array $colorIds, array $sizeIds): void
{
    foreach (['catalog_colors', 'catalog_sizes', 'scrub_colors', 'scrub_sizes'] as $requiredTable) {
        if (!table_exists($pdo, $requiredTable)) {
            throw new RuntimeException('Atualize o banco antes de cadastrar cores e tamanhos: execute php scripts/atualizar-banco.php.');
        }
    }
    $colors = valid_catalog_options($pdo, 'catalog_colors', $colorIds);
    $sizes = valid_catalog_options($pdo, 'catalog_sizes', $sizeIds);
    if (count($colors) !== count(array_unique($colorIds))) {
        throw new RuntimeException('Selecione apenas cores válidas e ativas.');
    }
    if (count($sizes) !== count(array_unique($sizeIds))) {
        throw new RuntimeException('Selecione apenas tamanhos válidos e ativos.');
    }
    if ($colors === []) {
        throw new RuntimeException('Selecione ao menos uma cor para o scrub.');
    }
    if ($sizes === []) {
        throw new RuntimeException('Selecione ao menos um tamanho para o scrub.');
    }

    $pdo->prepare('DELETE FROM scrub_colors WHERE scrub_id = :scrub_id')->execute(['scrub_id' => $scrubId]);
    $pdo->prepare('DELETE FROM scrub_sizes WHERE scrub_id = :scrub_id')->execute(['scrub_id' => $scrubId]);

    $colorStmt = $pdo->prepare('INSERT INTO scrub_colors (scrub_id, color_id) VALUES (:scrub_id, :option_id)');
    foreach ($colors as $color) {
        $colorStmt->execute(['scrub_id' => $scrubId, 'option_id' => (int) $color['id']]);
    }
    $sizeStmt = $pdo->prepare('INSERT INTO scrub_sizes (scrub_id, size_id) VALUES (:scrub_id, :option_id)');
    foreach ($sizes as $size) {
        $sizeStmt->execute(['scrub_id' => $scrubId, 'option_id' => (int) $size['id']]);
    }
}

/** @param list<int> $colorIds */
function catalog_color_names(PDO $pdo, array $colorIds): array
{
    return array_values(array_map(static fn(array $color): string => (string) $color['name'], valid_catalog_options($pdo, 'catalog_colors', $colorIds)));
}

function table_exists(PDO $pdo, string $table): bool
{
    static $cache = [];
    $database = (string) $pdo->query('SELECT DATABASE()')->fetchColumn();
    $cacheKey = $database . ':' . $table;
    if (array_key_exists($cacheKey, $cache)) {
        return $cache[$cacheKey];
    }
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = :table_name'
    );
    $stmt->execute(['table_name' => $table]);
    return $cache[$cacheKey] = (int) $stmt->fetchColumn() > 0;
}

function app_base_url(): string
{
    static $resolved = null;

    if (is_string($resolved)) {
        return $resolved;
    }

    $configured = defined('BASE_URL') ? trim((string) BASE_URL) : '';
    if ($configured !== '') {
        $resolved = '/' . trim($configured, '/');
        return $resolved === '/' ? '' : rtrim($resolved, '/');
    }

    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    foreach (['/admin/', '/setup/', '/scripts/'] as $marker) {
        $position = strpos($script, $marker);
        if ($position !== false) {
            $resolved = rtrim(substr($script, 0, $position), '/');
            return $resolved;
        }
    }

    $directory = str_replace('\\', '/', dirname($script));
    if ($directory === '/' || $directory === '.' || $directory === '\\') {
        $resolved = '';
        return $resolved;
    }

    $resolved = rtrim($directory, '/');
    return $resolved;
}

function base_url(string $path = ''): string
{
    $base = app_base_url();
    $root = $base !== '' ? $base . '/' : '/';
    if ($path === '' || $path === '/') {
        return $root;
    }
    if (str_starts_with($path, '#')) {
        return $root . $path;
    }
    return ($base !== '' ? $base : '') . '/' . ltrim($path, '/');
}

function asset_url(string $path): string
{
    $normalized = ltrim($path, '/');
    $url = base_url('assets/' . $normalized);
    $file = dirname(__DIR__) . '/assets/' . $normalized;
    return is_file($file) ? $url . '?v=' . (string) filemtime($file) : $url;
}

function uploads_path(string $filename = ''): string
{
    $root = dirname(__DIR__) . '/uploads';
    return $filename === '' ? $root : $root . '/' . ltrim($filename, '/');
}

function resolved_image_filename(string $filename): string
{
    $normalized = str_replace('\\', '/', ltrim($filename, '/'));
    if (str_starts_with($normalized, 'assets/uploads/')) {
        $normalized = substr($normalized, strlen('assets/uploads/'));
    }
    if (str_starts_with($normalized, 'uploads/')) {
        $normalized = substr($normalized, strlen('uploads/'));
    }

    if (is_file(uploads_path($normalized))) {
        return $normalized;
    }

    $aliases = [
        'demo/petroleo-cover.jpg' => 'demo/petroleo-capa.jpg',
        'demo/petroleo-capa.jpg' => 'demo/petroleo-cover.jpg',
        'demo/azul-claro-cover.jpg' => 'demo/azul-claro-capa.jpg',
        'demo/azul-claro-capa.jpg' => 'demo/azul-claro-cover.jpg',
    ];
    $alternative = $aliases[$normalized] ?? null;
    return is_string($alternative) && is_file(uploads_path($alternative)) ? $alternative : $normalized;
}

function image_url(string $filename): string
{
    return base_url('uploads/' . resolved_image_filename($filename));
}

function image_file_exists(string $filename): bool
{
    $resolved = resolved_image_filename($filename);
    return $resolved !== '' && is_file(uploads_path($resolved));
}

function safe_image_url(string $filename): string
{
    return image_file_exists($filename) ? image_url($filename) : '';
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function post_string(string $key, string $default = ''): string
{
    $value = $_POST[$key] ?? $default;
    return is_string($value) ? trim($value) : $default;
}

function get_string(string $key, string $default = ''): string
{
    $value = $_GET[$key] ?? $default;
    return is_string($value) ? trim($value) : $default;
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

/** @return list<array{type:string,message:string}> */
function pull_flashes(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return is_array($messages) ? $messages : [];
}

function csrf_token(): string
{
    if (!isset($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_input(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function csrf_validate(): void
{
    $provided = $_POST['_token'] ?? null;
    $stored = $_SESSION['_csrf'] ?? null;
    if (!is_string($provided) || !is_string($stored) || !hash_equals($stored, $provided)) {
        throw new RuntimeException('Sua sessão expirou. Atualize a página e tente novamente.');
    }
}

function slugify(string $text): string
{
    $text = trim(text_lower($text));
    $converted = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    $text = is_string($converted) ? $converted : $text;
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
    return trim($text, '-');
}

function unique_scrub_slug(PDO $pdo, string $name, ?int $ignoreId = null): string
{
    $base = slugify($name) ?: 'scrub';
    $slug = $base;
    $suffix = 2;
    do {
        $sql = 'SELECT COUNT(*) FROM scrubs WHERE slug = :slug';
        $params = ['slug' => $slug];
        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $exists = (int) $stmt->fetchColumn() > 0;
        if ($exists) {
            $slug = $base . '-' . $suffix++;
        }
    } while ($exists);
    return $slug;
}

/** @return list<array<string,mixed>> */
function scrub_images(PDO $pdo, int $scrubId): array
{
    $stmt = $pdo->prepare('SELECT * FROM scrub_images WHERE scrub_id = :scrub_id ORDER BY sort_order ASC, id ASC');
    $stmt->execute(['scrub_id' => $scrubId]);
    return $stmt->fetchAll();
}

/** @return array<string,mixed>|null */
function find_scrub(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM scrubs WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $scrub = $stmt->fetch();
    if (!$scrub) {
        return null;
    }
    $scrub['product_category'] = normalize_product_category((string) ($scrub['product_category'] ?? 'scrub'));
    $scrub['images'] = scrub_images($pdo, $id);
    return enrich_scrub_options($pdo, $scrub);
}

/** @return list<array<string,mixed>> */
function public_scrubs(PDO $pdo, ?string $category = null): array
{
    $where = ['active = 1'];
    $params = [];
    if ($category !== null && product_categories_enabled($pdo)) {
        $where[] = 'product_category = :product_category';
        $params['product_category'] = normalize_product_category($category);
    }
    $sql = 'SELECT * FROM scrubs WHERE ' . implode(' AND ', $where) . ' ORDER BY featured DESC, created_at DESC, id DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $items = $stmt->fetchAll();
    foreach ($items as &$item) {
        $item['product_category'] = normalize_product_category((string) ($item['product_category'] ?? 'scrub'));
        $images = scrub_images($pdo, (int) $item['id']);
        $item['images'] = array_values(array_filter(
            $images,
            static fn(array $image): bool => image_file_exists((string) ($image['filename'] ?? ''))
        ));
        $item = enrich_scrub_options($pdo, $item);
    }
    unset($item);
    return $items;
}

/** @return array<string,mixed>|null */
function public_scrub_by_slug(PDO $pdo, string $slug): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM scrubs WHERE slug = :slug AND active = 1 LIMIT 1');
    $stmt->execute(['slug' => $slug]);
    $scrub = $stmt->fetch();
    if (!$scrub) {
        return null;
    }
    $scrub['product_category'] = normalize_product_category((string) ($scrub['product_category'] ?? 'scrub'));
    $images = scrub_images($pdo, (int) $scrub['id']);
    $scrub['images'] = array_values(array_filter(
        $images,
        static fn(array $image): bool => image_file_exists((string) ($image['filename'] ?? ''))
    ));
    return enrich_scrub_options($pdo, $scrub);
}

function setting(PDO $pdo, string $key, string $default = ''): string
{
    try {
        $stmt = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = :setting_key LIMIT 1');
        $stmt->execute(['setting_key' => $key]);
        $value = $stmt->fetchColumn();
        return is_string($value) ? $value : $default;
    } catch (PDOException $exception) {
        error_log('[KSA Scrubs] Não foi possível consultar settings: ' . $exception->getMessage());
        return $default;
    }
}

function save_setting(PDO $pdo, string $key, string $value): void
{
    ensure_settings_table($pdo);
    $stmt = $pdo->prepare(
        'INSERT INTO settings (setting_key, setting_value) VALUES (:setting_key, :setting_value)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    $stmt->execute(['setting_key' => $key, 'setting_value' => $value]);
}

function whatsapp_url(PDO $pdo, string $message = ''): string
{
    $number = preg_replace('/\D+/', '', setting($pdo, 'whatsapp', '5583999999999')) ?? '';
    return 'https://wa.me/' . $number . ($message !== '' ? '?text=' . rawurlencode($message) : '');
}


function branding_image_url(PDO $pdo, string $settingKey): string
{
    $filename = trim(setting($pdo, $settingKey, ''));
    return $filename !== '' ? safe_image_url($filename) : '';
}

function delete_branding_asset(string $filename): void
{
    $normalized = str_replace('\\', '/', ltrim($filename, '/'));
    if (!str_starts_with($normalized, 'branding/')) {
        return;
    }
    $path = uploads_path($normalized);
    if (is_file($path)) {
        @unlink($path);
    }
}

/** @param list<array{name:string,tmp_name:string,error:int,size:int}> $files */
function store_branding_image(array $files, string $directory = 'branding'): ?string
{
    if ($files === []) {
        return null;
    }
    if (count($files) > 1) {
        throw new RuntimeException('Envie apenas um arquivo por campo de logo.');
    }

    $file = $files[0];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Falha ao enviar o arquivo de logo ' . $file['name'] . '.');
    }
    if ($file['size'] <= 0 || $file['size'] > MAX_IMAGE_SIZE) {
        throw new RuntimeException('O arquivo de logo ' . $file['name'] . ' deve possuir no máximo 5 MB.');
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Upload inválido para o arquivo de logo ' . $file['name'] . '.');
    }

    $directoryPath = uploads_path($directory);
    if (!is_dir($directoryPath) && !mkdir($directoryPath, 0775, true) && !is_dir($directoryPath)) {
        throw new RuntimeException('Não foi possível criar a pasta de logos.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!is_string($mime) || !isset(ALLOWED_IMAGE_MIMES[$mime])) {
        throw new RuntimeException('Formato inválido para ' . $file['name'] . '. Envie JPG, JPEG ou PNG.');
    }
    if (@getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException('O arquivo ' . $file['name'] . ' não contém uma imagem válida.');
    }

    $extension = ALLOWED_IMAGE_MIMES[$mime];
    $filename = $directory . '/' . bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], uploads_path($filename))) {
        throw new RuntimeException('Não foi possível salvar o arquivo de logo ' . $file['name'] . '.');
    }

    return $filename;
}

function replace_branding_setting(PDO $pdo, string $settingKey, string $field, bool $removeRequested = false): void
{
    $current = trim(setting($pdo, $settingKey, ''));
    $newFile = store_branding_image(normalize_uploads($field));

    if (is_string($newFile) && $newFile !== '') {
        try {
            save_setting($pdo, $settingKey, $newFile);
        } catch (Throwable $exception) {
            delete_branding_asset($newFile);
            throw $exception;
        }
        if ($current !== '' && $current !== $newFile) {
            delete_branding_asset($current);
        }
        return;
    }

    if ($removeRequested && $current !== '') {
        save_setting($pdo, $settingKey, '');
        delete_branding_asset($current);
    }
}

/**
 * Registra a atividade sem executar DDL dentro de transações.
 * As tabelas devem ser criadas pelo schema ou pela migration.
 */
function log_activity(PDO $pdo, string $description): void
{
    try {
        if (!table_exists($pdo, 'activity_logs')) {
            return;
        }
        $stmt = $pdo->prepare('INSERT INTO activity_logs (description) VALUES (:description)');
        $stmt->execute(['description' => $description]);
    } catch (PDOException $exception) {
        error_log('[KSA Scrubs] Não foi possível registrar atividade: ' . $exception->getMessage());
    }
}

function app_log_exception(Throwable $exception): void
{
    $directory = dirname(__DIR__) . '/storage/logs';
    if (!is_dir($directory)) {
        @mkdir($directory, 0775, true);
    }
    $line = sprintf("[%s] %s: %s em %s:%d\n", date('Y-m-d H:i:s'), $exception::class, $exception->getMessage(), $exception->getFile(), $exception->getLine());
    @file_put_contents($directory . '/app.log', $line, FILE_APPEND | LOCK_EX);
    error_log('[KSA Scrubs] ' . trim($line));
}

function exception_message(Throwable $exception, string $fallback): string
{
    app_log_exception($exception);
    return $exception instanceof RuntimeException ? $exception->getMessage() : $fallback;
}

/** @return list<array{name:string,tmp_name:string,error:int,size:int}> */
function normalize_uploads(string $field): array
{
    if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
        return [];
    }
    $files = $_FILES[$field];
    $names = $files['name'] ?? [];
    if (!is_array($names)) {
        $names = [$names];
        $files = [
            'name' => $names,
            'tmp_name' => [$files['tmp_name'] ?? ''],
            'error' => [$files['error'] ?? UPLOAD_ERR_NO_FILE],
            'size' => [$files['size'] ?? 0],
        ];
    }
    $result = [];
    foreach ($names as $index => $name) {
        $error = (int) ($files['error'][$index] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $result[] = [
            'name' => (string) $name,
            'tmp_name' => (string) ($files['tmp_name'][$index] ?? ''),
            'error' => $error,
            'size' => (int) ($files['size'][$index] ?? 0),
        ];
    }
    return $result;
}

/**
 * @param list<array{name:string,tmp_name:string,error:int,size:int}> $files
 * @return list<string> Arquivos efetivamente movidos para permitir limpeza em rollback posterior.
 */
function store_scrub_images(PDO $pdo, int $scrubId, array $files): array
{
    if ($files === []) {
        return [];
    }

    $currentCountStmt = $pdo->prepare('SELECT COUNT(*) FROM scrub_images WHERE scrub_id = :scrub_id');
    $currentCountStmt->execute(['scrub_id' => $scrubId]);
    $currentCount = (int) $currentCountStmt->fetchColumn();
    if ($currentCount + count($files) > MAX_IMAGES_PER_SCRUB) {
        throw new RuntimeException('Cada scrub pode possuir no máximo ' . MAX_IMAGES_PER_SCRUB . ' fotos.');
    }

    $directory = uploads_path('scrubs');
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('Não foi possível criar a pasta de uploads.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $sortStmt = $pdo->prepare('SELECT COALESCE(MAX(sort_order), 0) FROM scrub_images WHERE scrub_id = :scrub_id');
    $sortStmt->execute(['scrub_id' => $scrubId]);
    $sortOrder = (int) $sortStmt->fetchColumn();
    $stored = [];

    try {
        foreach ($files as $file) {
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new RuntimeException('Falha ao enviar a imagem ' . $file['name'] . '.');
            }
            if ($file['size'] <= 0 || $file['size'] > MAX_IMAGE_SIZE) {
                throw new RuntimeException('A imagem ' . $file['name'] . ' deve possuir no máximo 5 MB.');
            }
            if (!is_uploaded_file($file['tmp_name'])) {
                throw new RuntimeException('Upload inválido para a imagem ' . $file['name'] . '.');
            }
            $mime = $finfo->file($file['tmp_name']);
            if (!is_string($mime) || !isset(ALLOWED_IMAGE_MIMES[$mime])) {
                throw new RuntimeException('Formato inválido em ' . $file['name'] . '. Envie JPG, JPEG ou PNG.');
            }
            if (@getimagesize($file['tmp_name']) === false) {
                throw new RuntimeException('O arquivo ' . $file['name'] . ' não contém uma imagem válida.');
            }

            $extension = ALLOWED_IMAGE_MIMES[$mime];
            $filename = 'scrubs/' . bin2hex(random_bytes(16)) . '.' . $extension;
            if (!move_uploaded_file($file['tmp_name'], uploads_path($filename))) {
                throw new RuntimeException('Não foi possível salvar a imagem ' . $file['name'] . '.');
            }
            $stored[] = $filename;

            $stmt = $pdo->prepare(
                'INSERT INTO scrub_images (scrub_id, filename, original_name, sort_order)
                 VALUES (:scrub_id, :filename, :original_name, :sort_order)'
            );
            $stmt->execute([
                'scrub_id' => $scrubId,
                'filename' => $filename,
                'original_name' => $file['name'],
                'sort_order' => ++$sortOrder,
            ]);
        }
        return $stored;
    } catch (Throwable $exception) {
        cleanup_uploaded_files($stored);
        throw $exception;
    }
}

/** @param list<string> $filenames */
function cleanup_uploaded_files(array $filenames): void
{
    foreach ($filenames as $filename) {
        delete_scrub_image_file($filename);
    }
}

function delete_scrub_image_file(string $filename): void
{
    if (!str_starts_with($filename, 'scrubs/')) {
        return;
    }
    $path = uploads_path($filename);
    if (is_file($path)) {
        @unlink($path);
    }
}

function admin_count(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
}

function active_admin_count(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM admins WHERE active = 1')->fetchColumn();
}
