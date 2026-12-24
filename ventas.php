<?php
session_start();
include 'backend/db.php';

// Verificar si el usuario es un cajero
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cajero') {
    header("Location: login.php");
    exit();
}

// Agregar producto al carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    if (isset($_POST['producto_id']) && isset($_POST['cantidad'])) {
        $producto_id = intval($_POST['producto_id']);
        $cantidad = intval($_POST['cantidad']);

        // Validar si la carta seleccionada existe en la base de datos
        $producto_result = $conn->query("SELECT * FROM cartas WHERE id_carta = $producto_id");
        $producto = $producto_result->fetch_assoc();

        if ($cantidad <= 0) {
            $error = "La cantidad debe ser mayor a cero";
        } elseif ($producto && $producto['stock'] >= $cantidad) {
            $_SESSION['carrito'][] = [
                'id_producto' => $producto_id,
                'nombre' => $producto['nombre'],
                'cantidad' => $cantidad,
                'precio' => $producto['precio_unitario'],
                'total' => $producto['precio_unitario'] * $cantidad
            ];
            // Actualizar stock en inventario
            $conn->query("UPDATE cartas SET stock = stock - $cantidad WHERE id_carta = $producto_id");
        } else {
            $error = "No hay suficiente stock para este producto";
        }
    } else {
        $error = "Faltan datos para agregar al carrito";
    }
}

// Eliminar producto del carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    $index = intval($_POST['eliminar']);  // El índice del producto en el carrito

    if (isset($_SESSION['carrito'][$index])) {
        $item = $_SESSION['carrito'][$index];
        $stmt = $conn->prepare("UPDATE cartas SET stock = stock + ? WHERE id_carta = ?");
        $stmt->bind_param("ii", $item['cantidad'], $item['id_producto']);
        $stmt->execute();
        $stmt->close();

        // Eliminar el producto del carrito usando el índice
        unset($_SESSION['carrito'][$index]);

        // Reindexar el carrito para evitar huecos
        $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    }
}

// Si se hace una venta
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vender'])) {
    if (empty($_SESSION['carrito'])) {
        $error = "El carrito está vacío";
    } else {
        $total_venta = 0;
        foreach ($_SESSION['carrito'] as $item) {
            $total_venta += $item['total'];

            // Registrar la venta
            $stmt = $conn->prepare("INSERT INTO ventas (id_producto, cantidad, total) VALUES (?, ?, ?)");
            $stmt->bind_param("iid", $item['id_producto'], $item['cantidad'], $item['total']);
            $stmt->execute();
            $stmt->close();
        }
        unset($_SESSION['carrito']);
        $mensaje = "Venta realizada exitosamente. Total: Bs. $total_venta";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ventas - Cajero</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tienda Pokémon: catálogo, carrito y ventas.">
    <meta name="robots" content="noindex">
</head>

<body>
    <h2>Realizar Venta</h2>

    <?php if (isset($mensaje)) echo "<p style='color:green;'>$mensaje</p>"; ?>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <h3>Cartas Disponibles</h3>
    <form method="POST">
        <label>Seleccionar carta:</label>
        <select name="producto_id" required>
            <option value="">-- Selecciona una carta --</option>
            <?php
            $productos = $conn->query("SELECT * FROM cartas WHERE stock > 0");
            while ($producto = $productos->fetch_assoc()) {
                echo "<option value='{$producto['id_carta']}'>
                        {$producto['nombre']} - Bs. {$producto['precio_unitario']}
                      </option>";
            }
            ?>
        </select><br>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" min="1" required><br>

        <button type="submit" name="agregar">Agregar al carrito</button>
    </form>

    <h3>Carrito</h3>
    <table border="1">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Total</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total_carrito = 0;
            if (isset($_SESSION['carrito'])) {
                foreach ($_SESSION['carrito'] as $key => $item) {
                    echo "<tr>
                        <td>{$item['nombre']}</td>
                        <td>{$item['cantidad']}</td>
                        <td>{$item['precio']}</td>
                        <td>{$item['total']}</td>
                        <td>
                            <form method='POST'>
                                <input type='hidden' name='eliminar' value='$key'>
                                <button type='submit'>Eliminar</button>
                            </form>
                        </td>
                    </tr>";
                    $total_carrito += $item['total'];
                }
            }
            ?>
        </tbody>
    </table>

    <h3>Total Carrito: Bs. <?php echo $total_carrito; ?></h3>

    <form method="POST">
        <button type="submit" name="vender">Realizar Venta</button>
    </form>

    <br><a href="dashboard.php">← Volver al panel</a>
</body>

</html>