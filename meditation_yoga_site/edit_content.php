<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) { header('Location: ../auth/login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT title,type,resource_url,image_url FROM contents WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$content = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$content) { header('Location: admin.php?tab=contents'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $type = trim($_POST['type']);
    $resource_url = trim($_POST['resource_url']);
    $image_url = $content['image_url'];

    // Handle new image upload
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
        $image_url = 'uploads/' . $filename;
    }

    $stmt = $mysqli->prepare("UPDATE contents SET title=?, type=?, resource_url=?, image_url=? WHERE id=?");
    $stmt->bind_param("ssssi", $title, $type, $resource_url, $image_url, $id);
    $stmt->execute();
    $stmt->close();

    header('Location: admin.php?tab=contents'); exit;
}
include '../header.php';
?>
<h2>Edit Content</h2>
<form method="post" enctype="multipart/form-data" class="card card-body">
  <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title" value="<?php echo htmlspecialchars($content['title']); ?>" required></div>
  <div class="mb-3"><label class="form-label">Type</label><input class="form-control" name="type" value="<?php echo htmlspecialchars($content['type']); ?>" required></div>
  <div class="mb-3"><label class="form-label">Resource URL</label><input class="form-control" name="resource_url" value="<?php echo htmlspecialchars($content['resource_url']); ?>" required></div>
  <div class="mb-3">
    <label class="form-label">Image</label><br>
    <img src="../<?php echo htmlspecialchars($content['image_url']); ?>" style="width:80px;height:80px;object-fit:cover;border-radius:5px;">
    <input class="form-control mt-2" type="file" name="image" accept="image/*">
  </div>
  <button class="btn btn-primary">Update</button>
</form>
<?php include '../footer.php'; ?>
