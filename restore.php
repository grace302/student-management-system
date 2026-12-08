
<?php
require_once "auth.php";
include "db.php";

if (!isset($_GET['id'])) {
    die("Student ID is missing.");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "UPDATE students SET deleted_at = NULL WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: recycle_bin.php");
    exit;
} else {
    echo "Restore failed: " . htmlspecialchars(mysqli_stmt_error($stmt));
}
?>
