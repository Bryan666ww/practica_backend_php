<?php
include '../config/db.php';
include '../includes/header.php';

$id = $_GET['id'];
$equipo = $conn->query("SELECT * FROM equipos_laboratorio WHERE id=$id")->fetch_assoc();
?>

<h2>Detalle Equipo</h2>

<p>Serie: <?= $equipo['numero_serie'] ?></p>
<p>Nombre: <?= $equipo['nombre_equipo'] ?></p>
<p>Tipo: <?= $equipo['tipo'] ?></p>
<p>Fecha: <?= $equipo['fecha_adquisicion'] ?></p>
<p>Estado: <?= $equipo['estado_operativo'] ? 'Activo' : 'Reparación' ?></p>

<?php include '../includes/footer.php'; ?>