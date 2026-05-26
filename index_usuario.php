<?php
session_start();
if (!isset($_SESSION["rol"])) {
    header("Location: login.php");
    exit;
}

//EVITAR CACHE (CRUCIAL PARA EL BOTON ATRAS)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

require_once "claseConexionCRUD3.php";

$crud = new ClaseConexionCRUD();

// Insertar nuevo usuario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    $datos = [
        "nombre_usuario" => $_POST["nombre_usuario"],
        "contraseña" => $_POST["contraseña"],
        "rol" => $_POST["rol"],
        "fecha_creacion" => $_POST["fecha_creacion"],
        "id_profesor" => $_POST["id_profesor"]
    ];
    $crud->insertar("usuario", $datos);
}

// Listar usuarios
$resultado = $crud->listar("usuario");

// Listar profesores para el select
$profesores = $crud->listar("profesor");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <a href="dashboard.php" class="btn-regresar">⬅️ Regresar al Inicio</a>
    <h1>Listado de Usuarios</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre Usuario</th>
            <th>Rol</th>
            <th>Fecha Creación</th>
            <th>Profesor Asociado</th>
            <th>Acciones</th>
        </tr>
        <?php while($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila["id_usuario"] ?></td>
            <td><?= $fila["nombre_usuario"] ?></td>
            <td><?= $fila["rol"] ?></td>
            <td><?= $fila["fecha_creacion"] ?></td>
            <td>
                <?php
                $prof = $crud->obtenerUno("profesor", "id_profesor", $fila["id_profesor"]);
                $p = $prof->fetch_assoc();
                echo $p["primer_nombre"]." ".$p["apellidos"];
                ?>
            </td>
            <td>
                <a href="editar_usuario.php?id=<?= $fila['id_usuario'] ?>">Editar</a> |
                <a href="eliminar_usuario.php?id=<?= $fila['id_usuario'] ?>">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>Agregar Usuario</h2>
    <form method="POST">
        <label>Nombre Usuario:</label>
        <input type="text" name="nombre_usuario" required><br>

        <label>Contraseña:</label>
        <input type="password" name="contraseña" required><br>

        <label>Rol:</label>
        <select name="rol" required>
            <option value="administrador">Administrador</option>
            <option value="profesor">Profesor</option>
        </select><br>

        <label>Fecha Creación:</label>
        <input type="date" name="fecha_creacion" required><br>

        <label>Profesor Asociado:</label>
        <select name="id_profesor" required>
            <?php while($fila = $profesores->fetch_assoc()): ?>
                <option value="<?= $fila['id_profesor'] ?>">
                    <?= $fila['primer_nombre']." ".$fila['apellidos'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <button type="submit" name="agregar">Agregar</button>
    </form>
</body>
</html>