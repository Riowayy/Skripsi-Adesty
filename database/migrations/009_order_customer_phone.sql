-- Existing orders keep NULL. The public form requires a number for new orders.
ALTER TABLE orders ADD COLUMN customer_phone VARCHAR(16) CHARACTER SET ascii NULL AFTER customer_email;
