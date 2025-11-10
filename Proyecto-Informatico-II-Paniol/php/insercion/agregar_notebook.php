<?php
include '../conexionbbdd.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = mysqli_real_escape_string($conexion, $_POST['numero']);
    $modelo = mysqli_real_escape_string($conexion, $_POST['modelo']);
    $stock = (int) $_POST['stock'];

    if (!empty($numero) && !empty($modelo) && $stock > 0) {
        $query = "INSERT INTO notebooks (Numero, Modelo, stock_notebooks) VALUES ('$numero', '$modelo', $stock)";
        if (mysqli_query($conexion, $query)) {
            echo "<script>alert('Notebook agregada correctamente.'); window.location.href = '/Proyecto-Informatico-II-Paniol/pages/pagina_Notebooks.html';</script>";
        } else {
            echo "<script>alert('Error al agregar la notebook: " . mysqli_error($conexion) . "'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Por favor, complete todos los campos correctamente.'); window.history.back();</script>";
    }

    mysqli_close($conexion);
} else {
    header('Location: ../pages/pagina_Notebooks.html');
    exit;
}
