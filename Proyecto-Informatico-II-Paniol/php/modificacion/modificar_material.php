<?php
include '../conexionbbdd.php'; // Conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $material = mysqli_real_escape_string($conexion, $_POST['material']);
    $stock = (int) $_POST['stock_material'];
    $especificaciones = mysqli_real_escape_string($conexion, $_POST['especificaciones']);

    // Validar que los campos no estén vacíos
    if ($id > 0 && !empty($material) && $stock > 0 && !empty($especificaciones)) {
        $query = "UPDATE materiales 
                  SET Material = '$material', Stock_material = $stock, Especificaciones = '$especificaciones' 
                  WHERE ID_Materiales = $id";

        if (mysqli_query($conexion, $query)) {
            echo "<script>alert('Material modificado correctamente.'); window.location.href = '/Proyecto-Informatico-II-Paniol/pages/pagina_Materiales.html';</script>";
        } else {
            echo "<script>alert('Error al modificar el material: " . mysqli_error($conexion) . "'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Por favor, complete todos los campos correctamente.'); window.history.back();</script>";
    }

    mysqli_close($conexion);
} else {
    header('Location: ../pages/pagina_Materiales.html');
    exit;
}
?>
