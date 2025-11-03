<?php
session_start();
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$productos = json_decode(file_get_contents("productos.json"), true);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["agregar"])) {
    $id = $_POST["id"];
    $_SESSION['carrito'][] = $productos[$id];
}

if (isset($_POST["vaciar"])) {
    $_SESSION['carrito'] = [];
}

$total = array_sum(array_column($_SESSION['carrito'], 'precio'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito - DarkStore</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>🛒 Carrito</h1>
    <nav><a href="index.php">⬅️ Regresar al inicio</a></nav>
</header>

<main>
    <?php if (empty($_SESSION['carrito'])): ?>
        <p class="vacio">Tu carrito está vacío.</p>
    <?php else: ?>
        <div class="carrito-lista">
            <?php foreach ($_SESSION['carrito'] as $p): ?>
                <div class="item-carrito">
                    <img src="<?php echo $p['imagen']; ?>" alt="">
                    <h2><?php echo $p['nombre']; ?></h2>
                    <span>$<?php echo number_format($p['precio'], 2); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <h3>Total: $<?php echo number_format($total, 2); ?></h3>
        <form method="POST">
            <button name="vaciar">Vaciar carrito</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
