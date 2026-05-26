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

// Verificar si se recibió el ID
if (!isset($_GET["id"])) {
    die("ID de manualidad no especificado.");
}

$id = $_GET["id"];

// Si se envió el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["actualizar"])) {
    $datos = [
        "id_estudiante" => $_POST["id_estudiante"],
        "id_clase" => $_POST["id_clase"],
        "nombre_manualidad" => $_POST["nombre_manualidad"],
        "descripcion_pasos" => $_POST["descripcion_pasos"]
    ];
    $crud->actualizar("manualidades", "id_manualidad", $id, $datos);
    header("Location: index_manualidades.php"); // redirige al listado
    exit;
}

// Obtener datos actuales de la manualidad
$resultado = $crud->obtenerUno("manualidades", "id_manualidad", $id);
$manualidad = $resultado->fetch_assoc();

// Obtener lista de estudiantes y clases para los selects
$estudiantes = $crud->listar("estudiantes");
$clases = $crud->listar("clase");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Manualidad</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar Manualidad</h1>
    <form method="POST">
        <label>Estudiante:</label>
        <select name="id_estudiante" required>
            <?php while($fila = $estudiantes->fetch_assoc()): ?>
                <option value="<?= $fila['id_estudiante'] ?>" 
                    <?= $fila['id_estudiante'] == $manualidad['id_estudiante'] ? 'selected' : '' ?>>
                    <?= $fila['primer_nombre']." ".$fila['apellidos'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Clase:</label>
        <select name="id_clase" required>
            <?php while($fila = $clases->fetch_assoc()): ?>
                <option value="<?= $fila['id_clase'] ?>" 
                    <?= $fila['id_clase'] == $manualidad['id_clase'] ? 'selected' : '' ?>>
                    <?= $fila['titulo'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Nombre Manualidad:</label>
        <input type="text" name="nombre_manualidad" value="<?= $manualidad['nombre_manualidad'] ?>" required><br>

        <label>Descripción de pasos:</label>
        <textarea name="descripcion_pasos" required><?= $manualidad['descripcion_pasos'] ?></textarea><br>

        <button type="submit" name="actualizar">Actualizar</button>
    </form>
</body>
</html>