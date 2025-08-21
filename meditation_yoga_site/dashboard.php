<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user'])) { header('Location: /auth/login.php'); exit; }
$user = $_SESSION['user'];
// Fetch streak
$stmt = $mysqli->prepare("SELECT COUNT(DISTINCT practiced_on) as days FROM progress WHERE user_id=? AND practiced_on >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$streak = $stmt->get_result()->fetch_assoc()['days'] ?? 0;
$stmt->close();
?>
<?php include 'header.php'; ?>
<h2>Welcome back, <?php echo htmlspecialchars($user['name']); ?> 👋</h2>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">30-day Activity</h5>
        <p class="card-text display-6"><?php echo (int)$streak; ?> days</p>
        <a href="track.php" class="btn btn-outline-primary">View tracking</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Try a Session</h5>
        <p>Short, guided practices.</p>
        <a href="sessions.php" class="btn btn-primary">Open sessions</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Join the Community</h5>
        <p>Ask, answer, and motivate.</p>
        <a href="forum.php" class="btn btn-outline-secondary">Go to forum</a>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
