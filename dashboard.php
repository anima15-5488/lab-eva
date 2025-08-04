<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .container {
      background: white;
      padding: 30px 40px;
      border-radius: 8px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      max-width: 400px;
      width: 100%;
      text-align: center;
    }
    h1 {
      color: #333;
      margin-bottom: 20px;
    }
    .btn {
      display: block;
      background-color: #007bff;
      color: white;
      text-decoration: none;
      font-weight: bold;
      padding: 12px 0;
      border-radius: 4px;
      margin: 10px 0;
      transition: background-color 0.3s ease;
      font-size: 1rem;
    }
    .btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Welcome!</h1>

    <a href="search.php" class="btn">Search</a>
    <a href="register.php" class="btn">Register</a>
    <a href="login.php" class="btn">Login</a>
  </div>
</body>
</html>
