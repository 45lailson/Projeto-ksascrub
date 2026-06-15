USE ksa_scrubs;

SET @column_exists := (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'scrubs'
      AND column_name = 'product_category'
);
SET @sql := IF(
    @column_exists = 0,
    "ALTER TABLE scrubs ADD COLUMN product_category VARCHAR(20) NOT NULL DEFAULT 'scrub' AFTER slug",
    "SELECT 'product_category já existe'"
);
PREPARE statement FROM @sql;
EXECUTE statement;
DEALLOCATE PREPARE statement;

UPDATE scrubs
SET product_category = 'scrub'
WHERE product_category IS NULL
   OR product_category = ''
   OR product_category NOT IN ('scrub', 'jaleco', 'crocs');

SET @index_exists := (
    SELECT COUNT(*)
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'scrubs'
      AND index_name = 'idx_scrubs_category_active_featured'
);
SET @sql := IF(
    @index_exists = 0,
    "CREATE INDEX idx_scrubs_category_active_featured ON scrubs (product_category, active, featured)",
    "SELECT 'idx_scrubs_category_active_featured já existe'"
);
PREPARE statement FROM @sql;
EXECUTE statement;
DEALLOCATE PREPARE statement;
