-- NULL preserves unknown timing on existing orders and keeps existing POS sales independent.
ALTER TABLE orders
    ADD COLUMN payment_timing VARCHAR(10) CHARACTER SET ascii COLLATE ascii_bin NULL AFTER payment_method,
    ADD CONSTRAINT chk_orders_payment_timing CHECK (payment_timing IN ('submission', 'pickup'));

ALTER TABLE sales_transactions
    ADD COLUMN order_id BIGINT UNSIGNED NULL AFTER cashier_id,
    ADD UNIQUE KEY uq_sales_order (order_id),
    ADD CONSTRAINT fk_sales_order FOREIGN KEY (order_id) REFERENCES orders (id);
