<?php
$pro_name='hot pot';
$code=1;
$price=5.00;
$qty=10;
$total=$price*$qty;
if($total>=1 && $total<10){
    $dis=10;
    echo'you give 10% Discount';
}
else if($total>=10 && $total<20){
    $dis=20;
   
}
else if($total>=20 && $total<30){
    $dis=30;
   
}
else if($total>=30 && $total<40){
    $dis=40;
    
}
else if($total>=40 && $total<50){
    $dis=50;
    
}
else if($total>=50 && $total<60){
    $dis=60;
    
}
else{
    $dis=70;
    echo'you give 70% Discount';
}
$payment=$total-($total*$dis/100);
echo'name:'.$pro_name. '<br>';
echo'code:'.$code. '<br>';
echo'price:'.$price. '<br>';
echo'qty:'.$qty. '<br>';
echo'total:'.$total. '<br>';
echo'discount:'.$dis. '<br>';
echo'payment:'.$payment. '<br>';
?>

