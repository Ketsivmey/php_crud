<?php 
$con=new mysqli('localhost','root','','db_tes');
if(isset($_POST['btnsubmit'])){
  $name=$_POST['username'];
  $qty=$_POST['qty'];
  $price=$_POST['price'];
  $image=rand(1,1000).'-'.$_FILES['image']['name'];
  $tmp_name=$_FILES['image']['tmp_name'];
  $path='../Image/'.$image;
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
  $sql="INSERT INTO `tbl_pduct`( `name`, `qty`, `price`, `total`, `discount`, `payment`, `image`) 
  VALUES ('$name','$qty','$price','$total','$discount','$payment','$image')";
  $con->query($sql);
}
function InsertData(){
    global $con;
    $sql="SELECT * FROM `tbl_pduct`";
    $result=$con->query($sql);
    while($row=$result->fetch_assoc()){
        echo'
         <tr>
                <td>'.$row['pro_id'].'</td>
                <td>'.$row['name'].'</td>
                <td>'.$row['qty'].'</td>
                <td>'.$row['price'].'</td>
                <td>'.$row['total'].'</td>
                <td>'.$row['discount'].'</td>
                <td>'.$row['payment'].'</td>
                <td>
                 <img src="../Image/'.$row['image'].'" alt="" width="50px" height="50px"></td>
                <td>
                    <button type="submit" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#staticBackdrop" id="delete">Delete</button>
                    <button type="submit" class="btn btn-success" id="edit">Edit</button>
                </td>
            </tr>
        
        ';
    }
}
if(isset($_POST['btndelete'])){
  function DeleteData(){
    global $con;
    $id=$_POST['id'];
    $sql="DELETE FROM `tbl_pduct` WHERE pro_id='$id'";
    $con->query($sql);
  }
  DeleteData();
}
if(isset($_POST['btnedit'])){
  date_default_timezone_set('Asia/Phnom_penh');
  global $con;
    $hid_id=$_POST['h_id'];
    $name=$_POST['username'];
    $qty=$_POST['qty'];
    $price=$_POST['price'];
    $hid_image=$_POST['hid_img'];
    $Image=$_FILES['image']['name'];
    $updete_img=date('YmdHis');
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
      if(!empty($Image)){
        $Image=rand(1,1000).'-'.$Image;
        $tmp_name=$_FILES['image']['tmp_name'];
        $path='../Image/'.$Image;
        move_uploaded_file($tmp_name,$path);

      }else{
        $Image=$hid_image;
      } 
      $sql="UPDATE `tbl_pduct` SET `name`='$name',`qty`='$qty',`price`='$price',`total`='$total',`discount`='$discount',`payment`='$payment',`image`='$Image',`update_at`='$updete_img' WHERE pro_id='$hid_id'";
       $con->query($sql);

}



?>