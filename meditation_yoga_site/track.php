<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user'])) { header('Location: auth/login.php'); exit; }
$uid = $_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $minutes = max(1, (int)($_POST['minutes'] ?? 10));
  $stmt = $mysqli->prepare("INSERT INTO progress(user_id, minutes, practiced_on) VALUES(?,?,CURDATE())");
  $stmt->bind_param("ii", $uid, $minutes);
  $stmt->execute(); $stmt->close();
}
$result = $mysqli->prepare("
    SELECT id, practiced_on, minutes 
    FROM progress 
    WHERE user_id=? 
    ORDER BY practiced_on DESC 
    LIMIT 30
");
$result->bind_param("i", $uid);
$result->execute();
$data = $result->get_result()->fetch_all(MYSQLI_ASSOC);
$result->close();

?>
<?php include 'header.php'; ?>
<h2>Your Tracking</h2>
<form method="post" class="row g-2 mb-3">
  <div class="col-md-4">
    <input class="form-control" type="number" name="minutes" placeholder="Minutes practiced today" min="1" value="10">
  </div>
  <div class="col-md-2">
    <button class="btn btn-primary">Log Today</button>
  </div>
</form>
<table class="table table-striped">
  <thead><tr><th>Date</th><th>Minutes</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach($data as $r): ?>
      <tr>
        <td><?php echo htmlspecialchars($r['practiced_on']); ?></td>
        <td><?php echo (int)$r['minutes']; ?></td>
        <td>
          <a class="btn btn-sm btn-warning" href="update_progress.php?id=<?php echo (int)$r['id']; ?>">Edit</a>
          <a class="btn btn-sm btn-danger" href="delete_progress.php?id=<?php echo (int)$r['id']; ?>" onclick="return confirm('Are you sure you want to delete this entry?');">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include 'footer.php'; ?>
