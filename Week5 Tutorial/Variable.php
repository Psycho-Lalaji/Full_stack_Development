<?php

// 1. Global variable
$globalVar = "I am global";

echo "Outside function: $globalVar<br><br>";

// 2. Function WITHOUT using 'global' keyword
function testScope1() {
    echo "Inside testScope1: $globalVar<br>"; // This will NOT work (undefined variable)
}

testScope1();

echo "<br>";


function testScope2() {
    global $globalVar; 
    echo "Inside testScope2: $globalVar<br>";
}

testScope2();

?>
