<?php
include_once 'cruds.php';
$opc = $_SERVER['REQUEST_METHOD'];

switch ($opc) {
    case 'GET':
        // Si tiene parámetros ID o NOMBRE, buscar producto específico
        if (isset($_GET['ID']) || isset($_GET['NOMBRE'])) {
            CRUD::buscarProducto();
        } else {
            // Si no tiene parámetros, obtener todos los productos
            CRUD::selectProductos();
        }
        break;
    case 'POST':
        CRUD::insertProducto();
        break;
    case 'DELETE':
        CRUD::deleteProducto();
        break;
    case 'PUT':
        CRUD::updateProducto();
        break;
    default:
        echo json_encode("Metodo no soportado");
        break;
}

?>