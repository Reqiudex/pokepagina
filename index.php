<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login - Tienda Pokémon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tienda Pokémon: catálogo, carrito y ventas.">
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="css.css">
</head>

<body>
    <h1>Bienvenido a la Tienda Pokémon</h1>

    <!-- Formulario de login -->
    <form method="POST" action="login.php">
        <label for="correo">Correo:</label>
        <input type="email" name="correo" id="correo" required><br>

        <label for="contrasena">Contraseña:</label>
        <input type="password" name="contrasena" id="contrasena" required><br>

        <button type="submit">Iniciar sesión</button>
    </form>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color: red;'>" . $_SESSION['error'] . "</p>";
        unset($_SESSION['error']);
    }
    ?>
</body>

</html>