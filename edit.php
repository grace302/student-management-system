
<?php
require_once "auth.php";
include "db.php";

if (!isset($_GET['id'])) {
    die("Student ID is missing.");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM students WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$student) {
    die("Student not found.");
}

if (isset($_POST['update'])) {

    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $year = (int) $_POST['year_of_study'];

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE students
         SET full_name=?, email=?, course=?, year_of_study=?
         WHERE id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $name,
        $email,
        $course,
        $year,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: students.php");
        exit;
    } else {
        echo "Update failed: " . htmlspecialchars(mysqli_stmt_error($stmt));
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Edit Student Information</h1>

<form method="POST">

    Full Name:<br>
    <input type="text" name="full_name"
    value="<?php echo htmlspecialchars($student['full_name']); ?>"
    required><br><br>

    Email:<br>
    <input type="email" name="email"
    value="<?php echo htmlspecialchars($student['email']); ?>"
    required><br><br>

    Course:<br>
    <input type="text" name="course"
    value="<?php echo htmlspecialchars($student['course']); ?>"
    required><br><br>

    Year of Study:<br>
    <input type="number" name="year_of_study"
    min="1"
    value="<?php echo htmlspecialchars($student['year_of_study']); ?>"
    required><br><br>

    <button type="submit" name="update">
        Update Student
    </button>

</form>

</body>
</html>
