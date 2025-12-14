<?php
session_start();

$conexion = new mysqli("localhost", "root", "", "urbanfit");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$mensaje_error  = "";
$mensaje_ok     = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirmar'] ?? '';

    //validaciones 
    if ($nombre === '' || $email === '' || $password === '' || $confirm === '') {
        $mensaje_error = "Debes rellenar todos los campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje_error = "El correo electrónico no es válido.";
    } elseif ($password !== $confirm) {
        $mensaje_error = "Las contraseñas no coinciden.";
    } elseif (strlen($password) < 6) {
        $mensaje_error = "La contraseña debe tener al menos 6 caracteres.";
    } else {

        //limpiar email
        $email_limpio = mysqli_real_escape_string($conexion, $email);

        //comprobar si ya existe  correo
        $sql_check = "SELECT id FROM usuarios WHERE email = '$email_limpio' LIMIT 1";
        $res_check = mysqli_query($conexion, $sql_check);

        if ($res_check && $res_check->num_rows > 0) {
            $mensaje_error = "Ya existe una cuenta con ese correo.";
        } else {
            //hash  contraseña
            $hash = password_hash($password, PASSWORD_DEFAULT);

            //insertar usuario
            $stmt = $conexion->prepare(
                "INSERT INTO usuarios (nombre, email, pass_hash, fecha_registro)
                 VALUES (?, ?, ?, NOW())"
            );
            $stmt->bind_param("sss", $nombre, $email_limpio, $hash);

            if ($stmt->execute()) {
                $nuevo_id = $stmt->insert_id;
                $stmt->close();


                $rol_id = 1;
                $stmt2 = $conexion->prepare(
                    "INSERT INTO usuario_rol (usuario_id, rol_id) VALUES (?, ?)"
                );
                $stmt2->bind_param("ii", $nuevo_id, $rol_id);
                $stmt2->execute();
                $stmt2->close();


                $_SESSION['id_usuario'] = $nuevo_id;
                $_SESSION['nombre']     = $nombre;
                $_SESSION['rol']        = 'usuario';


                header("Location: ../index.php");
                exit();

            } else {
                $mensaje_error = "Error al registrar el usuario. Inténtalo de nuevo.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - UrbanFit</title>
    <link rel="stylesheet" href="../css/base.css">
</head>
<body>

<div class="contenedor">
    <div class="formulario-urbanfit">
        <h2>Crear cuenta</h2>

        <?php if ($mensaje_error !== ""): ?>
            <p style="color:#ff6666; margin-bottom:12px;">
                <?php echo htmlspecialchars($mensaje_error); ?>
            </p>
        <?php endif; ?>

        <form action="" method="post">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" required>

            <label for="email">Correo electrónico</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" required>

            <label for="confirmar">Repetir contraseña</label>
            <input type="password" name="confirmar" id="confirmar" required>

            <button type="submit">Registrarse</button>
        </form>

        <p style="margin-top:12px; font-size:14px;">
            ¿Ya tienes cuenta?
            <a href="login.php">Iniciar sesión</a>
        </p>
    </div>
</div>

</body>
</html>
