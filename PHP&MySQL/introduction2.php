<?php
$num1=10;
$num2=20;
$num1>$num2?
$a=10:$a=20;
echo $a;
?>


<!-- loop --> <br><br>
 <?php
for($i=0;$i<=12;$i+=4){
    echo $i."<br>";
}
?>


<!-- while loop --><br>
<?php
$i=10;
while($i>=-2){
    echo $i."<br>";
    $i-=4;
}
?>


<!-- do while loop --><br>
<?php
$i=17;
do{ 
    echo $i."<br>";
    $i-=3;
}while($i>=7);
?>


<!-- Array --> <br>
 <!-- for -->
 <?php
 $User=['RNC','CLH',12,45.67,false,true];
 for($i=0;$i<count($User);$i++){
    echo $User[$i]."<br>";
 }
 ?>

 <!-- foreach --> <br>
 <?php
 $User=['RNC','CLH',12,45.67,false,true];
 foreach($User as $value){
    echo $value."<br>";
 }
 ?>


<!-- Object array --> <br>
 <?php 
 $User=[
    [
        'id'=>101,
        'name'=>'RNC',
        'gender'=>'female',
    ],
    [
        'id'=>102,
        'name'=>'F16',
        'gender'=>'male'
    ],
    [
        'id'=>103,
        'name'=>'MWW',
        'gender'=>'male'
    ],
];
foreach($User as $value){
    echo "ID: ".$value['id'].'<br>';
    echo " Name: ".$value['name']."<br>";   
    echo "Gender: ".$value['gender']."<br>";
}   
?>
