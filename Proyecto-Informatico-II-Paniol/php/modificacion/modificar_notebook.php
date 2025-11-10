<?php
include '../conexionbbdd.php'; // Conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $numero = mysqli_real_escape_string($conexion, $_POST['numero']);
    $modelo = mysqli_real_escape_string($conexion, $_POST['modelo']);
    $stock = (int) $_POST['stock'];

    // Validar que los campos no estén vacíos
    if ($id > 0 && !empty($numero) && !empty($modelo) && $stock > 0) {
        $query = "UPDATE notebooks 
                  SET Numero = '$numero', Modelo = '$modelo', stock_notebooks = $stock 
                  WHERE ID_Notebooks = $id";

        if (mysqli_query($conexion, $query)) {
            echo "<script>alert('Notebook modificada correctamente.'); window.location.href = '/Proyecto-Informatico-II-Paniol/pages/pagina_Notebooks.html';</script>";
        } else {
            echo "<script>alert('Error al modificar la notebook: " . mysqli_error($conexion) . "'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Por favor, complete todos los campos correctamente.'); window.history.back();</script>";
    }

    mysqli_close($conexion);
} else {
    header('Location: ../pages/pagina_Notebooks.html');
    exit;
}
?>
