<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
start_secure_session();

$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LAG-VulnLab-NoDocker (Local Lab)</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <div>
        <strong>LAG-VulnLab-NoDocker</strong>
        <div class="small">Local lab only — defensive security & secure coding practice</div>
      </div>
      <div>
        <?php if ($user): ?>
          Logged in as <strong><?php echo h($user['username']); ?></strong> (<?php echo h($user['role']); ?>)
          · <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
        <?php endif; ?>
      </div>
    </header>

    <div class="card">
      <h2>Pages</h2>
      <nav>
        <a href="login.php">Login</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="search.php">Search</a>
        <a href="tools.php">Network Tools</a>
        <a href="backup.php">Backup</a>
        <a href="upload.php">Upload</a>
      </nav>
      <p class="small">
        This version ships with safe defaults and does <em>not</em> include working exploit paths.
        See <code>SECURE_VERSION_NOTES.md</code> in the project root for guidance on hardening topics.
      </p>
    </div>

    <div class="card">
      <h2>Default Users</h2>
      <ul>
        <li><code>admin / admin123</code></li>
        <li><code>redteam / password123</code></li>
        <li><code>guest / guest</code></li>
      </ul>
    </div>
  </div>
</body>
</html>

