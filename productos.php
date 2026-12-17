<?php
session_start();
require 'backend/db.php';  // $conn debe estar definido en este archivo como mysqli

// Agregar producto al carrito
if (isset($_POST['agregar'])) {
    $id = (int)$_POST['id_producto'];
    $cantidad = max(1, (int)$_POST['cantidad']);

    // Verificar que exista stock suficiente
    $stmt = $conn->prepare("SELECT stock FROM productos WHERE id_producto = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $producto = $result->fetch_assoc();

    if (!$producto) {
        $error = "Producto no encontrado.";
    } elseif ($producto['stock'] < $cantidad) {
        $error = "No hay stock suficiente.";
    } else {
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
        $cantidad_total = isset($_SESSION['carrito'][$id]) ? $_SESSION['carrito'][$id] + $cantidad : $cantidad;
        if ($cantidad_total > $producto['stock']) {
            $error = "No puedes agregar más que el stock disponible.";
        } else {
            $_SESSION['carrito'][$id] = $cantidad_total;
            $mensaje = "Producto agregado al carrito.";
        }
    }
}

// Obtener productos
$result = $conn->query("SELECT * FROM productos");
$productos = [];
while ($row = $result->fetch_assoc()) {
    $productos[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tienda Pokémon: catálogo, carrito y ventas.">
    <meta name="robots" content="noindex">
</head>

<body>

    <h1>Productos</h1>

    <?php if (isset($mensaje)) echo "<p style='color:green;'>$mensaje</p>"; ?>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <a href="carrito.php">Ver Carrito (<?php echo isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0; ?>)</a>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Cantidad</th>
                <th>Agregar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td><img src="<?php echo htmlspecialchars($p['imagen_url']); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>" width="100"></td>
                    <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($p['tipo']); ?></td>
                    <td><?php echo htmlspecialchars($p['descripcion']); ?></td>
                    <td><?php echo number_format($p['precio_unitario'], 2); ?> Bs</td>
                    <td><?php echo $p['stock']; ?></td>
                    <td>
                        <form method="post" style="margin:0;">
                            <input type="hidden" name="id_producto" value="<?php echo $p['id_producto']; ?>">
                            <input type="number" name="cantidad" min="1" max="<?php echo $p['stock']; ?>" value="1" required>
                    </td>
                    <td>
                        <button type="submit" name="agregar">Agregar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>