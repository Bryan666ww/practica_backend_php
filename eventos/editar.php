<?php
include '../config/db.php';

$id = $_GET['id'];
$evento = $conn->query("SELECT * FROM eventos_academicos WHERE id=$id")->fetch_assoc();

if(isset($_POST['actualizar'])){
    $titulo = $_POST['titulo_evento'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha_evento'];
    $modalidad = $_POST['modalidad'];
    $cupo = $_POST['cupo_maximo'];

    $sql = "UPDATE eventos_academicos SET
            titulo_evento='$titulo',
            descripcion='$descripcion',
            fecha_evento='$fecha',
            modalidad='$modalidad',
            cupo_maximo='$cupo'
            WHERE id=$id";

    $conn->query($sql);
    header("Location: index.php");
}

include '../includes/header.php';
?>

<h2>Editar Evento</h2>

<form method="POST">
    <input type="text" name="titulo_evento" value="<?= $evento['titulo_evento'] ?>"><br>
    <textarea name="descripcion"><?= $evento['descripcion'] ?></textarea><br>

    <input type="datetime-local" name="fecha_evento" value="<?= $evento['fecha_evento'] ?>"><br>

    <select name="modalidad">
        <option <?= $evento['modalidad']=='Presencial'?'selected':'' ?>>Presencial</option>
        <option <?= $evento['modalidad']=='Virtual'?'selected':'' ?>>Virtual</option>
        <option <?= $evento['modalidad']=='Híbrido'?'selected':'' ?>>Híbrido</option>
    </select><br>

    <input type="number" name="cupo_maximo" value="<?= $evento['cupo_maximo'] ?>"><br>

    <button name="actualizar">Actualizar</button>
</form>

<?php include '../includes/footer.php'; ?>