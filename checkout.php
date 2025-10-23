<?php
include('db_connect.php');
session_start();
$user_id = $_SESSION['user_id'] ?? 0;

// Fetch cart items
$cart_items = $conn->query("SELECT c.id as cart_id, p.*, c.quantity 
                            FROM cart c 
                            JOIN products p ON c.product_id=p.id 
                            WHERE c.user_id='$user_id'");

$total = 0;
if($cart_items->num_rows > 0){
    while($item = $cart_items->fetch_assoc()){
        $total += $item['price'] * $item['quantity'];
    }
}

// Insert into orders
if(isset($_POST['checkout'])){
    $conn->query("INSERT INTO orders (user_id, total_amount) VALUES ('$user_id','$total')");
    $order_id = $conn->insert_id;

    $cart_items = $conn->query("SELECT * FROM cart WHERE user_id='$user_id'");
    while($item = $cart_items->fetch_assoc()){
        $product = $conn->query("SELECT * FROM products WHERE id='".$item['product_id']."'")->fetch_assoc();
        $price = $product['price'];
        $quantity = $item['quantity'];
        $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) 
                      VALUES ('$order_id','".$item['product_id']."','$quantity','$price')");
    }
    // Clear cart
    $conn->query("DELETE FROM cart WHERE user_id='$user_id'");
    $message = "Order placed successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout</title>
<link rel="stylesheet" href="styles/style.css">
<style>
body {
  background-color: #000;
  color: #00ff22ce;
  font-family: "Poppins", sans-serif;
  margin: 0;
  padding: 20px;
}

.checkout-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  background: #111;
  max-width: 400px;
  margin: 60px auto;
  padding: 40px;
  border-radius: 12px;
  box-shadow: 0 0 15px #02c76b, 0 0 30px #02c76b;
  text-align: center;
}

h1 {
  color: #00ff88;
  margin-bottom: 20px;
}

p {
  font-size: 1.1em;
  margin-bottom: 20px;
}

button {
  background: #02c76b;
  color: #000;
  padding: 10px 25px;
  border: none;
  border-radius: 5px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #00cc6a;
  color: #fff;
  box-shadow: 0 0 8px #02c76b, 0 0 15px #02c76b;
}

.message {
  color: #00ff88;
  margin-top: 15px;
  font-weight: bold;
  text-shadow: 0 0 8px #02c76b;
}

/* ✅ Responsive for smaller screens */
@media (max-width: 600px) {
  .checkout-container {
    width: 90%;
    padding: 25px;
  }

  button {
    width: 100%;
    padding: 12px;
  }
}
</style>
</head>
<body>

<div class="checkout-container">
    <h1>Checkout</h1>
    <p>Total Amount: $<?php echo $total; ?></p>
    <form method="POST">
        <button type="submit" name="checkout">Place Order</button>
    </form>
    <?php if(isset($message)) echo "<div class='message'>$message</div>"; ?>
</div>

</body>
</html>
