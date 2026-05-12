<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_login();

$message = '';
$error = '';

$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0775, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['file'])) {
        $error = 'No file uploaded.';
    } elseif (!is_array($_FILES['file']) || ($_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $error = 'Upload failed.';
    } else {
        $name = (string)($_FILES['file']['name'] ?? 'file.bin');
        $tmp = (string)($_FILES['file']['tmp_name'] ?? '');

        // Intentionally minimal validation for secure-coding discussion:
        // - We keep a non-executable uploads folder via .htaccess.
        // - In a real app, validate extension, MIME type, size, and randomize filename.
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($name));
        if ($safeName === '') {
            $safeName = 'upload.bin';
        }

        $dest = $uploadDir . '/' . $safeName;
        if (!move_uploaded_file($tmp, $dest)) {
            $error = 'Could not move uploaded file.';
        } else {
            @chmod($dest, 0644);
            $message = 'Uploaded to: uploads/' . $safeName;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Upload - LAG-VulnLab-NoDocker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <div>
        <strong>Upload</strong>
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
      <h2>File Upload</h2>
      <p class="small">
        This page uses minimal validation for discussion. The <code>uploads/</code> folder is configured to be non-executable via <code>.htaccess</code>.
        See <code>SECURE_VERSION_NOTES.md</code> for how to harden uploads properly.
      </p>

      <?php if ($error !== ''): ?>
        <div class="msg error"><?php echo h($error); ?></div>
      <?php endif; ?>
      <?php if ($message !== ''): ?>
        <div class="msg ok"><?php echo h($message); ?></div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <label for="file">Choose file</label>
        <input id="file" name="file" type="file" required>
        <button type="submit">Upload</button>
      </form>
    </div>

    <div class="card">
      <h3>Uploads Directory</h3>
      <pre><?php echo h($uploadDir); ?></pre>
    </div>
  </div>
</body>
</html>

