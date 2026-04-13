<?php
include '../config/db.php';
include '../includes/header.php';

$id = $_GET['id'];
$evento = $conn->query("SELECT * FROM eventos_academicos WHERE id=$id")->fetch_assoc();
?>

<h2>Detalle Evento</h2>

<p>Titulo: <?= $evento['titulo_evento'] ?></p>
<p>Descripción: <?= $evento['descripcion'] ?></p>
<p>Fecha: <?= $evento['fecha_evento'] ?></p>
<p>Modalidad: <?= $evento['modalidad'] ?></p>
<p>Cupo: <?= $evento['cupo_maximo'] ?></p>

<?php include '../includes/footer.php'; ?>