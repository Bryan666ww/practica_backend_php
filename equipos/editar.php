<?php
include '../config/db.php';

$id = $_GET['id'];
$equipo = $conn->query("SELECT * FROM equipos_laboratorio WHERE id=$id")->fetch_assoc();

if(isset($_POST['actualizar'])){
    $numero_serie = $_POST['numero_serie'];
    $nombre_equipo = $_POST['nombre_equipo'];
    $tipo = $_POST['tipo'];
    $fecha_adquisicion = $_POST['fecha_adquisicion'];
    $estado_operativo = $_POST['estado_operativo'];

    $sql = "UPDATE equipos_laboratorio SET
            numero_serie='$numero_serie',
            nombre_equipo='$nombre_equipo',
            tipo='$tipo',
            fecha_adquisicion='$fecha_adquisicion',
            estado_operativo='$estado_operativo'
            WHERE id=$id";

    $conn->query($sql);
    header("Location: index.php");
}

include '../includes/header.php';
?>

<h2>Editar Equipo</h2>

<form method="POST">
    <input type="text" name="numero_serie" value="<?= $equipo['numero_serie'] ?>"><br>
    <input type="text" name="nombre_equipo" value="<?= $equipo['nombre_equipo'] ?>"><br>

    <select name="tipo">
        <option <?= $equipo['tipo']=='Computadora'?'selected':'' ?>>Computadora</option>
        <option <?= $equipo['tipo']=='Proyector'?'selected':'' ?>>Proyector</option>
        <option <?= $equipo['tipo']=='Servidor'?'selected':'' ?>>Servidor</option>
        <option <?= $equipo['tipo']=='Redes'?'selected':'' ?>>Redes</option>
    </select><br>

    <input type="date" name="fecha_adquisicion" value="<?= $equipo['fecha_adquisicion'] ?>"><br>

    <select name="estado_operativo">
        <option value="1" <?= $equipo['estado_operativo']?'selected':'' ?>>Activo</option>
        <option value="0" <?= !$equipo['estado_operativo']?'selected':'' ?>>Reparación</option>
    </select><br>

    <button name="actualizar">Actualizar</button>
</form>

<?php include '../includes/footer.php'; ?>