<?php
include '../conexionbbdd.php'; // Conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $stock = (int) $_POST['stock'];

    // Validar que los campos no estén vacíos
    if ($id > 0 && !empty($nombre) && $stock > 0) {
        $query = "UPDATE herramientas SET Nombre = '$nombre', Stock = $stock WHERE ID_Herramientas = $id";

        if (mysqli_query($conexion, $query)) {
            echo "<script>alert('Herramienta modificada correctamente.'); window.location.href = '/Proyecto-Informatico-II-Paniol/pages/pagina_Herramientas.html';</script>";
        } else {
            echo "<script>alert('Error al modificar la herramienta: " . mysqli_error($conexion) . "'); window.history.back();</script>";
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