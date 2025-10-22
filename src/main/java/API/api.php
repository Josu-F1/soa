<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit(0);
}


error_reporting(E_ERROR | E_PARSE);

include_once "Crud.php";

$opc = $_SERVER['REQUEST_METHOD'];

try {
    switch ($opc) {
        case 'GET':
            CRUD::select();
            break;

        case 'POST':
            CRUD::insert();
            break;

        case 'PUT':
            CRUD::update();
            break;

        case 'DELETE':
            CRUD::delete();
            break;

        default:
            http_response_code(405);
            echo json_encode(["error" => "Método HTTP no permitido"]);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error interno del servidor: " . $e->getMessage()]);
}
?>
