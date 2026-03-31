<?php 
include("../conexion.php"); 


$sql_cuentas = "SELECT NumCuenta, NombreCuenta FROM CuentasContables ORDER BY NumCuenta";
$result_cuentas = $conn->query($sql_cuentas);

$opciones_cuentas = "";
if ($result_cuentas->num_rows > 0) {
    while($row = $result_cuentas->fetch_assoc()) {
        $opciones_cuentas .= "<option value='" . $row['NumCuenta'] . "'>" . $row['NumCuenta'] . " - " . $row['NombreCuenta'] . "</option>";
    }
} else {
    $opciones_cuentas = "<option value=''>Primero debes agregar cuentas</option>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Partida</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Agregar Partida Contable</h2>
    <form method="POST">
        <h3>Datos Generales de la Partida</h3>
        Número de Partida: <input type="number" name="num_partida" required><br><br>
        Fecha: <input type="date" name="fecha" required><br><br>
        Descripción: <input type="text" name="descripcion" required size="50"><br><br>

        <h3>Registros (El Debe y el Haber)</h3>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Cuenta Contable</th>
                <th>Debe / Haber</th>
                <th>Valor (Q)</th>
            </tr>
            <tr>
                <td>
                    <select name="cuenta[]" required>
                        <option value="">Seleccione una cuenta...</option>
                        <?php echo $opciones_cuentas; ?>
                    </select>
                </td>
                <td>
                    <select name="debehaber[]">
                        <option value="D">Debe (D)</option>
                        <option value="H">Haber (H)</option>
                    </select>
                </td>
                <td><input type="number" step="0.01" name="valor[]" required></td>
            </tr>
            <tr>
                <td>
                    <select name="cuenta[]" required>
                        <option value="">Seleccione una cuenta...</option>
                        <?php echo $opciones_cuentas; ?>
                    </select>
                </td>
                <td>
                    <select name="debehaber[]">
                        <option value="D">Debe (D)</option>
                        <option value="H">Haber (H)</option>
                    </select>
                </td>
                <td><input type="number" step="0.01" name="valor[]" required></td>
            </tr>
        </table>
        <br>
        <button type="submit">Guardar Partida Completa</button>
    </form>
    <br>
    <a href="../index.php">Volver al Inicio</a> | <a href="listar.php">Ver Listado</a>

    <?php
    if ($_POST) {
        $num_partida = $_POST['num_partida'];
        $fecha = $_POST['fecha'];
        $descripcion = $_POST['descripcion'];


        $sql_partida = "INSERT INTO PartidasContables (NumPartida, Fecha, Descripcion) VALUES ($num_partida, '$fecha', '$descripcion')";

        if ($conn->query($sql_partida) === TRUE) {

            $cuentas = $_POST['cuenta'];
            $debehabers = $_POST['debehaber'];
            $valores = $_POST['valor'];
            $errores = 0;

            for ($i = 0; $i < count($cuentas); $i++) {
                $cuenta = $cuentas[$i];
                $dh = $debehabers[$i];
                $val = $valores[$i];

                $sql_registro = "INSERT INTO RegistrosContables (NumPartida, NumCuenta, DebeHaber, Valor) VALUES ($num_partida, $cuenta, '$dh', $val)";
                
                if (!$conn->query($sql_registro)) {
                    $errores++;
                    echo "<p style='color:red;'>Error al guardar el registro detalle: " . $conn->error . "</p>";
                }
            }

            if ($errores == 0) {
                echo "<p style='color:green;'><strong>¡Partida y registros guardados exitosamente!</strong></p>";
            }
        } else {
            echo "<p style='color:red;'>Error al guardar la partida: " . $conn->error . "</p>";
        }
    }
    ?>
</body>
</html>