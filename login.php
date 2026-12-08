
<?php
session_start();
include "db.php";

$error = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM admins WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);

   if ($admin && password_verify($password, $admin['password'])) {

    session_regenerate_id(true);

    $_SESSION['admin_id'] = $admin['id'];
        mysqli_stmt_close($stmt);

        header("Location: index.php");
        exit;

    } else {
        $error = "Incorrect username or password!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>STUDENT MANAGEMENT SYSTEM</h1>

<div style="background:white; padding:30px;
            max-width:400px; margin:40px auto;
            border-radius:10px;">

    <h2 style="text-align:center;">Administrator Login</h2>

    <p style="color:red; text-align:center;">
        <?php echo htmlspecialchars($error); ?>
    </p>

    <form method="POST">

        <label>Username</label><br>
        <input type="text" name="username"
               placeholder="Enter username" required
               style="width:100%;"><br><br>

        <label>Password</label><br>
        <input type="password" name="password"
               placeholder="Enter password" required
               style="width:100%;"><br><br>

        <button type="submit" name="login"
                style="width:100%;">
            Login
        </button>

    </form>

</div>

</body>
</html>
