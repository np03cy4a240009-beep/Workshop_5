<?php
include 'includes/header.php';
require 'functions.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = formatName($_POST['name']);
        $email = $_POST['email'];
        $skillsString = $_POST['skills'];

        if (empty($name) || empty($email) || empty($skillsString)) {
            throw new Exception("All fields are required.");
        }

        if (!validateEmail($email)) {
            throw new Exception("Invalid email address.");
        }

        $skillsArray = cleanSkills($skillsString);
        saveStudent($name, $email, $skillsArray);

        $message = "Student saved successfully.";
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<h3>Add Student</h3>
<p><?php echo htmlspecialchars($message); ?></p>

<form method="post">
    Name:
    <input type="text" name="name" required>

    Email:
    <input type="email" name="email" required>

    Skills (comma separated):
    <input type="text" name="skills" required>

    <button type="submit">Save Student</button>
    <a href="index.php" class="btn">Home</a>
</form>

<?php include 'includes/footer.php'; ?>
