<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listar Partidas</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Listado de Partidas Contables</h2>
    
    <a href="agregar.php">Agregar Nueva Partida</a> | 
    <a href="../index.php">Volver al Inicio</a>
    </a>
    <br><br>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>No. Partida</th>
            <th>Fecha</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
        <?php
        $sql = "SELECT NumPartida, Fecha, Descripcion FROM PartidasContables";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['NumPartida'] . "</td>";
                echo "<td>" . $row['Fecha'] . "</td>";
                echo "<td>" . $row['Descripcion'] . "</td>";
                echo "<td>
                        <a href='ver.php?id=" . $row['NumPartida'] . "'>Ver Detalle</a> | 
                        <a href='modificar.php?id=" . $row['NumPartida'] . "'>Modificar</a> | 
                        <a href='eliminar.php?id=" . $row['NumPartida'] . "'>Eliminar</a>

                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No hay partidas registradas.</td></tr>";
        }
        ?>
    </table>
</body>
</html>