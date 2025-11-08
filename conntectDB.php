<?php 
 function contentDB(){
    $conn = mysqli_connect("localhost","root","", "lobise");
    return $conn;

 }
 

?>