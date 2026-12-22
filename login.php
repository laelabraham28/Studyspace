<?php
session_start();

// Already logged in? Go straight to the welcome page
if (isset($_SESSION['user_name'])) {
    header('Location: welcome.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate again on the server, because JavaScript can be bypassed
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Enter a valid email and your password.';
    } else {
        try {
            require 'config.php';
            $db = new mysqli($db_host, $db_user, $db_pass, $db_name);

            // Prepared statement: protects against SQL injection
            $stmt = $db->prepare('SELECT name, password_hash FROM users WHERE email = ?');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true); // new session ID after login
                $_SESSION['user_name'] = $user['name'];
                header('Location: welcome.php');
                exit;
            }
            $error = 'Incorrect email or password.';
        } catch (mysqli_sql_exception $e) {
            $error = 'Cannot reach the database. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | StudySpace</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="nav">
    <a class="logo" href="index.html">StudySpace</a>
    <nav><a href="index.html">Home</a></nav>
  </header>
  <main>
    <form class="panel" id="loginForm" method="POST" action="login.php" novalidate>
      <h2>Login</h2>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
      <label for="password">Password</label>
      <input type="password" id="password" name="password">
      <p class="error" id="error" role="alert"><?= htmlspecialchars($error) ?></p>
      <button class="button" type="submit">Login</button>
    </form>
  </main>
  <footer>&copy; 2026 StudySpace. College project.</footer>
  <script src="js/script.js"></script>
</body>
</html>
