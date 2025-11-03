<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    $imagen_actual = $_POST["imagen_actual"];

    $productos = json_decode(file_get_contents("productos.json"), true);

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {
        $nombre_archivo = basename($_FILES["imagen"]["name"]);
        $ruta_destino = "img/" . $nombre_archivo;
        move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_destino);
        $imagen = $ruta_destino;
    } else {
        $imagen = $imagen_actual;
    }

    $productos[$id] = [
        "id" => $id,
        "nombre" => $nombre,
        "descripcion" => $descripcion,
        "precio" => (float)$precio,
        "imagen" => $imagen
    ];

    file_put_contents("productos.json", json_encode($productos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: index.php");
    exit;
}
?>
