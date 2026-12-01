-- Apply once after migration 007. Existing orders are unchanged.
CREATE TABLE order_payment_proofs (
    order_id BIGINT UNSIGNED PRIMARY KEY,
    file_name VARCHAR(37) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
    mime_type VARCHAR(10) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    size_bytes INT UNSIGNED NOT NULL,
    content_sha256 CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_order_payment_proofs_order FOREIGN KEY (order_id) REFERENCES orders (id),
    CONSTRAINT chk_order_payment_proofs_size CHECK (size_bytes BETWEEN 1 AND 5242880)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
