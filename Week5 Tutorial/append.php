<?php
$fileName = "note.txt";


$file = fopen($fileName, "a");

if ($file) {
 
    fwrite($file, PHP_EOL . "Appended via PHP tutorial.");
    fclose($file);
} else {
    echo "Unable to open file for appending.";
}


$file = fopen($fileName, "r");

if ($file) {
    echo "<h3>Updated File Content:</h3>";
    while (!feof($file)) {
        echo fgets($file) . "<br>";
    }
    fclose($file);
} else {
    echo "Unable to open file for reading.";
}
?>
