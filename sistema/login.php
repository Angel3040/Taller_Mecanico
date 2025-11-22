<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="assets/css/login.css" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
    <div class="formulario">
        <img src="https://ingenieria.unach.mx/uhe/2016/EN/images/unach.png" alt="Logo Taller" class="logo-taller">
        <h1>Inicio de sesión</h1>
        <form method="post" action="">
            <div class="input-group">
                <i class="fa fa-user icon"></i>
                <input type="text" name="usuario" required placeholder="Nombre de usuario" />
            </div>

            <div class="input-group">
                <i class="fa fa-lock icon"></i>
                <input type="password" name="contrasena" id="password" required placeholder="Contraseña" />
                <span class="eye-container">
                    <i class="fa fa-eye" id="togglePassword"></i>
                </span>
            </div>

            <div class="opciones">
                <a href="#">¿Olvidaste tu contraseña?</a>
                <label><input type="checkbox" name="recordar"> Recordar</label>
            </div>

            <input type="submit" name="login" value="Iniciar sesión" />
        </form>
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
        $usuario = $_POST['usuario'];
        $contrasena = $_POST['contrasena'];
        $usuarios = [
            'admin' => 'admin123',
            'mecanico' => 'taller2025'
        ];
        if (isset($usuarios[$usuario]) && $usuarios[$usuario] === $contrasena) {
            $_SESSION['usuario'] = $usuario;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Usuario o contraseña incorrectos');</script>";
        }
    }
    ?>
    <script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', () => {
        if (password.type === "password") {
            password.type = "text";
            togglePassword.classList.remove('fa-eye');
            togglePassword.classList.add('fa-eye-slash');
        } else {
            password.type = "password";
            togglePassword.classList.remove('fa-eye-slash');
            togglePassword.classList.add('fa-eye');
        }
    });
    </script>
</body>
</html>
