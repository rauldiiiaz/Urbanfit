<?php
session_start();

// Roles
$esAdmin = false;
$esPro   = false;

if (isset($_SESSION['rol'])) {
    if ($_SESSION['rol'] === 'admin') $esAdmin = true;
    if ($_SESSION['rol'] === 'pro')   $esPro   = true;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Servicios - UrbanFit</title>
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


<!-- ================= CONTENIDO ================= -->

<main class="contenedor bloque">
    <h2>Servicios</h2>

    <p class="introduccion-servicios">
        En UrbanFit queremos que consigas tus metas de forma real y duradera.
        Por eso combinamos planes de nutrición y rutinas de entrenamiento diseñadas
        especialmente para ti, con el seguimiento de nuestros entrenadores.
        ¡Empieza hoy a transformar tu cuerpo y tu mente!
    </p>

    <div class="lista-productos">

        <div class="producto">
            <img src="assets/img/nutricion.jpg" alt="Nutrición Fitness">
            <h3>Nutrición</h3>
            <p>79,99 € / mes</p>
            <form method="post" action="carrito.php">
                <input type="hidden" name="id" value="101">
                <input type="hidden" name="nombre" value="Nutrición">
                <input type="hidden" name="precio" value="79.99">
                <button type="submit" class="boton">Añadir al carrito</button>
            </form>
        </div>

        <div class="producto">
            <img src="assets/img/entrenamiento.jpg" alt="Entrenamiento">
            <h3>Entrenamiento</h3>
            <p>79,99 € / mes</p>
            <form method="post" action="carrito.php">
                <input type="hidden" name="id" value="102">
                <input type="hidden" name="nombre" value="Entrenamiento">
                <input type="hidden" name="precio" value="79.99">
                <button type="submit" class="boton">Añadir al carrito</button>
            </form>
        </div>

        <div class="producto">
            <img src="assets/img/culturismo.jpg" alt="Culturismo">
            <h3>Culturismo</h3>
            <p>135,99 € / mes</p>
            <form method="post" action="carrito.php">
                <input type="hidden" name="id" value="103">
                <input type="hidden" name="nombre" value="Culturismo">
                <input type="hidden" name="precio" value="135.99">
                <button type="submit" class="boton">Añadir al carrito</button>
            </form>
        </div>

        <div class="producto">
            <img src="assets/img/rehabilitacion.jpg" alt="Rehabilitación">
            <h3>Rehabilitación</h3>
            <p>25,00 € / mes</p>
            <form method="post" action="carrito.php">
                <input type="hidden" name="id" value="104">
                <input type="hidden" name="nombre" value="Rehabilitación">
                <input type="hidden" name="precio" value="25.00">
                <button type="submit" class="boton">Añadir al carrito</button>
            </form>
        </div>

    </div>
</main>

<script src="js/app.js"></script>

</body>
</html>
