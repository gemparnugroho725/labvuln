<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

start_secure_session();
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$debugQuery = '';
$debugParams = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } else {
        $mysqli = db_connect();

        // SAFE VERSION:
        // - We use prepared statements to avoid SQL injection.
        // In an intentionally vulnerable lab, people often (incorrectly) do:
        //   "... WHERE username = '$username' AND password = '$password'"
        // That pattern is dangerous and should not be used.
        $debugQuery = 'SELECT id, username, password, role FROM users WHERE username = ? AND password = ? LIMIT 1';
        $debugParams = [$username, $password];

        $stmt = $mysqli->prepare($debugQuery);
        if (!$stmt) {
            $error = 'Query prepare failed.';
        } else {
            $stmt->bind_param('ss', $username, $password);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result ? $result->fetch_assoc() : null;

            if ($row) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => (int)$row['id'],
                    'username' => (string)$row['username'],
                    'role' => (string)$row['role'],
                ];
                header('Location: dashboard.php');
                exit;
            }

            $error = 'Invalid credentials.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - LAG-VulnLab-NoDocker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <div>
        <strong>LAG-VulnLab-NoDocker</strong>
        <div class="small">Local lab only</div>
      </div>
      <div><a href="index.php">Home</a></div>
    </header>

    <div class="card">
      <h2>Login</h2>
      <?php if ($error !== ''): ?>
        <div class="msg error"><?php echo h($error); ?></div>
      <?php endif; ?>

      <form method="post" autocomplete="off">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" placeholder="admin" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="admin123" required>

        <button type="submit">Login</button>
      </form>
    </div>

    <div class="card">
      <h3>Debug (Query Template)</h3>
      <p class="small">This shows the safe, parameterized query pattern used by this page.</p>
      <pre><?php echo h($debugQuery !== '' ? $debugQuery : 'Submit the form to see the query template.'); ?></pre>
      <?php if (!empty($debugParams)): ?>
        <pre><?php echo h('Params: ' . json_encode($debugParams, JSON_UNESCAPED_SLASHES)); ?></pre>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>

