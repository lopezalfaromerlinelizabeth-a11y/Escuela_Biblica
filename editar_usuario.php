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
    die("ID de usuario no especificado.");
}

$id = $_GET["id"];

// Si se envió el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["actualizar"])) {
    $datos = [
        "nombre_usuario" => $_POST["nombre_usuario"],
        "contraseña" => $_POST["contraseña"],
        "rol" => $_POST["rol"],
        "fecha_creacion" => $_POST["fecha_creacion"],
        "id_profesor" => $_POST["id_profesor"]
    ];
    $crud->actualizar("usuario", "id_usuario", $id, $datos);
    header("Location: index_usuario.php");
    exit;
}

// Obtener datos actuales del usuario
$resultado = $crud->obtenerUno("usuario", "id_usuario", $id);
$usuario = $resultado->fetch_assoc();

// Obtener lista de profesores para el select
$profesores = $crud->listar("profesor");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar Usuario</h1>
    <form method="POST">
        <label>Nombre Usuario:</label>
        <input type="text" name="nombre_usuario" value="<?= $usuario['nombre_usuario'] ?>" required><br>

        <label>Contraseña:</label>
        <input type="password" name="contraseña" value="<?= $usuario['contraseña'] ?>" required><br>

        <label>Rol:</label>
        <select name="rol" required>
            <option value="administrador" <?= $usuario['rol'] == 'administrador' ? 'selected' : '' ?>>Administrador</option>
            <option value="profesor" <?= $usuario['rol'] == 'profesor' ? 'selected' : '' ?>>Profesor</option>
        </select><br>

        <label>Fecha Creación:</label>
        <input type="date" name="fecha_creacion" value="<?= $usuario['fecha_creacion'] ?>" required><br>

        <label>Profesor Asociado:</label>
        <select name="id_profesor" required>
            <?php while($fila = $profesores->fetch_assoc()): ?>
                <option value="<?= $fila['id_profesor'] ?>" 
                    <?= $fila['id_profesor'] == $usuario['id_profesor'] ? 'selected' : '' ?>>
                    <?= $fila['primer_nombre']." ".$fila['apellidos'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <button type="submit" name="actualizar">Actualizar</button>
    </form>
</body>
</html>