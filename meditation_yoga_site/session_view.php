<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT id,title,description,level,duration_min,video_url FROM sessions WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$session = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$session) { header('Location: /sessions.php'); exit; }
if (isset($_SESSION['user']) && $_SERVER['REQUEST_METHOD']==='POST') {
  $uid = $_SESSION['user']['id'];
  $minutes = (int)($_POST['minutes'] ?? $session['duration_min']);
  $stmt = $mysqli->prepare("INSERT INTO progress(user_id, session_id, minutes, practiced_on) VALUES(?,?,?,CURDATE())");
  $stmt->bind_param("iii", $uid, $id, $minutes);
  $stmt->execute();
  $stmt->close();
  $msg = "Logged to your progress.";
}
?>
<?php include 'header.php'; ?>
<h2><?php echo htmlspecialchars($session['title']); ?></h2>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="ratio ratio-16x9 rounded shadow">
      <iframe src="<?php echo htmlspecialchars($session['video_url']); ?>" title="Session video" allowfullscreen></iframe>
    </div>
    <p class="mt-3"><?php echo nl2br(htmlspecialchars($session['description'])); ?></p>
  </div>
  <div class="col-lg-4">
    <div class="card">
      <div class="card-body">
        <p><span class="badge bg-secondary"><?php echo htmlspecialchars($session['level']); ?></span> • <?php echo (int)$session['duration_min']; ?> min</p>
        <?php if(isset($msg)): ?><div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
        <?php if(isset($_SESSION['user'])): ?>
        <form method="post">
          <div class="mb-2">
            <label class="form-label">Minutes practiced</label>
            <input class="form-control" type="number" name="minutes" min="1" value="<?php echo (int)$session['duration_min']; ?>">
          </div>
          <button class="btn btn-primary w-100">Log Progress</button>
        </form>
        <?php else: ?>
          <a class="btn btn-outline-primary w-100" href="auth/login.php">Login to log progress</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
