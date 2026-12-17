<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel Principal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tienda Pokémon: catálogo, carrito y ventas.">
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="css.css">
</head>

<body>
    <h2>Bienvenido, <?php echo $_SESSION['nombre']; ?>!</h2>
    <p>Tu rol es: <?php echo $_SESSION['rol']; ?></p>

    <?php if ($_SESSION['rol'] === 'admin') : ?>
        <p>🔧 Acceso a administración.</p>
        <form action="admin_productos.php" method="get">
            <button type="submit">📦 Gestionar Stock</button>
        </form>
        <form action="admin_ventas.php" method="get">
            <button type="submit">📊 Ver Ventas</button>
        </form>
    <?php elseif ($_SESSION['rol'] === 'cajero') : ?>
        <p>🧾 Acceso a ventas.</p>
    <?php else : ?>
        <p>🛒 Bienvenido a la tienda.</p>
    <?php endif; ?>

    <a href="logout.php">Cerrar sesión</a>
</body>

</html>