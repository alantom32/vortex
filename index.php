<?php 
include('db_connect.php'); 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vortex</title>
  <link rel="stylesheet" href="styles/style.css">
  <style>
    /* 🔹 Running Text Bar */
    .running-text {
      background-color: #000;
      border-bottom: 2px solid #00ff00;
      overflow: hidden;
      white-space: nowrap;
      padding: 6px 0;
    }
    .running-text span {
      display: inline-block;
      color: #00ff00;
      font-weight: bold;
      font-size: 14px;
      padding-left: 100%;
      animation: scrollText 12s linear infinite;
      letter-spacing: 2px;
      text-shadow: 0 0 2px #00ff00, 0 0 5px #00ff00;
    }
    @keyframes scrollText {
      0% { transform: translateX(0); }
      100% { transform: translateX(-100%); }
    }

    /* Header */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      padding: 20px 30px;
      background-color: #000;
      color: #00ff00;
      text-shadow: 0 0 2px #00ff00, 0 0 5px #00ff00;
      position: relative;
    }
    header h1 {
      margin: 0;
      font-size: 1.8em;
      color: #00ff00;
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
    .menu-toggle {
      display: none;
      font-size: 1.8em;
      background: none;
      border: none;
      color: #00ff00;
      cursor: pointer;
    }

    /* Hero Section */
    .hero {
      padding: 40px 20px;
      text-align: center;
      background-color: #000;
    }
    .hero h2 {
      font-size: 2.5em;
      color: #00ff00;
      margin-bottom: 25px;
      text-shadow: 0 0 2px #00ff00, 0 0 5px #00ff00;
    }
    .hero .btn {
      padding: 12px 30px;
      font-size: 1.1em;
      background-color: #00ff00;
      color: #000;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
      box-shadow: 0 0 10px #00ff00, 0 0 20px #00ff00;
      transition: 0.3s;
      font-weight: bold;
    }
    .hero .btn:hover {
      background-color: #000;
      color: #00ff00;
      box-shadow: 0 0 12px #00ff00, 0 0 25px #00ff00;
    }

    /* Poster Slider (Main Section) */
    .poster-slider {
      position: relative;
      width: 600px;           /* ⬅️ increased width */
      height: 800px;          /* ⬅️ increased height */
      margin: 0 auto 40px auto;
      overflow: hidden;
      border-radius: 25px;
      background: radial-gradient(circle at center, #001a00 0%, #000 100%);
      box-shadow: 0 0 20px #00ff00, 0 0 40px #00ff00;
      padding: 25px;          /* ⬅️ thicker glowing border */
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .poster-slide {
      display: none;
      width: 100%;
      height: 100%;
      border-radius: 10px;
      object-fit: contain;
      transition: opacity 0.6s ease-in-out;
    }
    .poster-slide.active {
      display: block;
      opacity: 1;
    }

    /* 🖼 Poster image inside box */
    .poster-slider img {
      width: 250%;
      height: 250%;
      object-fit: contain;
      border-radius: 15px;
    }

    .poster-controls {
      position: absolute;
      top: 50%;
      width: 100%;
      display: flex;
      justify-content: space-between;
      transform: translateY(-50%);
      padding: 0 15px;
    }
    .poster-controls button {
      background-color: rgba(0, 0, 0, 0.7);
      color: #00ff00;
      border: none;
      padding: 12px 18px;
      cursor: pointer;
      border-radius: 50%;
      font-weight: bold;
      font-size: 18px;
      box-shadow: 0 0 8px #00ff00, 0 0 15px #00ff00;
      transition: 0.3s;
    }
    .poster-controls button:hover {
      background-color: #00ff00;
      color: #000;
    }

    /* About Section */
    .about {
      padding: 60px 20px;
      text-align: center;
      background-color: #000;
    }
    .about h2 {
      font-size: 2em;
      color: #00ff00;
      margin-bottom: 20px;
      text-shadow: 0 0 2px #00ff00, 0 0 5px #00ff00;
    }
    .about p {
      font-size: 1em;
      max-width: 600px;
      margin: 0 auto;
      color: #00ff00;
      line-height: 1.8;
    }

    /* Key Metrics Section */
    .key-metrics-section {
      background-color: #000;
      color: #00ff00;
      padding: 60px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .key-metrics-content {
      display: grid;
      grid-template-columns: 1fr;
      gap: 20px;
      max-width: 1200px;
      width: 100%;
    }
    @media (min-width: 769px) {
      .key-metrics-content {
        grid-template-columns: repeat(2, 1fr);
        grid-template-rows: auto auto;
      }
      .key-metric:nth-child(1) {
        grid-column: 1 / 2;
      }
      .key-metric:nth-child(2) {
        grid-column: 2 / 3;
        background-color: #00ff00;
        color: #000;
      }
      .metrics-row-2 {
        grid-column: 1 / 3;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
      }
    }

    .key-metric {
      background-color: #0a0a0a;
      color: #00ff00;
      padding: 25px;
      border-radius: 8px;
      text-align: center;
      border: 1px solid #00ff00;
      box-shadow: 0 0 8px #00ff00, 0 0 15px #00ff00;
      transition: 0.3s;
    }
    .key-metric:hover {
      background-color: #00ff00;
      color: #000;
      transform: scale(1.05);
    }
    .metric-value {
      font-size: 2.5em;
      font-weight: bold;
      margin-bottom: 5px;
    }
    .metric-description {
      font-size: 1em;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .why-choose-us {
      font-size: 3em;
      font-weight: 900;
      color: #00ff00;
      margin-bottom: 30px;
      text-align: left;
      line-height: 0.8;
      width: 100%;
      text-shadow: 0 0 2px #00ff00, 0 0 5px #00ff00;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .poster-slider {
        width: 90vw;
        height: 90vw;
      }
    }
  </style>
</head>
<body>

  <!-- Running Text -->
  <div class="running-text">
    <span>Vortex — Power • Performance • Passion • Fitness • Style</span>
  </div>

  <header>
    <h1>Vortex</h1>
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

  <section class="hero fade-in">
    <h2>Stay Fit, Stay Strong</h2>

    <!-- Poster Slider -->
    <div class="poster-slider">
      <?php
        $posters = $conn->query("SELECT * FROM posters");
        $first = true;
        while($poster = $posters->fetch_assoc()){
            echo '<img src="images/'.$poster['image_path'].'" alt="'.$poster['alt_text'].'" class="poster-slide'.($first?' active':'').'">';
            $first = false;
        }
      ?>
      <div class="poster-controls">
        <button id="prev">❮</button>
        <button id="next">❯</button>
      </div>
    </div>

    <a href="products.php" class="btn">Shop Now</a>
  </section>

  <section class="about fade-on-scroll">
    <h2>About Vortex</h2>
    <p>
      Welcome to <strong>Vortex Store</strong> — your ultimate destination for fitness and energy.
      From gym gear to supplements, we provide the tools you need to push your limits
      and conquer every workout with confidence.
    </p>
  </section>

  <section class="key-metrics-section">
    <div class="key-metrics-content">
      <div class="why-choose-us">
        WHY <br> CHOOSE <br> US
      </div>
      <div class="key-metric">
        <div class="metric-value">18 YEARS</div>
        <div class="metric-description">LEADING SPORTS NUTRITION SUPPLIER</div>
      </div>
      <div class="key-metric">
        <div class="metric-value">500K+</div>
        <div class="metric-description">HAPPY CUSTOMERS</div>
      </div>
      <div class="metrics-row-2">
        <div class="key-metric">
          <div class="metric-value">150+</div>
          <div class="metric-description">PRODUCTS</div>
        </div>
        <div class="key-metric">
          <div class="metric-value">100%</div>
          <div class="metric-description">GENUINE PRODUCTS</div>
        </div>
        <div class="key-metric">
          <div class="metric-value">FREE</div>
          <div class="metric-description">SHIPPING</div>
        </div>
      </div>
    </div>
  </section>

  <script>
    const toggleBtn = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.nav-right');
    toggleBtn.addEventListener('click', () => {
      navMenu.classList.toggle('active');
    });

    // Poster Slider JS
    const slides = document.querySelectorAll('.poster-slide');
    let currentSlide = 0;
    const showSlide = (index) => {
      slides.forEach((s, i) => s.classList.toggle('active', i === index));
    };
    document.getElementById('next').addEventListener('click', () => {
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    });
    document.getElementById('prev').addEventListener('click', () => {
      currentSlide = (currentSlide - 1 + slides.length) % slides.length;
      showSlide(currentSlide);
    });
    setInterval(() => {
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    }, 5000);
  </script>

  <script src="scripts/main.js"></script>
</body>
</html>
