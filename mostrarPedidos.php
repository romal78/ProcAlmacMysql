<?php
require_once 'conexion.php';

// Llamar al procedimiento almacenado ObtenerPedidosConCliente
$resultado = $conexion->query("CALL ObtenerPedidosConCliente()");

if (!$resultado) {
    die("Error en la consulta: " . $conexion->error);
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Pedidos con Clientes</title>
    <link rel="stylesheet" href="css/misestilos.css">

</head>
<body>
    <h2>Listado de Pedidos con Información del Cliente</h2>
<table>
    <tr>
        <th>ID Pedido</th>
        <th>Fecha</th>         
        <th>Total</th>
        <th>ID Cliente</th>
        <th>Nombre Cliente</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Ciudad</th> </tr>  
         
<?php
while($fila = $resultado->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$fila['ID_Pedido']."</td>";
    echo "<td>".$fila['Fecha']."</td>";
    echo "<td>".$fila['Total']."</td>";
    echo "<td>".$fila['ID_Cliente']."</td>";
    echo "<td>".$fila['Nombre']."</td>";
    echo "<td>".$fila['Email']."</td>";
    echo "<td>".$fila['Telefono']."</td>";
    echo "<td>".$fila['Ciudad']."</td>";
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
?>

    

                 







 