<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_hotel SET title = ?, price = ? WHERE hotel_id = ?');
    $stmt->execute([$_POST['hotel_name'], $_POST['price'], $_POST['hotel_id']]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM exam_hotels WHERE hotel_id = ?');
$stmt->execute([$_GET['id'] ?? 0]);
$book = $stmt->fetch();

if (!$book) {
    exit('Hotel not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Hotel</title>
</head>
<body>
    <h1>Edit Hotel</h1>

    <form method="post"> 
        <input type="hidden" name="hotel_ID" value="<?= htmlspecialchars($names['hotel_id']) ?>">
        <label>hotel_name: <input type="text" name="hotel_name" value="<?= htmlspecialchars($names['hotel_name']) ?>" required></label>
        <label>Price: <input type="number" name="price" value="<?= htmlspecialchars($names['price']) ?>" required></label>
        <button type="submit">Save</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>