<?php
session_start();

//cargar clases
require_once __DIR__ . '/clases/Usuario.php';
require_once __DIR__ . '/clases/Admin.php';
require_once __DIR__ . '/clases/Profesional.php';

/*
 unificar id_usuario e id pa mis pedidos y mis notas*/
if (isset($_SESSION['id_usuario']) && !isset($_SESSION['id'])) {
    $_SESSION['id'] = $_SESSION['id_usuario'];
}

/*rol objeto */

$esAdmin = false;
$esPro   = false;
$usuarioObj = null;

if (isset($_SESSION['usuario_obj'])) {
    $usuarioObj = unserialize($_SESSION['usuario_obj']);

    if ($usuarioObj instanceof Admin) {
        $esAdmin = true;
    } elseif ($usuarioObj instanceof Profesional) {
        $esPro = true;
    }
}

/*cookie bienvenido de nuevo*/
$mostrarBienvenida = false;

if (isset($_SESSION['id']) && !isset($_COOKIE['bienvenido_urbanfit'])) {

    $mostrarBienvenida = true;

    setcookie("bienvenido_urbanfit", "1", time() + (86400 * 30), "/");
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Proyecto</title>
  <link rel="stylesheet" href="./css/base.css">
</head>
<body>

<?php if ($mostrarBienvenida): ?>
    <div style="
        background:#FFC300;
        color:#000;
        padding:12px;
        text-align:center;
        font-weight:bold;
        margin-bottom:15px;
    ">
        ¡Bienvenido de nuevo a UrbanFit, <?= htmlspecialchars($_SESSION['nombre']) ?>!
    </div>
<?php endif; ?>

<header class="cabecera">

  <div class="menu-desplegable" id="menu-desplegable">☰</div>

  <div class="contenedor cabecera-contenido">
    <div class="logo-container">
      <img src="assets/img/logo-urbanfit.jpg" alt="Logo UrbanFit" class="logo">
    </div>

    <nav class="menu" id="menu">
      <a href="#catalogo">Catálogo</a>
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


<section id="catalogo" class="contenedor bloque">
  <h2>Catálogo</h2>

  <div class="lista-productos">

    <!--catalogo-->

    <div class="producto">
      <img src="./assets/img/ej1.jpg" alt="Camiseta técnica">
      <h3>Camiseta técnica</h3>
      <p>19,95 €</p>
      <form method="post" action="carrito.php">
        <input type="hidden" name="id" value="1">
        <input type="hidden" name="nombre" value="Camiseta técnica">
        <input type="hidden" name="precio" value="19.95">
        <button type="submit" class="boton">Añadir al carrito</button>
      </form>
    </div>

    <div class="producto">
      <img src="./assets/img/ej2.jpg" alt="Mallas de compresión">
      <h3>Mallas de compresión</h3>
      <p>29,90 €</p>
      <form method="post" action="carrito.php">
        <input type="hidden" name="id" value="2">
        <input type="hidden" name="nombre" value="Mallas de compresión">
        <input type="hidden" name="precio" value="29.90">
        <button type="submit" class="boton">Añadir al carrito</button>
      </form>
    </div>

    <div class="producto">
      <img src="./assets/img/ej3.jpg" alt="Conjunto deportivo">
      <h3>Conjunto deportivo</h3>
      <p>50,00 €</p>
      <form method="post" action="carrito.php">
        <input type="hidden" name="id" value="3">
        <input type="hidden" name="nombre" value="Conjunto deportivo">
        <input type="hidden" name="precio" value="50.00">
        <button type="submit" class="boton">Añadir al carrito</button>
      </form>
    </div>

    <div class="producto">
      <img src="./assets/img/ej4.jpg" alt="Bidón 750ml">
      <h3>Bidón 750ml</h3>
      <p>7,90 €</p>
      <form method="post" action="carrito.php">
        <input type="hidden" name="id" value="4">
        <input type="hidden" name="nombre" value="Bidón 750ml">
        <input type="hidden" name="precio" value="7.90">
        <button type="submit" class="boton">Añadir al carrito</button>
      </form>
    </div>

    <div class="producto">
      <img src="./assets/img/ej5.jpg" alt="Mochila táctica">
      <h3>Mochila táctica</h3>
      <p>35,99 €</p>
      <form method="post" action="carrito.php">
        <input type="hidden" name="id" value="5">
        <input type="hidden" name="nombre" value="Mochila Táctica">
        <input type="hidden" name="precio" value="35.99">
        <button type="submit" class="boton">Añadir al carrito</button>
      </form>
    </div>

    <div class="producto">
      <img src="./assets/img/ej6.jpg" alt="Camiseta logo">
      <h3>Camiseta logo</h3>
      <p>25,00 €</p>
      <form method="post" action="carrito.php">
        <input type="hidden" name="id" value="6">
        <input type="hidden" name="nombre" value="Camiseta Logo">
        <input type="hidden" name="precio" value="25.00">
        <button type="submit" class="boton">Añadir al carrito</button>
      </form>
    </div>

    <div class="producto">
      <img src="./assets/img/ej7.jpg" alt="Mallas cortas">
      <h3>Mallas cortas</h3>
      <p>20,00 €</p>
      <form method="post" action="carrito.php">
        <input type="hidden" name="id" value="7">
        <input type="hidden" name="nombre" value="Mallas cortas">
        <input type="hidden" name="precio" value="20.00">
        <button type="submit" class="boton">Añadir al carrito</button>
      </form>
    </div>

    <div class="producto">
      <img src="./assets/img/ej8.jpg" alt="Camiseta tirantes">
      <h3>Camiseta tirantes</h3>
      <p>17,99 €</p>
      <form method="post" action="carrito.php">
        <input type="hidden" name="id" value="8">
        <input type="hidden" name="nombre" value="Camiseta tirantes">
        <input type="hidden" name="precio" value="17.99">
        <button type="submit" class="boton">Añadir al carrito</button>
      </form>
    </div>

    <div class="producto">
      <img src="./assets/img/ej9.jpg" alt="Cinta elástica">
      <h3>Cinta elástica</h3>
      <p>4,50 €</p>
      <form method="post" action="carrito.php">
        <input type="hidden" name="id" value="9">
        <input type="hidden" name="nombre" value="Cinta elástica">
        <input type="hidden" name="precio" value="4.50">
        <button type="submit" class="boton">Añadir al carrito</button>
      </form>
    </div>

  </div>

</section>

<footer class="pie">
  <div class="contenedor">
    <small>© 2025 — Proyecto DAW R.D.R</small>
  </div>
</footer>

<script src="./js/app.js"></script>
</body>
</html>
