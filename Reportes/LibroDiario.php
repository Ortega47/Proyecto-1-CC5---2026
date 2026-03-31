<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libro de Diario</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1>EMPRESA TORTUGUITAS</h1>
    <h2>LIBRO DE DIARIO</h2>

    <fieldset style="width: 50%; margin-bottom: 20px;">
        <legend><strong>Opción 1: Ver una partida específica</strong></legend>
        <form method="GET">
            Seleccione No. de Partida: 
            <select name="num_partida" required>
                <option value="">-- Seleccione --</option>
                <?php
                $sql_p = "SELECT NumPartida FROM PartidasContables ORDER BY NumPartida";
                $res_p = $conn->query($sql_p);
                while($p = $res_p->fetch_assoc()) {
                    echo "<option value='".$p['NumPartida']."'>Partida #".$p['NumPartida']."</option>";
                }
                ?>
            </select>
            <button type="submit">Ver Detalle</button>
        </form>
    </fieldset>

    <fieldset style="width: 50%; margin-bottom: 20px;">
        <legend><strong>Opción 2: Ver partidas por fecha</strong></legend>
        <form method="GET">
            Seleccione Fecha: 
            <select name="fecha" required>
                <option value="">-- Seleccione una fecha --</option>
                <?php

                $sql_f = "SELECT DISTINCT Fecha FROM PartidasContables ORDER BY Fecha DESC";
                $res_f = $conn->query($sql_f);
                while($f = $res_f->fetch_assoc()) {
                    echo "<option value='".$f['Fecha']."'>".date("d/m/Y", strtotime($f['Fecha']))."</option>";
                }
                ?>
            </select>
            <button type="submit">Generar Reporte del Día</button>
        </form>
    </fieldset>

    <a href="../index.php">Volver al Inicio</a>
    <hr>

    <?php

    if (isset($_GET['num_partida']) && $_GET['num_partida'] != "") {
        $id = $_GET['num_partida'];
        echo "<script>window.location.href='../partidas/ver.php?id=$id';</script>";
        exit;
    }

  
    if (isset($_GET['fecha']) && $_GET['fecha'] != "") {
        $fecha = $_GET['fecha'];
        echo "<h3>PARTIDAS DEL DÍA: " . date("d/m/Y", strtotime($fecha)) . "</h3>";

        $sql_partidas = "SELECT * FROM PartidasContables WHERE Fecha = '$fecha' ORDER BY NumPartida";
        $res_partidas = $conn->query($sql_partidas);

        while($partida = $res_partidas->fetch_assoc()) {
            $id_partida = $partida['NumPartida'];
            echo "<h4>PARTIDA NO. $id_partida</h4>";
            echo "<p>DESCRIPCION: " . $partida['Descripcion'] . "</p>";

            echo "<table border='1' cellpadding='8' cellspacing='0' style='width: 80%; border-collapse: collapse; margin-bottom: 20px;'>
                    <tr style='background-color: #eee;'><th>Cuenta</th><th>Debe</th><th>Haber</th></tr>";

            $sql_d = "SELECT r.DebeHaber, r.Valor, c.NombreCuenta 
                      FROM RegistrosContables r
                      INNER JOIN CuentasContables c ON r.NumCuenta = c.NumCuenta
                      WHERE r.NumPartida = $id_partida";
            $res_d = $conn->query($sql_d);
            $td = 0; $th = 0;

            while($reg = $res_d->fetch_assoc()) {
                echo "<tr><td>".$reg['NombreCuenta']."</td>";
                if ($reg['DebeHaber'] == 'D') {
                    echo "<td align='right'>Q ".number_format($reg['Valor'], 2)."</td><td></td>";
                    $td += $reg['Valor'];
                } else {
                    echo "<td></td><td align='right'>Q ".number_format($reg['Valor'], 2)."</td>";
                    $th += $reg['Valor'];
                }
                echo "</tr>";
            }
            echo "<tr style='font-weight:bold;'><td align='right'>TOTALES:</td><td align='right'>Q ".number_format($td,2)."</td><td align='right'>Q ".number_format($th,2)."</td></tr>";
            echo "</table><hr>";
        }
    }
    ?>
</body>
</html>