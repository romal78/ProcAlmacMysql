<?php
require_once 'conexion.php';
$mostrar_lista=true;
$mensaje="";

//Lógica para eliminar registros seleccionados usando procedimiento
if (isset($_POST['eliminar']) && isset($_POST['id'])) {
    $ids_a_eliminar = $_POST['id'];
    if (!empty($ids_a_eliminar)) {
        foreach ($ids_a_eliminar as $id_cliente) {
            $id_seguro = intval($id_cliente);
            $stmt = $conexion->prepare("CALL EliminarCliente(?)");
            $stmt->bind_param('i', $id_seguro);
            $stmt->execute();
            $stmt->close();
        }
        echo "<p>Clientes eliminados correctamente.</p>";
    }
}

// Lógica para el buscador
$where = "";
$busqueda = "";
if (isset($_GET['buscar'])) {
    $busqueda = $conexion->real_escape_string($_GET['buscar']);
    $where = "WHERE Nombre LIKE '%$busqueda%' OR Email LIKE '%$busqueda%' OR Ciudad LIKE '%$busqueda%'";
}

//Consulta para obtener los clientes
$sql = "SELECT * FROM Clientes $where";
$consulta = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Clientes</title>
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
    <h2>Eliminar Clientes</h2>

    <form method="get" action="eliminarClientes.php">
        <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por nombre, email o ciudad">
        <input type="submit" value="Buscar">
        <a href="eliminarClientes.php"><button type="button">Ver Todos</button></a>
        </form>
        <br>

    <form method="post" action="eliminarClientes.php">
        <table >
            <tr>
            <th><input type="checkbox" onClick="seleccionarTodos(this)"></th>
            <th>ID Cliente</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Ciudad</th>
            </tr>
            <?php
            if ($consulta && $consulta->num_rows > 0) {
                while ($columna = $consulta->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><input type=\"checkbox\" name=\"id[]\" value=\"" . $columna['ID_Cliente'] . "\"></td>";
                    echo "<td>" . $columna['ID_Cliente'] . "</td>";
                    echo "<td>" . $columna['Nombre'] . "</td>";
                    echo "<td>" . $columna['Email'] . "</td>";
                    echo "<td>" . $columna['Telefono'] . "</td>";
                    echo "<td>" . $columna['Ciudad'] . "</td>";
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
    <a href="mostrarClientes.php">Volver a lista de clientes</a> | <a href="adicionarClientes.php">Adicionar Nuevo Cliente</a>
</body>
</html>

<?php
$conexion->close();
?>