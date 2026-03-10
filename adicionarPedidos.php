<?php
require_once 'conexion.php';

//Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha = $_POST['fecha'];
    $total = $_POST['total'];
    $id_cliente = $_POST['id_cliente'];

    // Obtener siguiente ID_Pedido manualmente
    $resId = $conexion->query("SELECT COALESCE(MAX(ID_Pedido),0)+1 AS next_id FROM Pedidos");
    $rowId = $resId->fetch_assoc();
    $id_pedido = $rowId['next_id'];

    // Llamar al procedimiento almacenado para insertar pedido
    $stmt = $conexion->prepare("CALL InsertarPedido(?, ?, ?, ?)");
    // tipos: i=integer, s=string para fecha, d=double/decimal, i=integer
    $stmt->bind_param('isdi', $id_pedido, $fecha, $total, $id_cliente);

    if ($stmt->execute()) {
        echo "<p>Pedido agregado correctamente.</p>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Cerrar la conexión
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Pedidos</title>
    <link rel="stylesheet" href="css/misestilos.css">

</head>
<body>
    <h2>Adicionar Nuevo Pedido</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <label for="fecha">Fecha (YYYY-MM-DD):</label><br>
        <input type="date" id="fecha" name="fecha" required><br><br>

        <label for="total">Total:</label><br>
        <input type="number" step="0.01" id="total" name="total" required><br><br>

        <label for="id_cliente">ID Cliente:</label><br>
        <input type="number" id="id_cliente" name="id_cliente" required><br><br>

        

        <input type="submit" value="Adicionar Pedido">
    </form>
    <br>
    <a href="MostrarPedidos.php">Ver lista de Pedidos</a>
</body>
</html>