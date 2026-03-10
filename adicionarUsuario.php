<?php
require_once 'conexion.php';

//Verificar si se ha enviado el formulario
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $nombre_usuario = $_POST['nombre_usuario'];
    $contraseña = $_POST['contraseña'];
    $email = $_POST['email'];
    $tipo_usuario = $_POST['tipo_usuario'];
    
    // Llamar al procedimiento almacenado para insertar usuario
    $stmt = $conexion->prepare("CALL InsertarUsuario(?, ?, ?, ?)");
    $stmt->bind_param('ssss', $nombre_usuario, $contraseña, $email, $tipo_usuario);
    
    if ($stmt->execute()) {
        echo "<p>Usuario agregado correctamente.</p>";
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
    <title>Adicionar Usuario</title>
    <link rel="stylesheet" href="css/misestilos.css">

</head>
<body>
    <h2>Adicionar Nuevo Usuario</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <label for="nombre_usuario">Nombre Usuario:</label><br>
        <input type="text" id="nombre_usuario" name="nombre_usuario" required><br><br>

        <label for="contraseña">Contraseña:</label><br>
        <input type="text" id="contraseña" name="contraseña" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="tipo_usuario">Tipo Usuario:</label><br>
        <select id="tipo_usuario" name="tipo_usuario" required>
            <option value="" selected>	seleccione una opción</option> 
            <option value="Administrador">Administrador</option>
            <option value="Lector">Lector</option>
            <option value="Editor">Editor</option>
        </select><br><br>

        <input type="submit" value="Adicionar Usuario">
    </form>
    <br>
    <a href="MostrarUsuario.php">Ver lista de Usuarios</a>
</body>
</html>