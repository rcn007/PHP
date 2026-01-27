<!-- functions -->
 <?php
 //non-return function without parameters
 function myfunc(){
     echo "welcome to funtion", "<br>";
 }
 myfunc();
?>


<?php
//non-return function with parameters
myfunc();
function show($text){
    echo $text . "<br>";
}
show("hello php");


//return function with parameters
function sum(){
    $a=10;
    $b=10;
    return $a+$b;
}
echo sum() +178, '<br>';


//return function without parameters    
function sum1($a,$b){
   return $a+$b;
}
echo sum1(80,10);
?>