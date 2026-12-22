<?php
session_start();

// Protect the page: visitors who are not logged in are sent to login
if (!isset($_SESSION['user_name'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Welcome | StudySpace</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="nav"><span class="logo">StudySpace</span></header>
  <main>
    <div class="panel">
      <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h2>
      <p>You have logged in successfully.</p>
      <form method="POST" action="logout.php">
        <button class="button" type="submit">Logout</button>
      </form>
    </div>
  </main>
  <footer>&copy; 2026 StudySpace. College project.</footer>
</body>
</html>
