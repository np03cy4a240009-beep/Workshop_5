<?php include 'includes/header.php'; ?>

<h3>Student List</h3>

<?php
if (file_exists('students.txt')) {
    $students = file('students.txt');

    foreach ($students as $student) {
        list($name, $email, $skills) = explode('|', trim($student));
        $skillsArray = explode(',', $skills);

        echo "<p>";
        echo "<strong>Name:</strong> " . htmlspecialchars($name) . "<br>";
        echo "<strong>Email:</strong> " . htmlspecialchars($email) . "<br>";
        echo "<strong>Skills:</strong> " . htmlspecialchars(implode(', ', $skillsArray));
        echo "</p><hr>";
    }
} else {
    echo "<p>No students found.</p>";
}
?>

<?php include 'includes/footer.php'; ?>
