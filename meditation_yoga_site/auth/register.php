<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $pass === '') {
        $errors[] = 'All fields are required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email.';
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email already registered.';
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare("INSERT INTO users(name,email,password_hash,created_at) VALUES(?,?,?,NOW())");
        $stmt->bind_param("sss", $name, $email, $hash);
        if ($stmt->execute()) {
            $_SESSION['user'] = [
                'id' => $stmt->insert_id,
                'name' => $name,
                'email' => $email,
                'is_admin' => 0
            ];

            // Correct way to build path dynamically
            $basePath = dirname(dirname($_SERVER['SCRIPT_NAME']));
            header("Location: {$basePath}/dashboard.php");
            exit;
        } else {
            $errors[] = 'Registration failed.';
        }
        $stmt->close();
    }
}
?>
<?php include '../header.php'; ?>
<div class="register-page d-flex justify-content-center align-items-center">
  <div class="register-card shadow-lg p-4">
    <h2 class="mb-4 text-center fw-bold">Create Your Account</h2>
    <p class="text-center text-muted mb-4">Join us and start your mindfulness journey</p>

    <?php if ($errors): ?>
      <div class="alert alert-danger text-center">
        <?php echo implode('<br>', array_map('htmlspecialchars',$errors)); ?>
      </div>
    <?php endif; ?>

    <form method="post" class="row g-3">
      <div class="col-12">
        <label class="form-label fw-semibold">Name</label>
        <input class="form-control rounded-pill" name="name" required>
      </div>
      <div class="col-12">
        <label class="form-label fw-semibold">Email</label>
        <input class="form-control rounded-pill" type="email" name="email" required>
      </div>
      <div class="col-12">
        <label class="form-label fw-semibold">Password</label>
        <input class="form-control rounded-pill" type="password" name="password" minlength="6" required>
      </div>
      <div class="col-12 d-grid mt-3">
        <button class="btn btn-register rounded-pill py-2 fw-bold">Sign Up</button>
      </div>
      <div class="col-12 text-center mt-2">
        <a class="text-decoration-none fw-semibold footer-link" href="auth/login.php">Already have an account? Login</a>
      </div>
    </form>
  </div>
</div>

<?php include '../footer.php'; ?>
