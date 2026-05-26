<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit;
}

//EVITAR CACHE (CRUCIAL PARA EL BOTON ATRAS)
header("Cache-control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once "claseConexionCRUD3.php";
$crud = new ClaseConexionCRUD();

$id = $_GET["id"];
$crud->eliminar("capacitaciones", "id_capacitacion", $id);

header("Location: index_capacitaciones.php");
exit;
?>