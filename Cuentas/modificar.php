<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Cuenta</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Modificar Cuenta Contable</h2>

    <?php
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "SELECT * FROM CuentasContables WHERE NumCuenta = $id";
        $res = $conn->query($sql);
        $row = $res->fetch_assoc();
    }

    if ($_POST) {
        $id_orig = $_POST['id_original'];
        $num_nuevo = $_POST['num'];
        $nombre = $_POST['nombre'];
        $tipo = $_POST['tipo'];

        $existe = false;
        if ($num_nuevo != $id_orig) {
            $check_sql = "SELECT NumCuenta FROM CuentasContables WHERE NumCuenta = $num_nuevo";
            $res_check = $conn->query($check_sql);
            if ($res_check->num_rows > 0) {
                $existe = true;
            }
        }

        if ($existe) {
            echo "<p style='color:red; font-weight:bold;'>ERROR: El numero de cuenta $num_nuevo ya está asignado a otra cuenta. Por favor, use uno diferente.</p>";

            $sql = "SELECT * FROM CuentasContables WHERE NumCuenta = $id_orig";
            $res = $conn->query($sql);
            $row = $res->fetch_assoc();
        } else {

            $sql_upd = "UPDATE CuentasContables SET NumCuenta=$num_nuevo, NombreCuenta='$nombre', Tipo='$tipo' WHERE NumCuenta=$id_orig";
            
            if ($conn->query($sql_upd) === TRUE) {
                echo "<p style='color:green; font-weight:bold;'>Cuenta actualizada con exito.</p>";
                echo "<a href='listar.php'>Volver al listado</a>";
                exit;
            } else {
                echo "<p style='color:red;'>Error técnico: " . $conn->error . "</p>";
            }
        }
    }
    ?>

    <form method="POST">
        <input type="hidden" name="id_original" value="<?php echo $row['NumCuenta']; ?>">
        Número: <input type="number" name="num" value="<?php echo $row['NumCuenta']; ?>" required><br><br>
        Nombre: <input type="text" name="nombre" value="<?php echo $row['NombreCuenta']; ?>" required><br><br>
        Tipo: 
        <select name="tipo" required>
            <option value="A" <?php if($row['Tipo']=='A') echo 'selected'; ?>>Activo (A)</option>
            <option value="P" <?php if($row['Tipo']=='P') echo 'selected'; ?>>Pasivo (P)</option>
            <option value="C" <?php if($row['Tipo']=='C') echo 'selected'; ?>>Capital (C)</option>
            <option value="I" <?php if($row['Tipo']=='I') echo 'selected'; ?>>Ingreso (I)</option>
            <option value="G" <?php if($row['Tipo']=='G') echo 'selected'; ?>>Gasto (G)</option>
        </select><br><br>
        <button type="submit">Guardar Cambios</button>
    </form>
    <br>
    <a href="listar.php">Cancelar y volver</a>
</body>
</html>