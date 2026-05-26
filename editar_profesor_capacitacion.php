<?php
require_once "claseConexionCRUD3.php";

session_start();
if (!isset($_SESSION["rol"])) {
    header("Location: login.php");
    exit;
}

//EVITAR CACHE (CRUCIAL PARA EL BOTON ATRAS)
header("Cache-control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$crud = new ClaseConexionCRUD();

if (!isset($_GET["id"])) {
    die("ID de relación no especificado.");
}

$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["actualizar"])) {
    $datos = [
        "id_profesor" => $_POST["id_profesor"],
        "id_capacitacion" => $_POST["id_capacitacion"]
    ];
    $crud->actualizar("profesor_capacitacion", "id_profesor_capacitacion", $id, $datos);
    header("Location: index_profesor_capacitaciones.php");
    exit;
}

$resultado = $crud->obtenerUno("profesor_capacitacion", "id_profesor_capacitacion", $id);
$relacion = $resultado->fetch_assoc();

$profesores = $crud->listar("profesor");
$capacitaciones = $crud->listar("capacitaciones");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Relación Profesor-Capacitación</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar Relación Profesor-Capacitación</h1>
    <form method="POST">
        <label>Profesor:</label>
        <select name="id_profesor" required>
            <?php while($fila = $profesores->fetch_assoc()): ?>
                <option value="<?= $fila['id_profesor'] ?>" 
                    <?= $fila['id_profesor'] == $relacion['id_profesor'] ? 'selected' : '' ?>>
                    <?= $fila['primer_nombre'] . " " . $fila['segundo_nombre'] . " " . $fila['apellidos'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Capacitación:</label>
        <select name="id_capacitacion" required>
            <?php while($fila = $capacitaciones->fetch_assoc()): ?>
                <option value="<?= $fila['id_capacitacion'] ?>" 
                    <?= $fila['id_capacitacion'] == $relacion['id_capacitacion'] ? 'selected' : '' ?>>
                    <?= $fila['nombre_capacitacion'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <button type="submit" name="actualizar">Actualizar</button>
    </form>
</body>
</html>