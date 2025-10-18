<? Php //... If ($usuario && password_verify($contraseña, $usuario['contraseña'])) { $_SESSION['usuario'] = $usuario['nombre']; $_SESSION['rol'] = $usuario['rol']; $_SESSION['id'] = $usuario['id']; // ← ¡IMPORTANTE para al al! usuario! header("Location: index.php"); salida; } //... ¿A? >
<?php
session_start();
include 'conexion.php';

$correo = $_POST['correo'];
$contraseña = $_POST['contraseña'];

$sql = "SELECT * FROM usuarios WHERE correo = '$correo'";
$resultado = mysqli_query($conexion, $sql);
$usuario = mysqli_fetch_assoc($resultado);

if ($usuario && password_verify($contraseña, $usuario['contraseña'])) {
    $_SESSION['usuario'] = $usuario['nombre'];
    $_SESSION['rol'] = $usuario['rol'];
    header("Location: index.php");
} else {
    echo "<script>alert('Correo o contraseña incorrectos'); window.location='login.php';</script>";
}
?>
