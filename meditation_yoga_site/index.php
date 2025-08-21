<?php include 'header.php'; ?>

<!-- Hero Section -->
<div class="py-5 text-white" style="background: linear-gradient(135deg,#4facfe,#00f2fe);">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4">
        <h1 class="display-3 fw-bold">Meditation & Yoga for Every Lifestyle</h1>
        <p class="lead mb-4">
          Access guided video sessions, build consistent routines, explore an expert library, and join a thriving community — all in one place.
        </p>
        <a href="sessions.php" class="btn btn-light btn-lg me-3 shadow">Start a Session</a>
        <a href="auth/register.php" class="btn btn-outline-light btn-lg shadow">Join Free</a>
      </div>
      <div class="col-lg-6">
        <div class="ratio ratio-16x9 rounded shadow">
          <iframe src="https://www.youtube.com/embed/inpok4MKVLM" title="Guided Meditation" allowfullscreen></iframe>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Why Choose Us -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Why Choose Our Platform?</h2>
      <p class="text-muted">Everything you need to start and grow your mindfulness journey.</p>
    </div>
    <div class="row text-center g-4">
      <div class="col-md-3">
        <div class="p-4 bg-white rounded shadow h-100">
          <i class="bi bi-play-circle display-4 text-primary mb-3"></i>
          <h5>Step-by-Step Sessions</h5>
          <p class="text-muted">Expert-guided meditation and yoga videos for all skill levels.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="p-4 bg-white rounded shadow h-100">
          <i class="bi bi-clock-history display-4 text-success mb-3"></i>
          <h5>Daily Habit Building</h5>
          <p class="text-muted">Streak reminders and progress tracking to keep you consistent.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="p-4 bg-white rounded shadow h-100">
          <i class="bi bi-journal-richtext display-4 text-warning mb-3"></i>
          <h5>Knowledge Library</h5>
          <p class="text-muted">Yoga poses, breathing exercises, and calming techniques.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="p-4 bg-white rounded shadow h-100">
          <i class="bi bi-people-fill display-4 text-danger mb-3"></i>
          <h5>Community Support</h5>
          <p class="text-muted">Learn, share, and grow together with our forums and groups.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Popular Sessions Preview -->
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold">Popular Sessions</h2>
      <a href="sessions.php" class="btn btn-outline-primary btn-sm">View All</a>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow h-100">
          <img src="static/images/session1.jpg" class="card-img-top" alt="Morning Yoga">
          <div class="card-body">
            <h5 class="card-title">Morning Yoga Flow</h5>
            <p class="text-muted">15 min • Beginner</p>
            <a href="sessions.php" class="btn btn-primary btn-sm">Try Now</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow h-100">
          <img src="static/images/session2.jpg" class="card-img-top" alt="Stress Relief">
          <div class="card-body">
            <h5 class="card-title">Stress Relief Meditation</h5>
            <p class="text-muted">10 min • All Levels</p>
            <a href="sessions.php" class="btn btn-primary btn-sm">Try Now</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow h-100">
          <img src="static/images/session3.jpg" class="card-img-top" alt="Advanced Breathwork">
          <div class="card-body">
            <h5 class="card-title">Advanced Breathwork</h5>
            <p class="text-muted">20 min • Advanced</p>
            <a href="sessions.php" class="btn btn-primary btn-sm">Try Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Library Articles -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold">Featured Library</h2>
      <a href="content.php" class="btn btn-outline-primary btn-sm">Explore More</a>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow h-100">
          <img src="static/images/article1.jpg" class="card-img-top" alt="Yoga Basics">
          <div class="card-body">
            <h5 class="card-title">Yoga Poses for Beginners</h5>
            <p class="text-muted">Start your yoga journey with simple and safe postures.</p>
            <a href="content.php" class="btn btn-sm btn-outline-primary">Read More</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow h-100">
          <img src="static/images/article2.jpg" class="card-img-top" alt="Breathing Techniques">
          <div class="card-body">
            <h5 class="card-title">Breathing Techniques to Reduce Anxiety</h5>
            <p class="text-muted">Learn powerful breathwork practices to calm your mind.</p>
            <a href="content.php" class="btn btn-sm btn-outline-primary">Read More</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow h-100">
          <img src="static/images/article3.jpg" class="card-img-top" alt="Meditation Tips">
          <div class="card-body">
            <h5 class="card-title">Meditation Tips for Busy People</h5>
            <p class="text-muted">Practical advice to fit mindfulness into your daily schedule.</p>
            <a href="content.php" class="btn btn-sm btn-outline-primary">Read More</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Stats Section -->
<section class="py-5 text-white" style="background: linear-gradient(135deg,#43e97b,#38f9d7);">
  <div class="container text-center">
    <div class="row g-4">
      <div class="col-md-4">
        <h1 class="fw-bold">10k+</h1>
        <p>Active Users</p>
      </div>
      <div class="col-md-4">
        <h1 class="fw-bold">500+</h1>
        <p>Guided Sessions</p>
      </div>
      <div class="col-md-4">
        <h1 class="fw-bold">99%</h1>
        <p>Positive Feedback</p>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">What Our Users Say</h2>
      <p class="text-muted">Hear from people improving their lives every day.</p>
    </div>
    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active text-center">
          <blockquote class="blockquote">
            <p>"This app changed my mornings completely. I feel more calm and productive!"</p>
            <footer class="blockquote-footer">Anjali Sharma</footer>
          </blockquote>
        </div>
        <div class="carousel-item text-center">
          <blockquote class="blockquote">
            <p>"The yoga sessions are amazing — easy to follow and super effective."</p>
            <footer class="blockquote-footer">Rahul Verma</footer>
          </blockquote>
        </div>
        <div class="carousel-item text-center">
          <blockquote class="blockquote">
            <p>"I’ve made real friends in the community. It's more than just an app."</p>
            <footer class="blockquote-footer">Neha Kapoor</footer>
          </blockquote>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </div>
</section>

<!-- Call to Action -->
<section class="py-5 text-center text-white" style="background: linear-gradient(135deg,#4facfe,#00f2fe);">
  <div class="container">
    <h2 class="fw-bold mb-3">Begin Your Mindfulness Journey Today</h2>
    <p class="lead mb-4">Join thousands already transforming their health, happiness, and productivity.</p>
    <a href="auth/register.php" class="btn btn-light btn-lg shadow">Sign Up Free</a>
  </div>
</section>

<?php include 'footer.php'; ?>
