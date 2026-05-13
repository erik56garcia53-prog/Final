<?php
define('DB_DRIVER', 'mysql');
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');

define('DB_USER', 'egarcia');
define('DB_PASS', '19062004');
define('DB_NAME', 'egarcia_db');

class DB {
    private static ?PDO $instance = null;

    public static function conectar(): PDO {
        if (self::$instance !== null) {
            return self::$instance;
        }

        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";

            self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);

        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }

        return self::$instance;
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
