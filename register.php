
<?php
require_once "auth.php";

include "db.php";

if (isset($_POST['register'])) {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $year = (int) $_POST['year_of_study'];

    $sql = "INSERT INTO students
            (full_name, email, course, year_of_study)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssi",
        $full_name,
        $email,
        $course,
        $year
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<p>Student registered successfully!</p>";
    } else {
        echo "<p>Error: " . htmlspecialchars(
            mysqli_stmt_error($stmt)
        ) . "</p>";
    }

    mysqli_stmt_close($stmt);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>Student Registration Form</h1>

    <form action="register.php" method="POST">

        <label>Full Name:</label><br>
        <input type="text" name="full_name" required>
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Course:</label><br>
        <input type="text" name="course" required>
        <br><br>

        <label>Year of Study:</label><br>
        <input type="number" name="year_of_study"
               min="1" required>
        <br><br>

        <button type="submit" name="register">
            Register Student
        </button>

    </form>

</body>
</html>
