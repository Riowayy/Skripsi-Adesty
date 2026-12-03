-- For an existing database that already has migrations 002–009.
CREATE TABLE daily_number_counters (
    kind VARCHAR(5) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    business_date DATE NOT NULL,
    last_number SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (kind, business_date),
    CONSTRAINT chk_daily_number_kind CHECK (kind IN ('PSN-H', 'PSN-T', 'TRX-P', 'TRX-H', 'TRX-T')),
    CONSTRAINT chk_daily_number_limit CHECK (last_number <= 9999)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
