<?php
try{
    $conn=mysqli_connect('localhost','root','','db_php_etec');
}
catch(Exception $e){
    echo $e->getMessage();
}
?>