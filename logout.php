<?php
session_start();

// Destruir todas las variables de sesión existentes en nuestro sistema
$_SESSION = array();

// Si se deseamos destruir la sesión completamente, y si queremos se elimina la cookies
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_unset();
// Finalmente destruir la sesión
session_destroy();


// EVITAR CACHE (CRUCIAL PARA EL BOTÓN ATRÁS)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Redirigir al login 
header("Location: login.php");
exit;
?>