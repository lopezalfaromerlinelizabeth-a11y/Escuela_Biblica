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

$rol = $_SESSION["rol"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard Escuela Bíblica</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
display:flex;
background:linear-gradient(135deg,#eef2f7,#dce6f2);
}

/* SIDEBAR */

nav{
width:260px;
background:linear-gradient(180deg,#1e3c72,#2a5298);
height:100vh;
padding:25px;
position:fixed;
color:white;
overflow-y:auto;
}

nav h2{
text-align:center;
margin-bottom:40px;
font-weight:600;
letter-spacing:1px;
}

nav ul{
list-style:none;
}

nav ul li{
margin:12px 0;
}

nav ul li a{
display:block;
padding:12px 15px;
color:white;
text-decoration:none;
border-radius:8px;
transition:0.3s;
font-size:15px;
}

nav ul li a:hover{
background:rgba(255,255,255,0.2);
transform:translateX(5px);
}

/* CONTENIDO */

.container{
margin-left:260px;
padding:40px;
width:100%;
}

.header{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 5px 10px rgba(0,0,0,0.08);
margin-bottom:30px;
}

.header h1{
color:#2c3e50;
font-weight:600;
}

.header p{
color:#666;
margin-top:5px;
}

/* TARJETAS */

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-top:20px;
}

.card{
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 6px 15px rgba(0,0,0,0.08);
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

.card h3{
color:#2a5298;
margin-bottom:10px;
}

.card p{
font-size:14px;
color:#666;
}

.footer{
margin-top:40px;
text-align:center;
color:#888;
font-size:13px;
}

.card-link{
text-decoration:none;
color:inherit;
display:block;
}

</style>
</head>

<body>


<nav>

<h2>📖 Panel <?= ucfirst($rol) ?></h2>

<ul>

<?php if($rol == "administrador"): ?>

<li><a href="index_profesor.php">👨‍🏫 Profesores</a></li>
<li><a href="index_estudiantes.php">👩‍🎓 Estudiantes</a></li>
<li><a href="index_clases.php">📚 Clases</a></li>
<li><a href="index_capacitaciones.php">🎓 Capacitaciones</a></li>
<li><a href="index_profesor_capacitaciones.php">🤝 Profesor-Capacitaciones</a></li>
<li><a href="index_asistencia.php">📝 Asistencia</a></li>
<li><a href="index_actividad.php">🎉 Actividades</a></li>
<li><a href="index_fotografias.php">📷 Fotografías</a></li>
<li><a href="index_manualidades.php">🎨 Manualidades</a></li>
<li><a href="index_usuario.php">⚙️ Usuarios</a></li>

<?php elseif($rol == "profesor"): ?>

<li><a href="index_estudiantes.php">👩‍🎓 Estudiantes</a></li>
<li><a href="index_clases.php">📚 Clases</a></li>
<li><a href="index_capacitaciones.php">🎓 Capacitaciones</a></li>
<li><a href="index_profesor_capacitaciones.php">🤝 Mis Capacitaciones</a></li>
<li><a href="index_asistencia.php">📝 Asistencia</a></li>
<li><a href="index_actividad.php">🎉 Actividades</a></li>
<li><a href="index_fotografias.php">📷 Fotografías</a></li>
<li><a href="index_manualidades.php">🎨 Manualidades</a></li>

<?php endif; ?>

<li><a href="logout.php">🚪 Cerrar sesión</a></li>

</ul>

</nav>

<div class="container">

<div class="header">
<h1>Bienvenido <?= ucfirst($rol) ?> 👋</h1>
<p>Panel de control del sistema de la Escuela Bíblica</p>
</div>

<div class="cards">

<a href="index_estudiantes.php" class="card-link">
<div class="card">
<h3>📚 Gestión</h3>
<p>Administra clases, estudiantes y profesores del sistema.</p>
</div>

<a href="index_asistencia.php" class="card-link">
<div class="card">
<h3>📝 Asistencia</h3>
<p>Registra la asistencia semanal de los estudiantes.</p>
</div>

<a href="index_actividad.php" class="card-link">
<div class="card">
<h3>🎨 Actividades</h3>
<p>Organiza manualidades y actividades especiales.</p>
</div>

<a href="index_fotografias.php" class="card-link">
<div class="card">
<h3>📷 Galería</h3>
<p>Guarda fotografías de las actividades realizadas.</p>
</div>

</div>

<div class="footer">
Sistema Escuela Bíblica • Panel Administrativo
</div>

</div>

</body>
</html>