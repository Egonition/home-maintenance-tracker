CREATE TABLE IF NOT EXISTS login_limits (
    limit_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
    failures INT UNSIGNED NOT NULL DEFAULT 0,
    window_start BIGINT UNSIGNED NOT NULL,
    INDEX idx_login_limits_window (window_start)
) ENGINE=InnoDB;
