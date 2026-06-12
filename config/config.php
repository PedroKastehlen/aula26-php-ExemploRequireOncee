<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'agenda');

class Config{
    private static $instancia = null; 
    
    public static function getConfig(){
        if(self::$instancia === null){
            try{
                self::$instancia = new PDO(
                    "mysql:host=localhost;dbname=agenda;charset=utf8",
                    "root",
                    ""
                );
                self::$instancia->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION,
                );

            } catch (PDOException $e){
                die("Erro: " . $e->getMessage());
            }
        }
        return self::$instancia;
    }
}