<?php
class Database {
    private static $conn = null;
    private function __construct() {
        $dbname = 'homestaybooking'; 
        $host = '127.0.0.1:3307';
        $username = 'root';
        $password = '';

        try {
            if (class_exists('PDO')) {
                $options = array(
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                );
                $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
                self::$conn = new PDO($dsn, $username, $password, $options);
            }
        } catch (PDOException $ex) {
            die("Lỗi kết nối: " . $ex->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$conn === null) {
            new self(); 
        }
        return self::$conn;
    }
}