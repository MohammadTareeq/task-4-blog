<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Blog App</title>
  <link href="/blog_task4_app/assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Blog</a>
    <div>
      <?php if (isset($_SESSION['username'])): ?>
        <span class="me-3"> <?php echo e($_SESSION['username']); ?> (<?php echo e($_SESSION['role']); ?>)</span>
        <a class="btn btn-sm btn-light" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="btn btn-sm btn-light" href="login.php">Login</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container mt-4">
