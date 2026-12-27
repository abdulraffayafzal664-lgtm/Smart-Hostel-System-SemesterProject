<?php
// DESIGN PATTERN 1: SINGLETON
// Only one MySQL connection object exists for the whole request, however many times it is asked for.
class Database {
    private static ?Database $instance = null;
    private mysqli $conn;

    private function __construct() {
        $host = self::environment("DB_HOST", self::environment("MYSQLHOST", "localhost"));
        $user = self::environment("DB_USER", self::environment("MYSQLUSER", "root"));
        $password = self::environment("DB_PASSWORD", self::environment("MYSQLPASSWORD", ""));
        $database = self::environment("DB_NAME", self::environment("MYSQLDATABASE", "smart_hostel"));
        $port = (int) self::environment("DB_PORT", self::environment("MYSQLPORT", "3306"));

        if ($port < 1 || $port > 65535) {
            throw new InvalidArgumentException("Database port must be between 1 and 65535.");
        }

        $this->conn = new mysqli($host, $user, $password, $database, $port);
        $this->conn->set_charset("utf8mb4");
    }
    private function __clone() {}

    private static function environment(string $key, string $default): string {
        $value = getenv($key);
        return $value === false || $value === "" ? $default : $value;
    }

    public static function getInstance(): Database {
        if (self::$instance === null) { self::$instance = new Database(); }
        return self::$instance;
    }
    public function connection(): mysqli { return $this->conn; }
}
