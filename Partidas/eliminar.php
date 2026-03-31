<?php
include("../conexion.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql_detalles = "DELETE FROM RegistrosContables WHERE NumPartida = $id";
    
    if ($conn->query($sql_detalles) === TRUE) {

        $sql_partida = "DELETE FROM PartidasContables WHERE NumPartida = $id";
        $conn->query($sql_partida);
        
        header("Location: listar.php");
        exit;
    } else {
        echo "Error al eliminar registros: " . $conn->error;
    }
}
?>