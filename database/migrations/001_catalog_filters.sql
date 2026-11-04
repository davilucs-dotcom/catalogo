CREATE INDEX idx_catalog_filters
    ON products (is_active, category, material);
