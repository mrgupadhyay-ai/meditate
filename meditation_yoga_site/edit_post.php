<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) {
    header('Location: /auth/login.php'); exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: forum.php'); exit; }

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $mysqli->prepare("UPDATE posts SET title=?, body=? WHERE id=?");
    $stmt->bind_param("ssi", $_POST['title'], $_POST['body'], $id);
    $stmt->execute(); $stmt->close();
    header('Location: forum.php'); exit;
}

// Fetch existing post
$stmt = $mysqli->prepare("SELECT title, body FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$post) { header('Location: forum.php'); exit; }

include 'header.php';
?>
<h2>Edit Post</h2>
<form method="post" class="card card-body">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input class="form-control" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Message</label>
    <textarea class="form-control" name="body" rows="4" required><?php echo htmlspecialchars($post['body']); ?></textarea>
  </div>
  <button class="btn btn-primary">Update Post</button>
</form>
<?php include 'footer.php'; ?>
