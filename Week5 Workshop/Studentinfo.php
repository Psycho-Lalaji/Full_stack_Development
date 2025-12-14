<?php
include 'header.php';

$name = $email = $skills = "";
$error = $success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // 1️⃣ Get & trim input values (string functions)
        $name   = trim($_POST["name"]);
        $email  = trim($_POST["email"]);
        $skills = trim($_POST["skills"]);

        // 2️⃣ Validation
        if (empty($name) || empty($email) || empty($skills)) {
            throw new Exception("All fields are required.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format.");
        }

        // 3️⃣ Convert skills string into array
        $skillsArray = explode(",", $skills);

        // Clean each skill
        $skillsArray = array_map("trim", $skillsArray);

        // Convert array back to string for saving
        $skillsFormatted = implode(" | ", $skillsArray);

        // 4️⃣ Save data into students.txt
        $data = "Name: $name, Email: $email, Skills: $skillsFormatted" . PHP_EOL;

        $file = fopen("students.txt", "a");
        if (!$file) {
            throw new Exception("Unable to open file.");
        }

        fwrite($file, $data);
        fclose($file);

        $success = "Student information saved successfully!";
    } catch (Exception $e) {
        // 5️⃣ Error handling with try/catch
        $error = $e->getMessage();
    }
}
?>

<div class="container">
    <h2>Add Student Information</h2>

    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color:green;"><?php echo $success; ?></p>
    <?php endif; ?>

    <!-- 1️⃣ Student Form -->
    <form method="post" action="">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>"><br><br>

        <label>Email:</label><br>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>"><br><br>

        <label>Skills (comma-separated):</label><br>
        <input type="text" name="skills" value="<?php echo htmlspecialchars($skills); ?>"><br><br>

        <input type="submit" value="Save Student">
    </form>
</div>

<?php
include 'footer.php';
?>
