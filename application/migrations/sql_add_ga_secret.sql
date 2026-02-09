-- Tambah kolom untuk Google Authenticator (2FA)
-- Jalankan sekali di phpMyAdmin atau MySQL client

ALTER TABLE users ADD COLUMN ga_secret VARCHAR(64) NULL DEFAULT NULL COMMENT 'Secret for Google Authenticator TOTP';
