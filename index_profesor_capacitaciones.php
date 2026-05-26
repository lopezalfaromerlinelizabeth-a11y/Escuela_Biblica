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

// Solo el administrador puede agregar relaciones
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    if ($_SESSION["rol"] == "administrador") {
        $datos = [
            "id_profesor" => $_POST["id_profesor"],
            "id_capacitacion" => $_POST["id_capacitacion"]
        ];
        $crud->insertar("profesor_capacitacion", $datos);
    } else {
        echo "<p style='color:red'>No tienes permisos para agregar relaciones.</p>";
    }
}

// Listar relaciones con JOIN
$sql = "SELECT pc.id_profesor_capacitacion,
               p.primer_nombre, p.segundo_nombre, p.apellidos,
               c.nombre_capacitacion
        FROM profesor_capacitacion pc
        INNER JOIN profesor p ON pc.id_profesor = p.id_profesor
        INNER JOIN capacitaciones c ON pc.id_capacitacion = c.id_capacitacion";
$resultado = $crud->ejecutarSQL($sql);

// Listar profesores y capacitaciones para selects
$profesores = $crud->listar("profesor");
$capacitaciones = $crud->listar("capacitaciones");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Relación Profesor-Capacitación</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <a href="dashboard.php" class="btn-regresar">⬅️ Regresar al Inicio</a>
    <h1>Listado de Profesores en Capacitaciones</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Profesor</th>
            <th>Capacitación</th>
            <?php if($_SESSION["rol"] == "administrador"): ?>
                <th>Acciones</th>
            <?php endif; ?>
        </tr>
        <?php while($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila["id_profesor_capacitacion"] ?></td>
            <td><?= $fila["primer_nombre"] . " " . $fila["segundo_nombre"] . " " . $fila["apellidos"] ?></td>
            <td><?= $fila["nombre_capacitacion"] ?></td>
            <?php if($_SESSION["rol"] == "administrador"): ?>
                <td>
                    <a href="editar_profesor_capacitacion.php?id=<?= $fila['id_profesor_capacitacion'] ?>">Editar</a> |
                    <a href="eliminar_profesor_capacitacion.php?id=<?= $fila['id_profesor_capacitacion'] ?>">Eliminar</a>
                </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php if($_SESSION["rol"] == "administrador"): ?>
        <h2>Agregar Profesor a Capacitación</h2>
        <form method="POST">
            <label>Profesor:</label>
            <select name="id_profesor" required>
                <?php while($fila = $profesores->fetch_assoc()): ?>
                    <option value="<?= $fila['id_profesor'] ?>">
                        <?= $fila['primer_nombre']." ".$fila['segundo_nombre']." ".$fila['apellidos'] ?>
                    </option>
                <?php endwhile; ?>
            </select><br>

            <label>Capacitación:</label>
            <select name="id_capacitacion" required>
                <?php while($fila = $capacitaciones->fetch_assoc()): ?>
                    <option value="<?= $fila['id_capacitacion'] ?>"><?= $fila['nombre_capacitacion'] ?></option>
                <?php endwhile; ?>
            </select><br>

            <button type="submit" name="agregar">Agregar</button>
        </form>
    <?php endif; ?>
</body>
</html>