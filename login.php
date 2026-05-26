<?php
session_start();

// EVITAR CACHE (CRUCIAL PARA EL BOTÓN ATRÁS)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Si ya hay sesión activa, redirigir al dashboard
if (isset($_SESSION["rol"])) {
    header("Location: dashboard.php");
    exit;
}

require_once "claseConexionCRUD3.php";

$crud = new ClaseConexionCRUD();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $contraseña = $_POST["contraseña"];

    $resultado = $crud->login($usuario, $contraseña);

    if ($resultado && $resultado->num_rows == 1) {
        $fila = $resultado->fetch_assoc();
        $_SESSION["id_usuario"] = $fila["id_usuario"];
        $_SESSION["rol"] = $fila["rol"];
        $_SESSION["id_profesor"] = $fila["id_profesor"];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        body {
            background: url('img/EscuelaBiblica.png') no-repeat center center fixed;
            background-size: 50%;
        }
        .login-container {
            width: 350px;
            margin: 100px auto;
            background:rgba(255,255,255,0.6);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
        }
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 35%;
            cursor: pointer;
        }
        .logo-global 
        {
            width: 100px;          
            position: fixed;     
            top: 10px;           
            left: 10px;          
            z-index: 1000;       
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Iniciar Sesión</h1>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        <img src="img/Logo.png" alt="Logo" class="logo-global">
        <form method="POST">
            <label>Usuario:</label>
            <input type="text" name="usuario" required><br>

            <label>Contraseña:</label>
            <div class="password-container">
                <input type="password" id="contraseña" name="contraseña" required>
                <span class="toggle-password" onclick="togglePassword()">👁️</span>
            </div><br>

            <button type="submit">Ingresar</button>
        </form>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById("contraseña");
            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password";
            }
        }
    </script>
</body>
</html>