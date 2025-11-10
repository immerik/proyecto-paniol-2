<?php
include '../conexionbbdd.php'; // Conexión a la base de datos

// Decodificar el cuerpo de la solicitud JSON
$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? (int) $data['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($id > 0) {
        $query = "DELETE FROM materiales WHERE ID_Materiales = $id";

        if (mysqli_query($conexion, $query)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => mysqli_error($conexion)]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'ID inválido']);
    }

    mysqli_close($conexion);
} else {
    header('HTTP/1.1 405 Method Not Allowed');
    exit;
}
?>
