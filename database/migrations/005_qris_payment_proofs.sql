-- Apply once after migrations 002–004. Existing transactions are unchanged.
CREATE TABLE qris_payment_proofs (
    sales_transaction_id BIGINT UNSIGNED PRIMARY KEY,
    cashier_id BIGINT UNSIGNED NOT NULL,
    file_name VARCHAR(37) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    mime_type VARCHAR(10) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    content_sha256 CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_qris_proofs_sale FOREIGN KEY (sales_transaction_id) REFERENCES sales_transactions (id),
    CONSTRAINT fk_qris_proofs_cashier FOREIGN KEY (cashier_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
