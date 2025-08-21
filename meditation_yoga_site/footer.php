</main>

<footer class="custom-footer text-center text-light">
  <div class="container py-5">
    <!-- Logo / Tagline -->
    <h4 class="fw-bold mb-3" style="color:black;">🧘‍♀️ Meditation & Yoga</h4>
    <p class="mb-4" style="color:black;">Find your inner peace, build your balance, and stay mindful every day.</p>

    <!-- Quick Links -->
    <div class="row mb-4">
      <div class="col-md-4 mb-3">
        <h6 class="fw-bold text-uppercase mb-2" style="color:black;">Explore</h6>
        <a href="sessions.php" class="footer-link d-block">Sessions</a>
        <a href="content.php" class="footer-link d-block">Library</a>
        <a href="forum.php" class="footer-link d-block">Community</a>
        <a href="track.php" class="footer-link d-block">Tracking</a>
      </div>
      <div class="col-md-4 mb-3">
        <h6 class="fw-bold text-uppercase mb-2" style="color:black;" >Account</h6>
        <?php if (!isset($_SESSION['user'])): ?>
          <a href="auth/login.php" class="footer-link d-block">Login</a>
          <a href="auth/register.php" class="footer-link d-block">Sign Up</a>
        <?php else: ?>
          <a href="dashboard.php" class="footer-link d-block">Dashboard</a>
          <a href="auth/logout.php" class="footer-link d-block">Logout</a>
        <?php endif; ?>
      </div>
      <div class="col-md-4 mb-3">
        <h6 class="fw-bold text-uppercase mb-2" style="color:black;">Follow Us</h6>
        <div class="d-flex justify-content-center gap-3">
          <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-icon" style="hover"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
    </div>

    <!-- Divider -->
    <hr class="footer-divider my-4">

    <!-- Copyright -->
    <strong style="color:black;">&copy; <?php echo date('Y'); ?> Meditation & Yoga. Built with PHP + MySQL.<br>Made by ASHIWANI  PANDEY , SAURABH  TIWARI & HARIOM  TIWARI </strong>
    
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/app.js"></script>
</body>
</html>
