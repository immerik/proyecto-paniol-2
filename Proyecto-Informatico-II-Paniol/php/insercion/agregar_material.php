<?php
include '../conexionbbdd.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $material = mysqli_real_escape_string($conexion, $_POST['material']);
    $stock = (int) $_POST['stock_material'];
    $especificaciones = mysqli_real_escape_string($conexion, $_POST['especificaciones']);

    if (!empty($material) && $stock > 0) {
        $query = "INSERT INTO materiales (Material, Stock_material, Especificaciones) 
                  VALUES ('$material', $stock, '$especificaciones')";
        if (mysqli_query($conexion, $query)) {
            echo "<script>alert('Material agregado correctamente.'); window.location.href = '/Proyecto-Informatico-II-Paniol/pages/pagina_Materiales.html';</script>";
        } else {
            echo "<script>alert('Error al agregar el material: " . mysqli_error($conexion) . "'); window.history.back();</script>";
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
