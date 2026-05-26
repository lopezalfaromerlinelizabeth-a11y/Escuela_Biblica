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
    die("ID de estudiante no especificado.");
}

$id = $_GET["id"];

// Si se envió el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["actualizar"])) {
    $datos = [
        "primer_nombre" => $_POST["primer_nombre"],
        "segundo_nombre" => $_POST["segundo_nombre"],
        "apellidos" => $_POST["apellidos"],
        "fecha_cumpleaños" => $_POST["fecha_cumpleaños"],
        "numero_responsable" => $_POST["numero_responsable"],
        "estado" => $_POST["estado"]
    ];
    $crud->actualizar("estudiantes", "id_estudiante", $id, $datos);
    header("Location: index_estudiantes.php"); // redirige al listado
    exit;
}

// Obtener datos actuales del estudiante
$resultado = $crud->obtenerUno("estudiantes", "id_estudiante", $id);
$estudiante = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Estudiante</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar Estudiante</h1>
    <form method="POST">
        <label>Primer Nombre:</label>
        <input type="text" name="primer_nombre" value="<?= $estudiante['primer_nombre'] ?>" required><br>
        <label>Segundo Nombre:</label>
        <input type="text" name="segundo_nombre" value="<?= $estudiante['segundo_nombre'] ?>"><br>
        <label>Apellidos:</label>
        <input type="text" name="apellidos" value="<?= $estudiante['apellidos'] ?>" required><br>
        <label>Fecha Cumpleaños:</label>
        <input type="date" name="fecha_cumpleaños" value="<?= $estudiante['fecha_cumpleaños'] ?>" required><br>
        <label>Responsable:</label>
        <input type="text" name="numero_responsable" value="<?= $estudiante['numero_responsable'] ?>" required><br>
        <label>Estado:</label>
        <select name="estado">
            <option value="activo" <?= $estudiante['estado'] == 'activo' ? 'selected' : '' ?>>Activo</option>
            <option value="inactivo" <?= $estudiante['estado'] == 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
        </select><br>
        <button type="submit" name="actualizar">Actualizar</button>
    </form>
</body>
</html>