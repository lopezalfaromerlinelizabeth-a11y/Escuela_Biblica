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

// Insertar nueva manualidad
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    $datos = [
        "id_estudiante" => $_POST["id_estudiante"],
        "id_clase" => $_POST["id_clase"],
        "nombre_manualidad" => $_POST["nombre_manualidad"],
        "descripcion_pasos" => $_POST["descripcion_pasos"]
    ];
    $crud->insertar("manualidades", $datos);
}

// Listar manualidades
$resultado = $crud->listar("manualidades");

// Listar estudiantes y clases para los selects
$estudiantes = $crud->listar("estudiantes");
$clases = $crud->listar("clase");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Manualidades</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <a href="dashboard.php" class="btn-regresar">⬅️ Regresar al Inicio</a>
    <h1>Listado de Manualidades</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Estudiante</th>
            <th>Clase</th>
            <th>Nombre Manualidad</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
        <?php while($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila["id_manualidad"] ?></td>
            <td>
                <?php
                $est = $crud->obtenerUno("estudiantes", "id_estudiante", $fila["id_estudiante"]);
                $e = $est->fetch_assoc();
                echo $e["primer_nombre"]." ".$e["apellidos"];
                ?>
            </td>
            <td>
                <?php
                $cla = $crud->obtenerUno("clase", "id_clase", $fila["id_clase"]);
                $c = $cla->fetch_assoc();
                echo $c["titulo"];
                ?>
            </td>
            <td><?= $fila["nombre_manualidad"] ?></td>
            <td><?= $fila["descripcion_pasos"] ?></td>
            <td>
                <a href="editar_manualidad.php?id=<?= $fila['id_manualidad'] ?>">Editar</a> |
                <a href="eliminar_manualidad.php?id=<?= $fila['id_manualidad'] ?>">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>Agregar Manualidad</h2>
    <form method="POST">
        <label>Estudiante:</label>
        <select name="id_estudiante" required>
            <?php while($fila = $estudiantes->fetch_assoc()): ?>
                <option value="<?= $fila['id_estudiante'] ?>">
                    <?= $fila['primer_nombre']." ".$fila['apellidos'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Clase:</label>
        <select name="id_clase" required>
            <?php while($fila = $clases->fetch_assoc()): ?>
                <option value="<?= $fila['id_clase'] ?>">
                    <?= $fila['titulo'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Nombre Manualidad:</label>
        <input type="text" name="nombre_manualidad" required><br>

        <label>Descripción de pasos:</label>
        <textarea name="descripcion_pasos" required></textarea><br>

        <button type="submit" name="agregar">Agregar</button>
    </form>
</body>
</html>