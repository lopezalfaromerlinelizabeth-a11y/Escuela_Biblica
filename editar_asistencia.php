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
    die("ID de asistencia no especificado.");
}

$id = $_GET["id"];

// Si se envió el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["actualizar"])) {
    $datos = [
        "id_estudiante" => $_POST["id_estudiante"],
        "id_clase" => $_POST["id_clase"],
        "fecha" => $_POST["fecha"],
        "presente" => isset($_POST["presente"]) ? 1 : 0
    ];
    $crud->actualizar("asistencia", "id_asistencia", $id, $datos);
    header("Location: index_asistencia.php"); // redirige al listado
    exit;
}

// Obtener datos actuales de la asistencia
$resultado = $crud->obtenerUno("asistencia", "id_asistencia", $id);
$asistencia = $resultado->fetch_assoc();

// Obtener lista de estudiantes y clases para los selects
$estudiantes = $crud->listar("estudiantes");
$clases = $crud->listar("clase");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Asistencia</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar Asistencia</h1>
    <form method="POST">
        <label>Estudiante:</label>
        <select name="id_estudiante" required>
            <?php while($fila = $estudiantes->fetch_assoc()): ?>
                <option value="<?= $fila['id_estudiante'] ?>" 
                    <?= $fila['id_estudiante'] == $asistencia['id_estudiante'] ? 'selected' : '' ?>>
                    <?= $fila['primer_nombre']." ".$fila['apellidos'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Clase:</label>
        <select name="id_clase" required>
            <?php while($fila = $clases->fetch_assoc()): ?>
                <option value="<?= $fila['id_clase'] ?>" 
                    <?= $fila['id_clase'] == $asistencia['id_clase'] ? 'selected' : '' ?>>
                    <?= $fila['titulo'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Fecha:</label>
        <input type="date" name="fecha" value="<?= $asistencia['fecha'] ?>" required><br>

        <label>Presente:</label>
        <input type="checkbox" name="presente" value="1" <?= $asistencia['presente'] ? 'checked' : '' ?>><br>

        <button type="submit" name="actualizar">Actualizar</button>
    </form>
</body>
</html>