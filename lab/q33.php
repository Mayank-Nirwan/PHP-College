<?php
// Q33: WAP to demonstrate variable scope.
$a=10;

function f(){
    global $a;
    echo $a;

}
f();

echo "<br>";

echo "Program written and executed by Mayank Nirwan, 0231BCA058";
?>
