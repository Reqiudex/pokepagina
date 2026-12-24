<?php
session_start();
require 'db.php'; // tu conexión mysqli, $conn

// Verificar si usuario está logueado
if (!isset($_SESSION['id_usuario'])) {
    die("Debes iniciar sesión para realizar la compra.");
}

// Verificar si hay carrito
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    die("El carrito está vacío.");
}

$id_usuario = $_SESSION['id_usuario']; // Comprador y vendedor (según tu lógica)
$carrito = $_SESSION['carrito'];

$conn->begin_transaction();

try {
    foreach ($carrito as $id_producto => $cantidad) {
        // Obtener stock y precio actual del producto
        $stmt = $conn->prepare("SELECT stock, precio_unitario FROM productos WHERE id_producto = ?");
        $stmt->bind_param("i", $id_producto);
        $stmt->execute();
        $result = $stmt->get_result();
        $producto = $result->fetch_assoc();
        $stmt->close();

        if (!$producto) {
            throw new Exception("Producto con ID $id_producto no encontrado.");
        }

        if ($producto['stock'] < $cantidad) {
            throw new Exception("No hay stock suficiente para el producto con ID $id_producto.");
        }

        $total = $producto['precio_unitario'] * $cantidad;

        // Insertar la venta
        $stmt = $conn->prepare("INSERT INTO ventas (id_producto, cantidad, total, fecha, id_comprador, id_vendedor) VALUES (?, ?, ?, NOW(), ?, ?)");
        $stmt->bind_param("iidii", $id_producto, $cantidad, $total, $id_usuario, $id_usuario);
        $stmt->execute();
        $stmt->close();

        // Actualizar stock
        $nuevo_stock = $producto['stock'] - $cantidad;
        $stmt = $conn->prepare("UPDATE productos SET stock = ? WHERE id_producto = ?");
        $stmt->bind_param("ii", $nuevo_stock, $id_producto);
        $stmt->execute();
        $stmt->close();
    }

    $conn->commit();

    // Vaciar carrito
    unset($_SESSION['carrito']);
} catch (Exception $e) {
    $conn->rollback();
    die("Error al procesar la compra: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Compra realizada</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tienda Pokémon: catálogo, carrito y ventas.">
    <meta name="robots" content="noindex">
</head>

<body>
    <h1>¡Compra realizada con éxito!</h1>
    <p>Gracias por tu compra.</p>
    <a href="/productos.php">
        <button>Seguir comprando</button>
    </a>
</body>

</html>