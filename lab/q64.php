<?php
// Q64: Write a PHP code to demonstrate writing data into a file.
$f=fopen("q64.txt","w");

fwrite($f,"Hello File");

fclose($f);

echo "Data written";

echo "<br>";

echo "Program written and executed by Mayank Nirwan, 0231BCA058";
?>
