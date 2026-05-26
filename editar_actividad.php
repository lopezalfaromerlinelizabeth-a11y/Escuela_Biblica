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
    die("ID de actividad no especificado.");
}

$id = $_GET["id"];

// Si se envió el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["actualizar"])) {
    $datos = [
        "nombre_actividad" => $_POST["nombre_actividad"],
        "descripcion_actividad" => $_POST["descripcion_actividad"],
        "fecha" => $_POST["fecha"],
        "lugar_de_actividad" => $_POST["lugar_de_actividad"]
    ];
    $crud->actualizar("actividad_especial", "id_actividad", $id, $datos);
    header("Location: index_actividad.php"); // redirige al listado
    exit;
}

// Obtener datos actuales de la actividad
$resultado = $crud->obtenerUno("actividad_especial", "id_actividad", $id);
$actividad = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Actividad Especial</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar Actividad Especial</h1>
    <form method="POST">
        <label>Nombre Actividad:</label>
        <input type="text" name="nombre_actividad" value="<?= $actividad['nombre_actividad'] ?>" required><br>

        <label>Descripción:</label>
        <textarea name="descripcion_actividad" required><?= $actividad['descripcion_actividad'] ?></textarea><br>

        <label>Fecha:</label>
        <input type="date" name="fecha" value="<?= $actividad['fecha'] ?>" required><br>

        <label>Lugar:</label>
        <input type="text" name="lugar_de_actividad" value="<?= $actividad['lugar_de_actividad'] ?>" required><br>

        <button type="submit" name="actualizar">Actualizar</button>
    </form>
</body>
</html>