<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listar Cuentas Contables</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Listado de Cuentas Contables</h2>
    
    <a href="agregar.php">Agregar Nueva Cuenta</a> | 
    <a href="../index.php">Volver al Inicio</a>
    <br><br>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Número de Cuenta</th>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Acciones</th>
        </tr>
        <?php
        $sql = "SELECT NumCuenta, NombreCuenta, Tipo FROM CuentasContables";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['NumCuenta'] . "</td>";
                echo "<td>" . $row['NombreCuenta'] . "</td>";
                echo "<td>" . $row['Tipo'] . "</td>";
                echo "<td>
                        <a href='modificar.php?id=" . $row['NumCuenta'] . "'>Modificar</a> | 
                        <a href='eliminar.php?id=" . $row['NumCuenta'] . "'>Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No hay cuentas contables registradas.</td></tr>";
        }
        ?>
    </table>
</body>
</html>