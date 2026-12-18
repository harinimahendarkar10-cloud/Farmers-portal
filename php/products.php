<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('config.php');
session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: index.php");
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
      *{ font-family: 'Poppins', sans-serif; }
      table {
        border-collapse: collapse;
        border-radius: 1em;
        overflow: hidden;
        padding: 20px;
        width: 110%;
        text-indent: 20px;
        background-color: #f5f5f5;
      }
      th{
        height: 50px;
        width: 150px;
        background-color: #28a745;
        color: #fff;
      }
      tr:hover {background-color:#dbdbdb;}
      .back {
        margin: 20px;
        background-color: white !important;
        border-color: white !important;
      }
    </style>
    <title>Products</title>
  </head>
  <body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="back btn btn-primary" href="welcomefarmer.php" role="button"><img src="https://img.icons8.com/android/24/000000/back.png"/></a>
    <a class="navbar-brand" href="#"><img src="../assets/Logokrishi.png"/></a>
    <a class="navbar-brand" href="#">Farmer</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="welcomefarmer.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="#"><img src="https://img.icons8.com/metro/26/ffffff/user-male.png"> <?php echo " ". $_SESSION['username']?></a></li>
      </ul>
    </div>
  </nav>
  <div class="container mt-4">
    <h3><b>Currently available Products</b></h3>
    <hr>
    <?php $results = mysqli_query($conn, "SELECT * from product");?>
    <table class="table-striped">
      <thead>
        <tr>
          <th>Product id</th>
          <th>Image</th>
          <th>Name</th>
          <th>Type</th>
          <th>Quantity (in kgs)</th>
          <th>Rate(per kg)</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php while($row = mysqli_fetch_array($results)){
        $img = "../assets/".$row['prodname'].".png";
      ?>
      <tr>
        <form method="POST" action="insert.php">
          <input name="proid" type="hidden" value="<?php echo $row['prodid'];?>">
          <td><?php echo $row['prodid'];?></td>
          <td><img src="<?php echo $img;?>" width="60%" height="30%"></td>
          <td><?php echo $row['prodname'];?></td>
          <td><?php echo $row['prodtype'];?></td>
          <td><input type="text" name="qty" placeholder="Enter qty"></td>
          <td><input type="text" name="price" placeholder="Enter price"></td>
          <td><button type="submit" class="btn btn-success" name="add" value="1">Add to Shop</button></td>
        </form>
      </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
  </body>
</html>