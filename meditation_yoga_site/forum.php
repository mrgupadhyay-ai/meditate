<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$errors = [];

// Handle new post submission
if (isset($_SESSION['user']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    if ($title === '' || $body === '') {
        $errors[] = 'Title and message are required.';
    }
    if (!$errors) {
        $stmt = $mysqli->prepare("INSERT INTO posts(user_id,title,body,created_at) VALUES(?,?,?,NOW())");
        $stmt->bind_param("iss", $_SESSION['user']['id'], $title, $body);
        $stmt->execute();
        $stmt->close();
    }
}

// Fetch posts
$posts = $mysqli->query("SELECT p.id,p.title,p.body,p.created_at,u.name 
                         FROM posts p 
                         JOIN users u ON u.id=p.user_id 
                         ORDER BY p.created_at DESC");
?>
<?php include 'header.php'; ?>

<div class="container py-4">

    <h2 class="text-center mb-4 fw-bold text-primary">
        <i class="bi bi-chat-dots"></i> Community Forum
    </h2>

    <?php if ($errors): ?>
        <div class="alert alert-danger shadow-sm">
            <?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['user'])): ?>
        <!-- Post form -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white fw-bold">
                Share your thoughts
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input class="form-control" name="title" placeholder="Topic title">
                        </div>
                        <div class="col-md-6">
                            <input class="form-control" name="body" placeholder="Write your message...">
                        </div>
                        <div class="col-md-2 d-grid">
                            <button class="btn btn-success">
                                <i class="bi bi-send-fill"></i> Post
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center shadow-sm">
            <i class="bi bi-info-circle"></i> Please 
            <a href="auth/login.php" class="alert-link">login</a> to post.
        </div>
    <?php endif; ?>

    <!-- Forum posts -->
    <?php while ($p = $posts->fetch_assoc()): ?>
  <div class="card mb-2">
    <div class="card-body">
      <h5 class="card-title"><?php echo htmlspecialchars($p['title']); ?></h5>
      <p class="card-text"><?php echo nl2br(htmlspecialchars($p['body'])); ?></p>
      <small class="text-muted">
        By <?php echo htmlspecialchars($p['name']); ?> • <?php echo htmlspecialchars($p['created_at']); ?>
      </small>
      <?php if (isset($_SESSION['user']) && $_SESSION['user']['is_admin'] == 1): ?>
        <div class="mt-2">
          <a class="btn btn-sm btn-warning" href="edit_post.php?id=<?php echo (int)$p['id']; ?>">Edit</a>
          <a class="btn btn-sm btn-danger" href="delete_post.php?id=<?php echo (int)$p['id']; ?>" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endwhile; ?>


</div>

<?php include 'footer.php'; ?>

