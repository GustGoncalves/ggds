<?php
class Conexao
{
    private static ?PDO $sistema = null;
    private static ?PDO $aplicacao = null;

    private function __construct() {}

    public static function getSistema(): PDO
    {
        if (self::$sistema === null) {
            try {
                self::$sistema = new PDO(
                    "mysql:host=localhost;dbname=ggds_sistema;charset=utf8mb4",
                    "root",
                    ""
                );
                self::$sistema->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$sistema->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die('Erro de conexão (Sistema): ' . $e->getMessage());
            }
        }
        return self::$sistema;
    }

    public static function getAplicacao(): PDO
    {
        if (self::$aplicacao === null) {
            try {
                self::$aplicacao = new PDO(
                    "mysql:host=localhost;dbname=ggds_aplicacao;charset=utf8mb4",
                    "root",
                    ""
                );
                self::$aplicacao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$aplicacao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die('Erro de conexão (Aplicação): ' . $e->getMessage());
            }
        }
        return self::$aplicacao;
    }
}