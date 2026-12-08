
<?php
include "db.php";

$username = "admin";
$password = "Admin@12345";

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO admins (username, password) VALUES (?, ?)"
);

mysqli_stmt_bind_param($stmt, "ss", $username, $hashedPassword);

if (mysqli_stmt_execute($stmt)) {
    echo "Administrator account created successfully!";
} else {
    echo "Error: " . htmlspecialchars(mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
?>
