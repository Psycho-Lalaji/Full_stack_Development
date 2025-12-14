<?php


$fruits = "apple,banana,grape,orange";


$fruitArray = explode(",", $fruits);


echo "Fruits (line by line):<br>";
foreach ($fruitArray as $fruit) {
    echo $fruit . "<br>";
}

echo "<br>";


$joinedFruits = implode(" | ", $fruitArray);
echo "Joined Fruits: " . $joinedFruits;

?>
