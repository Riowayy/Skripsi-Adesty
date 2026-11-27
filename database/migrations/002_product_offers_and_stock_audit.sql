-- Import once into the existing Fase 7A database. Never replace existing tables.
-- Existing rows are not published until their offer flags are explicitly configured.
ALTER TABLE products
    ADD COLUMN is_daily_sale TINYINT UNSIGNED NOT NULL DEFAULT 0,
    ADD COLUMN is_orderable TINYINT UNSIGNED NOT NULL DEFAULT 0,
    ADD CONSTRAINT chk_products_daily_sale CHECK (is_daily_sale IN (0, 1)),
    ADD CONSTRAINT chk_products_orderable CHECK (is_orderable IN (0, 1)),
    ADD KEY idx_products_daily_active (is_daily_sale, is_active),
    ADD KEY idx_products_orderable_category (is_orderable, is_active, category_id);

CREATE TABLE stock_adjustment_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    stock_id BIGINT UNSIGNED NOT NULL,
    actor_user_id BIGINT UNSIGNED NOT NULL,
    previous_quantity INT UNSIGNED NULL,
    new_quantity INT UNSIGNED NOT NULL,
    reason VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_stock_adjustment_history (stock_id, created_at),
    KEY idx_stock_adjustment_actor (actor_user_id),
    CONSTRAINT fk_stock_adjustment_stock FOREIGN KEY (stock_id) REFERENCES daily_product_stocks (id),
    CONSTRAINT fk_stock_adjustment_actor FOREIGN KEY (actor_user_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
