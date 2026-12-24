<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'backend/db.php';

// Verificar que el usuario es administrador
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Crear venta
if (isset($_POST['crear'])) {
    $stmt = $conn->prepare("INSERT INTO ventas (id_producto, cantidad, total, fecha, id_comprador, id_vendedor) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iidsii", $_POST['id_producto'], $_POST['cantidad'], $_POST['total'], $_POST['fecha'], $_POST['id_comprador'], $_POST['id_vendedor']);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_ventas.php");
    exit();
}

// Eliminar venta
if (isset($_GET['eliminar'])) {
    $conn->query("DELETE FROM ventas WHERE id_venta = " . intval($_GET['eliminar']));
    header("Location: admin_ventas.php");
    exit();
}

// Editar venta (actualizar)
if (isset($_POST['editar'])) {
    $stmt = $conn->prepare("UPDATE ventas SET id_producto=?, cantidad=?, total=?, fecha=?, id_comprador=?, id_vendedor=? WHERE id_venta=?");
    $stmt->bind_param("iidsiii", $_POST['id_producto'], $_POST['cantidad'], $_POST['total'], $_POST['fecha'], $_POST['id_comprador'], $_POST['id_vendedor'], $_POST['id_venta']);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_ventas.php");
    exit();
}

// Cargar datos
$compradores = $conn->query("SELECT id_usuario, nombre FROM usuarios WHERE id_rol = 3");
$vendedores = $conn->query("SELECT id_usuario, nombre FROM usuarios WHERE id_rol = 2");
$productos = $conn->query("SELECT id_producto, nombre FROM productos");

function generarOpciones($resultado, $seleccionado)
{
    $html = "";
    while ($row = $resultado->fetch_assoc()) {
        $selected = ($row['id_usuario'] ?? $row['id_producto']) == $seleccionado ? "selected" : "";
        $value = $row['id_usuario'] ?? $row['id_producto'];
        $nombre = $row['nombre'];
        $html .= "<option value='$value' $selected>$nombre</option>";
    }
    return $html;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Administrador de Ventas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tienda Pokémon: catálogo, carrito y ventas.">
    <meta name="robots" content="noindex">
    <style>
        body {
            font-family: Arial;
            padding: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        input,
        select {
            margin: 5px;
        }

        .btn {
            padding: 5px 10px;
            background: #333;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #555;
        }

        form {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <h2>Administrador de Ventas</h2>

    <h3>Agregar Nueva Venta</h3>
    <form method="POST">
        Producto:
        <select name="id_producto" required>
            <option value="">Seleccionar Producto</option>
            <?php
            $productos->data_seek(0);
            echo generarOpciones($productos, null);
            ?>
        </select>

        Cantidad: <input type="number" name="cantidad" required>
        Total: <input type="number" step="0.01" name="total" required>
        Fecha: <input type="datetime-local" name="fecha" required><br>

        Comprador:
        <select name="id_comprador" required>
            <option value="">Seleccionar Comprador</option>
            <?php
            $compradores->data_seek(0);
            echo generarOpciones($compradores, null);
            ?>
        </select>

        Vendedor:
        <select name="id_vendedor" required>
            <option value="">Seleccionar Vendedor</option>
            <?php
            $vendedores->data_seek(0);
            echo generarOpciones($vendedores, null);
            ?>
        </select>

        <button type="submit" name="crear" class="btn">Agregar</button>
    </form>

    <h3>Ventas Registradas</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Total</th>
            <th>Fecha</th>
            <th>Comprador</th>
            <th>Vendedor</th>
            <th>Acciones</th>
        </tr>

        <?php
        $ventas = $conn->query("
            SELECT v.*, 
                   p.nombre AS nombre_producto,
                   c.nombre AS nombre_comprador, 
                   vnd.nombre AS nombre_vendedor
            FROM ventas v
            JOIN productos p ON v.id_producto = p.id_producto
            JOIN usuarios c ON v.id_comprador = c.id_usuario
            JOIN usuarios vnd ON v.id_vendedor = vnd.id_usuario
            ORDER BY v.id_venta ASC
        ");

        while ($venta = $ventas->fetch_assoc()) {
            if (isset($_GET['editar']) && $_GET['editar'] == $venta['id_venta']) {
                echo "<form method='POST'><tr>
                    <td>{$venta['id_venta']}<input type='hidden' name='id_venta' value='{$venta['id_venta']}'></td>
                    <td>
                        <select name='id_producto'>";
                $productos->data_seek(0);
                echo generarOpciones($productos, $venta['id_producto']);
                echo "</select>
                    </td>
                    <td><input type='number' name='cantidad' value='{$venta['cantidad']}' required></td>
                    <td><input type='number' step='0.01' name='total' value='{$venta['total']}' required></td>
                    <td><input type='datetime-local' name='fecha' value='" . date('Y-m-d\TH:i', strtotime($venta['fecha'])) . "' required></td>
                    <td>
                        <select name='id_comprador'>";
                $compradores->data_seek(0);
                echo generarOpciones($compradores, $venta['id_comprador']);
                echo "</select>
                    </td>
                    <td>
                        <select name='id_vendedor'>";
                $vendedores->data_seek(0);
                echo generarOpciones($vendedores, $venta['id_vendedor']);
                echo "</select>
                    </td>
                    <td>
                        <button type='submit' name='editar' class='btn'>Guardar</button>
                        <a href='admin_ventas.php' class='btn'>Cancelar</a>
                    </td>
                </tr></form>";
            } else {
                echo "<tr>
                    <td>{$venta['id_venta']}</td>
                    <td>{$venta['nombre_producto']}</td>
                    <td>{$venta['cantidad']}</td>
                    <td>{$venta['total']}</td>
                    <td>{$venta['fecha']}</td>
                    <td>{$venta['nombre_comprador']}</td>
                    <td>{$venta['nombre_vendedor']}</td>
                    <td>
                        <a href='?editar={$venta['id_venta']}' class='btn'>Editar</a>
                        <a href='?eliminar={$venta['id_venta']}' class='btn' onclick=\"return confirm('¿Estás seguro de eliminar esta venta?')\">Eliminar</a>
                    </td>
                </tr>";
            }
        }
        ?>
    </table>

</body>

</html>