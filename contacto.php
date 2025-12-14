<?php
session_start();

// ==== ROLES (igual que index.php) ====
$esAdmin = false;
$esPro   = false;

if (isset($_SESSION['rol'])) {
    if ($_SESSION['rol'] === 'admin') {
        $esAdmin = true;
    }
    if ($_SESSION['rol'] === 'pro') {
        $esPro = true;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Contacto - UrbanFit</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/base.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="cabecera">

  <div class="menu-desplegable" id="menu-desplegable">☰</div>

  <div class="contenedor cabecera-contenido">
    <div class="logo-container">
      <img src="assets/img/logo-urbanfit.jpg" alt="Logo UrbanFit" class="logo">
    </div>

    <nav class="menu" id="menu">
      <a href="index.php">Catálogo</a>
      <a href="servicios.php">Servicios</a>
      <a href="contacto.php">Contacto</a>

      <?php if (isset($_SESSION['id'])): ?>
        <a href="mis_pedidos.php">Mis pedidos</a>
        <a href="mis_notas.php">Mis notas</a>
      <?php endif; ?>

      <?php if ($esPro): ?>
        <a href="pro_clientes.php">Clientes</a>
      <?php endif; ?>

      <?php if ($esAdmin): ?>
        <a href="admin_pedidos.php">Panel de control</a>
      <?php endif; ?>
    </nav>
  </div>

  <!-- barra de abajo-->
  <div class="contenedor barra-usuario">
    <div class="auth">
      <?php if (isset($_SESSION['id'])): ?>
        <span>Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></span>
        <a href="/proyecto/login/logout.php">Cerrar sesión</a>
      <?php else: ?>
        <a href="/proyecto/login/login.php">Iniciar sesión</a>
        <a href="/proyecto/login/registro.php">Registrarse</a>
      <?php endif; ?>
    </div>
  </div>

  <a href="carrito.php" id="boton-carrito" class="boton-carrito">
    🛒
  </a>
</header>

<main class="contenedor bloque pagina-contacto">

    <h2>Contacto</h2>

    <p class="intro-contacto introduccion-servicios">
        Aquí puedes ver los datos de nuestro entrenador y de nuestra nutricionista.
        Si quieres más información sobre los planes de Nutrición, Entrenamiento, Culturismo
        o Rehabilitación, rellena el formulario y nos pondremos en contacto contigo.
    </p>

    <!-- TARJETAS PROFESIONALES -->
    <section class="contacto-profesionales">
        <article class="tarjeta-profesional">
            <h3>Entrenador personal</h3>
            <p><strong>Nombre:</strong> Juan Pérez</p>
            <p><strong>Servicios:</strong> Entrenamiento, Culturismo y Rehabilitación</p>
            <p><strong>Descripción:</strong> Diseña rutinas personalizadas para mejorar fuerza, ganar masa muscular
                y recuperarse de lesiones de forma segura.</p>
            <p><strong>Email:</strong> entrenador@urbanfit.com</p>
            <p><strong>Teléfono:</strong> 617 323 282</p>
        </article>

        <article class="tarjeta-profesional">
            <h3>Nutricionista deportivo</h3>
            <p><strong>Nombre:</strong> Marta López</p>
            <p><strong>Servicios:</strong> Nutrición y planificación de dieta para todos los objetivos.</p>
            <p><strong>Descripción:</strong> Te ayuda a ajustar tu alimentación para ganar músculo, perder grasa
                o simplemente mejorar tus hábitos diarios.</p>
            <p><strong>Email:</strong> nutricion@urbanfit.com</p>
            <p><strong>Teléfono:</strong> 617 323 282</p>
        </article>
    </section>

    <!-- FORMULARIO -->
    <section class="contacto-formulario-bloque">
        <h3>¿Quieres más información?</h3>
        <p>
            Rellena este formulario y tu solicitud llegará al equipo de UrbanFit.
            Más adelante, cuando creemos los roles de entrenador y nutricionista,
            ellos podrán ver estos datos y contactarte directamente.
        </p>

        <form class="contacto-formulario" method="post" action="guardar_contacto.php">

            <div class="campo-formulario">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" required minlength="3"
                       pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo letras y espacios.">
            </div>

            <div class="campo-formulario">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="campo-formulario">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" required pattern="[0-9]{9}" maxlength="9">
            </div>

            <div class="campo-formulario">
                <label for="interes">Estoy interesado en</label>
                <select id="interes" name="interes">
                    <option value="nutricion">Nutrición</option>
                    <option value="entrenamiento">Entrenamiento</option>
                    <option value="culturismo">Culturismo</option>
                    <option value="rehabilitacion">Rehabilitación</option>
                    <option value="varios">Varios servicios</option>
                </select>
            </div>

            <div class="campo-formulario">
                <label for="objetivo">Cuéntanos brevemente tu objetivo</label>
                <textarea id="objetivo" name="objetivo" required minlength="10" maxlength="500"></textarea>
            </div>

            <div class="campo-formulario">
                <label>
                    <input type="checkbox" name="acepto" required>
                    Acepto que UrbanFit se ponga en contacto conmigo.
                </label>
            </div>

            <button type="submit" class="boton boton-contacto">Enviar solicitud</button>
        </form>
    </section>

</main>

<script src="js/app.js"></script>
</body>
</html>
