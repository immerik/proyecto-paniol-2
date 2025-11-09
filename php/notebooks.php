<?php
include 'conexionbbdd.php'; // Conexión a la base de datos

// Consulta para obtener los notebooks
$query = "SELECT * FROM notebooks";
$result = mysqli_query($conexion, $query);

// Generar las filas de la tabla
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['ID_Notebooks'] . "</td>";
        echo "<td>" . $row['Numero'] . "</td>";
        echo "<td>" . $row['Modelo'] . "</td>";
        echo "<td>" . $row['stock_notebooks'] . "</td>";
        echo "<td>";
        echo "<button class='boton_modificar' data-id='" . $row['ID_Notebooks'] . "'>Modificar</button>";
        echo "<button class='boton_eliminar' data-id='" . $row['ID_Notebooks'] . "'>Eliminar</button>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No hay notebooks registrados.</td></tr>";
}

mysqli_close($conexion);
?>