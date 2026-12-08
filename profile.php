
<?php
require_once "auth.php";
include "db.php";

$admin_id = $_SESSION['admin_id'];
$message = "";
$error = "";

if (isset($_POST['change_password'])) {

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT password FROM admins WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $admin_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!password_verify($current, $admin['password'])) {
        $error = "Current password is incorrect.";

    } elseif (strlen($new) < 8) {
        $error = "New password must have at least 8 characters.";

    } elseif ($new !== $confirm) {
        $error = "New passwords do not match.";

    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE admins SET password = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $hashed, $admin_id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Password changed successfully!";
        } else {
            $error = "Unable to change password.";
        }

        mysqli_stmt_close($stmt);
    }
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT username FROM admins WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $admin_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Administrator Profile</h1>

<div style="background:white; padding:30px;
max-width:450px; margin:30px auto; border-radius:10px;">

    <h2>Account Information</h2>

    <p><strong>Username:</strong>
    <?php echo htmlspecialchars($admin['username']); ?></p>

    <p><strong>Account Type:</strong> Administrator</p>

    <hr>

    <h2>Change Password</h2>

    <p style="color:green;">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <p style="color:red;">
        <?php echo htmlspecialchars($error); ?>
    </p>

    <form method="POST">

        Current Password:<br>
        <input type="password" name="current_password" required
        style="width:100%;"><br><br>

        New Password:<br>
        <input type="password" name="new_password"
        minlength="8" required style="width:100%;"><br><br>

        Confirm New Password:<br>
        <input type="password" name="confirm_password"
        minlength="8" required style="width:100%;"><br><br>

        <button type="submit" name="change_password">
            Change Password
        </button>

    </form>

    <p><a href="index.php">Back to Dashboard</a></p>

</div>

</body>
</html>
