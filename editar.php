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
    die("ID de profesor no especificado.");
}

$id = $_GET["id"];

// Si se envió el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["actualizar"])) {
    $datos = [
        "primer_nombre" => $_POST["primer_nombre"],
        "segundo_nombre" => $_POST["segundo_nombre"],
        "apellidos" => $_POST["apellidos"],
        "email" => $_POST["email"],
        "estado" => $_POST["estado"]
    ];
    $crud->actualizar("profesor", "id_profesor", $id, $datos);
    header("Location: index_profesor.php"); // redirige al listado
    exit;
}

// Obtener datos actuales del profesor
$resultado = $crud->obtenerUno("profesor", "id_profesor", $id);
$profesor = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Profesor</title>
    <link rel="stylesheet" href="estilos.css">

</head>
<body>
    <h1>Editar Profesor</h1>
    <form method="POST">
        <label>Primer Nombre:</label>
        <input type="text" name="primer_nombre" value="<?= $profesor['primer_nombre'] ?>" required><br>
        <label>Segundo Nombre:</label>
        <input type="text" name="segundo_nombre" value="<?= $profesor['segundo_nombre'] ?>"><br>
        <label>Apellidos:</label>
        <input type="text" name="apellidos" value="<?= $profesor['apellidos'] ?>" required><br>
        <label>Email:</label>
        <input type="email" name="email" value="<?= $profesor['email'] ?>" required><br>
        <label>Estado:</label>
        <select name="estado">
            <option value="activo" <?= $profesor['estado'] == 'activo' ? 'selected' : '' ?>>Activo</option>
            <option value="inactivo" <?= $profesor['estado'] == 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
        </select><br>
        <button type="submit" name="actualizar">Actualizar</button>
    </form>
</body>
</html>