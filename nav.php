<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">WE Student Portal</a>
    <div class="navbar-nav">
      <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'admin'): ?>
        <a class="nav-link" href="index.php">Dashboard</a>
      <?php endif; ?>
      <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'owner'): ?>
        <a class="nav-link" href="owner.php">Owner Report</a>
      <?php endif; ?>
      <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'student'): ?>
        <a class="nav-link" href="student.php">Result Check</a>
      <?php endif; ?>
    </div>
    <div class="navbar-nav ms-auto">
      <?php if (isset($_SESSION['user_id'])): ?>
        <span class="navbar-text text-white me-3">Hi, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a class="nav-link" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="nav-link" href="login.php">Login</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
