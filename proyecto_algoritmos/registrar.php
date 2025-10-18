<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <form action="registrar.php" method="POST" class="formulario">
        <h2>Crear Usuario</h2>
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="apellido" placeholder="Apellido" required>
        <input type="email" name="correo" placeholder="Correo" required>
        <input type="password" name="contraseña" placeholder="Contraseña" required>
        <select name="rol" required>
            <option value="maestro">Maestro</option>
            <option value="alumno">Alumno</option>
        </select>
        <button type="submit">Registrar</button>
    </form>
</body>
</html>

<?php
include 'conexion.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $correo = $_POST['correo'];
    $contraseña = password_hash($_POST['contraseña'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];

    $sql = "INSERT INTO usuarios (nombre, apellido, correo, contraseña, rol)
            VALUES ('$nombre','$apellido','$correo','$contraseña','$rol')";
    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Usuario registrado exitosamente'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>
