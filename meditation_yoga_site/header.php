<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Meditation & Yoga</title>
  <base href="/meditation_yoga_site/">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">🧘‍♀️ Meditate</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="sessions.php">Sessions</a></li>
        <li class="nav-item"><a class="nav-link" href="content.php">Library</a></li>
        <li class="nav-item"><a class="nav-link" href="forum.php">Community</a></li>
        <li class="nav-item"><a class="nav-link" href="track.php">Tracking</a></li>
        <?php if (isset($_SESSION['user'])): ?>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <?php endif; ?>
        <?php if (isset($_SESSION['user']) && $_SESSION['user']['is_admin'] == 1): ?>
  <li class="nav-item">
    <a class="nav-link text-danger fw-bold" href="/meditation_yoga_site/admin/">Admin Panel</a>
  </li>
<?php endif; ?>

      </ul>
      <ul class="navbar-nav">
        <?php if (!isset($_SESSION['user'])): ?>
          <li class="nav-item"><a class="btn btn-outline-primary me-2" href="auth/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-primary" href="auth/register.php">Sign up</a></li>
        <?php else: ?>
          <li class="nav-item me-3 d-flex align-items-center">Hello, <strong class="ms-1"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></strong></li>
          <li class="nav-item"><a class="btn btn-danger" href="auth/logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
