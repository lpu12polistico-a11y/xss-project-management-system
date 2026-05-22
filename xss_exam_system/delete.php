<?php
require 'config.php';
checkLogin();

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM projects WHERE id = ?";
    $stmt = $conn->prepare($sql);

    $stmt->execute([$id]);

    header("Location: index.php?success=deleted");
    exit();
}
?>