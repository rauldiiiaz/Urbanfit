<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

//cargar clases 
require_once __DIR__ . "/../clases/usuario.php";
require_once __DIR__ . "/../clases/admin.php";
require_once __DIR__ . "/../clases/profesional.php";

$conexion = new mysqli("localhost", "root", "", "urbanfit");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$mensaje_error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $mensaje_error = "Debes rellenar todos los campos.";
    } else {

        $email = mysqli_real_escape_string($conexion, $email);

        $sql = "SELECT u.id, u.nombre, u.email, u.pass_hash, r.slug AS rol
                FROM usuarios u
                INNER JOIN usuario_rol ur ON u.id = ur.usuario_id
                INNER JOIN roles r ON ur.rol_id = r.id
                WHERE u.email = '$email'
                LIMIT 1";

        $resultado = mysqli_query($conexion, $sql);
        $usuario   = mysqli_fetch_assoc($resultado);

        if ($usuario && password_verify($password, $usuario['pass_hash'])) {

            // crear objeto según rol
            if ($usuario['rol'] === 'admin') {

                $objetoUsuario = new Admin(
                    (int)$usuario['id'],
                    $usuario['nombre'],
                    $usuario['email']
                );

            } elseif ($usuario['rol'] === 'pro') {

                $objetoUsuario = new Profesional(
                    (int)$usuario['id'],
                    $usuario['nombre'],
                    $usuario['email']
                );

            } else {

                $objetoUsuario = new Usuario(
                    (int)$usuario['id'],
                    $usuario['nombre'],
                    $usuario['email'],
                    $usuario['rol']
                );
            }

            // guardar objeto en sesión
            $_SESSION['usuario_obj'] = serialize($objetoUsuario);

            // variables antiguas
            $_SESSION['id_usuario'] = (int)$usuario['id'];
            $_SESSION['nombre']     = $usuario['nombre'];
            $_SESSION['email']      = $usuario['email'];
            $_SESSION['rol']        = $usuario['rol'];

            // cookie nombre
            setcookie(
                "nombre_usuario",
                $usuario['nombre'],
                time() + (86400 * 30),
                "/"
            );

            header("Location: ../index.php");
            exit;

        } else {
            $mensaje_error = "Correo o contraseña incorrectos.";
        }
    }
}

$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - UrbanFit</title>
    <link rel="stylesheet" href="../css/base.css">
</head>
<body>

<div class="contenedor">
    <div class="formulario-urbanfit">
        <h2>Iniciar sesión</h2>

        <?php if ($mensaje_error !== ""): ?>
            <p style="color:#ff6666; margin-bottom:12px;">
                <?= htmlspecialchars($mensaje_error) ?>
            </p>
        <?php endif; ?>

        <form action="" method="post">
            <label for="email">Correo electrónico</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Entrar</button>
        </form>

        <p style="margin-top:12px; font-size:14px;">
            ¿No tienes cuenta?
            <a href="registro.php">Crear una cuenta</a>
        </p>
    </div>
</div>

</body>
</html>
