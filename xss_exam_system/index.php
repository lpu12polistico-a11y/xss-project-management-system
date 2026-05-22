<?php
require 'config.php';
checkLogin();

// ================= ADD PROJECT =================
if (isset($_POST['add'])) {

    $project_name = trim($_POST['project_name']);
    $description  = trim($_POST['description']);

    if (!empty($project_name) && !empty($description)) {

        $added_by     = $_SESSION['username'];
        $last_updated = date("Y-m-d H:i:s");

        $sql = "INSERT INTO projects 
                (project_name, description, added_by, last_updated)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $project_name,
            $description,
            $added_by,
            $last_updated
        ]);

        header("Location: index.php?success=added");
        exit();
    }
}

// ================= FETCH PROJECTS =================
$sql = "SELECT * FROM projects ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Project Management System</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f6f9;
    padding:40px;
}

.container{
    max-width:1100px;
    margin:auto;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header h1{
    color:#2c3e50;
}

.logout-btn{
    text-decoration:none;
    background:#e74c3c;
    color:white;
    padding:10px 18px;
    border-radius:6px;
}

.logout-btn:hover{
    background:#c0392b;
}

.welcome{
    margin-bottom:20px;
    color:#555;
}

.card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
    margin-bottom:30px;
}

.card h2{
    margin-bottom:20px;
    color:#34495e;
}

input,
textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
    outline:none;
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

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

table th{
    background:#2c3e50;
    color:white;
    padding:15px;
    text-align:left;
}

table td{
    padding:15px;
    border-bottom:1px solid #eee;
}

table tr:hover{
    background:#f9f9f9;
}

.edit-btn{
    color:#3498db;
    text-decoration:none;
    font-weight:bold;
}

.delete-btn{
    color:#e74c3c;
    text-decoration:none;
    font-weight:bold;
}

.success{
    background:#2ecc71;
    color:white;
    padding:14px;
    border-radius:6px;
    margin-bottom:20px;
}

</style>
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">

        <h1>Project Management System</h1>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>

    </div>

    <!-- USER -->
    <div class="welcome">
        Logged in as:
        <strong>
            <?= cleanOutput($_SESSION['username']); ?>
        </strong>
    </div>

    <!-- SUCCESS MESSAGES -->
    <?php if(isset($_GET['success'])): ?>

        <?php if($_GET['success'] == "added"): ?>
            <div class="success">
                Project added successfully!
            </div>
        <?php endif; ?>

        <?php if($_GET['success'] == "updated"): ?>
            <div class="success">
                Project updated successfully!
            </div>
        <?php endif; ?>

        <?php if($_GET['success'] == "deleted"): ?>
            <div class="success">
                Project deleted successfully!
            </div>
        <?php endif; ?>

    <?php endif; ?>

    <!-- ADD PROJECT -->
    <div class="card">

        <h2>Add New Project</h2>

        <form method="POST">

            <input 
                type="text"
                name="project_name"
                placeholder="Enter Project Name"
                required
            >

            <textarea
                name="description"
                placeholder="Enter Project Description"
                required
            ></textarea>

            <button type="submit" name="add">
                Add Project
            </button>

        </form>

    </div>

    <!-- TABLE -->
    <h2 style="margin-bottom:15px; color:#34495e;">
        Project Records
    </h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Project Name</th>
            <th>Description</th>
            <th>Added By</th>
            <th>Last Updated</th>
            <th>Actions</th>
        </tr>

        <?php if(count($projects) > 0): ?>

            <?php foreach($projects as $project): ?>

            <tr>

                <td>
                    <?= cleanOutput($project['id']); ?>
                </td>

                <td>
                    <?= cleanOutput($project['project_name']); ?>
                </td>

                <td>
                    <?= cleanOutput($project['description']); ?>
                </td>

                <td>
                    <?= cleanOutput($project['added_by']); ?>
                </td>

                <td>
                    <?= cleanOutput($project['last_updated']); ?>
                </td>

                <td>

                    <a 
                        href="edit.php?id=<?= $project['id']; ?>"
                        class="edit-btn"
                    >
                        Edit
                    </a>

                    |

                    <a 
                        href="delete.php?id=<?= $project['id']; ?>"
                        class="delete-btn"
                        onclick="return confirm('Are you sure you want to delete this project?')"
                    >
                        Delete
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>

                <td colspan="6" style="text-align:center;">
                    No project records found.
                </td>

            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>