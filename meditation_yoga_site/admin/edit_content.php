<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) { header('Location: /auth/login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php?tab=contents'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $mysqli->prepare("UPDATE contents SET title=?, type=?, resource_url=? WHERE id=?");
    $stmt->bind_param("sssi", $_POST['title'], $_POST['type'], $_POST['resource_url'], $id);
    $stmt->execute(); $stmt->close();
    header('Location: index.php?tab=contents'); exit;
}

$stmt = $mysqli->prepare("SELECT title,type,resource_url FROM contents WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$content = $stmt->get_result()->fetch_assoc();
$stmt->close();
if(!$content){ header('Location: index.php?tab=contents'); exit; }

include '../header.php';
?>
<h2>Edit Content</h2>
<form method="post" class="card card-body">
  <div class="row g-2">
    <div class="col-md-5"><input class="form-control" name="title" value="<?php echo htmlspecialchars($content['title']); ?>" required></div>
    <div class="col-md-3"><input class="form-control" name="type" value="<?php echo htmlspecialchars($content['type']); ?>" required></div>
    <div class="col-md-4"><input class="form-control" name="resource_url" value="<?php echo htmlspecialchars($content['resource_url']); ?>" required></div>
    <div class="col-12 d-grid"><button class="btn btn-primary">Update</button></div>
  </div>
</form>
<?php include '../footer.php'; ?>
