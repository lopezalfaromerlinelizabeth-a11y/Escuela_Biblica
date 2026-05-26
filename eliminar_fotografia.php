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
    die("ID de fotografía no especificado.");
}

$id = $_GET["id"];

// Obtener la fotografía para mostrar y saber la ruta del archivo
$resultado = $crud->obtenerUno("fotografias", "id_fotografia", $id);
$fotografia = $resultado->fetch_assoc();

// Si se confirma la eliminación
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["confirmar"])) {
    // Eliminar el archivo físico si existe
    if ($fotografia && !empty($fotografia["imagenURL"]) && file_exists($fotografia["imagenURL"])) {
        unlink($fotografia["imagenURL"]);
    }

    // Eliminar el registro de la base de datos
    $crud->eliminar("fotografias", "id_fotografia", $id);

    // Redirigir al listado
    header("Location: index_fotografias.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Fotografía</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Eliminar Fotografía</h1>

    <?php if($fotografia): ?>
        <p>¿Estás seguro de que deseas eliminar esta fotografía?</p>
        <a href="<?= $fotografia["imagenURL"] ?>" target="_blank">
            <img src="<?= $fotografia["imagenURL"] ?>" alt="Foto" width="150" height="120" style="object-fit:cover;">
        </a><br>
        <p><strong>Subtítulo:</strong> <?= $fotografia["subtitulo_de_imagen"] ?></p>
        <form method="POST">
            <button type="submit" name="confirmar">Sí, eliminar</button>
            <a href="index_fotografias.php">Cancelar</a>
        </form>
    <?php else: ?>
        <p>La fotografía no existe.</p>
        <a href="index_fotografias.php">Volver al listado</a>
    <?php endif; ?>
</body>
</html>