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

// Solo el administrador puede agregar actividades
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    if ($_SESSION["rol"] == "administrador") {
        $datos = [
            "nombre_actividad" => $_POST["nombre_actividad"],
            "descripcion_actividad" => $_POST["descripcion_actividad"],
            "fecha" => $_POST["fecha"],
            "lugar_de_actividad" => $_POST["lugar_de_actividad"]
        ];
        $crud->insertar("actividad_especial", $datos);
    } else {
        echo "<p style='color:red'>No tienes permisos para agregar actividades.</p>";
    }
}

// Listar actividades especiales
$resultado = $crud->listar("actividad_especial");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Actividades Especiales</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <a href="dashboard.php" class="btn-regresar">⬅️ Regresar al Inicio</a>
    <h1>Listado de Actividades Especiales</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre Actividad</th>
            <th>Descripción</th>
            <th>Fecha</th>
            <th>Lugar</th>
            <?php if($_SESSION["rol"] == "administrador"): ?>
                <th>Acciones</th>
            <?php endif; ?>
        </tr>
        <?php while($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila["id_actividad"] ?></td>
            <td><?= $fila["nombre_actividad"] ?></td>
            <td><?= $fila["descripcion_actividad"] ?></td>
            <td><?= $fila["fecha"] ?></td>
            <td><?= $fila["lugar_de_actividad"] ?></td>
            <?php if($_SESSION["rol"] == "administrador"): ?>
                <td>
                    <a href="editar_actividad.php?id=<?= $fila['id_actividad'] ?>">Editar</a> |
                    <a href="eliminar_actividad.php?id=<?= $fila['id_actividad'] ?>">Eliminar</a>
                </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php if($_SESSION["rol"] == "administrador"): ?>
        <h2>Agregar Actividad Especial</h2>
        <form method="POST">
            <label>Nombre Actividad:</label>
            <input type="text" name="nombre_actividad" required><br>

            <label>Descripción:</label>
            <textarea name="descripcion_actividad" required></textarea><br>

            <label>Fecha:</label>
            <input type="date" name="fecha" required><br>

            <label>Lugar:</label>
            <input type="text" name="lugar_de_actividad" required><br>

            <button type="submit" name="agregar">Agregar</button>
        </form>
    <?php endif; ?>
</body>
</html>