<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_login();

$filename = '';
$output = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filename = trim((string)($_POST['filename'] ?? ''));

    // SAFE VERSION:
    // Instead of passing user input into shell commands, we validate and simulate.
    if ($filename === '' || !preg_match('/\A[a-zA-Z0-9._-]{1,64}\z/', $filename)) {
        $error = 'Invalid filename. Use letters/digits/._- only (max 64 chars).';
    } else {
        $ts = date('Ymd_His');
        $safeFile = $filename . '_' . $ts . '.sql';
        $output = "Simulated backup created: /var/backups/{$safeFile}\n";
        $output .= "In a real system you might run mysqldump, but do NOT build shell commands with raw input.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Backup - LAG-VulnLab-NoDocker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <div>
        <strong>Backup</strong>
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
      <h2>Simulated DB Backup</h2>
      <p class="small">
        This page demonstrates safe handling of a filename parameter. It does not execute the shell.
      </p>
      <?php if ($error !== ''): ?>
        <div class="msg error"><?php echo h($error); ?></div>
      <?php endif; ?>
      <form method="post">
        <label for="filename">Filename prefix</label>
        <input id="filename" name="filename" type="text" value="<?php echo h($filename); ?>" placeholder="backup">
        <button type="submit">Run Backup</button>
      </form>
    </div>

    <div class="card">
      <h3>Output</h3>
      <pre><?php echo h($output !== '' ? $output : 'No output yet.'); ?></pre>
    </div>
  </div>
</body>
</html>

