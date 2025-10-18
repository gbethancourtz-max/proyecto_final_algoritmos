<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: inicio.php");
    exit;
}
if ($_SESSION['rol'] == 'alumno') {
    // Solo pueden ver index.php y ver.php
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Agregar Tarea</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<h1>Agregar Nueva Tarea</h1>

<form action="guardar.php" method="POST">

    <label>Título:</label><br>
    <input type="text" name="titulo" required><br><br>

    <label>Materia:</label><br>
    <input type="text" name="materia" required><br><br>

    <label>Punteo:</label><br>
    <input type="number" name="punteo" step="0.01" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion" required></textarea><br><br>

    <label>Fecha de Entrega:</label><br>
    <input type="date" name="fecha_entrega" required><br><br>

    <button type="submit">Guardar</button>
    <button type="button" onclick="window.location.href='index.php';">Cancelar</button>

</form>

</body>
</html>
