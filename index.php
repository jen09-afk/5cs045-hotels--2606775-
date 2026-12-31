<?php
require "connect.php";
if ($_SERVER["REQUEST_METHOD"]==='POST'){
   $hotel_name = $_POST["hotel_name"];
   $price = $_POST["price"];

   $stmt = $pdo->prepare("INSERT INTO exam_hotels (hotel_name, price) VALUES (?,?)");
   $stmt->execute( [$hotel_name, $price] );

   header("Location:index.php");
   exit();
}
$stmt= $pdo->query ('SELECT * FROM exam_hotels ORDER BY hotel_name');
$hotel_name = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Hotels</h1>
<form method="POST">
  <label for="hotel_name">hotel_name:</label><br>
  <input type="text" id="hotel_name" name="hotel_nameme" >
  <br>
  <label for="price">price:</label><br>
  <input type="number" id="price" name="price" >
  <br>
  <label for="city_id">city_id</label><br>
  <input type="number" id="city_id" name="city_id" >
  
  <input type="Submit">
</form> 


<h2></h2>

<?php foreach ($hotel_name as $names): ?>
<div class="card">
    <p>
        Hotel id: <?= $names['hotel_id'] ?><br>
         Hotel Name: <?= $names['hotel_name'] ?><br>
        Price: <?= $names['price'] ?>
    </p>
<a href="edit.php?id=<?= $names['hotel_id'] ?>">Edit</a>
<a href="delete.php?id=<?= $names['hotel_id'] ?>">Delete</a>
</div>
<?php endforeach; ?>

</body>
</html>



