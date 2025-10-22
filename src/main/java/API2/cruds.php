<?php

class CRUD {
    
    public static function selectProductos(){
        include_once 'conexion.php';
        $objetoConexion = new conexion();
        $conn = $objetoConexion->conectar();
        $sql = "SELECT * FROM productos";
        $resultado = $conn->prepare($sql);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
    }

    public static function buscarProducto(){
        include_once 'conexion.php';
        $objetoConexion = new conexion();
        $conn = $objetoConexion->conectar();
        
        // Buscar por ID, NOMBRE o ambos
        if (isset($_GET['ID'])) {
            $id = $_GET['ID'];
            $sql = "SELECT * FROM productos WHERE ID='$id'";
        } elseif (isset($_GET['NOMBRE'])) {
            $nombre = $_GET['NOMBRE'];
            $sql = "SELECT * FROM productos WHERE NOMBRE LIKE '%$nombre%'";
        } else {
            echo json_encode("Debe especificar ID o NOMBRE para buscar");
            return;
        }
        
        $resultado = $conn->prepare($sql);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($data)) {
            echo json_encode("Producto no encontrado");
        } else {
            echo json_encode($data);
        }
    }

    public static function insertProducto(){
        include_once 'conexion.php';
        $objetoConexion = new conexion();
        $conn = $objetoConexion->conectar();
        $nombre = $_POST['NOMBRE'];
        $cantidad = $_POST['CANTIDAD'];
        $precio = $_POST['PRECIO'];
        
        // Verificar si el producto ya existe
        $sqlCheck = "SELECT cantidad FROM productos WHERE NOMBRE='$nombre'";
        $resultadoCheck = $conn->prepare($sqlCheck);
        $resultadoCheck->execute();
        $productoExistente = $resultadoCheck->fetch(PDO::FETCH_ASSOC);
        
        if ($productoExistente) {
            // Si existe, aumentar la cantidad
            $nuevaCantidad = $productoExistente['cantidad'] + $cantidad;
            $sqlUpdate = "UPDATE productos SET CANTIDAD='$nuevaCantidad', PRECIO='$precio' WHERE NOMBRE='$nombre'";
            $resultado = $conn->prepare($sqlUpdate);
            $resultado->execute();
            $data = "Cantidad actualizada. Nueva cantidad: $nuevaCantidad";
        } else {
            // Si no existe, insertar nuevo producto
            $sqlinsert = "INSERT INTO productos (NOMBRE, CANTIDAD, PRECIO) VALUES ('$nombre', '$cantidad', '$precio')";
            $resultado = $conn->prepare($sqlinsert);
            $resultado->execute();
            $data = "Producto insertado correctamente";
        }
        echo json_encode($data);
    }

    public static function updateProducto(){
        include_once 'conexion.php';
        $objetoConexion = new conexion();
        $conn = $objetoConexion->conectar();
        $id = $_GET['ID'];
        $nombre = $_GET['NOMBRE'];
        $cantidad = $_GET['CANTIDAD'];
        $precio = $_GET['PRECIO'];
        $sqlUpdate = "UPDATE productos SET NOMBRE='$nombre', CANTIDAD='$cantidad', PRECIO='$precio' WHERE ID='$id'";
        $resultado = $conn->prepare($sqlUpdate);
        $resultado->execute();
        $data = "Producto actualizado correctamente";
        echo json_encode($data);
    }

    public static function deleteProducto(){
        include_once 'conexion.php';
        $objetoConexion = new conexion();
        $conn = $objetoConexion->conectar();
        $id = $_GET['ID'];
        $sqldelete = "DELETE FROM productos WHERE ID='$id'";
        $resultado = $conn->prepare($sqldelete);
        $resultado->execute();
        $data = "Producto eliminado";
        echo json_encode($data);
    }

}
?>