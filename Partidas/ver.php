<?php 
include("../conexion.php"); 


if (!isset($_GET['id'])) {
    echo "No se especificó ninguna partida.";
    echo "<br><a href='listar.php'>Volver al listado</a>";
    exit;
}

$id = $_GET['id'];


$sql_header = "SELECT * FROM PartidasContables WHERE NumPartida = $id";
$res_header = $conn->query($sql_header);
$partida = $res_header->fetch_assoc();

if (!$partida) {
    echo "La partida no existe.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Partida #<?php echo $id; ?></title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1>EMPRESA TORTUGUITAS</h1>
    <h2>DETALLE DE PARTIDA CONTABLE</h2>

    <p><strong>NÚMERO DE PARTIDA:</strong> <?php echo $partida['NumPartida']; ?></p>
    <p><strong>FECHA:</strong> <?php echo $partida['Fecha']; ?></p>
    <p><strong>DESCRIPCIÓN:</strong> <?php echo $partida['Descripcion']; ?></p>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 80%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>Cuenta</th>
                <th>Debe</th>
                <th>Haber</th>
            </tr>
        </thead>
        <tbody>
            <?php

            $sql_detalles = "SELECT r.DebeHaber, r.Valor, c.NombreCuenta 
                             FROM RegistrosContables r
                             INNER JOIN CuentasContables c ON r.NumCuenta = c.NumCuenta
                             WHERE r.NumPartida = $id";
            
            $res_detalles = $conn->query($sql_detalles);
            $total_debe = 0;
            $total_haber = 0;

            while($reg = $res_detalles->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $reg['NombreCuenta'] . "</td>";
                
                if ($reg['DebeHaber'] == 'D') {
                    echo "<td align='right'>Q " . number_format($reg['Valor'], 2) . "</td>";
                    echo "<td></td>";
                    $total_debe += $reg['Valor'];
                } else {
                    echo "<td></td>";
                    echo "<td align='right'>Q " . number_format($reg['Valor'], 2) . "</td>";
                    $total_haber += $reg['Valor'];
                }
                echo "</tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #eee;">
                <td align="right">TOTALES:</td>
                <td align="right">Q <?php echo number_format($total_debe, 2); ?></td>
                <td align="right">Q <?php echo number_format($total_haber, 2); ?></td>
            </tr>
        </tfoot>
    </table>

    <p>
        <?php 
        if ($total_debe != $total_haber) {
            echo "<span style='color:red;'> Advertencia: La partida no está cuadrada.</span>";
        } else {
            echo "<span style='color:green;'> Partida cuadrada correctamente.</span>";
        }
        ?>
    </p>

    <br>
    <a href="listar.php">Volver al Listado</a> | 
    <a href="javascript:window.print()">Imprimir Partida</a> |
    <a href="../reportes/libroDiario.php">Ir al Libro Diario</a>
</body>
</html>