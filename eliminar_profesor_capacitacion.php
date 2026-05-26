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

$sql = "SELECT pc.id_profesor_capacitacion,
               p.primer_nombre, p.segundo_nombre, p.apellidos,
               c.nombre_capacitacion
        FROM profesor_capacitacion pc
        INNER JOIN profesor p ON pc.id_profesor = p.id_profesor
        INNER JOIN capacitaciones c ON pc.id_capacitacion = c.id_capacitacion
        WHERE pc.id_profesor_capacitacion = $id";
$resultado = $crud->ejecutarSQL($sql);
$relacion = $resultado->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["confirmar"])) {
    $crud->eliminar("profesor_capacitacion", "id_profesor_capacitacion", $id);
    header("Location: index_profesor_capacitaciones.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Relación Profesor-Capacitación</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Eliminar Relación Profesor-Capacitación</h1>

    <?php if($relacion): ?>
        <p>¿Estás seguro de que deseas eliminar esta relación?</p>
        <p><strong>Profesor:</strong> <?= $relacion["primer_nombre"] . " " . $relacion["segundo_nombre"] . " " . $relacion["apellidos"] ?></p>
        <p><strong>Capacitación:</strong> <?= $relacion["nombre_capacitacion"] ?></p>

        <form method="POST">
            <button type="submit" name="confirmar">Sí, eliminar</button>
            <a href="index_profesor_capacitaciones.php">Cancelar</a>
        </form>
    <?php else: ?>
        <p>La relación no existe.</p>
        <a href="index_profesor_capacitaciones.php">Volver al listado</a>
    <?php endif; ?>
</body>
</html>