<?php
require_once 'conexion.php';

$mostrar_lista=true;
$mensaje="";

// Lógica de Actualización de usuario
if (isset($_POST['guardar'])) {
    $id_usuario = intval($_POST['id_usuario']);
    $nombre_usuario = $_POST['nombre_usuario'];
    $email = $_POST['email'];
    $tipo_usuario = $_POST['tipo_usuario'];

    $stmt = $conexion->prepare("CALL ActualizarUsuario(?, ?, ?, ?)");
    $stmt->bind_param('isss', $id_usuario, $nombre_usuario, $email, $tipo_usuario);
    if ($stmt->execute()) {
        $mensaje = "Usuario actualizado correctamente.";
        $mostrar_lista = true; // Volver a mostrar la lista después de guardar
    } else {
        $mensaje = "Error al actualizar: " . $stmt->error;
    }
    $stmt->close();
}

// Lógica para mostrar el formulario de edición
if (isset($_POST['modificar'])) {
    if(isset($_POST['ids']) && count($_POST['ids']) == 1) {
        $id_editar = intval($_POST['ids'][0]);

        $sql_buscar = "SELECT * FROM Usuarios WHERE ID_Usuario=$id_editar";
        $resultado = $conexion->query($sql_buscar);

        if ($usuario = $resultado->fetch_assoc()) {
            $mostrar_lista = false; // ocultar lista para mostrar el formulario
        } else {
            $mensaje = "Error al recuperar los datos del usuario.";
        }
    } else {
        $mensaje = "Por favor, seleccione exactamente un usuario para modificar.";
    }       
}

// lógica del buscador y listado
$where = "";
$busqueda = "";
if (isset($_GET['buscar'])) {
    $busqueda = $conexion->real_escape_string($_GET['buscar']);
    $where = "WHERE Nombre_Usuario LIKE '%$busqueda%' OR Email LIKE '%$busqueda%' OR Tipo_Usuario LIKE '%$busqueda%'";
}

$sql_lista = "SELECT * FROM Usuarios $where";
$consulta = $conexion->query($sql_lista);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Usuario</title>
    <link rel="stylesheet" href="css/misestilos.css">
</head>
<body>
    <h2>Modificar Usuario</h2>

    <?php if ($mensaje): ?>
        <p style="color:blue; font-weight: bold;"><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <?php if (!$mostrar_lista && isset($usuario)): ?>

        <h3>Editar Datos del Usuario</h3>
        <form method="post" action="modificarUsuario.php">
            <input type="hidden" name="id_usuario" value="<?php echo $usuario['ID_Usuario']; ?>">

            <label>Nombre Usuario</label><br>
            <input type="text" name="nombre_usuario" value="<?php echo $usuario['Nombre_Usuario']; ?>" required><br><br>

            <label>Email</label><br>
            <input type="email" name="email" value="<?php echo $usuario['Email']; ?>" required><br><br>

            <label>Tipo Usuario</label><br>
            <select name="tipo_usuario" required>
                <option value="Administrador" <?php if($usuario['Tipo_Usuario']=='Administrador') echo 'selected'?>>Administrador</option>
                <option value="Lector" <?php if($usuario['Tipo_Usuario']=='Lector') echo 'selected'?>>Lector</option>
                <option value="Editor" <?php if($usuario['Tipo_Usuario']=='Editor') echo 'selected'?>>Editor</option>
            </select><br><br>

            <input type="submit" name="guardar" value="Guardar Cambios">
            <a href="modificarUsuario.php"><button type="button">Cancelar</button></a>
        </form>

    <?php else: ?>

        <form method="get" action="modificarUsuario.php">
            <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por nombre o tipo de usuario">
            <input type="submit" value="Buscar">
            <a href="modificarUsuario.php"><button type="button">Ver Todos</button></a>
        </form>
        <br>

        <form method="post" action="modificarUsuario.php">
        <table border="1">
            <tr>
            <th>Sel</th>   
            <th>ID</th>
            <th>Nombre Usuario</th>
            <th>Email</th>
            <th>Tipo Usuario</th>
            <th>Fecha Registro</th>
            </tr>
            <?php
            if ($consulta && $consulta->num_rows > 0) {
                while ($columna = $consulta->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><input type=\"checkbox\" name=\"ids[]\" value=\"" . $columna['ID_Usuario'] . "\"></td>";
                    echo "<td>" . $columna['ID_Usuario'] . "</td>";
                    echo "<td>" . $columna['Nombre_Usuario'] . "</td>";
                    echo "<td>" . $columna['Email'] . "</td>";
                    echo "<td>" . $columna['Tipo_Usuario'] . "</td>";
                    echo "<td>" . $columna['Fecha_Registro'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No se encontraron registros.</td></tr>";
            }
            ?>
        </table>
        <br>
        <input type="submit" name="modificar" value="Modificar Seleccionado">
        </form>
    <?php endif; ?>

    <br>
    <a href="MostrarUsuario.php">Volver a lista de usuarios</a> | <a href="adicionarUsuario.php">Adicionar</a> | <a href="eliminarUsuario.php">Eliminar</a>
</body>
</html>
       
<?php
$conexion->close();
?>