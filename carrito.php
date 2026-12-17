<?php
session_start();
require 'backend/db.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_usuario'])) {
    die("Debes iniciar sesión para ver el carrito y realizar la compra.");
}

$carrito = $_SESSION['carrito'] ?? [];

if (empty($carrito)) {
    $mensaje = "El carrito está vacío.";
} else {
    // Obtener detalles de productos en carrito
    $ids = array_keys($carrito);

    if (count($ids) > 0) {
        // Crear placeholders para la consulta, uno por cada id
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $sql = "SELECT * FROM productos WHERE id_producto IN ($placeholders)";
        $stmt = $conn->prepare($sql);

        // Crear tipo string para bind_param (todos 'i' para enteros)
        $types = str_repeat('i', count($ids));

        // Preparar los parámetros para bind_param (referencias)
        $stmt_params = [];
        $stmt_params[] = &$types;
        for ($i = 0; $i < count($ids); $i++) {
            $stmt_params[] = &$ids[$i];
        }

        // Llamar a bind_param con parámetros dinámicos
        call_user_func_array([$stmt, 'bind_param'], $stmt_params);

        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        while ($row = $result->fetch_assoc()) {
            $productos[] = $row;
        }
    } else {
        $productos = [];
    }

    // Asociar cantidad a cada producto y calcular total
    $total = 0;
    foreach ($productos as &$p) {
        $p['cantidad'] = $carrito[$p['id_producto']];
        $p['subtotal'] = $p['precio_unitario'] * $p['cantidad'];
        $total += $p['subtotal'];
    }
    unset($p);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tienda Pokémon: catálogo, carrito y ventas.">
    <meta name="robots" content="noindex">
</head>

<body>

    <h1>Carrito de Compras</h1>

    <?php if (isset($mensaje)): ?>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
        <a href="productos.php">Volver a productos</a>
    <?php else: ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Precio Unitario</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                        <td><?php echo number_format($p['precio_unitario'], 2); ?> Bs</td>
                        <td><?php echo (int)$p['cantidad']; ?></td>
                        <td><?php echo number_format($p['subtotal'], 2); ?> Bs</td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Total:</strong></td>
                    <td><strong><?php echo number_format($total, 2); ?> Bs</strong></td>
                </tr>
            </tbody>
        </table>

        <form method="post" action="backend/procesar_compra.php">
            <button type="submit" name="comprar">Confirmar Compra</button>
        </form>
        <br>
        <a href="productos.php">Seguir comprando</a>
    <?php endif; ?>

</body>

</html>