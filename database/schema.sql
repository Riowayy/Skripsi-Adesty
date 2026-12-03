-- Skema final untuk satu kali impor ke database kosong yang dipilih lewat client.
-- InnoDB dan utf8mb4_unicode_ci kompatibel dengan MariaDB 10.11 dan MySQL 8.0.16+.
-- DATETIME menyimpan UTC. stock_date adalah tanggal bisnis Asia/Makassar.
-- DDL membuat struktur saja. Tidak ada akun, transaksi, atau pesanan bawaan.

SET time_zone = '+00:00';

CREATE TABLE daily_number_counters (
    kind VARCHAR(5) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    business_date DATE NOT NULL,
    last_number SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (kind, business_date),
    CONSTRAINT chk_daily_number_kind CHECK (kind IN ('PSN-H', 'PSN-T', 'TRX-P', 'TRX-H', 'TRX-T')),
    CONSTRAINT chk_daily_number_limit CHECK (last_number <= 9999)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    username VARCHAR(80) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(7) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    is_active TINYINT UNSIGNED NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_username (username),
    CONSTRAINT chk_users_role CHECK (role IN ('owner', 'cashier')),
    CONSTRAINT chk_users_active CHECK (is_active IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE auth_login_attempts (
    client_hash BINARY(32) PRIMARY KEY,
    window_started_at DATETIME NOT NULL,
    attempts TINYINT UNSIGNED NOT NULL,
    KEY idx_auth_attempts_window (window_started_at),
    CONSTRAINT chk_auth_attempts_positive CHECK (attempts > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_product_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(160) NOT NULL,
    description TEXT NULL,
    unit VARCHAR(20) NOT NULL,
    price DECIMAL(14,2) NOT NULL,
    image_path VARCHAR(255) NULL,
    is_active TINYINT UNSIGNED NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_daily_sale TINYINT UNSIGNED NOT NULL DEFAULT 0,
    is_orderable TINYINT UNSIGNED NOT NULL DEFAULT 0,
    create_request_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    UNIQUE KEY uq_products_create_request (create_request_key),
    KEY idx_products_category_active (category_id, is_active),
    KEY idx_products_active_name (is_active, name),
    KEY idx_products_daily_active (is_daily_sale, is_active),
    KEY idx_products_orderable_category (is_orderable, is_active, category_id),
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES product_categories (id),
    CONSTRAINT chk_products_price CHECK (price >= 0),
    CONSTRAINT chk_products_active CHECK (is_active IN (0, 1)),
    CONSTRAINT chk_products_daily_sale CHECK (is_daily_sale IN (0, 1)),
    CONSTRAINT chk_products_orderable CHECK (is_orderable IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE daily_product_stocks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    stock_date DATE NOT NULL,
    quantity_initial INT UNSIGNED NOT NULL,
    quantity_remaining INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_stocks_product_date (product_id, stock_date),
    KEY idx_stocks_date (stock_date),
    CONSTRAINT fk_stocks_product FOREIGN KEY (product_id) REFERENCES products (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Aturan transisi status dan metode penerimaan dikelola oleh aplikasi.
-- D-07: order_no adalah identitas, bukan bukti hak akses pelanggan.
CREATE TABLE orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_no VARCHAR(40) NOT NULL,
    customer_name VARCHAR(120) NOT NULL,
    customer_email VARCHAR(254) NOT NULL,
    customer_phone VARCHAR(16) CHARACTER SET ascii NULL,
    address TEXT NOT NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    order_placed_at DATETIME NOT NULL,
    scheduled_at DATETIME NOT NULL,
    order_kind VARCHAR(12) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    fulfillment_method VARCHAR(20) NOT NULL,
    payment_method VARCHAR(4) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    payment_timing VARCHAR(10) CHARACTER SET ascii COLLATE ascii_bin NULL,
    notes TEXT NULL,
    status VARCHAR(32) NOT NULL,
    estimated_total DECIMAL(14,2) NOT NULL,
    idempotency_key VARCHAR(100) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_orders_number (order_no),
    UNIQUE KEY uq_orders_idempotency (idempotency_key),
    KEY idx_orders_kind_schedule (order_kind, scheduled_at),
    KEY idx_orders_status_schedule (status, scheduled_at),
    KEY idx_orders_placed (order_placed_at),
    CONSTRAINT chk_orders_kind CHECK (order_kind IN ('intraday', 'scheduled')),
    CONSTRAINT chk_orders_payment CHECK (payment_method IN ('cash', 'qris')),
    CONSTRAINT chk_orders_total CHECK (estimated_total >= 0),
    CONSTRAINT chk_orders_coordinates CHECK (
        (latitude IS NULL AND longitude IS NULL)
        OR (latitude IS NOT NULL AND longitude IS NOT NULL
            AND latitude BETWEEN -90 AND 90 AND longitude BETWEEN -180 AND 180)
    ),
    CONSTRAINT chk_orders_payment_timing CHECK (payment_timing IN ('submission', 'pickup'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    product_name_snapshot VARCHAR(160) NOT NULL,
    unit_snapshot VARCHAR(20) NOT NULL,
    unit_price DECIMAL(14,2) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    subtotal DECIMAL(14,2) NOT NULL,
    KEY idx_order_items_order (order_id),
    KEY idx_order_items_product (product_id),
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders (id),
    CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products (id),
    CONSTRAINT chk_order_items_amount CHECK (quantity > 0 AND unit_price >= 0 AND subtotal = quantity * unit_price)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_status_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED NOT NULL,
    actor_user_id BIGINT UNSIGNED NULL,
    from_status VARCHAR(32) NULL,
    to_status VARCHAR(32) NOT NULL,
    reason VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_order_status_history (order_id, created_at),
    KEY idx_order_status_actor (actor_user_id),
    CONSTRAINT fk_order_status_order FOREIGN KEY (order_id) REFERENCES orders (id),
    CONSTRAINT fk_order_status_actor FOREIGN KEY (actor_user_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BR-04: tempat mencatat perubahan yang disetujui. Mekanismenya menunggu D-08.
CREATE TABLE order_change_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED NOT NULL,
    actor_user_id BIGINT UNSIGNED NOT NULL,
    changed_fields_json JSON NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_order_change_history (order_id, created_at),
    KEY idx_order_change_actor (actor_user_id),
    CONSTRAINT fk_order_change_order FOREIGN KEY (order_id) REFERENCES orders (id),
    CONSTRAINT fk_order_change_actor FOREIGN KEY (actor_user_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- D-02: metode QRIS bukan bukti bahwa pembayaran sudah sah.
-- order_id kosong untuk POS langsung dan unik untuk pembayaran pesanan.
CREATE TABLE sales_transactions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    transaction_no VARCHAR(40) NOT NULL,
    cashier_id BIGINT UNSIGNED NOT NULL,
    order_id BIGINT UNSIGNED NULL,
    payment_method VARCHAR(4) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    total DECIMAL(14,2) NOT NULL,
    amount_received DECIMAL(14,2) NULL,
    change_amount DECIMAL(14,2) NULL,
    sold_at DATETIME NOT NULL,
    status VARCHAR(30) NOT NULL,
    idempotency_key VARCHAR(100) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_sales_number (transaction_no),
    UNIQUE KEY uq_sales_idempotency (idempotency_key),
    UNIQUE KEY uq_sales_order (order_id),
    KEY idx_sales_sold_payment (sold_at, payment_method),
    KEY idx_sales_cashier_sold (cashier_id, sold_at),
    CONSTRAINT fk_sales_cashier FOREIGN KEY (cashier_id) REFERENCES users (id),
    CONSTRAINT chk_sales_payment CHECK (payment_method IN ('cash', 'qris')),
    CONSTRAINT chk_sales_amounts CHECK (
        total >= 0 AND (amount_received IS NULL OR amount_received >= 0)
        AND (change_amount IS NULL OR change_amount >= 0)
    ),
    CONSTRAINT fk_sales_order FOREIGN KEY (order_id) REFERENCES orders (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sales_transaction_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sales_transaction_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NULL,
    product_name_snapshot VARCHAR(160) NOT NULL,
    unit_snapshot VARCHAR(20) NOT NULL,
    unit_price DECIMAL(14,2) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    subtotal DECIMAL(14,2) NOT NULL,
    KEY idx_sale_items_transaction (sales_transaction_id),
    KEY idx_sale_items_product (product_id),
    CONSTRAINT fk_sale_items_transaction FOREIGN KEY (sales_transaction_id) REFERENCES sales_transactions (id),
    CONSTRAINT fk_sale_items_product FOREIGN KEY (product_id) REFERENCES products (id),
    CONSTRAINT chk_sale_items_amount CHECK (quantity > 0 AND unit_price >= 0 AND subtotal = quantity * unit_price)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE email_outbox (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED NOT NULL,
    notification_type VARCHAR(48) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    recipient VARCHAR(254) CHARACTER SET ascii COLLATE ascii_general_ci NOT NULL,
    subject VARCHAR(255) NOT NULL,
    html_body MEDIUMTEXT NOT NULL,
    text_body MEDIUMTEXT NOT NULL,
    status ENUM('pending', 'failed', 'sent') NOT NULL DEFAULT 'pending',
    attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    next_attempt_at DATETIME NULL,
    sent_at DATETIME NULL,
    last_error VARCHAR(32) NULL,
    UNIQUE KEY uq_email_outbox_event (order_id, notification_type, recipient),
    KEY idx_email_outbox_due (status, next_attempt_at, id),
    CONSTRAINT fk_email_outbox_order FOREIGN KEY (order_id) REFERENCES orders (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
