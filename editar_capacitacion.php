<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit;
}

//EVITAR CACHE (CRUCIAL PARA EL BOTON ATRAS)
header("Cache-control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once "claseConexionCRUD3.php";
$crud = new ClaseConexionCRUD();

$id = intval($_GET["id"]); // seguridad
$resultado = $crud->obtenerUno("capacitaciones", "id_capacitacion", $id);

if ($resultado && $resultado->num_rows > 0) {
    $capacitacion = $resultado->fetch_assoc();
} else {
    die("Error: No se encontró la capacitación.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $datos = [
        "nombre_capacitacion" => $_POST["nombre_capacitacion"],
        "descripcion" => $_POST["descripcion"],
        "fecha" => $_POST["fecha"],
        "capacitado_por" => $_POST["capacitado_por"]
    ];
    $crud->actualizar("capacitaciones", "id_capacitacion", $id, $datos);
    header("Location: index_capacitaciones.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Capacitación</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar Capacitación</h1>
    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre_capacitacion" value="<?= htmlspecialchars($capacitacion['nombre_capacitacion']) ?>" required><br>
        
        <label>Descripción:</label>
        <textarea name="descripcion" required><?= htmlspecialchars($capacitacion['descripcion']) ?></textarea><br>
        
        <label>Fecha:</label>
        <input type="date" name="fecha" value="<?= htmlspecialchars($capacitacion['fecha']) ?>" required><br>
        
        <label>Capacitado por:</label>
        <input type="text" name="capacitado_por" value="<?= htmlspecialchars($capacitacion['capacitado_por']) ?>" required><br>
        
        <button type="submit">Guardar Cambios</button>
    </form>
</body>
</html>