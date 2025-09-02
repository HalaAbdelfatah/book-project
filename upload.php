<?php
session_start();
include "db.php";
include "header.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $file = $_FILES["book"];

    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir);

    $target_file = $target_dir . basename($file["name"]);
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        $user_id = $_SESSION["user_id"];
        $sql = "INSERT INTO books (user_id, title, file_path) VALUES ('$user_id', '$title', '$target_file')";
        $conn->query($sql);
        echo "<div class='alert alert-success'>Book uploaded successfully. <a href='books.php'>View Books</a></div>";
    } else {
        echo "<div class='alert alert-danger'>Error uploading file.</div>";
    }
}
?>

<h2 class="mb-4">Upload Book</h2>
<form method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow rounded">
  <div class="mb-3">
    <label class="form-label">Book Title</label>
    <input type="text" name="title" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Choose PDF File</label>
    <input type="file" name="book" accept=".pdf" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-success">Upload</button>
</form>

<?php include "footer.php"; ?>
