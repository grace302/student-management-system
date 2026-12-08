
<?php
require_once "auth.php";
include "db.php";

if (!isset($_GET['id'])) {
    die("Student ID is missing.");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM students WHERE id = ? AND deleted_at IS NOT NULL"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: recycle_bin.php");
    exit;
} else {
    echo "Delete failed: " . htmlspecialchars(mysqli_stmt_error($stmt));
}
?>
