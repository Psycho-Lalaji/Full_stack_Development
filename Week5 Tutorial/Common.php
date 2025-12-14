<?php

$text = "Full Stack Development with PHP";


echo "String Length: " . strlen($text) . "<br>";


echo "Word Count: " . str_word_count($text) . "<br>";


echo "Reversed String: " . strrev($text) . "<br>";


echo "Position of 'PHP': " . strpos($text, "PHP") . "<br>";

echo "After Replacement: " . str_replace("PHP", "JavaScript", $text) . "<br>";

?>
