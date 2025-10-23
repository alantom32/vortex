<?php
session_start();
session_destroy();
include('db_connect.php');
session_start();

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($query);

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            if($user['is_admin'] == 1){
                $_SESSION['is_admin'] = 1;
            }

            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Vortex</title>
<link rel="stylesheet" href="styles/style.css">
<style>
/* Green & Black Neon Theme - Login Page */
body { 
    background: #000; 
    color: #00ff00; 
    font-family: "Poppins", sans-serif; 
    margin: 0;
    padding: 0;
    text-shadow: 0 0 1px #00ff00;
}

/* Header */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    padding: 20px 30px;
    background: #000;
    color: #00ff00;
    box-shadow: 0 0 5px #00ff00, 0 0 10px #00ff00;
}

header h1 {
    margin: 0;
    color: #00ff00;
    text-shadow: 0 0 2px #00ff00, 0 0 5px #00ff00;
}

nav.nav-right a {
    color: #00ff00;
    text-decoration: none;
    font-weight: bold;
    margin-left: 15px;
    text-shadow: 0 0 1px #00ff00;
    transition: 0.3s;
}
nav.nav-right a:hover {
    color: #fff;
    text-shadow: 0 0 5px #00ff00, 0 0 10px #00ff00;
}

/* Menu Toggle */
.menu-toggle {
    display: none;
    font-size: 1.8em;
    background: none;
    border: none;
    color: #00ff00;
    cursor: pointer;
}

/* Login Form */
.auth-container { 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    height: 80vh; 
    flex-direction: column; 
    padding: 20px;
}

.auth-form { 
    background: #0a0a0a; 
    padding: 40px; 
    border-radius: 10px; 
    border: 2px solid #00ff00;
    box-shadow: 0 0 5px #00ff00, 0 0 15px #00ff00; 
    width: 350px; 
    max-width: 90%;
    text-align: center; 
}

.auth-form input { 
    width: 100%; 
    padding: 12px; 
    margin: 10px 0; 
    border-radius: 5px; 
    border: 1px solid #00ff00;
    background: #000; 
    color: #00ff00; 
    font-size: 1rem;
}

.auth-form button { 
    background: #00ff00; 
    color: #000; 
    padding: 12px 20px; 
    border: none; 
    border-radius: 5px; 
    font-weight: bold; 
    cursor: pointer; 
    transition: 0.3s; 
    width: 100%;
    box-shadow: 0 0 5px #00ff00, 0 0 15px #00ff00;
}
.auth-form button:hover { 
    background: #0a0a0a; 
    color: #00ff00; 
    box-shadow: 0 0 8px #00ff00, 0 0 15px #00ff00; 
}

.auth-form a { 
    color: #00ff00; 
    text-decoration: none; 
}
.auth-form a:hover { 
    text-shadow: 0 0 5px #00ff00; 
}

.error-msg { 
    color: red; 
    margin-top: 10px; 
}

/* Responsive Navigation */
@media (max-width: 768px) {
    header { flex-direction: column; align-items: flex-start; }
    .menu-toggle { display: block; position: absolute; right: 25px; top: 25px; }
    nav.nav-right { display: none; flex-direction: column; width: 100%; background: #000; border-top: 1px solid #00ff00; margin-top: 10px; padding-top: 10px; }
    nav.nav-right a { padding: 10px 20px; border-bottom: 1px solid #00ff00; width: 100%; }
    nav.nav-right.active { display: flex; }
    .auth-form { width: 90%; padding: 25px; }
}

@media (max-width: 480px) {
    .auth-container { height: auto; padding: 40px 10px; }
    .auth-form { width: 100%; padding: 20px; }
    .auth-form input, .auth-form button { font-size: 0.95rem; padding: 10px; }
}
</style>
</head>
<body>

<!-- Header -->
<header>
  <h1>Vortex Store</h1>
  <button class="menu-toggle">&#9776;</button>
  <nav class="nav-right">
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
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

<!-- Login Section -->
<div class="auth-container">
    <h2>Login</h2>
    <form class="auth-form" method="POST">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
        <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>
        <p style="margin-top:15px;">Don't have an account? <a href="register.php">Register</a></p>
    </form>
</div>

<script>
  // Toggle menu for mobile view
  const toggleBtn = document.querySelector('.menu-toggle');
  const navMenu = document.querySelector('.nav-right');

  toggleBtn.addEventListener('click', () => {
    navMenu.classList.toggle('active');
  });
</script>

</body>
</html>
