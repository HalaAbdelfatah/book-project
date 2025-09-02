<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$id = (int) $_GET["id"];
$user_id = $_SESSION["user_id"];

$res = $conn->query("SELECT * FROM books WHERE id=$id AND user_id=$user_id");
if ($res->num_rows === 0) {
    die("Book not found.");
}
$book = $res->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"];
    $stmt = $conn->prepare("UPDATE books SET title=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sii", $title, $id, $user_id);
    $stmt->execute();
    header("Location: books.php");
    exit();
}
?>

<h2>Edit Book</h2>
<form method="POST">
    <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
    <button type="submit">Update</button>
</form>
<a href="books.php">Back</a>
