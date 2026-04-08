<?php 
$con=new mysqli('localhost','root','','db_6_7');
  if(isset($_POST['btndelete'])){
    $id=$_GET['id'];
    $sql="DELETE FROM `tbl_product` WHERE `product_id`=$id";
    $con->query($sql);
   
  }
  header('location: ./index.php');
?>