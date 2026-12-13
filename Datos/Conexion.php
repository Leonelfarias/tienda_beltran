<?php
require_once __DIR__ . '/../config_carga.php';

class Conexion{

     /**
     * Conexión a la base datos
     *
     * @return PDO
     */

    public static function conectar(){

        try {

            $cn=new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",DB_USER,DB_PASS);
            
            return $cn;


        } catch (PDOException $e) {
            
            die($e->getMessage());

        }
    }








}



?>