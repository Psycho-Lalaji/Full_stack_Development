<?php

$userInput = "<script>alert('hack');</script> Welcome";


$safeOutput = htmlspecialchars($userInput);

echo "Original Input: $userInput <br>";
echo "Safe Output: $safeOutput <br><br>";


$textWithSpaces = "  Hello World  ";

echo "Before trim: '" . $textWithSpaces . "'<br>";
echo "After trim: '" . trim($textWithSpaces) . "'<br>";

?>
