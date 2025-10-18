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
<?php
include 'conexion.php';

$id = $_GET['id'];
$result = $conexion->query("SELECT * FROM tareas WHERE id = $id");
$tarea = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detalle Tarea</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1><?php echo htmlspecialchars($tarea['titulo']); ?></h1>
    <p><strong>Materia:</strong> <?php echo $tarea['materia']; ?></p>
    <p><strong>Punteo:</strong> <?php echo $tarea['punteo']; ?></p>
    <p><strong>Descripción:</strong><br><?php echo nl2br($tarea['descripcion']); ?></p>
    <p><strong>Fecha de creación:</strong> <?php echo $tarea['fecha_creacion']; ?></p>
    <p><strong>Fecha de entrega:</strong> <?php echo $tarea['fecha_entrega']; ?></p>
    <p><strong>Fecha de actualización:</strong> <?php echo $tarea['fecha_actualizacion'] ?? 'Sin actualizar'; ?></p>

    <a href="editar.php?id=<?php echo $tarea['id']; ?>" class="btn">EDITAR</a>
    <a href="eliminar.php?id=<?php echo $tarea['id']; ?>" class="btn eliminar" onclick="return confirm('¿Estás seguro de que deseas eliminar esta tarea?');">ELIMINAR</a>
    <a href="index.php" class="btn">REGRESAR</a>
</body>
</html>
