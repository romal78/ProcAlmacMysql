<?php
require_once 'conexion.php';

// Llamar al procedimiento almacenado ObtenerClientes
$resultado = $conexion->query("CALL ObtenerClientes()");

if (!$resultado) {
    die("Error en la consulta: " . $conexion->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Clientes</title>
    <link rel="stylesheet" href="css/misestilos.css">
</head>
<body>
    <h2>Listado de Clientes</h2>
<table>
    <tr>
        <th>ID Cliente</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Dirección</th>
        <th>Ciudad</th>
        <th>Fecha Registro</th>
    </tr>

<?php
while($fila = $resultado->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$fila['ID_Cliente']."</td>";
    echo "<td>".$fila['Nombre']."</td>";
    echo "<td>".$fila['Email']."</td>";
    echo "<td>".$fila['Telefono']."</td>";
    echo "<td>".$fila['Direccion']."</td>";
    echo "<td>".$fila['Ciudad']."</td>";
    echo "<td>".$fila['Fecha_Registro']."</td>";
    echo "</tr>";
}
?>
</table>
</body>
</html>

<?php
// Cerrar la conexión
$conexion->close();
?>