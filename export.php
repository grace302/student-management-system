
<?php
require_once "auth.php";
include "db.php";

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=students.csv");

$output = fopen("php://output", "w");

// Add column headings
fputcsv($output, [
    "ID",
    "Full Name",
    "Email",
    "Course",
    "Year of Study"
]);

$sql = "SELECT id, full_name, email, course, year_of_study
        FROM students
        WHERE deleted_at IS NULL
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}

fclose($output);
exit;
?>
