<?php
include '../config/db.php';
include '../includes/header.php';

$data = $conn->query("SELECT * FROM eventos_academicos");
?>

<h2>Eventos</h2>
<a href="crear.php" class="btn btn-primary">Nuevo</a>

<table class="table">
<tr>
<th>ID</th>
<th>Titulo</th>
<th>Fecha</th>
<th>Modalidad</th>
<th>Cupo</th>
<th></th>
</tr>

<?php while($r=$data->fetch_assoc()){ ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['titulo_evento'] ?></td>
<td><?= $r['fecha_evento'] ?></td>
<td><?= $r['modalidad'] ?></td>
<td><?= $r['cupo_maximo'] ?></td>
<td>
<a href="leer.php?id=<?= $r['id'] ?>">Ver</a>
<a href="editar.php?id=<?= $r['id'] ?>">Editar</a>
<a href="eliminar.php?id=<?= $r['id'] ?>">Eliminar</a>
</td>
</tr>
<?php } ?>

</table>

<?php include '../includes/footer.php'; ?>