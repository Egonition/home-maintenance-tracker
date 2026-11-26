-- Migration 001: Add login rate limiting to an existing database.
-- Run this against the selected application database. Existing task and user data is not changed.

-- Track login failures across browser sessions to slow password guessing.
CREATE TABLE IF NOT EXISTS login_limits (
    -- Store a hashed identifier for an account or IP-based limit.
    limit_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
    -- Count failed login attempts within the current time window.
    failures INT UNSIGNED NOT NULL DEFAULT 0,
    -- Store the start of the current window as a Unix timestamp.
    window_start BIGINT UNSIGNED NOT NULL,
    -- Make it easier to find old windows during database maintenance.
    INDEX idx_login_limits_window (window_start)
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC
DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
