<?php
class conexion {
    public function conectar(){
        $server= "localhost";
        $user = "root";
        $password = "";
        $bd = "productos_db";
        try {
            $conn = new PDO("mysql:host=$server;dbname=$bd", $user, $password);
            return $conn;
        } catch ( Exception $e) {
            die("Error de conexion " . $e->getMessage());
        }
    }
}
?>  