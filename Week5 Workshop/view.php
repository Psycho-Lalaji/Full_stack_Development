<?php
require 'header.php';

/* =========================
   REQUIRED CUSTOM FUNCTIONS
   ========================= */

// Format name (capitalize words)
function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

// Validate email format
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Clean skills string and return array
function cleanSkills($string) {
    $skillsArray = explode("|", $string);
    return array_map("trim", $skillsArray);
}

// Save student info (defined as required)
function saveStudent($name, $email, $skillsArray) {
    $skills = implode(" | ", $skillsArray);
    $data = "Name: $name, Email: $email, Skills: $skills" . PHP_EOL;
    file_put_contents("students.txt", $data, FILE_APPEND);
}

// Upload portfolio file (defined as required)
function uploadPortfolioFile($file) {
    $allowed = ["pdf", "jpg", "png"];
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return false;
    }

    $newName = "portfolio_" . time() . "." . $ext;
    return move_uploaded_file($file["tmp_name"], "uploads/" . $newName);
}
?>

<div class="container">
    <h2>View Students</h2>

<?php
$fileName = "students.txt";

if (!file_exists($fileName)) {
    echo "<p>No student records found.</p>";
} else {
    $file = fopen($fileName, "r");

    echo "<table border='1' cellpadding='8'>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Skills</th>
            </tr>";

    while (($line = fgets($file)) !== false) {

        // Remove newline
        $line = trim($line);

        // Split data
        $parts = explode(",", $line);

        $name   = str_replace("Name: ", "", $parts[0]);
        $email  = str_replace(" Email: ", "", $parts[1]);
        $skills = str_replace(" Skills: ", "", $parts[2]);

        // Use custom functions
        $name = formatName($name);

        if (!validateEmail($email)) {
            continue; // skip invalid email record
        }

        $skillsArray = cleanSkills($skills);

        echo "<tr>";
        echo "<td>" . htmlspecialchars($name) . "</td>";
        echo "<td>" . htmlspecialchars($email) . "</td>";
        echo "<td><ul>";

        foreach ($skillsArray as $skill) {
            echo "<li>" . htmlspecialchars($skill) . "</li>";
        }

        echo "</ul></td>";
        echo "</tr>";
    }

    echo "</table>";
    fclose($file);
}
?>
</div>

<?php
require 'footer.php';
?>
