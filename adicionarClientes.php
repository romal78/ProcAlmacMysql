<?php
require_once 'conexion.php';

//Verificar si se ha enviado el formulario
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];

    // Llamar al procedimiento almacenado para insertar cliente
    $stmt = $conexion->prepare("CALL InsertarCliente(?, ?, ?, ?, ?, ?, ?)");
    $fecha_registro = date('Y-m-d');
    $id_cliente = null; // AUTO_INCREMENT
    $stmt->bind_param('issssss', $id_cliente, $nombre, $email, $telefono, $direccion, $fecha_registro, $ciudad);

    if ($stmt->execute()) {
        echo "<p>Cliente agregado correctamente.</p>";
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
    <title>Adicionar Cliente</title>
    <link rel="stylesheet" href="css/misestilos.css">
</head>
<body>
    <h2>Adicionar Nuevo Cliente</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="telefono">Teléfono:</label><br>
        <input type="text" id="telefono" name="telefono"><br><br>

        <label for="direccion">Dirección:</label><br>
        <input type="text" id="direccion" name="direccion"><br><br>

        <label for="ciudad">Ciudad:</label><br>
        <input type="text" id="ciudad" name="ciudad"><br><br>

        <input type="submit" value="Adicionar Cliente">
    </form>
    <br>
    <a href="mostrarClientes.php">Ver lista de Clientes</a>
</body>
</html>