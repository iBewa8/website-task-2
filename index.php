<?php
$dataFile = 'data.json';
$users = json_decode(file_get_contents($dataFile), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Form</title>
  <style>
    body {
      font-family: Arial;
      background: #f0f0f0;
      padding: 40px;
    }
    form {
      background: white;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 30px;
    }
    input[type="text"], input[type="number"] {
      padding: 10px;
      margin-right: 10px;
    }
    input[type="submit"] {
      padding: 10px 20px;
    }
    table {
      background: white;
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ccc;
      text-align: center;
    }
    .toggle-btn {
      padding: 5px 10px;
      background: #28a745;
      color: white;
      border: none;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <h2>Add User</h2>
  <form action="insert.php" method="post">
    <input type="text" name="name" placeholder="Name" required>
    <input type="number" name="age" placeholder="Age" required>
    <input type="submit" value="Submit">
  </form>

  <h2>Users Table</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th><th>Name</th><th>Age</th><th>Status</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $index => $user): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($user['name']) ?></td>
          <td><?= htmlspecialchars($user['age']) ?></td>
          <td id="status-<?= $index ?>"><?= $user['status'] ?></td>
          <td>
            <button class="toggle-btn" onclick="toggleStatus(<?= $index ?>)">Toggle</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <script>
    function toggleStatus(index) {
      fetch('toggle.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'index=' + index
      })
      .then(res => res.text())
      .then(data => {
        document.getElementById('status-' + index).innerText = data;
      });
    }
  </script>

</body>
</html>