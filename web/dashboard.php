<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_login();

$user = $_SESSION['user'];
$mysqli = db_connect();

$users = [];
$res = $mysqli->query('SELECT id, username, password, role FROM users ORDER BY id ASC');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $users[] = $row;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - LAG-VulnLab-NoDocker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <div>
        <strong>Dashboard</strong>
        <div class="small">Logged in as <?php echo h($user['username']); ?> (<?php echo h($user['role']); ?>)</div>
      </div>
      <div>
        <nav>
          <a href="index.php">Home</a>
          <a href="search.php">Search</a>
          <a href="tools.php">Tools</a>
          <a href="backup.php">Backup</a>
          <a href="upload.php">Upload</a>
          <a href="logout.php">Logout</a>
        </nav>
      </div>
    </header>

    <div class="card">
      <h2>Users</h2>
      <p class="small">
        This table intentionally shows the <code>password</code> column because it is a secure-coding lesson:
        storing plaintext passwords is unsafe. See <code>SECURE_VERSION_NOTES.md</code>.
      </p>
      <table>
        <thead>
          <tr>
            <th>id</th>
            <th>username</th>
            <th>password</th>
            <th>role</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $row): ?>
            <tr>
              <td><?php echo h((string)$row['id']); ?></td>
              <td><?php echo h((string)$row['username']); ?></td>
              <td><?php echo h((string)$row['password']); ?></td>
              <td><?php echo h((string)$row['role']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>

