<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Home</title></head>
<body>
  <h1>Well logged in</h1>
  <p>Welcome <?php echo htmlspecialchars($_SESSION['user_firstname']); ?></p>
  <p><a href="/logout.php">Logout</a></p>
</body>
</html>
