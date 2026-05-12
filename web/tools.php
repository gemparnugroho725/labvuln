<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_login();

$host = '';
$output = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim((string)($_POST['host'] ?? ''));

    // SAFE VERSION:
    // Command injection labs commonly run `ping $host` via shell with raw input.
    // We do NOT do that here. Instead, we validate strictly and execute ping
    // without invoking a shell (still be cautious).
    //
    // Allowed:
    // - IPv4 (basic)
    // - simple hostnames (letters, digits, dots, hyphens)
    $isIpv4 = (bool)filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4);
    $isHostname = (bool)preg_match('/\A[a-zA-Z0-9.-]{1,253}\z/', $host);

    if ($host === '' || (!$isIpv4 && !$isHostname)) {
        $error = 'Invalid host. Use a simple hostname or IPv4 address.';
    } else {
        $cmd = ['/bin/ping', '-c', '2', $host];

        $descriptor = [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open($cmd, $descriptor, $pipes, null, null, ['bypass_shell' => true]);
        if (!is_resource($process)) {
            $error = 'Failed to start ping.';
        } else {
            $stdout = stream_get_contents($pipes[1]);
            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $code = proc_close($process);

            $output = $stdout . ($stderr !== '' ? "\n" . $stderr : '');
            if ($code !== 0 && $output === '') {
                $output = "ping exited with code: {$code}";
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
  <title>Network Tools - LAG-VulnLab-NoDocker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <div>
        <strong>Network Tools</strong>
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
      <h2>Ping</h2>
      <p class="small">
        This page intentionally avoids raw command execution.
        Use it to study safe input validation and non-shell execution.
      </p>
      <?php if ($error !== ''): ?>
        <div class="msg error"><?php echo h($error); ?></div>
      <?php endif; ?>
      <form method="post">
        <label for="host">Host (IPv4/hostname)</label>
        <input id="host" name="host" type="text" value="<?php echo h($host); ?>" placeholder="127.0.0.1">
        <button type="submit">Ping</button>
      </form>
    </div>

    <div class="card">
      <h3>Output</h3>
      <pre><?php echo h($output !== '' ? $output : 'No output yet.'); ?></pre>
    </div>
  </div>
</body>
</html>

