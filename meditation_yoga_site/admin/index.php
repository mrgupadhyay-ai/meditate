<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) { header('Location: /auth/login.php'); exit; }

$tab = $_GET['tab'] ?? 'sessions';
$msg = null;

// Handle add new item
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($tab === 'sessions') {
    $stmt = $mysqli->prepare("INSERT INTO sessions(title,description,level,duration_min,video_url,created_at) VALUES(?,?,?,?,?,NOW())");
    $stmt->bind_param("sssds", $_POST['title'], $_POST['description'], $_POST['level'], $_POST['duration_min'], $_POST['video_url']);
    $stmt->execute(); $stmt->close();
    $msg = "Session added.";
  } else if ($tab === 'contents') {
    $stmt = $mysqli->prepare("INSERT INTO contents(title,type,resource_url,created_at) VALUES(?,?,?,NOW())");
    $stmt->bind_param("sss", $_POST['title'], $_POST['type'], $_POST['resource_url']);
    $stmt->execute(); $stmt->close();
    $msg = "Content added.";
  }
}

// Fetch lists
$sessions = $mysqli->query("SELECT id,title,level FROM sessions ORDER BY created_at DESC");
$contents = $mysqli->query("SELECT id,title,type FROM contents ORDER BY created_at DESC");
?>
<?php include '../header.php'; ?>
<h2>Admin Panel</h2>
<?php if($msg): ?><div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

<ul class="nav nav-tabs mb-3">
  <li class="nav-item"><a class="nav-link <?php echo $tab==='sessions'?'active':''; ?>" href="admin/index.php?tab=sessions">Sessions</a></li>
  <li class="nav-item"><a class="nav-link <?php echo $tab==='contents'?'active':''; ?>" href="admin/index.php?tab=contents">Library</a></li>
</ul>

<?php if ($tab==='sessions'): ?>
<form method="post" class="card card-body mb-3">
  <div class="row g-2">
    <div class="col-md-4"><input class="form-control" name="title" placeholder="Title" required></div>
    <div class="col-md-2"><input class="form-control" name="level" placeholder="Level" required></div>
    <div class="col-md-2"><input class="form-control" type="number" name="duration_min" placeholder="Minutes" min="1" required></div>
    <div class="col-md-4"><input class="form-control" name="video_url" placeholder="YouTube embed URL" required></div>
    <div class="col-12"><textarea class="form-control" name="description" placeholder="Description" rows="2"></textarea></div>
    <div class="col-12 d-grid"><button class="btn btn-primary">Add Session</button></div>
  </div>
</form>

<ul class="list-group">
  <?php while ($s = $sessions->fetch_assoc()): ?>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    <span><?php echo htmlspecialchars($s['title']); ?> <span class="badge bg-secondary ms-2"><?php echo htmlspecialchars($s['level']); ?></span></span>
    <div>
      <a class="btn btn-sm btn-warning" href="edit_session.php?id=<?php echo (int)$s['id']; ?>">Edit</a>
      <a class="btn btn-sm btn-danger" href="delete_session.php?id=<?php echo (int)$s['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
    </div>
  </li>
  <?php endwhile; ?>
</ul>

<?php else: ?>
<form method="post" enctype="multipart/form-data" class="card card-body mb-3">
  <div class="row g-2">
    <div class="col-md-3"><input class="form-control" name="title" placeholder="Title" required></div>
    <div class="col-md-3"><input class="form-control" name="type" placeholder="Type (Pose/Breathing/Article)" required></div>
    <div class="col-md-3"><input class="form-control" name="resource_url" placeholder="Resource URL" required></div>
    <div class="col-md-3"><input class="form-control" type="file" name="image" accept="image/*" required></div>
    <div class="col-12 d-grid"><button class="btn btn-primary">Add Content</button></div>
  </div>
</form>

<ul class="list-group">
  <?php while ($c = $contents->fetch_assoc()): ?>
  <li class="list-group-item d-flex justify-content-between align-items-center">
  <div>
  <img src="<?php echo htmlspecialchars($c['image_url']); ?>" 
       alt="" 
       style="width:50px;height:50px;object-fit:cover;border-radius:5px;margin-right:10px;">
  <strong><?php echo htmlspecialchars($c['title']); ?></strong>
  <span class="badge bg-secondary ms-2"><?php echo htmlspecialchars($c['type']); ?></span>
</div>

    <div>
      <a class="btn btn-sm btn-warning" href="edit_content.php?id=<?php echo (int)$c['id']; ?>">Edit</a>
      <a class="btn btn-sm btn-danger" href="delete_content.php?id=<?php echo (int)$c['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
    </div>
  </li>
  <?php endwhile; ?>
</ul>
<?php endif; ?>


<?php include '../footer.php'; ?>
