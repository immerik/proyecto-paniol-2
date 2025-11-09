<?php
$conexion = mysqli_connect("localhost", "root", "", "pañol");
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
session_start();
?>