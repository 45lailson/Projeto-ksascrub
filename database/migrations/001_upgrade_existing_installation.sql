USE ksa_scrubs;

-- Compatibilidade para bancos criados pelas primeiras versões do projeto.
CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS activity_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    description VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'KSA Scrubs'),
('whatsapp', '5583999999999'),
('instagram', 'https://www.instagram.com/ksascrubs/'),
('hero_title', 'Scrubs que vestem confiança em cada detalhe.'),
('hero_text', 'Conheça modelos pensados para unir mobilidade, acabamento elegante e praticidade durante todo o dia.')
ON DUPLICATE KEY UPDATE setting_value = setting_value;

-- Padroniza os nomes das capas demonstrativas das versões anteriores.
UPDATE scrub_images SET filename = 'demo/petroleo-capa.jpg' WHERE filename = 'demo/petroleo-cover.jpg';
UPDATE scrub_images SET filename = 'demo/azul-claro-capa.jpg' WHERE filename = 'demo/azul-claro-cover.jpg';
