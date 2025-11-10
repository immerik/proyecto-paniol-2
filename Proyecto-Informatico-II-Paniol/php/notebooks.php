<?php
include 'conexionbbdd.php'; // Conexión a la base de datos

// Consulta para obtener los notebooks
$query = "SELECT * FROM notebooks";
$result = mysqli_query($conexion, $query);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['ID_Notebooks'] . "</td>";
        echo "<td>" . $row['Numero'] . "</td>";
        echo "<td>" . $row['Modelo'] . "</td>";
        echo "<td>" . $row['stock_notebooks'] . "</td>";
        echo "<td>";
        // Botón Modificar → pasa datos por la URL
        echo "<button class='boton_modificar' onclick=\"window.location.href='modificar_Notebook.html?id=" 
             . $row['ID_Notebooks'] . "&numero=" . urlencode($row['Numero']) . "&modelo=" 
             . urlencode($row['Modelo']) . "&stock=" . $row['stock_notebooks'] . "'\">Modificar</button>";
        // Botón Eliminar → llama a la función JS
        echo "<button class='boton_eliminar' onclick=\"eliminarNotebook(" . $row['ID_Notebooks'] . ")\">Eliminar</button>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No hay notebooks registradas.</td></tr>";
}

mysqli_close($conexion);
?>
