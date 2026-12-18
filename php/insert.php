<?php
include('config.php');
session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: index.php");
}

if(isset($_POST['add']))
{
  $pid = intval($_POST['proid']);
  $fname = $_SESSION['username'];
  $quantity = isset($_POST['qty']) ? $_POST['qty'] : '1';
  $price = isset($_POST['price']) ? $_POST['price'] : '0';

  $sql2 = mysqli_query($conn,"SELECT * FROM farmer WHERE username='$fname'");
  $row = mysqli_fetch_array($sql2);
  $fid = $row["farmerid"];

  $check = mysqli_query($conn,"SELECT * FROM myshop WHERE prodid='$pid' AND farmerid='$fid'");
  if(mysqli_num_rows($check) > 0){
    $sql1 = "UPDATE myshop SET quantity='$quantity', price='$price' WHERE prodid='$pid' AND farmerid='$fid'";
  } else {
    $sql1 = "INSERT INTO myshop (prodid, farmerid, quantity, price) VALUES('$pid','$fid','$quantity','$price')";
  }
  
  mysqli_query($conn,$sql1);
  
  if(mysqli_error($conn))
    echo("Errorcode: " . mysqli_errno($conn));
  else
    header("Location: myshop.php");
}
?>