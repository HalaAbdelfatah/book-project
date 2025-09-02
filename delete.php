<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
    $user_id = $_SESSION["user_id"];

    // جلب مسار الملف
    $res = $conn->query("SELECT file_path FROM books WHERE id=$id AND user_id=$user_id");
    if ($res->num_rows > 0) {
        $book = $res->fetch_assoc();
        if (file_exists($book["file_path"])) {
            unlink($book["file_path"]); // مسح الملف من السيرفر
        }
        $conn->query("DELETE FROM books WHERE id=$id AND user_id=$user_id");
    }
}
header("Location: books.php");
exit();
