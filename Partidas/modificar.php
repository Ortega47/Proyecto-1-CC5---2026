<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Partida</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Modificar Partida Contable #<?php echo $_GET['id']; ?></h2>

    <?php
    $id = $_GET['id'];
  
    $sql = "SELECT * FROM PartidasContables WHERE NumPartida = $id";
    $res = $conn->query($sql);
    $row = $res->fetch_assoc();

    if ($_POST) {
        $fecha = $_POST['fecha'];
        $desc = $_POST['descripcion'];

        $sql_upd = "UPDATE PartidasContables SET Fecha = '$fecha', Descripcion = '$desc' WHERE NumPartida = $id";
        
        if ($conn->query($sql_upd) === TRUE) {
            echo "<p style='color:green;'>Partida actualizada. <a href='listar.php'>Volver al listado</a></p>";
            exit;
        }
    }
    ?>

    <form method="POST">
        Fecha: <input type="date" name="fecha" value="<?php echo $row['Fecha']; ?>" required><br><br>
        Descripción: <input type="text" name="descripcion" value="<?php echo $row['Descripcion']; ?>" size="50" required><br><br>
        <button type="submit">Actualizar Encabezado</button>
    </form>
    <br>
    <a href="listar.php">Cancelar</a>
</body>
</html>

