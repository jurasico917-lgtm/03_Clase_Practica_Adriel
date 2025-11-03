<?php
$id = $_GET['id'] ?? 1;
$productos = json_decode(file_get_contents("productos.json"), true);
$p = $productos[$id];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto - DarkStore</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>✏️ Editar Producto</h1>
</header>

<main>
    <form action="guardar_edicion.php" method="POST" enctype="multipart/form-data" class="form-editar">
        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
        <input type="hidden" name="imagen_actual" value="<?php echo $p['imagen']; ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $p['nombre']; ?>" required>

        <label>Descripción:</label>
        <textarea name="descripcion" required><?php echo $p['descripcion']; ?></textarea>

        <label>Precio:</label>
        <input type="number" name="precio" value="<?php echo $p['precio']; ?>" step="0.01" required>

        <label>Imagen actual:</label>
        <img src="<?php echo $p['imagen']; ?>" class="preview">
        <input type="file" name="imagen">

        <button type="submit">Guardar cambios</button>
    </form>
</main>
</body>
</html>
