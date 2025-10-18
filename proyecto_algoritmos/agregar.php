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
include 'header.php';  // Incluye el header común con estilos y nav
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Agregar Tarea</title>
    <link rel="stylesheet" href="css/estilos.css" />
</head>
<body>
    <h1 class="titulo">Agregar Tarea</h1>

    <form action="guardar.php" method="POST" class="form tarea">
        <label>Título:</label>
        <input type="text" name="titulo" required>

        <label>Materia:</label>
        <input type="text" name="materia" required>

        <label>Punteo:</label>
        <input type="number" name="punteo" step="0.01" required>

        <label>Descripción:</label>
        <textarea name="descripcion" required></textarea>

        <label>Fecha de Entrega:</label>
        <input type="date" name="fecha_entrega" required>

        <div class="botones">
            <button type="submit" class="btn guardar">GUARDAR</button>
            <button type="button" class="btn cancelar" onclick="window.location.href='index.php';">CANCELAR</button>
        </div>
    </form>
</body>
</html>
