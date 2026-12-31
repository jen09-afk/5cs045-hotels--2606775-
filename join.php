<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_hotels (hotel_name, price) VALUES (?, ?)');
    $stmt->execute([$_POST['hotel_name'], $_POST['price']]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Hotel</title>
</head>
<body>
    <h1>Add Hotel</h1>

    <form method="post">
        <label>hotel_name: <input type="text" name="hotel_name" required></label>
        <label>Price: <input type="number" name="price" required></label>
        <button type="submit">Add</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>