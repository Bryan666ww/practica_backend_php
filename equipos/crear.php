<?php
include '../config/db.php';

if(isset($_POST['crear'])){
    $numero_serie = $_POST['numero_serie'];
    $nombre_equipo = $_POST['nombre_equipo'];
    $tipo = $_POST['tipo'];
    $fecha_adquisicion = $_POST['fecha_adquisicion'];
    $estado_operativo = $_POST['estado_operativo'];

    $sql = "INSERT INTO equipos_laboratorio(numero_serie,nombre_equipo,tipo,fecha_adquisicion,estado_operativo)
            VALUES('$numero_serie','$nombre_equipo','$tipo','$fecha_adquisicion','$estado_operativo')";

    $conn->query($sql);
    header("Location: index.php");
}
include '../includes/header.php';
?>

<h2>Crear Equipo</h2>

<form method="POST">
    <input type="text" name="numero_serie" placeholder="Serie"><br>
    <input type="text" name="nombre_equipo" placeholder="Nombre"><br>

    <select name="tipo">
        <option>Computadora</option>
        <option>Proyector</option>
        <option>Servidor</option>
        <option>Redes</option>
    </select><br>

    <input type="date" name="fecha_adquisicion"><br>

    <select name="estado_operativo">
        <option value="1">Activo</option>
        <option value="0">Reparación</option>
    </select><br>

    <button name="crear">Guardar</button>
</form>

<?php include '../includes/footer.php'; ?>