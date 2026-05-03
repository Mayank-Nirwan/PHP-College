<?php
// Q63: Write a PHP code to demonstrate reading of data from file using fgets().
$f=fopen("q63.txt","r");

echo fgets($f);

fclose($f);

echo "<br>";

echo "Program written and executed by Mayank Nirwan, 0231BCA058";
?>
