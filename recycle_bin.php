
<?php
require_once "auth.php";
include "db.php";

$sql = "SELECT * FROM students
        WHERE deleted_at IS NOT NULL
        ORDER BY deleted_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recycle Bin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Deleted Students - Recycle Bin</h1>

<nav style="text-align:center; margin:25px;">
    <a href="index.php">Home</a>
    <a href="register.php">Register Student</a>
    <a href="students.php">View Students</a>
    <a href="recycle_bin.php">Recycle Bin</a>
</nav>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Year</th>
        <th>Deleted At</th>
        <th>Actions</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['course']); ?></td>
                <td><?php echo htmlspecialchars($row['year_of_study']); ?></td>
                <td><?php echo htmlspecialchars($row['deleted_at']); ?></td>
                <td>
    <a href="restore.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Restore this student?');">
       Restore
    </a>
    <a href="permanent_delete.php?id=<?php echo $row['id']; ?>"
   onclick="return confirm('Permanently delete this student? This cannot be undone.');">
   Permanently Delete
</a>

</td>
            </tr>
        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="7">No deleted students found.</td>
        </tr>

    <?php } ?>

</table>

</body>
</html>
