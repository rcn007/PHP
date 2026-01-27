<?php 
include 'connection.php';
if(isset($_POST['btnupdate'])){ 
    $id=$_POST['id'];
    $name=$_POST['product_name'];
    $qty=$_POST['qty'];
    $price=$_POST['price'];
    $total=$_POST['total'];
    $image=$_POST['image'];
    $update="UPDATE tbl_product SET name='$name',  
    $result=$conn->query($update);
    if($result){
        header('location: table.php');
    }
}


