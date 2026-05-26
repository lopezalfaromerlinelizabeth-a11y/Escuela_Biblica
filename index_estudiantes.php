<?php
session_start();
if (!isset($_SESSION["rol"])) {
    header("Location: login.php"); 
    exit;
}

//EVITAR CACHE
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

require_once "claseConexionCRUD3.php";
$crud = new ClaseConexionCRUD();

// BUSCADOR
$buscar = $_GET["buscar"] ?? "";

// INSERTAR
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    if ($_SESSION["rol"] == "administrador") {
        $datos = [
            "primer_nombre" => $_POST["primer_nombre"],
            "segundo_nombre" => $_POST["segundo_nombre"],
            "apellidos" => $_POST["apellidos"],
            "fecha_cumpleaños" => $_POST["fecha_cumpleaños"],
            "numero_responsable" => $_POST["numero_responsable"],
            "estado" => $_POST["estado"]
        ];
        $crud->insertar("estudiantes", $datos);
    } else {
        echo "<p style='color:red'>No tienes permisos para agregar estudiantes.</p>";
    }
}

// AJAX (IGUAL QUE PROFESORES)
if(isset($_GET["ajax"])){
    $buscar = $_GET["buscar"] ?? "";

    if($buscar != ""){
        $conn = $crud->obtenerConexion();
        $sql = "SELECT * FROM estudiantes 
                WHERE primer_nombre LIKE '%$buscar%' 
                OR segundo_nombre LIKE '%$buscar%' 
                OR apellidos LIKE '%$buscar%' 
                OR numero_responsable LIKE '%$buscar%' 
                OR estado LIKE '%$buscar%'";
        $resultado = $conn->query($sql);
    } else {
        $resultado = $crud->listar("estudiantes");
    }
?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Primer Nombre</th>
            <th>Segundo Nombre</th>
            <th>Apellidos</th>
            <th>Fecha Cumpleaños</th>
            <th>Responsable</th>
            <th>Estado</th>
            <?php if($_SESSION["rol"] == "administrador"): ?>
                <th>Acciones</th>
            <?php endif; ?>
        </tr>

        <?php while($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila["id_estudiante"] ?></td>
            <td><?= $fila["primer_nombre"] ?></td>
            <td><?= $fila["segundo_nombre"] ?></td>
            <td><?= $fila["apellidos"] ?></td>
            <td><?= $fila["fecha_cumpleaños"] ?></td>
            <td><?= $fila["numero_responsable"] ?></td>
            <td><?= $fila["estado"] ?></td>

            <?php if($_SESSION["rol"] == "administrador"): ?>
            <td>
                <a href="editar_estudiante.php?id=<?= $fila['id_estudiante'] ?>">Editar</a> |
                <a href="eliminar_estudiante.php?id=<?= $fila['id_estudiante'] ?>">Eliminar</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>
<?php
exit;
}

// LISTADO NORMAL
if($buscar != ""){
    $conn = $crud->obtenerConexion();
    $sql = "SELECT * FROM estudiantes 
            WHERE primer_nombre LIKE '%$buscar%' 
            OR segundo_nombre LIKE '%$buscar%' 
            OR apellidos LIKE '%$buscar%' 
            OR numero_responsable LIKE '%$buscar%' 
            OR estado LIKE '%$buscar%'";
    $resultado = $conn->query($sql);
}else{
    $resultado = $crud->listar("estudiantes");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CRUD Estudiantes</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<a href="dashboard.php" class="btn-regresar">⬅️ Regresar al Inicio</a>

<h1>Listado de Estudiantes</h1>

<!-- BUSCADOR (IGUAL A PROFESORES) -->
<form method="GET" onsubmit="return false;">
    <input type="text" name="buscar" placeholder="Buscar estudiante..." value="<?= $buscar ?>">
    <button type="submit">Buscar</button>
</form>

<!-- TABLA -->
<div id="tablaResultados">
<table border="1">
<tr>
    <th>ID</th>
    <th>Primer Nombre</th>
    <th>Segundo Nombre</th>
    <th>Apellidos</th>
    <th>Fecha Cumpleaños</th>
    <th>Responsable</th>
    <th>Estado</th>
    <?php if($_SESSION["rol"] == "administrador"): ?>
        <th>Acciones</th>
    <?php endif; ?>
</tr>

<?php while($fila = $resultado->fetch_assoc()): ?>
<tr>
    <td><?= $fila["id_estudiante"] ?></td>
    <td><?= $fila["primer_nombre"] ?></td>
    <td><?= $fila["segundo_nombre"] ?></td>
    <td><?= $fila["apellidos"] ?></td>
    <td><?= $fila["fecha_cumpleaños"] ?></td>
    <td><?= $fila["numero_responsable"] ?></td>
    <td><?= $fila["estado"] ?></td>

    <?php if($_SESSION["rol"] == "administrador"): ?>
    <td>
        <a href="editar_estudiante.php?id=<?= $fila['id_estudiante'] ?>">Editar</a> |
        <a href="eliminar_estudiante.php?id=<?= $fila['id_estudiante'] ?>">Eliminar</a>
    </td>
    <?php endif; ?>
</tr>
<?php endwhile; ?>
</table>
</div>

<?php if($_SESSION["rol"] == "administrador"): ?>
<h2>Agregar Estudiante</h2>
<form method="POST">
    <label>Primer Nombre:</label>
    <input type="text" name="primer_nombre" required><br>

    <label>Segundo Nombre:</label>
    <input type="text" name="segundo_nombre"><br>

    <label>Apellidos:</label>
    <input type="text" name="apellidos" required><br>

    <label>Fecha Cumpleaños:</label>
    <input type="date" name="fecha_cumpleaños" required><br>

    <label>Responsable:</label>
    <input type="text" name="numero_responsable" required><br>

    <label>Estado:</label>
    <select name="estado">
        <option value="activo">Activo</option>
        <option value="inactivo">Inactivo</option>
    </select><br>

    <button type="submit" name="agregar">Agregar</button>
</form>
<?php endif; ?>


<script>
const inputBuscar = document.querySelector("input[name='buscar']");
const tabla = document.getElementById("tablaResultados");

inputBuscar.addEventListener("input", function(){
    const valor = this.value;

    fetch("?ajax=1&buscar=" + encodeURIComponent(valor))
    .then(res => res.text())
    .then(html => {
        tabla.innerHTML = html;
    });
});
</script>

</body>
</html>