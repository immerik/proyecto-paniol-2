<?php
include '../conexionbbdd.php'; // Conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $stock = (int) $_POST['stock'];

    // Validar que los campos no estén vacíos
    if (!empty($nombre) && $stock > 0) {
        $query = "INSERT INTO herramientas (Nombre, Stock) VALUES ('$nombre', $stock)";

        if (mysqli_query($conexion, $query)) {
            echo "<script>alert('Herramienta agregada correctamente.'); window.location.href = '/Proyecto-Informatico-II-Paniol/pages/pagina_Herramientas.html';</script>";
        } else {
            echo "<script>alert('Error al agregar la herramienta: " . mysqli_error($conexion) . "'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Por favor, complete todos los campos correctamente.'); window.history.back();</script>";
    }

    mysqli_close($conexion);
} else {
    header('Location: ../pages/pagina_Herramientas.html');
    exit;
}
?>