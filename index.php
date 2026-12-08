<?php
require_once "auth.php";
include "db.php";


$totalQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
$total = mysqli_fetch_assoc($totalQuery)['total'];


$activeQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students WHERE deleted_at IS NULL");
$active = mysqli_fetch_assoc($activeQuery)['total'];


$deletedQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students WHERE deleted_at IS NOT NULL");
$deleted = mysqli_fetch_assoc($deletedQuery)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>STUDENT MANAGEMENT SYSTEM</h1>
    <p style="text-align:center;">
    Welcome <?php echo htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?>
</p>

    
<nav style="text-align:center; margin:25px;">
    <a href="index.php">Home</a>
    <a href="register.php">Register Student</a>
    <a href="students.php">View Students</a>
    <a href="recycle_bin.php">Recycle Bin</a>
    <a href="logout.php">Logout</a>
    <a href="profile.php">Profile</a>
    <a href="export.php">Export Students</a>
</nav>

<div style="display:flex; justify-content:center; 
            gap:20px; flex-wrap:wrap; margin:30px;">

    <div style="background:#6c757d; color:grey; 
                padding:25px; width:220px; 
                text-align:center; border-radius:10px;">
        <h2>Total Students</h2>
        <h1><?php echo $total; ?></h1>
    </div>

    <div style="background:#198754; color:white; 
                padding:25px; width:220px; 
                text-align:center; border-radius:10px;">
        <h2>Active Students</h2>
        <h1><?php echo $active; ?></h1>
    </div>

    <div style="background:#dc3545; color:white; 
                padding:25px; width:220px; 
                text-align:center; border-radius:10px;">
        <h2>Deleted Students</h2>
        <h1><?php echo $deleted; ?></h1>
    </div>

</div>

    <div style="background:white; padding:35px; 
                text-align:center; border-radius:10px;">

        <h2>Welcome to Our Student Management System!</h2>

        <p>
            This system helps you manage student information
            quickly, easily and securely.
        </p>

        <h3>What can you do?</h3>

        <p>Register new students into the database.</p>
        <p>View and search registered students.</p>
        <p>Update student information.</p>
        <p>Delete student records.</p>

        <br>

        <a href="register.php">
            <button>Register a Student</button>
        </a>

        <a href="students.php">
            <button>View Students</button>
        </a>

    </div>

    <p style="text-align:center; margin-top:30px;">
        Student Management System | 2026
    </p>

</body>
</html>
