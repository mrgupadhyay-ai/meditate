<?php
require_once '../config.php';

// Enable full error reporting during development
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Get and sanitize inputs
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($email === '' || $pass === '') {
        $errors[] = 'Email and password are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }

    // 2. Only proceed if no validation errors
    if (empty($errors)) {
        // Prepare statement
        $stmt = $mysqli->prepare("SELECT id, name, email, password_hash, is_admin FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        // Use bind_result() to fetch row safely
        $stmt->bind_result($id, $name, $email_db, $password_hash, $is_admin);
        if ($stmt->fetch()) {
            // Verify password
            if (password_verify($pass, $password_hash)) {
                // Login success — store user session
                $_SESSION['user'] = [
                    'id'       => $id,
                    'name'     => $name,
                    'email'    => $email_db,
                    'is_admin' => $is_admin
                ];
                $stmt->close();
    $basePath = dirname(dirname($_SERVER['SCRIPT_NAME'])); // go up one level
if ($is_admin == 1) {
    header("Location: {$basePath}/admin/");
} else {
    header("Location: {$basePath}/dashboard.php");
}
exit;



            } else {
                $errors[] = 'Invalid credentials. Please try again.';
            }
        } else {
            $errors[] = 'No account found with that email.';
        }

        $stmt->close();
    }
}
?>


<?php include '../header.php'; ?>
<div class="login-page d-flex justify-content-center align-items-center">
  <div class="login-card shadow-lg p-4">
    <h2 class="mb-4 text-center fw-bold">Welcome Back</h2>
    <p class="text-center text-muted mb-4">Login to continue your meditation journey</p>

    <?php if ($errors): ?>
      <div class="alert alert-danger text-center">
        <?php echo implode('<br>', array_map('htmlspecialchars',$errors)); ?>
      </div>
    <?php endif; ?>

    <form method="post" class="row g-3">
      <div class="col-12">
        <label class="form-label fw-semibold">Email</label>
        <input class="form-control rounded-pill" type="email" name="email" required>
      </div>
      <div class="col-12">
        <label class="form-label fw-semibold">Password</label>
        <input class="form-control rounded-pill" type="password" name="password" required>
      </div>
      <div class="col-12 d-grid mt-3">
        <button class="btn btn-login rounded-pill py-2 fw-bold">Login</button>
      </div>
      <div class="col-12 text-center mt-2">
        <a class="text-decoration-none fw-semibold footer-link" href="auth/register.php">Create an account</a>
      </div>
    </form>
  </div>
</div>

<?php include '../footer.php'; ?>
