<?php
include 'includes/header.php';
require 'functions.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $fileName = uploadPortfolioFile($_FILES['portfolio']);
        $message = "File uploaded successfully: " . $fileName;
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<h3>Upload Portfolio File</h3>
<p><?php echo htmlspecialchars($message); ?></p>

<form method="post" enctype="multipart/form-data">
    Select file:
    <input type="file" name="portfolio" required>

    <button type="submit">Upload</button>
</form>

<?php include 'includes/footer.php'; ?>
