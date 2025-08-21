<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user'])) { header('Location: auth/login.php'); exit; }
$uid = $_SESSION['user']['id'];
$id = (int)($_GET['id'] ?? 0);

// Fetch existing record
$stmt = $mysqli->prepare("SELECT minutes, practiced_on FROM progress WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $uid);
$stmt->execute();
$progress = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$progress) { header('Location: tracking.php'); exit; }

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $minutes = max(1, (int)($_POST['minutes'] ?? $progress['minutes']));
    $stmt = $mysqli->prepare("UPDATE progress SET minutes=? WHERE id=? AND user_id=?");
    $stmt->bind_param("iii", $minutes, $id, $uid);
    $stmt->execute();
    $stmt->close();
    header('Location: track.php'); exit;
}

include 'header.php';
?>
<h2>Edit Practice Record</h2>
<form method="post" class="card card-body">
  <div class="mb-3">
    <label class="form-label">Date</label>
    <input class="form-control" value="<?php echo htmlspecialchars($progress['practiced_on']); ?>" disabled>
  </div>
  <div class="mb-3">
    <label class="form-label">Minutes Practiced</label>
    <input class="form-control" type="number" name="minutes" value="<?php echo (int)$progress['minutes']; ?>" min="1" required>
  </div>
  <button class="btn btn-primary">Update Record</button>
</form>
<?php include 'footer.php'; ?>
