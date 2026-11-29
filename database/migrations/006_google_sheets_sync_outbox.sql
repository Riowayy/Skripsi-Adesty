-- Apply after migrations 002–005, before deploying the sale writers.
CREATE TABLE google_sheets_sync_outbox (
    sales_transaction_id BIGINT UNSIGNED PRIMARY KEY,
    status ENUM('pending', 'sent', 'failed') NOT NULL DEFAULT 'pending',
    attempts INT UNSIGNED NOT NULL DEFAULT 0,
    last_attempt_at DATETIME NULL,
    next_attempt_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_error VARCHAR(32) NULL,
    KEY idx_sheets_outbox_due (status, next_attempt_at, sales_transaction_id),
    CONSTRAINT fk_sheets_outbox_sale FOREIGN KEY (sales_transaction_id) REFERENCES sales_transactions (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO google_sheets_sync_outbox (sales_transaction_id, next_attempt_at)
SELECT id, UTC_TIMESTAMP() FROM sales_transactions WHERE status = 'completed';
