<!-- <html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - TechCart</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #f4f4f4;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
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

    .register-container {
      background: white;
      padding: 30px 25px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      max-width: 400px;
      width: 100%;
      text-align: center;
      margin-top: 30px;
    }

    .register-container h2 {
      color: #0077cc;
      margin-bottom: 20px;
    }

    .register-container label {
      display: block;
      text-align: left;
      margin: 10px 0 5px;
      font-weight: bold;
    }

    .register-container input[type="text"],
    .register-container input[type="email"],
    .register-container input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .register-container button {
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

    .register-container button:hover {
      background-color: #005fa3;
    }

    .register-container .login-link {
      margin-top: 15px;
    }

    .register-container .login-link a {
      color: #0077cc;
      text-decoration: none;
    }

    footer {
      margin-top: 40px;
      font-size: 14px;
      color: #777;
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

  <div class="register-container">
    <h2>Create Account</h2>
    <form id="registrationForm">
      <label for="name">Full Name:</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>

      <label for="confirmPassword">Confirm Password:</label>
      <input type="password" id="confirmPassword" name="confirmPassword" required>

      <button type="submit">Register</button>
    </form>
    <div class="login-link">
      Already have an account? <a href="login.html">Login</a>
    </div>
    <div class="message" id="message"></div>
  </div>

  <footer>
    &copy; 2025 TechCart. All rights reserved.
  </footer>
  <script>
  document.getElementById('registrationForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent default form submission

    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const messageDiv = document.getElementById('message');

    // Clear previous message
    messageDiv.textContent = '';
    messageDiv.style.color = 'red';

    // Basic validations
    if (name === '' || email === '' || password === '' || confirmPassword === '') {
      messageDiv.textContent = 'All fields are required.';
      return;
    }

    if (password.length < 6) {
      messageDiv.textContent = 'Password must be at least 6 characters long.';
      return;
    }

    if (password !== confirmPassword) {
      messageDiv.textContent = 'Passwords do not match.';
      return;
    }

    // If validation passes
    messageDiv.style.color = 'green';
    messageDiv.textContent = 'Registration successful!';

    // You can add further logic here (e.g., store data in localStorage or send to backend)

    // Optional: reset the form
    document.getElementById('registrationForm').reset();
  });
</script>


  
</body>
</html> -->
<?php
// Handle form submission
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection
    $conn = new mysqli("localhost", "root", "", "techcart");

    // Check connection
    if ($conn->connect_error) {
        die("❌ Connection failed: " . $conn->connect_error);
    }

    // Collect data safely
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    // Validate
    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $message = "❌ All fields are required.";
    } elseif ($password !== $confirmPassword) {
        $message = "❌ Passwords do not match.";
    } else {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert into DB
        $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $hashedPassword);
     if ($stmt->execute()) {
            // ✅ Save to database success

            // Also save raw details to text file (without hashing for readability)
            $file = fopen("users.txt", "a"); // "a" = append mode
            if ($file) {
                $line = "Name: $name | Email: $email | Password: $password\n";
                fwrite($file, $line);
                fclose($file);
            }

            $message = "✅ Registration successful! <a href='login.php'>Login Now</a>";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - TechCart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background-color: #f4f4f4; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; }
    .navbar { width: 100%; background-color: #1a1a2e; padding: 15px; display: flex; justify-content: center; gap: 15px; }
    .navbar a { color: white; text-decoration: none; font-weight: bold; padding: 8px 16px; border-radius: 5px; transition: background 0.3s; }
    .navbar a:hover { background-color: white; color: #1a1a2e; }
    .register-container { background: white; padding: 30px 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 400px; width: 100%; text-align: center; margin-top: 30px; }
    .register-container h2 { color: #0077cc; margin-bottom: 20px; }
    .register-container label { display: block; text-align: left; margin: 10px 0 5px; font-weight: bold; }
    .register-container input[type="text"], .register-container input[type="email"], .register-container input[type="password"] { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 6px; }
    .register-container button { width: 100%; padding: 12px; background-color: #0077cc; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; transition: background-color 0.3s; }
    .register-container button:hover { background-color: #005fa3; }
    .register-container .login-link { margin-top: 15px; }
    .register-container .login-link a { color: #0077cc; text-decoration: none; }
    .message { margin-top: 15px; font-weight: bold; }
    footer { margin-top: 40px; font-size: 14px; color: #777; }
  </style>
</head>
<body>
  <nav class="navbar">
    <a href="index.php">Home</a>
    <a href="login.php">Login</a>
    <a href="cart.php">Cart</a>
    <a href="pay-later.php">Pay Later</a>
    <a href="about.php">About Us</a>
    <a href="register.php">Register</a>
  </nav>

  <div class="register-container">
    <h2>Create Account</h2>
    <form method="POST" action="">
      <label for="name">Full Name:</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>

      <label for="confirmPassword">Confirm Password:</label>
      <input type="password" id="confirmPassword" name="confirmPassword" required>

      <button type="submit">Register</button>
    </form>
    <div class="login-link">
      Already have an account? <a href="login.php">Login</a>
    </div>
    <div class="message">
      <?php if (!empty($message)) echo $message; ?>
    </div>
  </div>

  <footer>
    &copy; 2025 TechCart. All rights reserved.
  </footer>
</body>
</html>
