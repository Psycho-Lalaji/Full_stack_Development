<?php


$file = fopen("note.txt", "r");


echo "Reading file line by line:<br>";

while (!feof($file)) {
    $line = fgets($file);
    echo $line . "<br>";
}


fclose($file);

?>
