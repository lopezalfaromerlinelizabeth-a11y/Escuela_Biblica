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
    die("ID de fotografía no especificado.");
}

$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["actualizar"])) {
    $imagenURL = $_POST["imagen_actual"];

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {
        $directorio = "uploads/";
        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }
        $nombreArchivo = time() . "_" . basename($_FILES["imagen"]["name"]);
        $rutaDestino = $directorio . $nombreArchivo;

        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino)) {
            $imagenURL = $rutaDestino;
        }
    }

    $datos = [
        "id_clase" => $_POST["id_clase"] ?: NULL,
        "id_actividad" => $_POST["id_actividad"] ?: NULL,
        "imagenURL" => $imagenURL,
        "subtitulo_de_imagen" => $_POST["subtitulo_de_imagen"],
        "subido_a_las" => date("Y-m-d H:i:s")
    ];
    $crud->actualizar("fotografias", "id_fotografia", $id, $datos);
    header("Location: index_fotografias.php");
    exit;
}

$resultado = $crud->obtenerUno("fotografias", "id_fotografia", $id);
$fotografia = $resultado->fetch_assoc();

$clases = $crud->listar("clase");
$actividades = $crud->listar("actividad_especial");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Fotografía</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar Fotografía</h1>
    <form method="POST" enctype="multipart/form-data">
        <label>Imagen actual:</label><br>
        <?php if($fotografia["imagenURL"]): ?>
            <a href="<?= $fotografia["imagenURL"] ?>" target="_blank">
                <img src="<?= $fotografia["imagenURL"] ?>" alt="Foto" width="150" height="120" style="object-fit:cover;">
            </a><br>
        <?php endif; ?>
        <input type="hidden" name="imagen_actual" value="<?= $fotografia['imagenURL'] ?>">

        <label>Reemplazar imagen (opcional):</label>
        <input type="file" name="imagen" accept="image/*"><br>

        <label>Subtítulo:</label>
        <input type="text" name="subtitulo_de_imagen" value="<?= $fotografia['subtitulo_de_imagen'] ?>" required><br>

        <label>Clase (opcional):</label>
        <select name="id_clase">
            <option value="">-- Ninguna --</option>
            <?php while($fila = $clases->fetch_assoc()): ?>
                <option value="<?= $fila['id_clase'] ?>" 
                    <?= $fila['id_clase'] == $fotografia['id_clase'] ? 'selected' : '' ?>>
                    <?= $fila['titulo'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Actividad (opcional):</label>
        <select name="id_actividad">
            <option value="">-- Ninguna --</option>
            <?php while($fila = $actividades->fetch_assoc()): ?>
                <option value="<?= $fila['id_actividad'] ?>" 
                    <?= $fila['id_actividad'] == $fotografia['id_actividad'] ? 'selected' : '' ?>>
                    <?= $fila['nombre_actividad'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <button type="submit" name="actualizar">Actualizar</button