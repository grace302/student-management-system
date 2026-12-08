<<?php
require_once "auth.php";
include "db.php";
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "SELECT * FROM students
        WHERE deleted_at IS NULL
        AND (full_name LIKE ? OR email LIKE ?)
        ORDER BY id ASC";

$stmt = mysqli_prepare($conn, $sql);

$searchTerm = "%" . $search . "%";

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $searchTerm,
    $searchTerm
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Student Management System</h1>

<h2>Search Students</h2>

<form method="GET" action="students.php">

    <input
        type="text"
        name="search"
        placeholder="Enter student name or email"
        value="<?php echo htmlspecialchars($search); ?>"
    >

    <button type="submit">Search</button>

    <a href="students.php">Clear Search</a>

</form>

<h2>Registered Students</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Year</th>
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
        <td>
            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
            <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
        </td>
    </tr>

    <?php } ?>

<?php } else { ?>

    <tr>
        <td colspan="5">No students found.</td>
    </tr>

<?php } ?>

</table>

<?php
mysqli_stmt_close($stmt);
?>

</body>
</html>
