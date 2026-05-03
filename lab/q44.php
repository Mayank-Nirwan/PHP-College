<?php
// Q44: WAP to demonstrate recursive function.
function f($n){
    if($n<=1)return 1;
    return $n*f($n-1);

}
echo f(5);

echo "<br>";

echo "Program written and executed by Mayank Nirwan, 0231BCA058";
?>
