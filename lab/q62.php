<?php
// Q62: Write a PHP code to open a file.
$f=fopen("q62.txt","r");

if($f) echo "File opened";

fclose($f);

echo "<br>";

echo "Program written and executed by Mayank Nirwan, 0231BCA058";
?>
