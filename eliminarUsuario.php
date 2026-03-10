<?php
require_once 'conexion.php';
$mostrar_lista=true;
$mensaje="";

//Lógica para eliminar registros seleccionados usando procedimiento
if (isset($_POST['eliminar']) && isset($_POST['id'])) {
    $ids_a_eliminar = $_POST['id'];
    if (!empty($ids_a_eliminar)) {
        foreach ($ids_a_eliminar as $id_usuario) {
            $id_seguro = intval($id_usuario);
            $stmt = $conexion->prepare("CALL EliminarUsuario(?)");
            $stmt->bind_param('i', $id_seguro);
            $stmt->execute();
            $stmt->close();
        }
        echo "<p>Usuarios eliminados correctamente.</p>";
    }
}

// Lógica para el buscador
$where = "";
$busqueda = "";
if (isset($_GET['buscar'])) {
    $busqueda = $conexion->real_escape_string($_GET['buscar']);
    $where = "WHERE Nombre_Usuario LIKE '%$busqueda%' OR Email LIKE '%$busqueda%' OR Tipo_Usuario LIKE '%$busqueda%'";
}

//Consulta para obtener los usuarios
$sql = "SELECT * FROM Usuarios $where";
$consulta = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Usuarios</title>
    <link rel="stylesheet" href="css/misestilos.css">

    <script>
        function seleccionarTodos(source) {
            checkboxes = document.getElementsByName('id[]');
            for(var i=0, n=checkboxes.length; i<n;i++) {
                checkboxes[i].checked = source.checked;
            }
        }
    </script>
</head>
<body>
    <h2>Eliminar Usuarios</h2>

    <form method="get" action="eliminarUsuario.php">
        <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por nombre o email">
        <input type="submit" value="Buscar">
        <a href="eliminarUsuario.php"><button type="button">Ver Todos</button></a>
        </form>
        <br>

    <form method="post" action="eliminarUsuario.php">
        <table >
            <tr>
            <th><input type="checkbox" onClick="seleccionarTodos(this)"></th>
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
                    echo "<td><input type=\"checkbox\" name=\"id[]\" value=\"" . $columna['ID_Usuario'] . "\"></td>";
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
        <input type="submit" name="eliminar" value="Eliminar Seleccionados" onclick="return confirm('¿Está seguro de que desea eliminar los registros seleccionados?');">
    </form>
    <br>
    <a href="MostrarUsuario.php">Volver a lista de usuarios</a> | <a href="adicionarUsuario.php">Adicionar Nuevo Usuario</a>
</body>
</html>

<?php
$conexion->close();
?>