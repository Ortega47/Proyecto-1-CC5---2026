<?php include("../conexion.php"); ?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Cuenta Contable</title>
   <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Agregar Nueva Cuenta</h2>
    
    <form method="POST">
        Numero: <input type="number" name="num" required><br><br>
        Nombre: <input type="text" name="nombre" required><br><br>
        Tipo: 
        <select name="tipo" required>
            <option value="A">Activo (A)</option>
            <option value="P">Pasivo (P)</option>
            <option value="C">Capital (C)</option>
            <option value="I">Ingreso (I)</option>
            <option value="G">Gasto (G)</option>
        </select><br><br>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="../index.php">Volver al Inicio</a> | <a href="listar.php">Ver Listado</a>

    <?php
    if ($_POST) {
        $num = $_POST['num'];
        $nombre = $_POST['nombre'];
        $tipo = $_POST['tipo'];

        $check = "SELECT NumCuenta FROM CuentasContables WHERE NumCuenta = $num";
        $res_check = $conn->query($check);

        if ($res_check->num_rows > 0) {
            echo "<p style='color: red; font-weight:bold;'>Error: El número de cuenta $num ya existe.</p>";
        } else {
            $sql = "INSERT INTO CuentasContables VALUES ($num, '$nombre', '$tipo')";
            
            if ($conn->query($sql) === TRUE) {
                echo "<p style='color: green; font-weight:bold;'>Cuenta guardada exitosamente.</p>";
            } else {
                echo "<p style='color: red;'>Error técnico: " . $conn->error . "</p>";
            }
        }
    }
    ?>
</body>
</html>