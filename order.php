<?php
include 'db.php';

$product = $_GET['product'];
$price = $_GET['price'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $quantity = $_POST['quantity'];
    $total = $price * $quantity;

    $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, product_name, quantity) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $name, $phone, $address, $product, $quantity);
    $stmt->execute();

    // Redirect to confirm page
    header("Location: confirm.php?name=$name&product=$product&qty=$quantity&total=$total");
    exit;
}
?>

<h2>Order: <?php echo $product; ?></h2>
<form method="post">
  Name: <input type="text" name="name" required><br>
  Phone: <input type="text" name="phone" required><br>
  Address: <textarea name="address" required></textarea><br>
  Quantity: <input type="number" name="quantity" value="1" min="1"><br>
  <input type="submit" value="Place Order">
</form>
