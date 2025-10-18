<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: inicio.php");
    exit;
}

if ($_SESSION['rol'] == 'alumno') {
    // El alumno solo puede ver index.php y ver.php
    if (basename($_SERVER['PHP_SELF']) != 'index.php' && basename($_SERVER['PHP_SELF']) != 'ver.php') {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Tareas</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header style="display: flex; justify-content: space-between; align-items: center; background-color: #e3e3e3; padding: 10px;">
    <h3>Bienvenido, <?php echo $_SESSION['usuario']; ?> (<?php echo $_SESSION['rol']; ?>)</h3>
    <a href="logout.php" class="btn" style="background-color: #f44336; color: white; padding: 8px 12px; text-decoration: none; border-radius: 5px;">Cerrar sesión</a>
</header>

<hr>

<?php include 'conexion.php'; ?>

<h1 class="titulo">TAREAS</h1>

<?php
$result = $conexion->query("SELECT id, titulo, punteo, fecha_entrega FROM tareas ORDER BY fecha_entrega ASC");
while ($fila = $result->fetch_assoc()):
?>
    <div class="tarea">
        <a href="ver.php?id=<?php echo $fila['id']; ?>">
            <h3><?php echo htmlspecialchars($fila['titulo']); ?></h3>
        </a>
        <p>Fecha de entrega: <?php echo $fila['fecha_entrega']; ?></p>
        <p>Punteo: <?php echo $fila['punteo']; ?></p>
    </div>
<?php endwhile; ?>

<!-- Botón AGREGAR TAREA en la parte inferior -->
<div class="menu-inferior">
   <center> <a href="agregar.php" class="btn">Agregar Tarea</a></center>
</div>

</body>
</html>
