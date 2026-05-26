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

// Insertar nueva asistencia 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    $datos = [
        "id_estudiante" => $_POST["id_estudiante"],
        "id_clase" => $_POST["id_clase"],
        "fecha" => $_POST["fecha"],
        "presente" => isset($_POST["presente"]) ? 1 : 0
    ];
    $crud->insertar("asistencia", $datos);
}

//FILTROS DE BÚSQUEDA 
$campo = $_GET["campo"] ?? "";
$valor = $_GET["valor"] ?? "";

$where = [];
if ($campo && $valor) {
    $valor = $crud->obtenerConexion()->real_escape_string($valor);
    if ($campo == "estudiante") {
        $where[] = "id_estudiante IN (SELECT id_estudiante FROM estudiantes 
        WHERE primer_nombre LIKE '%$valor%' OR apellidos LIKE '%$valor%')";
    } elseif ($campo == "clase") {
        $where[] = "id_clase IN (SELECT id_clase FROM clase WHERE titulo LIKE '%$valor%')";
    } elseif ($campo == "fecha") {
        $where[] = "fecha LIKE '%$valor%'";
    }
}

$sql = "SELECT * FROM asistencia";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$resultado = $crud->ejecutarSQL($sql);

// Rol 
$rol = $_SESSION["rol"] ?? "profesor";

// Peticion AJAX  se devolvera la tabla
if (isset($_GET["ajax"])) {
    ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Estudiante</th>
            <th>Clase</th>
            <th>Fecha</th>
            <th>Presente</th>
            <th>Acciones</th>
        </tr>
        <?php while($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $fila["id_asistencia"] ?></td>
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
            <td><?= $fila["fecha"] ?></td>
            <td><?= $fila["presente"] ? "Sí" : "No" ?></td>
            <td>
                <a href="editar_asistencia.php?id=<?= $fila['id_asistencia'] ?>">Editar</a>
                <?php if($rol == "administrador"): ?>
                    | <a href="eliminar_asistencia.php?id=<?= $fila['id_asistencia'] ?>">Eliminar</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php
    exit; 
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Asistencia</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .btn-regresar { display:inline-block; margin:10px 0; padding:8px 15px; background:#3498db; color:#fff; border-radius:5px; text-decoration:none; }
        .btn-regresar:hover { background:#2980b9; }
    </style>
</head>
<body>
    <a href="dashboard.php" class="btn-regresar">⬅️ Regresar al Inicio</a>
    <h1>Listado de Asistencias</h1>

    
    <form id="formBuscador" onsubmit="return false;">
        <select name="campo" id="campo" required>
            <option value="">Buscar por</option>
            <option value="estudiante">Estudiante</option>
            <option value="clase">Clase</option>
            <option value="fecha">Fecha</option>
        </select>
        <input type="text" name="valor" id="valor" placeholder="Escribe aquí...">
        <button type="button" id="btnFiltrar">Filtrar</button>
    </form>

    <div id="tablaResultados">
        <?php
        // mostramos la tabla inicial directamente con AJAX
        $_GET["ajax"] = 1;
        // Mostramos la tabla
        $resultado = $crud->ejecutarSQL("SELECT * FROM asistencia");
        ?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Estudiante</th>
                <th>Clase</th>
                <th>Fecha</th>
                <th>Presente</th>
                <th>Acciones</th>
            </tr>
            <?php while($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $fila["id_asistencia"] ?></td>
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
                <td><?= $fila["fecha"] ?></td>
                <td><?= $fila["presente"] ? "Sí" : "No" ?></td>
                <td>
                    <a href="editar_asistencia.php?id=<?= $fila['id_asistencia'] ?>">Editar</a>
                    <?php if($rol == "administrador"): ?>
                        | <a href="eliminar_asistencia.php?id=<?= $fila['id_asistencia'] ?>">Eliminar</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <?php if($rol == "administrador" || $rol == "profesor"): ?>
    <h2>Agregar Asistencia</h2>
    <form method="POST" id="formAgregar">
        <label>Estudiante:</label>
        <input type="text" name="id_estudiante" id="inputEstudiante" placeholder="Escribe nombre o apellido" required><br>

        <label>Clase:</label>
        <input type="text" name="id_clase" id="inputClase" placeholder="Escribe título de la clase" required><br>

        <label>Fecha:</label>
        <input type="date" name="fecha" id="inputFecha" required><br>

        <label>Presente:</label>
        <input type="checkbox" name="presente" value="1"><br>

        <button type="submit" name="agregar">Agregar</button>
    </form>
    <?php endif; ?>

    <p id="mensaje" style="color:red; font-weight:bold;"></p>

    <script>
        const campo = document.getElementById("campo");
        const valor = document.getElementById("valor");
        const tabla = document.getElementById("tablaResultados");
        const btnFiltrar = document.getElementById("btnFiltrar");
        const mensaje = document.getElementById("mensaje");

        function buscar() {
            const c = campo.value;
            const v = valor.value;
            if(c && v.length > 0){
                fetch("index_asistencia.php?ajax=1&campo=" + c + "&valor=" + encodeURIComponent(v))
                    .then(res => res.text())
                    .then(html => tabla.innerHTML = html);
            }
        }

        // Buscar dato de manera envivo
        valor.addEventListener("input", buscar);
        campo.addEventListener("change", buscar);

        // Botón Filtrar con validación ya que si hay un campo no registrado no se puede filtrar al formulario
        btnFiltrar.addEventListener("click", function(){
            const c = campo.value;
            const v = valor.value.trim();
            if(c && v){
                // Validar si el valor existe en la tabla mostrada si no existe se muestra un mensaje
                const existe = tabla.innerText.toLowerCase().includes(v.toLowerCase());
                if(existe){
                    mensaje.textContent = ""; //mensaje
                    if(c === "estudiante"){
                        document.getElementById("inputEstudiante").value = v;
                    } else if(c === "clase"){
                        document.getElementById("inputClase").value = v;
                    } else if(c === "fecha"){
                        document.getElementById("inputFecha").value = v;
                    }
                } else {
                    mensaje.textContent = "⚠️ El valor buscado no existe en los registros.";
                }
            }
        });
    </script>
</body>
</html>