<?php
// config/database.php
require_once 'constants.php';

class DatabaseConfig {
    public static function getConfig() {
        return [
            'host' => DB_HOST,
            'database' => DB_NAME,
            'username' => DB_USER,
            'password' => DB_PASS,
            'charset' => DB_CHARSET
        ];
    }
}