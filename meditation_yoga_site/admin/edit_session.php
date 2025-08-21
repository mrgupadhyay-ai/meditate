<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) { header('Location: /auth/login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php?tab=sessions'); exit; }

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $mysqli->prepare("UPDATE sessions SET title=?, description=?, level=?, duration_min=?, video_url=? WHERE id=?");
    $stmt->bind_param("sssisi", $_POST['title'], $_POST['description'], $_POST['level'], $_POST['duration_min'], $_POST['video_url'], $id);
    $stmt->execute(); $stmt->close();
    header('Location: index.php?tab=sessions'); exit;
}

// Fetch session
$stmt = $mysqli->prepare("SELECT title,description,level,duration_min,video_url FROM sessions WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$session = $stmt->get_result()->fetch_assoc();
$stmt->close();
if(!$session){ header('Location: index.php?tab=sessions'); exit; }

include '../header.php';
?>
<h2>Edit Session</h2>
<form method="post" class="card card-body">
  <div class="row g-2">
    <div class="col-md-4"><input class="form-control" name="title" value="<?php echo htmlspecialchars($session['title']); ?>" required></div>
    <div class="col-md-2"><input class="form-control" name="level" value="<?php echo htmlspecialchars($session['level']); ?>" required></div>
    <div class="col-md-2"><input class="form-control" type="number" name="duration_min" min="1" value="<?php echo (int)$session['duration_min']; ?>" required></div>
    <div class="col-md-4"><input class="form-control" name="video_url" value="<?php echo htmlspecialchars($session['video_url']); ?>" required></div>
    <div class="col-12"><textarea class="form-control" name="description" rows="2"><?php echo htmlspecialchars($session['description']); ?></textarea></div>
    <div class="col-12 d-grid"><button class="btn btn-primary">Update</button></div>
  </div>
</form>
<?php include '../footer.php'; ?>
