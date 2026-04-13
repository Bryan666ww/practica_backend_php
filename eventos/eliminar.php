<?php
include '../config/db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM eventos_academicos WHERE id=$id");

header("Location: index.php");