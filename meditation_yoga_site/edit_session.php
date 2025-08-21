<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) {
    header('Location: auth/login.php'); exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: sessions.php'); exit; }

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $mysqli->prepare("UPDATE sessions SET title=?, description=?, level=?, duration_min=?, video_url=? WHERE id=?");
    $stmt->bind_param("sssisi", $_POST['title'], $_POST['description'], $_POST['level'], $_POST['duration_min'], $_POST['video_url'], $id);
    $stmt->execute();
    $stmt->close();
    header('Location: sessions.php'); exit;
}

// Fetch session details
$stmt = $mysqli->prepare("SELECT title, description, level, duration_min, video_url FROM sessions WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$session = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$session) { header('Location: sessions.php'); exit; }
include 'header.php';
?>
<h2>Edit Session</h2>
<form method="post" class="card card-body">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input class="form-control" name="title" value="<?php echo htmlspecialchars($session['title']); ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($session['description']); ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Level</label>
    <input class="form-control" name="level" value="<?php echo htmlspecialchars($session['level']); ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Duration (min)</label>
    <input type="number" class="form-control" name="duration_min" value="<?php echo (int)$session['duration_min']; ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">YouTube Embed URL</label>
    <input class="form-control" name="video_url" value="<?php echo htmlspecialchars($session['video_url']); ?>" required>
  </div>
  <button class="btn btn-primary">Update Session</button>
</form>
<?php include 'footer.php'; ?>
