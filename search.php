<?php
$host = "localhost";
$dbname = "testdb";
$username = "root";
$password = "";
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$role = $_GET['role'] ?? '';
$name = trim($_GET['name'] ?? '');
$results = [];

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $sql = "SELECT name, email, role FROM users WHERE 1=1";
    $params = [];
    $types = '';

    if ($role && $role !== 'all') {
        $sql .= " AND role = ?";
        $types .= 's';
        $params[] = $role;
    }

    if ($name !== '') {
        $sql .= " AND name LIKE ?";
        $types .= 's';
        $params[] = "%$name%";
    }

    $stmt = $conn->prepare($sql);
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Search Users</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 20px 30px;
      border-radius: 8px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #555;
    }
    input[type="text"],
    select {
      width: 100%;
      padding: 10px 12px;
      border: 1.8px solid #ccc;
      border-radius: 4px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
      margin-bottom: 15px;
    }
    input[type="text"]:focus,
    select:focus {
      border-color: #007bff;
      outline: none;
    }
    input[type="submit"] {
      background-color: #007bff;
      color: white;
      font-size: 1.1rem;
      border: none;
      border-radius: 4px;
      padding: 12px;
      width: 100%;
      cursor: pointer;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }
    input[type="submit"]:hover {
      background-color: #0056b3;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 30px;
    }
    th, td {
      padding: 12px 10px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #007bff;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
    .no-results {
      margin-top: 20px;
      color: #555;
      font-style: italic;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Search Users</h2>

    <form method="get" action="">
      <label for="role">Role:</label>
      <select name="role" id="role">
        <option value="all" <?php if($role === 'all' || $role === '') echo 'selected'; ?>>All</option>
        <option value="user" <?php if($role === 'user') echo 'selected'; ?>>User</option>
        <option value="admin" <?php if($role === 'admin') echo 'selected'; ?>>Admin</option>
      </select>

      <label for="name">Name:</label>
      <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name); ?>" placeholder="Enter name or part of name" />

      <input type="submit" name="search" value="Search" />
    </form>

    <?php if (isset($_GET['search'])): ?>
      <?php if (count($results) > 0): ?>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($results as $user): ?>
              <tr>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars(ucfirst($user['role'])); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p class="no-results">No users found matching your criteria.</p>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>
