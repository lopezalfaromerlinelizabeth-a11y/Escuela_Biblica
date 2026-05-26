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

// Solo el administrador puede agregar clases
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    if ($_SESSION["rol"] == "administrador") {
        $datos = [
            "titulo" => $_POST["titulo"],
            "id_profesor" => $_POST["id_profesor"],
            "descripcion_de_clase" => $_POST["descripcion_de_clase"],
            "programada_para" => $_POST["programada_para"],
            "tema" => $_POST["tema"],
            "materiales_recomendados" => $_POST["materiales_recomendados"]
        ];
        $crud->insertar("clase", $datos);
    } else {
        echo "<p style='color:red'>No tienes permisos para agregar clases.</p>";
    }
}

// Listar clases
$resultado = $crud->listar("clase");

// Listar profesores para el select
$profesores = $crud->listar("profesor");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Clases</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <a href="dashboard.php" class="btn-regresar">⬅️ Regresar al Inicio</a>
    <h1>Listado de Clases</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Profesor</th>
            <th>Descripción</th>
            <th>Fecha</th>
            <th>Tema</th>
            <th>Materiales</th>
            <?php if($_SESSION["rol"] == "administrador"): ?>
                <th>Acciones</th>
            <?php endif; ?>
        </tr>
        <?php while($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila["id_clase"] ?></td>
            <td><?= $fila["titulo"] ?></td>
            <td>
                <?php
                $prof = $crud->obtenerUno("profesor", "id_profesor", $fila["id_profesor"]);
                $p = $prof->fetch_assoc();
                echo $p["primer_nombre"]." ".$p["apellidos"];
                ?>
            </td>
            <td><?= $fila["descripcion_de_clase"] ?></td>
            <td><?= $fila["programada_para"] ?></td>
            <td><?= $fila["tema"] ?></td>
            <td><?= $fila["materiales_recomendados"] ?></td>
            <?php if($_SESSION["rol"] == "administrador"): ?>
                <td>
                    <a href="editar_clase.php?id=<?= $fila['id_clase'] ?>">Editar</a> |
                    <a href="eliminar_clase.php?id=<?= $fila['id_clase'] ?>">Eliminar</a>
                </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php if($_SESSION["rol"] == "administrador"): ?>
        <h2>Agregar Clase</h2>
        <form method="POST">
            <label>Título:</label>
            <input type="text" name="titulo" required><br>

            <label>Profesor:</label>
            <select name="id_profesor" required>
                <?php while($fila = $profesores->fetch_assoc()): ?>
                    <option value="<?= $fila['id_profesor'] ?>">
                        <?= $fila['primer_nombre']." ".$fila['apellidos'] ?>
                    </option>
                <?php endwhile; ?>
            </select><br>

            <label>Descripción:</label>
            <textarea name="descripcion_de_clase"></textarea><br>

            <label>Fecha Programada:</label>
            <input type="date" name="programada_para"><br>

            <label>Tema:</label>
            <input type="text" name="tema"><br>

            <label>Materiales Recomendados:</label>
            <textarea name="materiales_recomendados"></textarea><br>

            <button type="submit" name="agregar">Agregar</button>
        </form>
    <?php endif; ?>
</body>
</html>