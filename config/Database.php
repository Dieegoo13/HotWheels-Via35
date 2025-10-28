<?php 

namespace config;

use PDO;
use PDOException;

class Database {

    private static $conn;

    public static function getConnection() {
        if (!self::$conn) {
            try {
                self::$conn = new PDO(
                    'mysql:host=localhost;dbname=hotwheels;charset=utf8',
                    'root',
                    ''
                );
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die('Erro na conexão: ' . $e->getMessage());
            }
        }

        return self::$conn;
    }

}

?>
