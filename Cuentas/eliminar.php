<?php
include("../conexion.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM CuentasContables WHERE NumCuenta = $id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: listar.php");
        exit;
    } else {
        echo "<h3>Error al eliminar</h3>";
        echo "<p>No puedes eliminar esta cuenta porque ya tiene movimientos contables registrados.</p>";
        echo "<a href='listar.php'>Volver al listado</a>";
    }
}
?>