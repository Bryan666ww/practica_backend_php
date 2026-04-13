<?php
include '../config/db.php';

if(isset($_POST['crear'])){
    $titulo = $_POST['titulo_evento'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha_evento'];
    $modalidad = $_POST['modalidad'];
    $cupo = $_POST['cupo_maximo'];

    $sql = "INSERT INTO eventos_academicos(titulo_evento,descripcion,fecha_evento,modalidad,cupo_maximo)
            VALUES('$titulo','$descripcion','$fecha','$modalidad','$cupo')";

    $conn->query($sql);
    header("Location: index.php");
}

include '../includes/header.php';
?>

<h2>Crear Evento</h2>

<form method="POST">
    <input type="text" name="titulo_evento" placeholder="Titulo"><br>
    <textarea name="descripcion"></textarea><br>

    <input type="datetime-local" name="fecha_evento"><br>

    <select name="modalidad">
        <option>Presencial</option>
        <option>Virtual</option>
        <option>Híbrido</option>
    </select><br>

    <input type="number" name="cupo_maximo"><br>

    <button name="crear">Guardar</button>
</form>

<?php include '../includes/footer.php'; ?>