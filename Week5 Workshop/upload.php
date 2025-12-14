<?php
include 'header.php';

$error = $success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Check if file is selected
        if (!isset($_FILES["portfolio"]) || $_FILES["portfolio"]["error"] != 0) {
            throw new Exception("Please select a file to upload.");
        }

        $file = $_FILES["portfolio"];

        // Allowed file types
        $allowedTypes = ["pdf", "jpg", "jpeg", "png"];

        // Get file info using string functions
        $fileName = $file["name"];
        $fileSize = $file["size"];
        $fileTmp  = $file["tmp_name"];

        // Extract extension
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Validate file type
        if (!in_array($fileExt, $allowedTypes)) {
            throw new Exception("Only PDF, JPG, and PNG files are allowed.");
        }

        // Validate file size (2MB)
        if ($fileSize > 2 * 1024 * 1024) {
            throw new Exception("File size must be less than 2MB.");
        }

        // Check uploads directory
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            throw new Exception("Upload directory does not exist.");
        }

        // Rename file using string functions
        $newFileName = "portfolio_" . time() . "." . $fileExt;
        $destination = $uploadDir . $newFileName;

        // Move file
        if (!move_uploaded_file($fileTmp, $destination)) {
            throw new Exception("Failed to upload file.");
        }

        $success = "File uploaded successfully!";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<div class="container">
    <h2>Upload Portfolio File</h2>

    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color:green;"><?php echo $success; ?></p>
    <?php endif; ?>

    <!-- Upload Form -->
    <form method="post" enctype="multipart/form-data">
        <label>Select Portfolio File:</label><br><br>
        <input type="file" name="portfolio" required><br><br>
        <input type="submit" value="Upload File">
    </form>
</div>

<?php
include 'footer.php';
?>
