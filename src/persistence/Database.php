<?php
class Database {
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $host = '127.0.0.1';
            $db   = 'catalogo_biblioteca';
            $user = 'root';
            $pass = ''; // Cambia si tu MariaDB/MySQL tiene contraseña
            $charset = 'utf8mb4';

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                SimpleLogger::getInstance()->error("Fallo de conexión a BD", ["error" => $e->getMessage()]);
                die("Error de conexión con la base de datos. Revisa logs/app.log");
            }
        }
        return self::$instance;
    }
}