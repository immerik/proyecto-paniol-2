<?php
include 'conexionbbdd.php'; // Conexión a la base de datos

// Consulta para obtener los materiales
$query = "SELECT * FROM materiales";
$result = mysqli_query($conexion, $query);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['ID_Materiales'] . "</td>";
        echo "<td>" . $row['Material'] . "</td>";
        echo "<td>" . $row['Stock_material'] . "</td>";
        echo "<td>" . $row['Especificaciones'] . "</td>";
        echo "<td>";
        // Botón Modificar → pasa datos por la URL
        echo "<button class='boton_modificar' onclick=\"window.location.href='modificar_Material.html?id=" 
             . $row['ID_Materiales'] . "&material=" . urlencode($row['Material']) . "&stock_material=" 
             . $row['Stock_material'] . "&especificaciones=" . urlencode($row['Especificaciones']) . "'\">Modificar</button>";
        // Botón Eliminar → llama a la función JS
        echo "<button class='boton_eliminar' onclick=\"eliminarMaterial(" . $row['ID_Materiales'] . ")\">Eliminar</button>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No hay materiales registrados.</td></tr>";
}

mysqli_close($conexion);
?>
