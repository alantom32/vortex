<?php
include('db_connect.php');
session_start();
$user_id = $_SESSION['user_id'] ?? 0;

// Remove product from cart
if(isset($_POST['remove'])){
    $cart_id = $_POST['cart_id'];
    $conn->query("DELETE FROM cart WHERE id='$cart_id'");
}

// Update product quantity
if(isset($_POST['update_qty'])){
    $cart_id = $_POST['cart_id'];
    $current_qty = (int)$_POST['quantity'];

    if($_POST['update_qty'] == 'inc'){
        $new_qty = $current_qty + 1;
        $conn->query("UPDATE cart SET quantity='$new_qty' WHERE id='$cart_id'");
    } elseif($_POST['update_qty'] == 'dec'){
        $new_qty = $current_qty - 1;
        if($new_qty > 0){
            $conn->query("UPDATE cart SET quantity='$new_qty' WHERE id='$cart_id'");
        } else {
            $conn->query("DELETE FROM cart WHERE id='$cart_id'");
        }
    }
    header("Location: cart.php");
    exit();
}

// Clear all cart items
if(isset($_POST['clear_cart'])){
    $conn->query("DELETE FROM cart WHERE user_id='$user_id'");
    exit;
}

// Fetch cart items
$cart_items = $conn->query("SELECT c.id as cart_id, p.*, c.quantity 
                            FROM cart c 
                            JOIN products p ON c.product_id=p.id 
                            WHERE c.user_id='$user_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart</title>
<link rel="stylesheet" href="styles/style.css">
<style>
/* Green & Black Neon Theme - Cart Page */
body {
    background: #000;
    color: #00ff00;
    font-family: "Poppins", sans-serif;
    margin: 0;
    padding: 20px;
    text-shadow: 0 0 1px #00ff00;
}

/* 🔹 Header & Navigation */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    padding: 20px 30px;
    background-color: #000;
    color: #00ff00;
    box-shadow: 0 0 5px #00ff00, 0 0 10px #00ff00;
    text-shadow: 0 0 2px #00ff00, 0 0 5px #00ff00;
    position: relative;
}

header h1 {
    margin: 0;
    font-size: 1.8em;
    color: #00ff00;
    text-shadow: 0 0 2px #00ff00, 0 0 5px #00ff00;
}

nav.nav-right {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

nav.nav-right a {
    color: #00ff00;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
    text-shadow: 0 0 2px #00ff00;
}

nav.nav-right a:hover {
    color: #fff;
    text-shadow: 0 0 5px #00ff00;
}

/* Mobile menu button */
.menu-toggle {
    display: none;
    font-size: 1.8em;
    background: none;
    border: none;
    color: #00ff00;
    cursor: pointer;
    text-shadow: 0 0 2px #00ff00;
}

/* Page Title */
h1.page-title {
    text-align: center;
    color: #00ff00;
    text-shadow: 0 0 2px #00ff00, 0 0 5px #00ff00;
    margin-bottom: 20px;
}

/* Cart Table */
.cart-table {
    width: 100%;
    border-collapse: collapse;
    background: #0a0a0a;
    box-shadow: 0 0 5px #00ff00, 0 0 15px #00ff00;
    border-radius: 10px;
    margin-bottom: 20px;
}
.cart-table th, .cart-table td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #00ff00;
}
.cart-table th {
    background: #00ff00;
    color: #000;
}
.cart-table td button, .qty-btn {
    background: #00ff00;
    color: #000;
    border: none;
    padding: 5px 10px;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    margin: 0 2px;
    box-shadow: 0 0 3px #00ff00, 0 0 8px #00ff00;
}
.cart-table td button:hover, .qty-btn:hover {
    background: #0a0a0a;
    color: #00ff00;
    box-shadow: 0 0 5px #00ff00, 0 0 15px #00ff00;
}

.quantity-input {
    width: 40px;
    text-align: center;
    background: #000;
    color: #00ff00;
    border: 1px solid #00ff00;
    border-radius: 5px;
}

/* Checkout Summary */
.checkout-summary {
    max-width: 400px;
    margin: 20px auto;
    padding: 20px;
    background: #0a0a0a;
    border: 2px solid #00ff00;
    border-radius: 10px;
    box-shadow: 0 0 5px #00ff00, 0 0 15px #00ff00;
}
.checkout-summary h3 {
    color: #00ff00;
    text-align: center;
    margin-bottom: 15px;
    text-shadow: 0 0 2px #00ff00, 0 0 8px #00ff00;
}
.checkout-summary select {
    width: 100%;
    padding: 8px;
    margin: 10px 0;
    border-radius: 5px;
    border: none;
    background: #000;
    color: #00ff00;
}
.checkout-summary button {
    width: 100%;
    background: #00ff00;
    color: #000;
    padding: 10px;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    margin-top: 10px;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 0 3px #00ff00, 0 0 10px #00ff00;
}
.checkout-summary button:hover {
    background: #0a0a0a;
    color: #00ff00;
    box-shadow: 0 0 5px #00ff00, 0 0 15px #00ff00;
}

/* Empty Cart */
p {
    text-align: center;
    color: #00ff00;
    text-shadow: 0 0 1px #00ff00;
}

/* Responsive */
@media (max-width:768px){
    header {
        flex-direction: column;
        align-items: flex-start;
    }

    .menu-toggle {
        display: block;
        position: absolute;
        right: 25px;
        top: 25px;
    }

    nav.nav-right {
        display: none;
        flex-direction: column;
        width: 100%;
        background-color: #000;
        border-top: 1px solid #00ff00;
        margin-top: 10px;
        padding-top: 10px;
    }

    nav.nav-right a {
        padding: 10px 20px;
        border-bottom: 1px solid #00ff00;
        width: 100%;
    }

    nav.nav-right.active {
        display: flex;
    }

    .cart-table, .cart-table thead, .cart-table tbody, .cart-table th, .cart-table td, .cart-table tr { display:block; width:100%; }
    .cart-table thead { display:none; }
    .cart-table tr { margin-bottom:15px; background:#0a0a0a; border:1px solid #00ff00; border-radius:10px; padding:10px; }
    .cart-table td { text-align:left; padding:10px; border:none; position:relative; }
    .cart-table td::before { content:attr(data-label); font-weight:bold; color:#00ff00; display:block; margin-bottom:5px; }
    .checkout-summary { width: 100%; padding: 15px; }
}

/* Button Style for links like "Go to Products" */
.btn {
    display: inline-block;
    background: #00ff00;
    color: #000;
    padding: 10px 20px;
    border-radius: 5px;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
    box-shadow: 0 0 3px #00ff00, 0 0 10px #00ff00;
}

.btn:hover {
    background: #0a0a0a;
    color: #00ff00;
    box-shadow: 0 0 5px #00ff00, 0 0 15px #00ff00;
}
</style>
</head>
<body>

<header>
  <h1>Vortex Store</h1>
  <button class="menu-toggle">&#9776;</button>
  <nav class="nav-right">
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <?php
      if(isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1){
          echo '<a href="add_product.php">Add Product</a>';
      }

      if(isset($_SESSION['user_id'])){
          echo '<a href="logout.php">Logout</a>';
      } else {
          echo '<a href="login.php">Login</a>';
      }
    ?>
    <a href="cart.php">Cart</a>
  </nav>
</header>

<h1 class="page-title">Your Cart</h1>
<?php
$total = 0;
if($cart_items->num_rows > 0){
    echo "<div class='cart-container'>";
    echo "<table class='cart-table'>";
    echo "<thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Action</th></tr></thead><tbody>";
    while($item = $cart_items->fetch_assoc()){
        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;
        echo "<tr>
                <td data-label='Product'>".$item['name']."</td>
                <td data-label='Qty'>
                    <form method='POST' style='display:inline-block;'>
                        <input type='hidden' name='cart_id' value='".$item['cart_id']."'>
                        <button type='submit' name='update_qty' value='dec'>-</button>
                        <input type='text' name='quantity' value='".$item['quantity']."' class='quantity-input' readonly>
                        <button type='submit' name='update_qty' value='inc'>+</button>
                    </form>
                </td>
                <td data-label='Price'>$".$subtotal."</td>
                <td data-label='Action'>
                    <form method='POST'>
                        <input type='hidden' name='cart_id' value='".$item['cart_id']."'>
                        <button type='submit' name='remove'>Remove</button>
                    </form>
                </td>
              </tr>";
    }
    echo "<tr><td colspan='2'><strong>Total</strong></td><td colspan='2'><strong>$".$total."</strong></td></tr>";
    echo "</tbody></table>";
    echo "</div>";

    echo "<div class='checkout-summary'>";
    echo "<h3>Checkout Summary</h3>";
    echo "<p>Total Items: <strong>".$cart_items->num_rows."</strong></p>";
    echo "<p>Total Amount: <strong>$".$total."</strong></p>";
    echo "<form id='checkout-form'>";
    echo "<label>Payment Method:</label><br>";
    echo "<select name='payment'>";
    echo "<option value='cod'>Cash on Delivery</option>";
    echo "<option value='card'>Credit/Debit Card</option>";
    echo "<option value='upi'>UPI</option>";
    echo "</select>";
    echo "<button type='submit'>Place Order</button>";
    echo "</form>";
    echo "</div>";
} else {
    echo "<p>Your cart is empty!</p>";
    echo "<div style='text-align:center; margin-top:20px;'>
            <a href='products.php' class='btn'>Go to Products</a>
          </div>";
}
?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const checkoutForm = document.getElementById('checkout-form');
    if(checkoutForm){
        checkoutForm.addEventListener('submit', (e) => {
            e.preventDefault();
            fetch('cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'clear_cart=1'
            })
            .then(() => {
                alert("Order placed successfully! Your cart has been cleared.");
                window.location.href = "products.php";
            });
        });
    }
});
</script>

</body>
</html>
