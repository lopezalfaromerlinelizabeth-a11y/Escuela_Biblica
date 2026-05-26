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
    die("ID de clase no especificado.");
}

$id = $_GET["id"];

// Si se envió el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["actualizar"])) {
    $datos = [
        "titulo" => $_POST["titulo"],
        "id_profesor" => $_POST["id_profesor"],
        "descripcion_de_clase" => $_POST["descripcion_de_clase"],
        "programada_para" => $_POST["programada_para"],
        "tema" => $_POST["tema"],
        "materiales_recomendados" => $_POST["materiales_recomendados"]
    ];
    $crud->actualizar("clase", "id_clase", $id, $datos);
    header("Location: index_clases.php"); // redirige al listado
    exit;
}

// Obtener datos actuales de la clase
$resultado = $crud->obtenerUno("clase", "id_clase", $id);
$clase = $resultado->fetch_assoc();

// Obtener lista de profesores para el select
$profesores = $crud->listar("profesor");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Clase</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar Clase</h1>
    <form method="POST">
        <label>Título:</label>
        <input type="text" name="titulo" value="<?= $clase['titulo'] ?>" required><br>

        <label>Profesor:</label>
        <select name="id_profesor" required>
            <?php while($fila = $profesores->fetch_assoc()): ?>
                <option value="<?= $fila['id_profesor'] ?>" 
                    <?= $fila['id_profesor'] == $clase['id_profesor'] ? 'selected' : '' ?>>
                    <?= $fila['primer_nombre']." ".$fila['apellidos'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Descripción:</label>
        <textarea name="descripcion_de_clase"><?= $clase['descripcion_de_clase'] ?></textarea><br>

        <label>Fecha Programada:</label>
        <input type="date" name="programada_para" value="<?= $clase['programada_para'] ?>"><br>

        <label>Tema:</label>
        <input type="text" name="tema" value="<?= $clase['tema'] ?>"><br>

        <label>Materiales Recomendados:</label>
        <textarea name="materiales_recomendados"><?= $clase['materiales_recomendados'] ?></textarea><br>

        <button type="submit" name="actualizar">Actualizar</button>
    </form>
</body>
</html>