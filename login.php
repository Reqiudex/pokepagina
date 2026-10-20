<?php
session_start();
include 'backend/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    // Buscar usuario en la base de datos
    $sql = "SELECT U.id_usuario, U.nombre, U.contraseña, R.nombre_rol 
            FROM Usuarios U 
            JOIN Roles R ON U.id_rol = R.id_rol 
            WHERE U.correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $usuario = $result->fetch_assoc();

        // Verificar si las contraseñas coinciden
        if ($contrasena === $usuario['contraseña']) {
            // La contraseña es correcta, guardar información en sesión
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['nombre_rol'];

            // Redirigir según el rol
            if ($_SESSION['rol'] === 'admin') {
                header("Location: dashboard.php");
            } elseif ($_SESSION['rol'] === 'cajero') {
                header("Location: ventas.php");
            } elseif ($_SESSION['rol'] === 'cliente') {
                header("Location: productos.php");
            }
            exit();
        } else {
            // Contraseña incorrecta
            $_SESSION['error'] = 'Contraseña incorrecta.';
            header("Location: index.php");
            exit();
        }
    } else {
        // Usuario no encontrado
        $_SESSION['error'] = 'Usuario no encontrado.';
        header("Location: index.php");
        exit();
    }
}
