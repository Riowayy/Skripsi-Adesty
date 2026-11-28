-- Apply once after migrations 002 and 003. Existing products keep NULL.
ALTER TABLE products
    ADD COLUMN create_request_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    ADD UNIQUE KEY uq_products_create_request (create_request_key);
