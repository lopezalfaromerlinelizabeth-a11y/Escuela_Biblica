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

// Subir nueva fotografía
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    $imagenURL = "";

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {
        $directorio = "uploads/";
        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }
        $nombreArchivo = time() . "_" . basename($_FILES["imagen"]["name"]);
        $rutaDestino = $directorio . $nombreArchivo;

        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino)) {
            $imagenURL = $rutaDestino;
        }
    }

    $datos = [
        "id_clase" => $_POST["id_clase"] ?: NULL,
        "id_actividad" => $_POST["id_actividad"] ?: NULL,
        "imagenURL" => $imagenURL,
        "subtitulo_de_imagen" => $_POST["subtitulo_de_imagen"],
        "subido_a_las" => date("Y-m-d H:i:s")
    ];
    $crud->insertar("fotografias", $datos);
}

$resultado = $crud->listar("fotografias");
$clases = $crud->listar("clase");
$actividades = $crud->listar("actividad_especial");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Fotografías</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <a href="dashboard.php" class="btn-regresar">⬅️ Regresar al Inicio</a>
    <h1>Listado de Fotografías</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Miniatura</th>
            <th>Subtítulo</th>
            <th>Clase</th>
            <th>Actividad</th>
            <th>Fecha subida</th>
            <th>Acciones</th>
        </tr>
        <?php while($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila["id_fotografia"] ?></td>
            <td>
                <?php if($fila["imagenURL"]): ?>
                    <a href="<?= $fila["imagenURL"] ?>" target="_blank">
                        <img src="<?= $fila["imagenURL"] ?>" alt="Foto" width="100" height="80" style="object-fit:cover;">
                    </a>
                <?php else: ?>
                    Sin imagen
                <?php endif; ?>
            </td>
            <td><?= $fila["subtitulo_de_imagen"] ?></td>
            <td>
                <?php
                if ($fila["id_clase"]) {
                    $cla = $crud->obtenerUno("clase", "id_clase", $fila["id_clase"]);
                    $c = $cla->fetch_assoc();
                    echo $c["titulo"];
                }
                ?>
            </td>
            <td>
                <?php
                if ($fila["id_actividad"]) {
                    $act = $crud->obtenerUno("actividad_especial", "id_actividad", $fila["id_actividad"]);
                    $a = $act->fetch_assoc();
                    echo $a["nombre_actividad"];
                }
                ?>
            </td>
            <td><?= $fila["subido_a_las"] ?></td>
            <td>
                <a href="editar_fotografia.php?id=<?= $fila['id_fotografia'] ?>">Editar</a> |
                <a href="eliminar_fotografia.php?id=<?= $fila['id_fotografia'] ?>">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>Agregar Fotografía</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Imagen:</label>
        <input type="file" name="imagen" accept="image/*" required><br>

        <label>Subtítulo:</label>
        <input type="text" name="subtitulo_de_imagen" required><br>

        <label>Clase (opcional):</label>
        <select name="id_clase">
            <option value="">-- Ninguna --</option>
            <?php while($fila = $clases->fetch_assoc()): ?>
                <option value="<?= $fila['id_clase'] ?>"><?= $fila['titulo'] ?></option>
            <?php endwhile; ?>
        </select><br>

        <label>Actividad (opcional):</label>
        <select name="id_actividad">
            <option value="">-- Ninguna --</option>
            <?php while($fila = $actividades->fetch_assoc()): ?>
                <option value="<?= $fila['id_actividad'] ?>"><?= $fila['nombre_actividad'] ?></option>
            <?php endwhile; ?>
        </select><br>

        <button type="submit" name="agregar">Subir Fotografía</button>
    </form>
</body>
</html>