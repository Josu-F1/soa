<?php
include_once "conn.php";

class CRUD
{

    public static function select()
{
    try {
        $connect = new Conexion();
        $conectat = $connect->connect();

    
        $cedula = $_GET['CEDULA'] ?? '';

        if (!empty($cedula)) {
            $sqlSelect = "SELECT * FROM ESTUDIANTES WHERE CEDULA = ?";
            $stmt = $conectat->prepare($sqlSelect);
            $stmt->execute([$cedula]);
        } else {
            
            $sqlSelect = "SELECT * FROM ESTUDIANTES";
            $stmt = $conectat->prepare($sqlSelect);
            $stmt->execute();
        }

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
}


    public static function insert()
    {
        try {
            $connect = new Conexion();
            $conectat = $connect->connect();

            $input_data = file_get_contents('php://input');
            $content_type = $_SERVER['CONTENT_TYPE'] ?? '';

            $data = [];

            if (strpos($content_type, 'application/json') !== false) {
                $data = json_decode($input_data, true);
            } elseif (strpos($content_type, 'application/x-www-form-urlencoded') !== false) {
                parse_str($input_data, $data);
            } else {
                $data = $_POST;
            }

            $cedula = $data['CEDULA'] ?? '';
            $nombre = $data['NOMBRE'] ?? '';
            $apellido = $data['APELLIDO'] ?? '';
            $direccion = $data['DIRECCION'] ?? '';
            $telefono = $data['TELEFONO'] ?? '';

            if (empty($cedula) || empty($nombre) || empty($apellido)) {
                http_response_code(400);
                echo json_encode(["error" => "Campos obligatorios: CEDULA, NOMBRE y APELLIDO"]);
                return;
            }

        
            $sqlInsert = "INSERT INTO ESTUDIANTES (CEDULA, NOMBRE, APELLIDO, DIRECCION, TELEFONO)
                          VALUES (?, ?, ?, ?, ?)";
            $stmt = $conectat->prepare($sqlInsert);
            $stmt->execute([$cedula, $nombre, $apellido, $direccion, $telefono]);

            http_response_code(201);
            echo json_encode([
                "success" => true,
                "message" => "Estudiante insertado correctamente",
                "data" => $data
            ]);

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["error" => "Error al insertar: " . $e->getMessage()]);
        }
    }

    public static function update()
    {
        try {
            $connect = new Conexion();
            $conectat = $connect->connect();

            
            $data = json_decode(file_get_contents("php://input"), true);

            $cedula = $data['CEDULA'] ?? '';
            $nombre = $data['NOMBRE'] ?? '';
            $apellido = $data['APELLIDO'] ?? '';
            $direccion = $data['DIRECCION'] ?? '';
            $telefono = $data['TELEFONO'] ?? '';

            if (empty($cedula)) {
                http_response_code(400);
                echo json_encode(["error" => "Falta el campo CEDULA"]);
                return;
            }

            $sqlUpdate = "UPDATE ESTUDIANTES 
                          SET NOMBRE = ?, APELLIDO = ?, DIRECCION = ?, TELEFONO = ? 
                          WHERE CEDULA = ?";
            $stmt = $conectat->prepare($sqlUpdate);
            $stmt->execute([$nombre, $apellido, $direccion, $telefono, $cedula]);

            echo json_encode(["success" => true, "message" => "Estudiante actualizado correctamente"]);

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["error" => "Error al actualizar: " . $e->getMessage()]);
        }
    }

   
    public static function delete()
    {
        try {
            $connect = new Conexion();
            $conectat = $connect->connect();

            if (!isset($_GET['CEDULA'])) {
                http_response_code(400);
                echo json_encode(["error" => "Falta el parámetro CEDULA"]);
                return;
            }

            $cedula = $_GET['CEDULA'];

            $sqlDelete = "DELETE FROM ESTUDIANTES WHERE CEDULA = ?";
            $stmt = $conectat->prepare($sqlDelete);
            $stmt->execute([$cedula]);

            echo json_encode(["success" => true, "message" => "Estudiante eliminado correctamente"]);

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["error" => "Error al eliminar: " . $e->getMessage()]);
        }
    }
}
?>
