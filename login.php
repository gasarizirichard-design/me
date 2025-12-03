<?php
session_start();
require_once __DIR__ . '/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errors[] = "Email and password required.";
    } else {

        // Correct MySQLi login query
        $stmt = $conn->prepare("SELECT User_id, firstname, password FROM registration WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        // Get result in MySQLi style
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();  // <-- THIS REPLACES PDO fetch()

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['User_id'];
            $_SESSION['firstname'] = $user['firstname'];
            header("Location: home.php");
            exit;
        } else {
            $errors[] = "Invalid email or password.";
        }
    }
}
?>


<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h1>Login</h1>
  <?php if ($errors) foreach ($errors as $e) echo "<p style='color:red;'>".htmlspecialchars($e)."</p>"; ?>
  <form method="post" action="">
    <label>Email: <input type="email" name="email" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
  </form>
  <p><a href="registration.php">Register</a></p>
</body>
</html>
