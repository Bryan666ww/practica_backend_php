<?php
include '../config/db.php';
include '../includes/header.php';

$resultado = $conn->query("SELECT * FROM equipos_laboratorio");
?>

<h2>Equipos</h2>
<a href="crear.php" class="btn btn-primary">Añadir Nuevo</a>

<table class="table mt-3">
<tr>
    <th>ID</th>
    <th>Serie</th>
    <th>Nombre</th>
    <th>Tipo</th>
    <th>Fecha</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php while($fila = $resultado->fetch_assoc()) { ?>
<tr>
    <td><?= $fila['id'] ?></td>
    <td><?= $fila['numero_serie'] ?></td>
    <td><?= $fila['nombre_equipo'] ?></td>
    <td><?= $fila['tipo'] ?></td>
    <td><?= $fila['fecha_adquisicion'] ?></td>
    <td><?= $fila['estado_operativo'] ? 'Activo' : 'Reparación' ?></td>
    <td>
        <a href="editar.php?id=<?= $fila['id'] ?>" class="btn btn-warning">Editar</a>
        <a href="eliminar.php?id=<?= $fila['id'] ?>" class="btn btn-danger">Eliminar</a>
    </td>
</tr>
<?php } ?>

</table>

<?php include '../includes/footer.php'; ?>