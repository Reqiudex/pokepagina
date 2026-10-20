<?php
session_start();
include 'db.php';

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

// Buscar usuario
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

    // Verificar contraseña (usando hash en producción)
    if ($contrasena === $usuario['contraseña']) {
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['nombre_rol'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Contraseña incorrecta.";
    }
} else {
    echo "Usuario no encontrado.";
}
