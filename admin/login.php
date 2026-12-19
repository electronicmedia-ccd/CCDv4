<?php
// admin/login.php - Unified Authentication (Oracle + Local SQLite Auto-Mode)
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once '../includes/cms_helper.php';
$error = '';
$csrf  = csrfToken();
$oraFallback = getOracleFallbackError();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = "Security token expired. Please refresh and try again.";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username !== '' && $password !== '') {
            $user = oraFetchOne("SELECT * FROM users WHERE username = :u FETCH FIRST 1 ROWS ONLY", [':u' => $username]);
            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Please enter both credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../style.css">
  <title>CCD CMS Authentication</title>
</head>
<body style="display:flex; justify-content:center; align-items:center; min-height:100vh; background-image: url('../images/lbg.jpg'); background-size: cover; background-position: center;">
  <div class="gh-form-card" style="width: 100%; max-width: 400px;">
    <div class="gh-form-header" style="text-align: center;">
      <h3>Corporate Communications Admin Login</h3>
      <p>Manage Home &amp; All 6 Division Pages (<?= strtoupper(getDbMode()) ?>)</p>
    </div>
    <?php if ($oraFallback !== ''): ?>
      <div style="background:#fef3c7; color:#92400e; border:1px solid #fde68a; padding:10px; border-radius:6px; margin-bottom:14px; font-size:12px; text-align:center;">
        Oracle reachable but connection failed (using SQLite fallback): <?= e($oraFallback) ?>
      </div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; padding:10px; border-radius:6px; margin-bottom:18px; font-size:13px; text-align:center;">
        <?= e($error) ?>
      </div>
    <?php endif; ?>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
      <div class="gh-field" style="margin-bottom:16px;">
        <label>Username</label>
        <input type="text" name="username" required autocomplete="username">
      </div>
      <div class="gh-field" style="margin-bottom:24px;">
        <label>Password</label>
        <input type="password" name="password" required autocomplete="current-password">
      </div>
      <button type="submit" class="gh-submit-btn" style="width: 100%;">Sign In</button>
      <div style="text-align:center; margin-top: 15px;">
        <a href="../index.php" style="color:var(--text-muted); font-size:13px; text-decoration:none;">Return to Main Portal</a>
      </div>
    </form>
  </div>
</body>
</html>
