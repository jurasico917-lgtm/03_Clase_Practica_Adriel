<?php
$productos = json_decode(file_get_contents("productos.json"), true);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>DarkStore - Tienda Tech</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>🖤 DarkStore</h1>
    <nav>
        <a href="carrito.php">🛒 Ver Carrito</a>
    </nav>
</header>

<main class="grid-productos">
    <?php foreach ($productos as $p): ?>
        <div class="producto">
            <img src="<?php echo $p['imagen']; ?>" alt="<?php echo $p['nombre']; ?>">
            <h2><?php echo $p['nombre']; ?></h2>
            <p><?php echo $p['descripcion']; ?></p>
            <span class="precio">$<?php echo number_format($p['precio'], 2); ?></span>
            <div class="acciones">
                <form action="carrito.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                    <button type="submit" name="agregar">Agregar al carrito</button>
                </form>
                <a href="editar_producto.php?id=<?php echo $p['id']; ?>" class="editar">Editar</a>
            </div>
        </div>
    <?php endforeach; ?>
</main>
</body>
</html>
