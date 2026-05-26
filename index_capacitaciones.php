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

// Solo el administrador puede agregar capacitaciones en nuestro sistema 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    if ($_SESSION["rol"] == "administrador") {
        $datos = [
            "nombre_capacitacion" => $_POST["nombre_capacitacion"],
            "descripcion" => $_POST["descripcion"],
            "fecha" => $_POST["fecha"],
            "capacitado_por" => $_POST["capacitado_por"]
        ];
        $crud->insertar("capacitaciones", $datos);
    } else {
        echo "<p style='color:red'>No tienes permisos para agregar capacitaciones.</p>";
    }
}

// Listar capacitaciones
$resultado = $crud->listar("capacitaciones");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <a href="dashboard.php" class="btn-regresar">⬅️ Regresar al Inicio</a>
    <meta charset="UTF-8">
    <title>CRUD Capacitaciones</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Listado de Capacitaciones</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Fecha</th>
            <th>Capacitado por</th>
            <?php if($_SESSION["rol"] == "administrador"): ?>
                <th>Acciones</th>
            <?php endif; ?>
        </tr>
        <?php while($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila["id_capacitacion"] ?></td>
            <td><?= $fila["nombre_capacitacion"] ?></td>
            <td><?= $fila["descripcion"] ?></td>
            <td><?= $fila["fecha"] ?></td>
            <td><?= $fila["capacitado_por"] ?></td>
            <?php if($_SESSION["rol"] == "administrador"): ?>
                <td>
                    <a href="editar_capacitacion.php?id=<?= $fila['id_capacitacion'] ?>">Editar</a> |
                    <a href="eliminar_capacitacion.php?id=<?= $fila['id_capacitacion'] ?>">Eliminar</a>
                </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php if($_SESSION["rol"] == "administrador"): ?>
        <h2>Agregar Capacitacion</h2>
        <form method="POST">
            <label>Nombre:</label>
            <input type="text" name="nombre_capacitacion" required><br>
            <label>Descripción:</label>
            <textarea name="descripcion" required></textarea><br>
            <label>Fecha:</label>
            <input type="date" name="fecha" required><br>
            <label>Capacitado por:</label>
            <input type="text" name="capacitado_por" required><br>
            <button type="submit" name="agregar">Agregar</button>
        </form>
    <?php endif; ?>
</body>
</html>