<?php
require_once 'conexion.php';

// Llamar al procedimiento almacenado ObtenerUsuarios
$resultado = $conexion->query("CALL ObtenerUsuarios()");

if (!$resultado) {
    die("Error en la consulta: " . $conexion->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Usuarios</title>
    <link rel="stylesheet" href="css/misestilos.css">

</head>
<body>
    <h2>Listado de Usuarios</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Nombre Usuario</th>         
        <th>Email</th>
        <th>Tipo Usuario</th>
        <th>Fecha Registro</th>
    </tr>        
        
         
<?php
while($fila = $resultado->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$fila['ID_Usuario']."</td>";
    echo "<td>".$fila['Nombre_Usuario']."</td>";
    echo "<td>".$fila['Email']."</td>";
    echo "<td>".$fila['Tipo_Usuario']."</td>";
    echo "<td>".$fila['Fecha_Registro']."</td>";
    echo "</tr>";
}?> 
</table> 
</body> 
</html>

<?php
// Cerrar la conexión
$conexion->close();
?>







 