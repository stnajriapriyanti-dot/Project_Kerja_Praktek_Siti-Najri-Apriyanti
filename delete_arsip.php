<?php
require "config.php";
cekLogin();

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM arsip WHERE id_arsip = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: search_arsip.php");
exit();
?>
