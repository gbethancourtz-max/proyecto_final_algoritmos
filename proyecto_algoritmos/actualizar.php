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

$id = $_POST['id'];
$titulo = $_POST['titulo'];
$materia = $_POST['materia'];
$punteo = $_POST['punteo'];
$descripcion = $_POST['descripcion'];
$fecha_entrega = $_POST['fecha_entrega'];
$fecha_actualizacion = date("Y-m-d");

$stmt = $conexion->prepare("UPDATE tareas SET titulo=?, materia=?, punteo=?, descripcion=?, fecha_entrega=?, fecha_actualizacion=? WHERE id=?");
$stmt->bind_param("ssdsssi", $titulo, $materia, $punteo, $descripcion, $fecha_entrega, $fecha_actualizacion, $id);
$stmt->execute();

header("Location: ver.php?id=$id");
?>
