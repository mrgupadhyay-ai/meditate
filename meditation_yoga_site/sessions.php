<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Fetch sessions
$result = $mysqli->query("SELECT id,title,level,duration_min,video_url FROM sessions ORDER BY created_at DESC");
?>
<?php include 'header.php'; ?>
<h2>Guided Sessions</h2>
<p class="text-muted">Meditation and yoga sessions (beginner to advanced).</p>
<div class="row g-3">
<?php while ($s = $result->fetch_assoc()): ?>
  <div class="col-md-4">
    <div class="card h-100">
      <div class="ratio ratio-16x9">
        <iframe src="<?php echo htmlspecialchars($s['video_url']); ?>" title="session"></iframe>
      </div>
      <div class="card-body">
        <h5 class="card-title"><?php echo htmlspecialchars($s['title']); ?></h5>
        <p class="card-text">
          <span class="badge bg-secondary"><?php echo htmlspecialchars($s['level']); ?></span> • <?php echo (int)$s['duration_min']; ?> min
        </p>
        <a class="btn btn-primary" href="session_view.php?id=<?php echo (int)$s['id']; ?>">Open</a>

        <?php if (isset($_SESSION['user']) && $_SESSION['user']['is_admin'] == 1): ?>
          <a class="btn btn-warning btn-sm mt-2" href="edit_session.php?id=<?php echo (int)$s['id']; ?>">Edit</a>
          <a class="btn btn-danger btn-sm mt-2" href="delete_session.php?id=<?php echo (int)$s['id']; ?>" onclick="return confirm('Are you sure you want to delete this session?');">Delete</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endwhile; ?>
</div>
<?php include 'footer.php'; ?>
