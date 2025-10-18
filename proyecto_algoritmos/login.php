<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <form action="validar_login.php" method="POST" class="formulario">
        <h2>Iniciar Sesión</h2>
        <label>Correo:</label>
        <input type="email" name="correo" required>
        <label>Contraseña:</label>
        <input type="password" name="contraseña" required>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>
