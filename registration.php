<?php
session_start();
require_once __DIR__ . '/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname  = trim($_POST['lastname'] ?? '');
    $gender    = $_POST['gender'] ?? '';
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';

    if (!$firstname || !$lastname || !$gender || !$email || !$password) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email.";
    } else {
        // check duplicate
        $stmt = $conn->prepare("SELECT User_id FROM registration WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->fetch()) {
            $errors[] = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO registration (firstname, lastname, gender, email, password) VALUES (?, ?, ?, ?, ?)");
            $insert->bind_param("sssss", $firstname, $lastname, $gender, $email, $hash);
            $insert->execute();
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Registration</title></head>
<body>
  <h1>Register</h1>
  <style>
    body {
    font-family: Arial, sans-serif;
    background: #f2f4f7;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

h1 {
    text-align: center;
    margin-bottom: 20px;
}

form {
    background: white;
    padding: 25px;
    width: 500px;
    border-radius: 10px;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
}

label {
    display: block;
    margin-bottom: 12px;
    font-weight: bold;
}

input, select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 5px;
    border: 1px solid #bbb;
    font-size: 14px;
}

button {
    width: 100%;
    padding: 12px;
    background: #0077ff;
    border: none;
    font-size: 16px;
    color: white;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
}

button:hover {
    background: #005fcc;
}

a {
    display: block;
    text-align: center;
    margin-top: 15px;
    text-decoration: none;
    color: #0077ff;
}

a:hover {
    text-decoration: none;
}

/* Error message styling */
div[style="color:red;"] {
    background: #ffe5e5;
    padding: 10px;
    border: 1px solid #ff8c8c;
    border-radius: 5px;
    margin-bottom: 15px;
}

  </style>

  <?php if ($errors): ?>
    <div style="color:red;">
      <?php foreach ($errors as $e) echo "<p>".htmlspecialchars($e)."</p>"; ?>
    </div>
  <?php endif; ?>
  <form method="post" action="">
    <label>First name: <input name="firstname" required></label><br>
    <label>Last name: <input name="lastname" required></label><br>
    <label>Gender:
      <select name="gender" required>
        <option value="">--choose--</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
      </select>
    </label><br>
    <label>Email: <input type="email" name="email" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
  </form>
  <p><a href="login.php">Already have an account? Login</a></p>
</body>
</html>
