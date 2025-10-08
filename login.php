<?php
// 1️⃣ Start session at the very top
session_start();

// 2️⃣ Initialize message variable
$message = "";

// 3️⃣ Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Connect to database
    $conn = new mysqli("localhost", "root", "", "techcart");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $message = "❌ Please enter both email and password.";
    } else {
        $sql = "SELECT id, name, password FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                // Login success
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                header("Location: index.php"); // Redirect
                exit(); // Important: stop further execution
            } else {
                $message = "❌ Invalid password.";
            }
        } else {
            $message = "❌ No account found with that email.";
        }
        $stmt->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - TechCart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background-color: #f4f4f4; }
    .navbar { width: 100%; background-color: #1a1a2e; padding: 15px; display: flex; justify-content: center; gap: 15px; }
    .navbar a { color: white; text-decoration: none; font-weight: bold; padding: 8px 16px; border-radius: 5px; transition: background 0.3s; }
    .navbar a:hover { background-color: white; color: #1a1a2e; }
    .login-container { background: white; padding: 30px 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 400px; width: 100%; text-align: center; margin: 30px auto; }
    .login-container h2 { color: #0077cc; margin-bottom: 20px; }
    .login-container label { display: block; text-align: left; margin: 10px 0 5px; font-weight: bold; }
    .login-container input[type="email"], .login-container input[type="password"] { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 6px; }
    .login-container button { width: 100%; padding: 12px; background-color: #0077cc; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; transition: background-color 0.3s; }
    .login-container button:hover { background-color: #005fa3; }
    .login-container .signup-link { margin-top: 15px; }
    .login-container .signup-link a { color: #0077cc; text-decoration: none; }
    .message { margin-top: 10px; font-weight: bold; color: red; }
    footer { margin-top: 40px; font-size: 14px; color: #777; text-align: center; }
  </style>
</head>
<body>

  <nav class="navbar">
    <a href="index.html">Home</a>
    <a href="login.php">Login</a>
    <a href="cart.html">Cart</a>
    <a href="pay-later.html">Pay Later</a>
    <a href="about.html">About Us</a>
    <a href="register.php">Register</a>
  </nav>

  <div class="login-container">
    <h2>User Login</h2>
    <form method="POST" action="">
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required />

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required />

      <button type="submit">Login</button>
    </form>
    <div class="message">
      <?php if (!empty($message)) echo $message; ?>
    </div>
    <div class="signup-link">
      Don't have an account? <a href="register.php">Sign up</a>
    </div>
  </div>

  <footer>
    &copy; 2025 TechCart. All rights reserved.
  </footer>
</body>
</html>

<!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - TechCart</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #f4f4f4;
    }

    .navbar {
      width: 100%;
      background-color: #1a1a2e;
      padding: 15px;
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .navbar a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 16px;
      border-radius: 5px;
      transition: background 0.3s;
    }

    .navbar a:hover {
      background-color: white;
      color: #1a1a2e;
    }

    .login-container {
      background: white;
      padding: 30px 25px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      max-width: 400px;
      width: 100%;
      text-align: center;
      margin: 30px auto;
    }

    .login-container h2 {
      color: #0077cc;
      margin-bottom: 20px;
    }

    .login-container label {
      display: block;
      text-align: left;
      margin: 10px 0 5px;
      font-weight: bold;
    }

    .login-container input[type="email"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .login-container button {
      width: 100%;
      padding: 12px;
      background-color: #0077cc;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .login-container button:hover {
      background-color: #005fa3;
    }

    .login-container .signup-link {
      margin-top: 15px;
    }

    .login-container .signup-link a {
      color: #0077cc;
      text-decoration: none;
    }

    #message {
      margin-top: 10px;
      font-weight: bold;
    }

    footer {
      margin-top: 40px;
      font-size: 14px;
      color: #777;
      text-align: center;
    }
  </style>
</head>
<body>

  <nav class="navbar">
    <a href="index.html">Home</a>
    <a href="login.html">Login</a>
    <a href="cart.html">Cart</a>
    <a href="pay-later.html">Pay Later</a>
    <a href="about.html">About Us</a>
    <a href="register.html">Register</a>
  </nav>

  <div class="login-container">
    <h2>User Login</h2>
    <form id="loginForm">
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required />

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required />

      <button type="submit">Login</button>
    </form>
    <div id="message"></div>
    <div class="signup-link">
      Don't have an account? <a href="register.html">Sign up</a>
    </div>
  </div>

  <footer>
    &copy; 2025 TechCart. All rights reserved.
  </footer>

  <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value.trim();
      const messageDiv = document.getElementById('message');

      messageDiv.textContent = '';
      messageDiv.style.color = 'red';

      if (email === '' || password === '') {
        messageDiv.textContent = 'Please enter both email and password.';
        return;
      }

      // Dummy login check (replace with real validation or localStorage)
      if (email === 'user@example.com' && password === '123456') {
        messageDiv.style.color = 'green';
        messageDiv.textContent = 'Login successful!';
        // Optional: Redirect after login
        // window.location.href = 'index.html';
      } else {
        messageDiv.textContent = 'Invalid email or password.';
      }
    });
  </script>

</body>
</html> -->
