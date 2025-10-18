<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: inicio.php");
    exit;
}
if ($_SESSION['rol'] == 'alumno') {
    // El alumno solo puede ver index.php y ver.php
    header("Location: index.php");
    exit;
}

include 'conexion.php';
$id = $_GET['id'];
$result = $conexion->query("SELECT * FROM tareas WHERE id = $id");
$tarea = $result->fetch_assoc();

include 'header.php';  // Incluye el header común
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Editar Tarea</title>
    <link rel="stylesheet" href="css/estilos.css" />
</head>
<body>
    <h1 class="titulo">Editar Tarea</h1>

    <form action="actualizar.php" method="POST" class="form tarea">
        <input type="hidden" name="id" value="<?php echo $tarea['id']; ?>">

        <label>Título:</label>
        <input type="text" name="titulo" value="<?php echo htmlspecialchars($tarea['titulo']); ?>" required>

        <label>Materia:</label>
        <input type="text" name="materia" value="<?php echo htmlspecialchars($tarea['materia']); ?>" required>

        <label>Punteo:</label>
        <input type="number" name="punteo" step="0.01" value="<?php echo $tarea['punteo']; ?>" required>

        <label>Descripción:</label>
        <textarea name="descripcion" required><?php echo htmlspecialchars($tarea['descripcion']); ?></textarea>

        <label>Fecha de Entrega:</label>
        <input type="date" name="fecha_entrega" value="<?php echo $tarea['fecha_entrega']; ?>" required>

        <div class="botones">
            <button type="submit" class="btn guardar">GUARDAR</button>
            <button type="button" class="btn cancelar" onclick="window.location.href='index.php';">CANCELAR</button>
        </div>
    </form>
</body>
</html>
