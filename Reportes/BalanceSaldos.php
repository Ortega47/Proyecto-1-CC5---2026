<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Balance de Saldos</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1>EMPRESA TORTUGUITAS</h1>
    <h2>BALANCE DE SALDOS</h2>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 80%; border-collapse: collapse;">
        <tr style="background-color: #d9edf7;">
            <th>Cuenta</th>
            <th>Debe</th>
            <th>Haber</th>
        </tr>
        <?php

        $sql = "SELECT c.Tipo, c.NumCuenta, c.NombreCuenta, 
                       COALESCE(SUM(IF(r.DebeHaber='D', r.Valor, 0)), 0) as TotalDebe, 
                       COALESCE(SUM(IF(r.DebeHaber='H', r.Valor, 0)), 0) as TotalHaber 
                FROM CuentasContables c
                LEFT JOIN RegistrosContables r ON c.NumCuenta = r.NumCuenta
                GROUP BY c.NumCuenta, c.NombreCuenta, c.Tipo
                HAVING TotalDebe > 0 OR TotalHaber > 0
                ORDER BY c.Tipo, c.NumCuenta";
        
        $result = $conn->query($sql);
        
        $tipo_actual = "";

        $nombres_tipos = [
            'A' => 'ACTIVO',
            'P' => 'PASIVO',
            'C' => 'CAPITAL',
            'I' => 'INGRESOS',
            'G' => 'GASTOS'
        ];
        
        $gran_total_debe = 0;
        $gran_total_haber = 0;

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                if ($tipo_actual != $row['Tipo']) {
                    $tipo_actual = $row['Tipo'];
                    $nombre_tipo = isset($nombres_tipos[$tipo_actual]) ? $nombres_tipos[$tipo_actual] : $tipo_actual;
                    echo "<tr style='background-color: #f9f9f9;'>
                            <td colspan='3'><strong>" . $nombre_tipo . "</strong></td>
                          </tr>";
                }

                $saldo_debe = 0;
                $saldo_haber = 0;
                
                if ($tipo_actual == 'A' || $tipo_actual == 'G') {
   
                    $saldo = $row['TotalDebe'] - $row['TotalHaber'];
                    if ($saldo > 0) $saldo_debe = $saldo;
                } else {
   
                    $saldo = $row['TotalHaber'] - $row['TotalDebe'];
                    if ($saldo > 0) $saldo_haber = $saldo;
                }

                if ($saldo_debe > 0 || $saldo_haber > 0) {
                    echo "<tr>";
                    echo "<td>" . $row['NombreCuenta'] . "</td>";
                    
                    if ($saldo_debe > 0) {
                        echo "<td align='right'>Q " . number_format($saldo_debe, 2) . "</td>";
                        echo "<td></td>";
                        $gran_total_debe += $saldo_debe;
                    } else {
                        echo "<td></td>";
                        echo "<td align='right'>Q " . number_format($saldo_haber, 2) . "</td>";
                        $gran_total_haber += $saldo_haber;
                    }
                    echo "</tr>";
                }
            }
        } else {
            echo "<tr><td colspan='3' align='center'>No hay datos suficientes para el balance.</td></tr>";
        }
        ?>
        <tfoot style="font-weight: bold; background-color: #eee;">
            <tr>
                <td align="right">SUMAS IGUALES:</td>
                <td align="right">Q <?php echo number_format($gran_total_debe, 2); ?></td>
                <td align="right">Q <?php echo number_format($gran_total_haber, 2); ?></td>
            </tr>
        </tfoot>
    </table>
    
    <br>
    <a href="../index.php">Volver al Inicio</a> | 
    <a href="javascript:window.print()">Imprimir Balance</a>
</body>
</html>