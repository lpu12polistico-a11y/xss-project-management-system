<?php
require 'config.php';
checkLogin();

$id = $_GET['id'];

$sql = "SELECT * FROM projects WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    die("Project not found.");
}

if (isset($_POST['update'])) {

    $project_name = trim($_POST['project_name']);
    $description  = trim($_POST['description']);

    $last_updated = date("Y-m-d H:i:s");

    $sql = "UPDATE projects
            SET project_name = ?, 
                description = ?, 
                last_updated = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $project_name,
        $description,
        $last_updated,
        $id
    ]);

    header("Location: index.php?success=updated");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Project</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
    padding:40px;
}

.container{
    max-width:600px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

input,
textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
}

textarea{
    height:120px;
    resize:none;
}

button{
    background:#3498db;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#2980b9;
}

.back{
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    color:#555;
}

</style>
</head>
<body>

<div class="container">

    <h2>Edit Project</h2>

    <form method="POST">

        <input 
            type="text"
            name="project_name"
            value="<?= cleanOutput($project['project_name']); ?>"
            required
        >

        <textarea
            name="description"
            required
        ><?= cleanOutput($project['description']); ?></textarea>

        <button type="submit" name="update">
            Update Project
        </button>

    </form>

    <a href="index.php" class="back">
        ← Back
    </a>

</div>

</body>
</html>