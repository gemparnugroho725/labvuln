<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_login();

$q = trim((string)($_GET['q'] ?? ''));
$debugQuery = 'SELECT id, username, role FROM users WHERE username LIKE ? ORDER BY id ASC';
$debugParams = [];
$results = [];
$error = '';

if ($q !== '') {
    $mysqli = db_connect();

    // SAFE VERSION:
    // In vulnerable code, people sometimes do:
    //   "... WHERE username LIKE '%$q%'"
    // which is SQL injection-prone. We use a placeholder instead.
    $like = '%' . $q . '%';
    $debugParams = [$like];

    $stmt = $mysqli->prepare($debugQuery);
    if (!$stmt) {
        $error = 'Query prepare failed.';
    } else {
        $stmt->bind_param('s', $like);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $results[] = $row;
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Search - LAG-VulnLab-NoDocker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <div>
        <strong>Search Users</strong>
        <div class="small">Local lab only</div>
      </div>
      <div>
        <nav>
          <a href="index.php">Home</a>
          <a href="dashboard.php">Dashboard</a>
          <a href="logout.php">Logout</a>
        </nav>
      </div>
    </header>

    <div class="card">
      <form method="get">
        <label for="q">Search query (username)</label>
        <input id="q" name="q" type="text" value="<?php echo h($q); ?>" placeholder="admin">
        <button type="submit">Search</button>
      </form>
      <?php if ($error !== ''): ?>
        <div class="msg error"><?php echo h($error); ?></div>
      <?php endif; ?>
    </div>

    <div class="card">
      <h3>Debug (Query Template)</h3>
      <pre><?php echo h($debugQuery); ?></pre>
      <pre><?php echo h('Params: ' . json_encode($debugParams, JSON_UNESCAPED_SLASHES)); ?></pre>
    </div>

    <div class="card">
      <h2>Results</h2>
      <?php if ($q === ''): ?>
        <div class="msg">Enter <code>q</code> to search.</div>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>id</th>
              <th>username</th>
              <th>role</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($results as $row): ?>
              <tr>
                <td><?php echo h((string)$row['id']); ?></td>
                <td><?php echo h((string)$row['username']); ?></td>
                <td><?php echo h((string)$row['role']); ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($results)): ?>
              <tr><td colspan="3" class="small">No results.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>

