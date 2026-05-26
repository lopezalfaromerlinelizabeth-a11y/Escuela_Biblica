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
            "email" => $_POST["email"],
            "estado" => $_POST["estado"]
        ];
        $crud->insertar("profesor", $datos);
    } else {
        echo "<p style='color:red'>No tienes permisos para agregar profesores.</p>";
    }
}

// AJAX (TABLA)
if(isset($_GET["ajax"])){
    $buscar = $_GET["buscar"] ?? "";

    if($buscar != ""){
        $conn = $crud->obtenerConexion();
        $sql = "SELECT * FROM profesor 
                WHERE primer_nombre LIKE '%$buscar%' 
                OR segundo_nombre LIKE '%$buscar%' 
                OR apellidos LIKE '%$buscar%' 
                OR email LIKE '%$buscar%' 
                OR estado LIKE '%$buscar%'";
        $resultado = $conn->query($sql);
    } else {
        $resultado = $crud->listar("profesor");
    }
?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Primer Nombre</th>
            <th>Segundo Nombre</th>
            <th>Apellidos</th>
            <th>Email</th>
            <th>Estado</th>
            <?php if($_SESSION["rol"] == "administrador"): ?>
                <th>Acciones</th>
            <?php endif; ?>
        </tr>

        <?php while($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila["id_profesor"] ?></td>
            <td><?= $fila["primer_nombre"] ?></td>
            <td><?= $fila["segundo_nombre"] ?></td>
            <td><?= $fila["apellidos"] ?></td>
            <td><?= $fila["email"] ?></td>
            <td><?= $fila["estado"] ?></td>

            <?php if($_SESSION["rol"] == "administrador"): ?>
            <td>
                <a href="editar.php?id=<?= $fila['id_profesor'] ?>">Editar</a> |
                <a href="eliminar.php?id=<?= $fila['id_profesor'] ?>">Eliminar</a>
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
    $sql = "SELECT * FROM profesor 
            WHERE primer_nombre LIKE '%$buscar%' 
            OR segundo_nombre LIKE '%$buscar%' 
            OR apellidos LIKE '%$buscar%' 
            OR email LIKE '%$buscar%' 
            OR estado LIKE '%$buscar%'";
    $resultado = $conn->query($sql);
}else{
    $resultado = $crud->listar("profesor");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Profesores</title>
    <link rel="stylesheet" href="estilos.css?v=1">
</head>
<body>

<a href="dashboard.php" class="btn-regresar">⬅️ Regresar al Inicio</a>

<?php include("panel.php"); ?>

<h1>Listado de Profesores</h1>

<!-- BUSCADOR -->
<form method="GET" onsubmit="return false;">
    <input type="text" name="buscar" placeholder="Buscar profesor..." value="<?= $buscar ?>">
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
        <th>Email</th>
        <th>Estado</th>
        <?php if($_SESSION["rol"] == "administrador"): ?>
            <th>Acciones</th>
        <?php endif; ?>
    </tr>

    <?php while($fila = $resultado->fetch_assoc()): ?>
    <tr>
        <td><?= $fila["id_profesor"] ?></td>
        <td><?= $fila["primer_nombre"] ?></td>
        <td><?= $fila["segundo_nombre"] ?></td>
        <td><?= $fila["apellidos"] ?></td>
        <td><?= $fila["email"] ?></td>
        <td><?= $fila["estado"] ?></td>

        <?php if($_SESSION["rol"] == "administrador"): ?>
        <td>
            <a href="editar.php?id=<?= $fila['id_profesor'] ?>">Editar</a> |
            <a href="eliminar.php?id=<?= $fila['id_profesor'] ?>">Eliminar</a>
        </td>
        <?php endif; ?>
    </tr>
    <?php endwhile; ?>
</table>
</div>

<?php if($_SESSION["rol"] == "administrador"): ?>
<h2>Agregar Profesor</h2>
<form method="POST">
    <label>Primer Nombre:</label>
    <input type="text" name="primer_nombre" required><br>

    <label>Segundo Nombre:</label>
    <input type="text" name="segundo_nombre"><br>

    <label>Apellidos:</label>
    <input type="text" name="apellidos" required><br>

    <label>Email:</label>
    <input type="email" name="email" required><br>

    <label>Estado:</label>
    <select name="estado">
        <option value="activo">Activo</option>
        <option value="inactivo">Inactivo</option>
    </select><br>

    <button type="submit" name="agregar">Agregar</button>
</form>
<?php endif; ?>

<!-- JS BUSCADOR EN VIVO -->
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