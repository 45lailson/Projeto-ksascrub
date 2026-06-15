USE ksa_scrubs;

CREATE TABLE IF NOT EXISTS catalog_colors (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS catalog_sizes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS scrub_colors (
    scrub_id INT UNSIGNED NOT NULL,
    color_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (scrub_id, color_id),
    CONSTRAINT fk_scrub_colors_scrub FOREIGN KEY (scrub_id) REFERENCES scrubs(id) ON DELETE CASCADE,
    CONSTRAINT fk_scrub_colors_color FOREIGN KEY (color_id) REFERENCES catalog_colors(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS scrub_sizes (
    scrub_id INT UNSIGNED NOT NULL,
    size_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (scrub_id, size_id),
    CONSTRAINT fk_scrub_sizes_scrub FOREIGN KEY (scrub_id) REFERENCES scrubs(id) ON DELETE CASCADE,
    CONSTRAINT fk_scrub_sizes_size FOREIGN KEY (size_id) REFERENCES catalog_sizes(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO catalog_sizes (name, sort_order, active) VALUES
('PP', 10, 1), ('P', 20, 1), ('M', 30, 1), ('G', 40, 1), ('GG', 50, 1), ('XG', 60, 1)
ON DUPLICATE KEY UPDATE sort_order = VALUES(sort_order);

INSERT IGNORE INTO catalog_colors (name, active)
SELECT DISTINCT TRIM(color_name), 1 FROM scrubs WHERE TRIM(color_name) <> '';

INSERT IGNORE INTO scrub_colors (scrub_id, color_id)
SELECT s.id, c.id
FROM scrubs s
INNER JOIN catalog_colors c ON c.name = TRIM(s.color_name)
WHERE TRIM(s.color_name) <> '';
