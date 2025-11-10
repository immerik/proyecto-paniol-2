<?php
include 'conexionbbdd.php'; // Conexión a la base de datos

// Consulta para obtener las herramientas
$query = "SELECT * FROM herramientas";
$result = mysqli_query($conexion, $query);

// Generar las filas de la tabla
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['ID_Herramientas'] . "</td>";
        echo "<td>" . $row['Nombre'] . "</td>";
        echo "<td>" . $row['Stock'] . "</td>";
        echo "<td>";
        echo "<button class='boton_modificar' onclick=\"window.location.href='modificar_Herramienta.html?id=" . $row['ID_Herramientas'] . "&nombre=" . urlencode($row['Nombre']) . "&stock=" . $row['Stock'] . "'\">Modificar</button>";
        echo "<button class='boton_eliminar' onclick=\"eliminarHerramienta(" . $row['ID_Herramientas'] . ")\">Eliminar</button>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No hay herramientas registradas.</td></tr>";
}

mysqli_close($conexion);
?>