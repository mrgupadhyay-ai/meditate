<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$result = $mysqli->query("SELECT id,title,type,resource_url,image_url FROM contents ORDER BY created_at DESC");
?>
<?php include 'header.php'; ?>

<h2 class="mb-3">Library</h2>
<p class="text-muted mb-4">Yoga poses, meditation practices, and breathing exercises.</p>

<div class="list-group">
<?php while ($c = $result->fetch_assoc()): ?>
  <div class="list-group-item d-flex align-items-center justify-content-between" 
       style="border:1px solid #ddd; border-radius:10px; margin-bottom:12px; padding:12px; transition:all 0.3s;"
       onmouseover="this.style.backgroundColor='#f9f9f9'; this.style.transform='scale(1.02)';"
       onmouseout="this.style.backgroundColor='white'; this.style.transform='scale(1)';">
       
    <a class="d-flex align-items-center text-decoration-none text-dark" 
       href="<?php echo htmlspecialchars($c['resource_url']); ?>" 
       target="_blank" 
       style="flex:1; transition:color 0.3s;"
       onmouseover="this.style.color='#007bff';" 
       onmouseout="this.style.color='black';">
       
      <img src="<?php echo !empty($c['image_url']) ? htmlspecialchars($c['image_url']) : 'default.jpg'; ?>" 
           alt="" 
           style="width:70px;height:70px;object-fit:cover;border-radius:8px;margin-right:15px; border:1px solid #ccc;">
           
      <div>
        <strong style="font-size:1.1rem;"><?php echo htmlspecialchars($c['title']); ?></strong><br>
        <span class="badge bg-secondary mt-1"><?php echo htmlspecialchars($c['type']); ?></span>
      </div>
    </a>

    <?php if (isset($_SESSION['user']) && $_SESSION['user']['is_admin'] == 1): ?>
      <div class="ms-3">
        <a class="btn btn-sm btn-warning me-1" href="admin/edit_content.php?id=<?php echo (int)$c['id']; ?>">Edit</a>
        <a class="btn btn-sm btn-danger" href="admin/delete_content.php?id=<?php echo (int)$c['id']; ?>" 
           onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
      </div>
    <?php endif; ?>
    
  </div>
<?php endwhile; ?>
</div>

<?php include 'footer.php'; ?>
