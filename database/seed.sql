USE ksa_scrubs;

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'KSA Scrubs'),
('whatsapp', '5583999999999'),
('instagram', 'https://www.instagram.com/ksascrubs/'),
('hero_title', 'Conforto, cuidado e estilo para sua rotina.'),
('hero_text', 'Explore scrubs, jalecos e crocs pensados para unir praticidade, leveza e uma apresentação profissional em todos os momentos.')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

INSERT INTO scrubs (id, name, slug, product_category, color_name, material, short_description, description, active, featured) VALUES
(1, 'Scrub Azul Petróleo', 'scrub-azul-petroleo', 'scrub', 'Azul petróleo', 'Tecido premium com elastano', 'Conforto, estilo e praticidade para acompanhar a rotina profissional.', 'Modelo azul petróleo com manga moderna, bolsos funcionais na blusa e na calça e tecido flexível com elastano. Uma opção prática para quem busca conforto durante a rotina.', 1, 1),
(2, 'Scrub Estrela Azul Claro', 'scrub-estrela-azul-claro', 'scrub', 'Azul claro', 'Tecido premium com elastano', 'Leveza e acabamento delicado em um conjunto funcional para o dia a dia.', 'Modelo estrela azul claro com gola diferenciada, bolsos funcionais na blusa e na calça e tecido confortável com elastano. Ideal para uma apresentação delicada e profissional.', 1, 1)
ON DUPLICATE KEY UPDATE
name = VALUES(name), product_category = VALUES(product_category), color_name = VALUES(color_name), material = VALUES(material),
short_description = VALUES(short_description), description = VALUES(description), active = VALUES(active), featured = VALUES(featured);

DELETE FROM scrub_images WHERE scrub_id IN (1, 2) AND filename LIKE 'demo/%';
INSERT INTO scrub_images (scrub_id, filename, original_name, sort_order) VALUES
(1, 'demo/petroleo-capa.jpg', 'petroleo-capa.jpg', 1),
(1, 'demo/petroleo-manga.jpg', 'petroleo-manga.jpg', 2),
(1, 'demo/petroleo-bolso-frontal.jpg', 'petroleo-bolso-frontal.jpg', 3),
(1, 'demo/petroleo-bolso-calca.jpg', 'petroleo-bolso-calca.jpg', 4),
(2, 'demo/azul-claro-capa.jpg', 'azul-claro-capa.jpg', 1),
(2, 'demo/azul-claro-gola.jpg', 'azul-claro-gola.jpg', 2),
(2, 'demo/azul-claro-bolso-blusa.jpg', 'azul-claro-bolso-blusa.jpg', 3),
(2, 'demo/azul-claro-bolso-calca.jpg', 'azul-claro-bolso-calca.jpg', 4);

INSERT INTO catalog_colors (name, active) VALUES
('Azul petróleo', 1),
('Azul claro', 1),
('Preto', 1),
('Rosa', 1),
('Vermelho', 1)
ON DUPLICATE KEY UPDATE active = VALUES(active);

INSERT INTO catalog_sizes (name, sort_order, active) VALUES
('PP', 10, 1),
('P', 20, 1),
('M', 30, 1),
('G', 40, 1),
('GG', 50, 1),
('XG', 60, 1)
ON DUPLICATE KEY UPDATE sort_order = VALUES(sort_order), active = VALUES(active);

INSERT IGNORE INTO scrub_colors (scrub_id, color_id)
SELECT 1, id FROM catalog_colors WHERE name = 'Azul petróleo';
INSERT IGNORE INTO scrub_colors (scrub_id, color_id)
SELECT 2, id FROM catalog_colors WHERE name = 'Azul claro';

INSERT IGNORE INTO scrub_sizes (scrub_id, size_id)
SELECT 1, id FROM catalog_sizes WHERE name IN ('P', 'M', 'G');
INSERT IGNORE INTO scrub_sizes (scrub_id, size_id)
SELECT 2, id FROM catalog_sizes WHERE name IN ('P', 'M', 'G');
