<?php
include 'conexionbbdd.php'; // Conexión a la base de datos

// Consulta para obtener los materiales
$query = "SELECT * FROM materiales";
$result = mysqli_query($conexion, $query);

// Generar las filas de la tabla
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['ID_Materiales'] . "</td>";
        echo "<td>" . $row['Material'] . "</td>";
        echo "<td>" . $row['Stock_material'] . "</td>";
        echo "<td>" . $row['Especificaciones'] . "</td>";
        echo "<td>";
        echo "<button class='boton_modificar' data-id='" . $row['ID_Materiales'] . "'>Modificar</button>";
        echo "<button class='boton_eliminar' data-id='" . $row['ID_Materiales'] . "'>Eliminar</button>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No hay materiales registrados.</td></tr>";
}

mysqli_close($conexion);
?>