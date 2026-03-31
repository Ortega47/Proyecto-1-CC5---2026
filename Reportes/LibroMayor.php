<?php 
include("../conexion.php"); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libro Mayor</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1>EMPRESA TORTUGUITAS</h1>
    <h2>LIBRO MAYOR</h2>

    <form method="GET">
        <strong>Seleccione la Cuenta:</strong> 
        <select name="cuenta" required>
            <option value="">-- Seleccione una cuenta --</option>
            <?php
            $sql_cuentas = "SELECT NumCuenta, NombreCuenta FROM CuentasContables ORDER BY NumCuenta";
            $res_cuentas = $conn->query($sql_cuentas);
            
            while($row = $res_cuentas->fetch_assoc()) {
                $selected = (isset($_GET['cuenta']) && $_GET['cuenta'] == $row['NumCuenta']) ? "selected" : "";
                echo "<option value='" . $row['NumCuenta'] . "' $selected>" . $row['NumCuenta'] . " - " . $row['NombreCuenta'] . "</option>";
            }
            ?>
        </select>
        <button type="submit">Generar Reporte</button>
    </form>
    <br>

    <?php
    if (isset($_GET['cuenta']) && $_GET['cuenta'] != "") {
        $num_cuenta = $_GET['cuenta'];


        $sql_nom = "SELECT NombreCuenta, Tipo FROM CuentasContables WHERE NumCuenta = $num_cuenta";
        $res_nom = $conn->query($sql_nom);
        $datos_cuenta = $res_nom->fetch_assoc();
        
        $nombre_cuenta = $datos_cuenta['NombreCuenta'];
        $tipo_cuenta = $datos_cuenta['Tipo'];

        echo "<h3>CUENTA: " . strtoupper($nombre_cuenta) . "</h3>";
        
        echo "<table border='1' cellpadding='8' cellspacing='0' style='width: 80%; border-collapse: collapse;'>";
        echo "<tr style='background-color: #d9edf7;'>
                <th>Partida</th>
                <th>Fecha</th>
                <th>Descripción</th>
                <th>Debe</th>
                <th>Haber</th>
              </tr>";

        $sql_mayor = "SELECT p.NumPartida, p.Fecha, p.Descripcion, r.DebeHaber, r.Valor 
                      FROM RegistrosContables r
                      INNER JOIN PartidasContables p ON r.NumPartida = p.NumPartida
                      WHERE r.NumCuenta = $num_cuenta
                      ORDER BY p.Fecha, p.NumPartida";
        
        $res_mayor = $conn->query($sql_mayor);
        
        $total_debe = 0;
        $total_haber = 0;

        if ($res_mayor->num_rows > 0) {
            while($reg = $res_mayor->fetch_assoc()) {
                echo "<tr>";
                echo "<td>#" . $reg['NumPartida'] . "</td>";
                echo "<td>" . $reg['Fecha'] . "</td>";
                echo "<td>" . $reg['Descripcion'] . "</td>";
                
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
        } else {
            echo "<tr><td colspan='5' align='center'>No hay movimientos para esta cuenta.</td></tr>";
        }
        

        $saldo = 0;
        if ($tipo_cuenta == 'A' || $tipo_cuenta == 'G') {

            $saldo = $total_debe - $total_haber;
        } else {

            $saldo = $total_haber - $total_debe;
        }

        echo "<tfoot style='font-weight: bold; background-color: #eee;'>
                <tr>
                    <td colspan='3' align='right'>TOTALES:</td>
                    <td align='right'>Q " . number_format($total_debe, 2) . "</td>
                    <td align='right'>Q " . number_format($total_haber, 2) . "</td>
                </tr>
                <tr style='background-color: #dff0d8; color: #3c763d;'>
                    <td colspan='5' align='right' style='font-size: 1.1em;'>
                        SALDO ACTUAL: Q " . number_format($saldo, 2) . "
                    </td>
                </tr>
              </tfoot>";
        echo "</table>";
    }
    ?>
    <br><br>
    <a href="../index.php">Volver al Inicio</a> | 
    <a href="javascript:window.print()">Imprimir Reporte</a>
</body>
</html>