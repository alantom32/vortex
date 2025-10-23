<?php
session_start();
include('db_connect.php');

// Only admin can access
if(!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_product'])){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // Handle image upload
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $image_folder = "images/" . $image_name;

    if(move_uploaded_file($image_tmp, $image_folder)){
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $name, $description, $price, $image_name);

        if($stmt->execute()){
            $message = "Product added successfully!";
        } else {
            $error = "Database error!";
        }
        $stmt->close();
    } else {
        $error = "Failed to upload image!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product</title>
<link rel="stylesheet" href="styles/style.css">
<style>
body {
  background: #000;
  color: #00ff22ce;
  font-family: "Poppins", sans-serif;
  margin: 0;
  padding: 0;
}

.admin-container {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 90vh;
  padding: 20px;
}

.admin-form {
  background: #111;
  padding: 40px;
  border-radius: 10px;
  width: 400px;
  max-width: 90%;
  text-align: center;
  box-shadow: 0 0 15px #02c76b, 0 0 30px #02c76b;
}

.admin-form h2 {
  color: #00ff99;
  margin-bottom: 15px;
}

.admin-form input,
.admin-form textarea {
  width: 90%;
  padding: 10px;
  margin: 10px 0;
  border-radius: 5px;
  border: none;
  background: #000;
  color: #00ff22ce;
  font-size: 1em;
}

.admin-form button {
  background: #02c76b;
  color: #000;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
  font-size: 1em;
}

.admin-form button:hover {
  background: #00cc6a;
  color: #fff;
  box-shadow: 0 0 8px #02c76b, 0 0 15px #02c76b;
}

.message {
  color: #00ff22ce;
  margin-top: 10px;
}

.error-msg {
  color: red;
  margin-top: 10px;
}

/* 📱 Responsive adjustments */
@media (max-width: 600px) {
  .admin-form {
    width: 100%;
    padding: 25px 15px;
  }

  .admin-form input,
  .admin-form textarea {
    width: 100%;
    font-size: 0.95em;
  }

  .admin-form button {
    width: 100%;
    font-size: 1em;
  }

  .admin-container {
    height: auto;
    padding: 40px 20px;
  }
}
</style>
</head>
<body>
<div class="admin-container">
  <form class="admin-form" method="POST" enctype="multipart/form-data">
    <h2>Add Product</h2>
    <input type="text" name="name" placeholder="Product Name" required><br>
    <textarea name="description" placeholder="Product Description" required></textarea><br>
    <input type="number" name="price" placeholder="Price" step="0.01" required><br>
    <input type="file" name="image" accept="image/*" required><br>
    <button type="submit" name="add_product">Add Product</button>
    <?php
    if(isset($message)) echo "<div class='message'>$message</div>";
    if(isset($error)) echo "<div class='error-msg'>$error</div>";
    ?>
  </form>
</div>
</body>
</html>
