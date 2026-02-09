<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Migration: tambah kolom ga_secret untuk Google Authenticator (2FA)
 * Jalankan sekali: di phpmyadmin atau mysql client
 * SQL:
 *   ALTER TABLE users ADD COLUMN ga_secret VARCHAR(64) NULL DEFAULT NULL AFTER remember_code;
 */
class Migration_Add_ga_secret_to_users extends CI_Migration {

    public function up()
    {
        if (!$this->db->field_exists('ga_secret', 'users')) {
            $this->db->query("ALTER TABLE users ADD COLUMN ga_secret VARCHAR(64) NULL DEFAULT NULL COMMENT 'Secret for Google Authenticator TOTP'");
        }
    }

    public function down()
    {
        if ($this->db->field_exists('ga_secret', 'users')) {
            $this->db->query("ALTER TABLE users DROP COLUMN ga_secret");
        }
    }
}
