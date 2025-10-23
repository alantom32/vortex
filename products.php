<?php
include('db_connect.php');
session_start();

// Add to cart functionality
if(isset($_POST['add_to_cart'])){
    $user_id = $_SESSION['user_id'] ?? 0; // Guest users won't work yet
    $product_id = $_POST['product_id'];
    $quantity = 1;

    // Check if product already in cart
    $check = "SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'";
    $result = $conn->query($check);

    if($result->num_rows > 0){
        $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$product_id'");
    } else {
        $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity')");
    }
    $message = "Product added to cart!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products</title>
<link rel="stylesheet" href="styles/style.css">
<style>
    body {
        background: #000;
        color: #00ff00;
        font-family: "Poppins", sans-serif;
        margin: 0;
        padding: 0;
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

    /* Products Grid */
    .products-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        padding: 40px;
    }

    .product {
        background: #0a0a0a;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        border: 1px solid #00ff00;
        box-shadow: 0 0 5px #00ff00, 0 0 15px #00ff00;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product:hover {
        transform: scale(1.05);
        box-shadow: 0 0 10px #00ff00, 0 0 20px #00ff00;
    }

    .product img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        box-shadow: 0 0 5px #00ff00;
    }

    .product h3, .product p {
        color: #00ff00;
        text-shadow: 0 0 2px #00ff00;
    }

    .product button {
        background: #00ff00;
        color: #000;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
        margin-top: 10px;
        box-shadow: 0 0 5px #00ff00, 0 0 10px #00ff00;
        transition: 0.3s;
    }

    .product button:hover {
        background: #0a0a0a;
        color: #00ff00;
        box-shadow: 0 0 8px #00ff00, 0 0 15px #00ff00;
    }

    /* Message */
    .message {
        text-align: center;
        color: #00ff00;
        text-shadow: 0 0 1px #00ff00;
        margin-top: 15px;
        font-weight: bold;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .products-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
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
    }

    @media (max-width: 600px) {
        .products-container {
            grid-template-columns: 1fr;
            padding: 20px;
            gap: 15px;
        }
    }
</style>
</head>
<body>

<header>
  <h1>Vortex Store</h1>
  <button class="menu-toggle">&#9776;</button>
  <nav class="nav-right">
    <a href="index.php">Home</a>
    <a href="cart.php">Cart</a>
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
  </nav>
</header>

<div class="products-container">
    <?php
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo "<div class='product'>";
            echo "<img src='images/".$row['image']."' alt='".$row['name']."'>";
            echo "<h3>".$row['name']."</h3>";
            echo "<p>".$row['description']."</p>";
            echo "<p>Price: $".$row['price']."</p>";
            echo "<form method='POST'>
                    <input type='hidden' name='product_id' value='".$row['id']."'>
                    <button type='submit' name='add_to_cart'>Add to Cart</button>
                  </form>";
            echo "</div>";
        }
    } else {
        echo "<p style='text-align:center;'>No products available!</p>";
    }
    ?>
</div>

<?php if(isset($message)) echo "<p class='message'>$message</p>"; ?>

<script>
const toggleBtn = document.querySelector('.menu-toggle');
const navMenu = document.querySelector('.nav-right');

toggleBtn.addEventListener('click', () => {
  navMenu.classList.toggle('active');
});
</script>

</body>
</html>
