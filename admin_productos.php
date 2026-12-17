<?php
session_start();
include 'backend/db.php';

/* 🔒 Comprobamos que exista sesión y sea admin */
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

/* ────────────  INSERTAR NUEVO PRODUCTO ──────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $sql = "INSERT INTO productos (nombre, tipo, descripcion, precio_unitario, stock, imagen_url)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssdis",
        $_POST['nombre'],
        $_POST['tipo'],
        $_POST['descripcion'],
        $_POST['precio_unitario'],
        $_POST['stock'],
        $_POST['imagen_url']
    );
    $stmt->execute();
    header("Location: admin_productos.php?msg=creado");
    exit();
}

/* ────────────  ELIMINAR PRODUCTO ──────────── */
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conn->query("DELETE FROM productos WHERE id_producto = $id");
    header("Location: admin_productos.php?msg=borrado");
    exit();
}

/* ────────────  ACTUALIZAR PRODUCTO ──────────── */
if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $sql = "UPDATE productos SET nombre=?, tipo=?, descripcion=?, precio_unitario=?, stock=?, imagen_url=? WHERE id_producto=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssdisi",
        $_POST['nombre'],
        $_POST['tipo'],
        $_POST['descripcion'],
        $_POST['precio_unitario'],
        $_POST['stock'],
        $_POST['imagen_url'],
        $_POST['id_producto']
    );
    $stmt->execute();
    header("Location: admin_productos.php?msg=editado");
    exit();
}

/* ────────────  LISTAR PRODUCTOS ──────────── */
$productos = $conn->query("SELECT * FROM productos ORDER BY id_producto DESC");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Admin | Catálogo de Productos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tienda Pokémon: catálogo, carrito y ventas.">
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="css.css">
</head>

<body>
    <div class="container">
        <h2>Gestión de Productos (Admin)</h2>

        <?php if (isset($_GET['msg'])): ?>
            <p style="color:green;">
                <?php
                echo ($_GET['msg'] === 'creado') ? 'Producto agregado.' : (($_GET['msg'] === 'borrado') ? 'Producto eliminado.' : (($_GET['msg'] === 'editado') ? 'Producto actualizado.' : ''));
                ?>
            </p>
        <?php endif; ?>

        <!-- -------- AGREGAR NUEVO PRODUCTO -------- -->
        <h3>Agregar nuevo producto</h3>
        <form method="POST" style="border:1px solid #ccc;padding:15px;display:inline-block;text-align:left">
            <input type="hidden" name="accion" value="agregar">
            <label>Nombre</label><br>
            <input name="nombre" required><br>
            <label>Tipo</label><br>
            <input name="tipo" required><br>
            <label>Descripción</label><br>
            <textarea name="descripcion" required></textarea><br>
            <label>Precio Unitario (Bs)</label><br>
            <input name="precio_unitario" type="number" step="0.01" required><br>
            <label>Stock</label><br>
            <input name="stock" type="number" min="0" required><br>
            <label>URL de la Imagen</label><br>
            <input name="imagen_url"><br><br>
            <button type="submit">Agregar producto</button>
        </form>

        <!-- -------- LISTA DE PRODUCTOS -------- -->
        <h3>Listado de productos</h3>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = $productos->fetch_assoc()): ?>
                    <tr>
                        <form method="POST">
                            <input type="hidden" name="accion" value="editar">
                            <input type="hidden" name="id_producto" value="<?php echo $p['id_producto']; ?>">
                            <td><?php echo $p['id_producto']; ?></td>
                            <td><input name="nombre" value="<?php echo htmlspecialchars($p['nombre']); ?>"></td>
                            <td><input name="tipo" value="<?php echo htmlspecialchars($p['tipo']); ?>"></td>
                            <td><textarea name="descripcion"><?php echo htmlspecialchars($p['descripcion']); ?></textarea></td>
                            <td><input type="number" step="0.01" name="precio_unitario" value="<?php echo $p['precio_unitario']; ?>"></td>
                            <td><input type="number" name="stock" value="<?php echo $p['stock']; ?>"></td>
                            <td><input name="imagen_url" value="<?php echo htmlspecialchars($p['imagen_url']); ?>"></td>
                            <td>
                                <button type="submit">💾 Guardar</button><br><br>
                                <a href="admin_productos.php?eliminar=<?php echo $p['id_producto']; ?>" onclick="return confirm('¿Eliminar producto <?php echo $p['nombre']; ?>?')">🗑️ Eliminar</a>
                            </td>
                        </form>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <br><a href="dashboard.php">← Volver al panel</a>
    </div>
</body>

</html>