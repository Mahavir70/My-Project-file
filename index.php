<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <title>TechCart - Home</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
    body { background-color: #f8f9fb; color: #333; display: flex; flex-direction: row; min-height: 100vh; }
    .sidebar { width: 200px; background: #fff; border-right: 1px solid #ddd; padding: 40px; }
    .sidebar h2 { font-size: 20px; margin-bottom: 20px; }
    .sidebar button { width: 100%; padding: 10px; margin-bottom: 10px; background: #0077cc; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
    .sidebar button:hover { background: #005fa3; }
    .main-content { flex: 1; padding: 20px; }
    .slider { width: 100%; height: 300px; overflow: hidden; border-radius: 10px; margin-bottom: 30px; }
    .slides { display: flex; width: 300%; animation: slide 100s infinite; }
    .slides img { width: 100%; height: 300px; object-fit: cover; }
    @keyframes slide { 0% { transform: translateX(0%); } 33% { transform: translateX(-100%); } 66% { transform: translateX(-200%); } 100% { transform: translateX(0%); } }
    header { background: #fff; padding: 20px 0; text-align: center; border-bottom: 1px solid #ddd; }
    header h1 { font-size: 36px; margin-bottom: 10px; color: #222; }
    header p { font-size: 18px; color: #666; }
    .username { color: #0077cc; font-weight: bold; }
    .quick-links { margin: 20px 0; text-align: center; }
    .quick-links a { margin: 5px; text-decoration: none; color: #333; font-weight: bold; padding: 8px 16px; border: 1px solid #ccc; border-radius: 4px; background: #f0f0f0; transition: 0.3s; }
    .quick-links a:hover { background: #0077cc; color: #fff; }
    .section { margin: 20px 0; }
    .section h2 { font-size: 24px; margin-bottom: 10px; border-bottom: 2px solid #0077cc; display: inline-block; }
    .products { display: flex; flex-wrap: wrap; gap: 20px; }
    .product-card { width: 200px; background: #fff; padding: 15px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
    .product-card img { width: 100%; height: 180px; object-fit: cover; border-radius: 8px; }
    .product-card h4 { margin: 10px 0 5px; }
    .product-card p { color: #0077cc; font-weight: bold; }
    footer { margin-top: 30px; text-align: center; color: #999; font-size: 14px; }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Categories</h2>
    <button onclick="location.href='products.html'">Mobiles</button>
    <button onclick="location.href='leptops.html'">Laptops</button>
  </div>

  <div class="main-content">
    <header>
      <h1>Welcome to TechCart 
        <?php
        if (isset($_SESSION['user_name'])) {
            echo "<span class='username'>(" . htmlspecialchars($_SESSION['user_name']) . ")</span>";
        }
        ?>
      </h1>
      <p>Your one-stop shop for Mobiles and Laptops!</p>
    </header>

    <!-- Image Slider -->
    <div class="slider">
      <div class="slides">
        <img src="slide1.jpg" alt="Slide 1">
        <img src="slide2.webp" alt="Slide 2">
        <img src="slide3.webp" alt="Slide 3">
        <img src="slide1.jpg" alt="Slide 1">
        <img src="slide2.webp" alt="Slide 2">
        <img src="slide3.webp" alt="Slide 3">
        <img src="slide1.jpg" alt="Slide 1">
        <img src="slide2.webp" alt="Slide 2">
        <img src="slide3.webp" alt="Slide 3">
        <img src="slide1.jpg" alt="Slide 1">
        <img src="slide2.webp" alt="Slide 2">
        <img src="slide3.webp" alt="Slide 3">
        <img src="slide1.jpg" alt="Slide 1">
        <img src="slide2.webp" alt="Slide 2">
        <img src="slide3.webp" alt="Slide 3">
        <img src="slide1.jpg" alt="Slide 1">
        <img src="slide2.webp" alt="Slide 2">
        <img src="slide3.webp" alt="Slide 3">
        <img src="slide1.jpg" alt="Slide 1">
        <img src="slide2.webp" alt="Slide 2">
        <img src="slide3.webp" alt="Slide 3">
        <img src="slide1.jpg" alt="Slide 1">
        <img src="slide2.webp" alt="Slide 2">
        <img src="slide3.webp" alt="Slide 3">
        <!-- More slides -->
      </div>
    </div>

    <div class="quick-links">
      <a href="index.php">Home</a>
      <a href="cart.html">Cart</a>
      <a href="pay-later.html">Pay Later</a>
      <a href="about.html">About Us</a>
      <a href="faq.html">FAQ</a>
      <?php
      if (isset($_SESSION['user_name'])) {
          echo '<a href="logout.php">Logout</a>';
      } else {
          echo '<a href="login.php">Login</a>';
          echo '<a href="register.php">Register</a>';
      }
      ?>
    </div>

    <!-- Products Section -->
    <div class="section">
      <h2>Upcoming Products</h2>
      <div class="products">
        <div class="product-card">
          <img src="shopping.webp" >
          <h4>iPhone 16e</h4>
          <p>₹65000</p>
        </div>
        <div class="product-card">
          <img src="images.jpg" >
          <h4>Apple 2025 MacBook Air</h4>
          <p>₹124000</p>
        </div>
        <div class="product-card">
          <img src="download.jpg" >
          <h4>Artistic Blue Vivo New Model</h4>
          <p>₹20000</p>
        </div>
      </div>
    </div>

    <footer>
      <p>&copy; 2025 TechCart. All rights reserved.</p>
    </footer>
  </div>
</body>
</html>

<!-- <!DOCTYPE html>
<html>
<head>
  <title>TechCart - Home</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: #f8f9fb;
      color: #333;
      display: flex;
      flex-direction: row;
      min-height: 100vh;
    }

    .sidebar {
      width: 200px;
      background: #fff;
      border-right: 1px solid #ddd;
      padding: 40px;
    }

    .sidebar h2 {
      font-size: 20px;
      margin-bottom: 20px;
    }

    .sidebar button {
      width: 100%;
      padding: 10px;
      margin-bottom: 10px;
      background: #0077cc;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }

    .sidebar button:hover {
      background: #005fa3;
    }

    .main-content {
      flex: 1;
      padding: 20px;
    }

    /* Image Slider Styles */
    .slider {
      width: 100%;
      height: 300px;
      overflow: hidden;
      border-radius: 10px;
      margin-bottom: 30px;
    }

    .slides {
      display: flex;
      width: 300%;
      animation: slide 100s infinite;
    }

    .slides img {
      width: 100%;
      height: 300px;
      object-fit: cover;
    }

    @keyframes slide {
      0%   { transform: translateX(0%); }
      33%  { transform: translateX(-100%); }
      66%  { transform: translateX(-200%); }
      100% { transform: translateX(0%); }
    }

    header {
      background: #fff;
      padding: 20px 0;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    header h1 {
      font-size: 36px;
      margin-bottom: 10px;
      color: #222;
    }

    header p {
      font-size: 18px;
      color: #666;
    }

    .quick-links {
      margin: 20px 0;
      text-align: center;
    }

    .quick-links a {
      margin: 5px;
      text-decoration: none;
      color: #333;
      font-weight: bold;
      padding: 8px 16px;
      border: 1px solid #ccc;
      border-radius: 4px;
      background: #f0f0f0;
      transition: 0.3s;
    }

    .quick-links a:hover {
      background: #0077cc;
      color: #fff;
    }

    .section {
      margin: 20px 0;
    }

    .section h2 {
      font-size: 24px;
      margin-bottom: 10px;
      border-bottom: 2px solid #0077cc;
      display: inline-block;
    }

    .products {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .product-card {
      width: 200px;
      background: #fff;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      text-align: center;
    }

    .product-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 8px;
    }

    .product-card h4 {
      margin: 10px 0 5px;
    }

    .product-card p {
      color: #0077cc;
      font-weight: bold;
    }

    footer {
      margin-top: 30px;
      text-align: center;
      color: #999;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Categories</h2>
    <button onclick="location.href='products.html'">Mobiles</button>
    <button onclick="location.href='leptops.html'">Laptops</button>
  </div>

  <div class="main-content">
    <header>
      <h1>Welcome to TechCart</h1>
      <p>Your one-stop shop for Mobiles and Laptops!</p>
    </header>

    <!-- Image Slider -->
    <!-- <div class="slider">
      <div class="slides">
        <img src="slide1.jpg" alt="Slide 1">
        <img src="slide2.webp" alt="Slide 2">
        <img src="slide3.webp" alt="Slide 3">
                <img src="slide1.jpg" alt="Slide 4">
        <img src="slide2.webp" alt="Slide 5">
        <img src="slide3.webp" alt="Slide 6">
                <img src="slide1.jpg" alt="Slide 7">
        <img src="slide2.webp" alt="Slide 8">
        <img src="slide3.webp" alt="Slide 9">
                <img src="slide1.jpg" alt="Slide 10">
        <img src="slide2.webp" alt="Slide 11">
        <img src="slide3.webp" alt="Slide 12">
      </div>
    </div>

    <div class="quick-links">
      <a href="index.html">Home</a>
      <a href="cart.html">Cart</a>
      <a href="pay-later.html">Pay Later</a>
      <a href="about.html">About Us</a>
      <a href="faq.html">FAQ</a>
      <a href="login.html">Login</a>
      <a href="register.html">Register</a>
    </div>

    <div class="section">
      <h2>Upcoming Products</h2>
      <div class="products">
        <div class="product-card">
          <img src="shopping.webp" >
          <h4>iPhone 16e</h4>
          <p>₹65000</p>
        </div>
        <div class="product-card">
          <img src="images.jpg" >
          <h4>Apple 2025 MacBook Air</h4>
          <p>₹124000</p>
        </div>
        <div class="product-card">
          <img src="download.jpg" >
          <h4>Artistic Blue Vivo New Model</h4>
          <p>₹20000</p>
        </div>
      </div>
    </div>

    <footer>
      <p>&copy; 2025 TechCart. All rights reserved.</p>
    </footer>
  </div>
</body>
</html> --> 
