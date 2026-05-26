<?php
require_once "claseConexionCRUD3.php";

session_start();
if (!isset($_SESSION["rol"])) {
    header("Location: login.php");
    exit;
}

//EVITAR CACHE (CRUCIAL PARA EL BOTON ATRAS)
header("Cache-control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$crud = new ClaseConexionCRUD();

if (!isset($_GET["id"])) {
    die("ID de clase no especificado.");
}

$id = $_GET["id"];

$crud->eliminar("clase", "id_clase", $id);

header("Location: index_clases.php");
exit;
?>