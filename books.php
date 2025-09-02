<?php
session_start();
require "db.php";

// لو المستخدم مش عامل لوجين
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// استرجاع كل الكتب
$result = $conn->query("SELECT * FROM books WHERE user_id = " . $_SESSION["user_id"]);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Books</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2 class="mb-3">📚 My Books</h2>

<?php

if (isset($_GET["msg"])) {
    echo "<div class='alert alert-success'>" . htmlspecialchars($_GET["msg"]) . "</div>";
}
?>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Title</th>
            <th>File</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row["title"]) ?></td>
            <td><a href="<?= htmlspecialchars($row["file_path"]) ?>" target="_blank">Open File</a></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete this book?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<a href="upload.php" class="btn btn-primary">➕ Upload New Book</a>
<a href="logout.php" class="btn btn-secondary">Logout</a>

</body>
</html>
