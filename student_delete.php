<?php
include "db.php";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];
    $sql = "DELETE FROM students WHERE id = $id";
    mysqli_query($conn, $sql);
}

header("Location: index.php");
exit;
?>