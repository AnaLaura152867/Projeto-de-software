<?php
class Conexao {
    private static ?PDO $instance = null;

    private function __construct() {} // Construtor privado impede instanciamento externo

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $host = 'localhost';
            $db   = 'luanice';
            $user = 'root';
            $pass = '';
            self::$instance = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$instance;
    }
}
