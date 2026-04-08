<?php 
$con=new mysqli('localhost','root','','db_6_7');
if(isset($_POST['save'])){
   $name=$_POST['name'];
   $price=$_POST['price'];
   $qty=$_POST['qty'];
   $profile=rand(1,1000).'-'.$_FILES['thumbnail']['name'];
   $tmp_name=$_FILES['thumbnail']['tmp_name'];
   $path='.//Image/'.$profile;
   move_uploaded_file($tmp_name,$path);
   $total=round($qty*$price,2);
   $discount='';
   if($total >=1 && $total<=10){
    $discount=5;
   }elseif($total >10 && $total<=20){
     $discount=10;
   }elseif($total >20 && $total<=30){
      $discount=11;
   }elseif($total >30 && $total<=40){
      $discount=12;
   }elseif($total >40 && $total<=50){
      $discount=15;
   }else{
      $discount=20;
   }
   $payment=$total-($total*$discount)/100;
   global $con;
   $sql="INSERT INTO `tbl_product`( `name`, `price`, `qty`, `total`, `discount`, `payment`, `thumbnail`)
    VALUES ('$name','$price','$qty','$total','$discount','$payment','$profile')";
   $con->query($sql);
}
function user_Product(){
    global $con;
    $sql="SELECT * FROM tbl_product";
    $result=$con->query($sql);
    while($row=$result->fetch_assoc()){
      echo'
      <tr>
                   <td>'.$row['product_id'].'</td>
                   <td>'.$row['name'].'</td>
                   <td>'.$row['price'].'</td>
                   <td>'.$row['qty'].'</td>
                   <td>'.$row['total'].'</td>
                   <td>'.$row['discount'].'</td>
                   <td>'.$row['payment'].'</td>
                    <td>
                  <img src="./Image/'.$row['thumbnail'].'" alt="" width="50px" height="50px">
                   </td>
                     <td>
                    <button type="submit" class="btn btn-primary" id="btnEdit">Edit</button>
                    <button type="btn" name="btndelete"  class="btn btn-danger openDelete" data-bs-toggle="modal" data-bs-target="#exampleModal">Delete</button>
                   </td>
                   
                  </tr>
               ';
}
}
if(isset($_POST['btnDelete'])){
   function deleteProduct(){
   global $con;
    $id=$_POST['id'];
    $sql="DELETE FROM `tbl_product` WHERE `product_id`=$id";
    $con->query($sql);
   }
   deleteProduct();
}
if(isset($_POST['btnEdit'])){
date_default_timezone_set('Asia/Phnom_penh');
global $con;
$hide_id=$_POST['hide_id'];
$name=$_POST['name'];
$price=$_POST['price'];
$qty=$_POST['qty'];
$hide_image=$_POST['hide_image'];
$thumbnail=$_FILES['thumbnail']['name'];
$update_profile= date('YmdHis');
$total= round($price*$qty,2);
$discount='';
if($total >=1 && $total<=10){
   $discount=5;
  }elseif($total >10 && $total<=20){
    $discount=10;
  }elseif($total >20 && $total<=30){
     $discount=11;
  }elseif($total >30 && $total<=40){
     $discount=12;
  }elseif($total >40 && $total<=50){
     $discount=15;
  }else{
     $discount=20;
  }
  $payment=round($total-($total*$discount)/100,2);
  if(!empty($thumbnail)){
   $thumbnail=rand(1,1000).'-'.$thumbnail;
   $tmp_name=$_FILES['thumbnail']['tmp_name'];
   $path='./Image/'.$thumbnail;
   move_uploaded_file($tmp_name,$path);

}else{
   $thumbnail=$hide_image;
}
$sql="UPDATE `tbl_product` SET `name`='$name',`price`='$price',`qty`='$qty',`total`='$total',`discount`='$discount',`payment`='$payment',`thumbnail`='$thumbnail',`update_at`='$update_profile' WHERE `product_id`='$hide_id'";
$con->query($sql);
}  

?>