<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GlobeTrek Holidays</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
/* Full-page background */
body {
    background: url('all.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #fff;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* Navbar */
.navbar-dark .navbar-nav .nav-link {
    color: rgba(255,255,255,.9);
}
.navbar-dark .navbar-nav .nav-link.active {
    color: #0d6efd;
}

/* Banner with transparent container */
.banner {
    text-align: center;
    padding: 120px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
}
.banner .banner-content {
    background: transparent;
    padding: 50px;
    border-radius: 20px;
    max-width: 800px;
    width: 90%;
}
.banner h1 {
    font-size: 50px;
    font-weight: bold;
    color: #fff;
}
.banner p {
    font-size: 24px;
    color: #fff;
}

/* Pills Overlay */
#pillsOverlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.7);
    z-index: 9999;
    overflow-y: auto;
    padding-top: 50px;
}
#pillsOverlay .card {
    max-width: 500px;
    margin: auto;
}

/* Buttons */
.btn-gradient {
    background: linear-gradient(45deg, #0d6efd, #6610f2);
    border: none;
    border-radius: 50px;
    transition: transform 0.2s, box-shadow 0.2s;
    color: white;
}
.btn-gradient:hover {
    transform: scale(1.1);
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
}

/* Unique login/register buttons */
.btn-unique {
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    color: white;
    font-weight: bold;
    border-radius: 50px;
    padding: 12px 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
}
.btn-unique:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    background: linear-gradient(90deg, #6610f2, #0d6efd);
}

/* Close button animation */
#closePillsBtn {
    font-weight: bold;
    letter-spacing: 1px;
    border-radius: 50px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    position: relative;
    overflow: hidden;
}
#closePillsBtn:hover {
    transform: scale(1.1);
    box-shadow: 0 0 15px rgba(220, 53, 69, 0.6);
}
#closePillsBtn .btn-overlay {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.2);
    transform: skewX(-20deg);
    transition: left 0.5s ease;
    border-radius: 50px;
}
#closePillsBtn:hover .btn-overlay {
    left: 200%;
}
#closePillsBtn .btn-text {
    position: relative;
    z-index: 2;
}

/* Footer */
footer {
    background: #212529;
    color: white;
    padding: 20px 0;
    text-align: center;
    margin-top: auto;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
  <a class="navbar-brand" href="#">GlobeTrek Holidays</a>
  <div class="ms-auto">
    <?php if(isset($_SESSION['username'])): ?>
      <span class="me-3 text-white">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> !</span>
      <a href="logout.php" class="btn btn-danger btn-sm fw-bold shadow-sm rounded-pill px-4 py-2">
        <i class="fas fa-sign-out-alt me-2"></i> Logout
      </a>
    <?php else: ?>
      <button id="showPillsBtn" class="btn btn-gradient btn-lg shadow-lg text-white px-4 py-2">
        <i class="fas fa-user-plus me-2"></i> Register / Login
      </button>
    <?php endif; ?>
  </div>
</nav>

<!-- Pills Overlay -->
<div id="pillsOverlay">
  <div class="card p-4 mt-5">
    <ul class="nav nav-pills nav-justified mb-3" id="ex1" role="tablist">
      <li class="nav-item" role="presentation">
        <a class="nav-link active" id="tab-login" href="#pills-login" role="tab">Login</a>
      </li>
      <li class="nav-item" role="presentation">
        <a class="nav-link" id="tab-register" href="#pills-register" role="tab">Register</a>
      </li>
    </ul>

    <div class="tab-content">
      <!-- LOGIN -->
      <div class="tab-pane fade show active" id="pills-login" role="tabpanel">
        <form method="post" action="login.php" class="p-4 bg-light rounded shadow" style="max-width: 400px; margin:auto;">
          <h3 class="mb-4 text-center">Login</h3>
          <div class="mb-3">
            <label for="loginEmail" class="form-label">Email</label>
            <input type="text" name="email" id="loginEmail" class="form-control" placeholder="Enter your email" required>
          </div>
          <div class="mb-3">
            <label for="loginPassword" class="form-label">Password</label>
            <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Enter your password" required>
          </div>
          <button type="submit" class="btn btn-unique w-100">Login</button>
        </form>
      </div>

      <!-- REGISTER -->
      <div class="tab-pane fade" id="pills-register" role="tabpanel">
        <form method="post" action="signup.php" class="p-4 bg-light rounded shadow" style="max-width: 400px; margin:auto;">
          <h3 class="mb-4 text-center">Register</h3>
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" placeholder="Choose a username" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Enter a password" required>
          </div>
          <button type="submit" class="btn btn-unique w-100 mb-2">Register</button>
        </form>
      </div>
    </div>

    <button id="closePillsBtn" class="btn btn-danger btn-lg position-relative overflow-hidden mt-3">
      <span class="btn-text">Close</span>
      <span class="btn-overlay"></span>
    </button>
  </div>
</div>

<!-- Banner -->
<main>
  <section class="banner">
    <div class="banner-content">
      <h1>Explore the World with GlobeTrek Holidays</h1>
      <p>Custom tours, unforgettable experiences.</p>
      <a href="packages.php" class="btn btn-gradient btn-lg text-white fw-bold">
        View Packages
      </a>
    </div>
  </section>
</main>

<!-- Footer -->
<footer>
  <p>&copy; <?php echo date("Y"); ?> GlobeTrek Holidays. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Show Pills Overlay
document.getElementById('showPillsBtn').addEventListener('click', () => {
  document.getElementById('pillsOverlay').style.display = 'block';
});
// Close Pills Overlay
document.getElementById('closePillsBtn').addEventListener('click', () => {
  document.getElementById('pillsOverlay').style.display = 'none';
});
// Switch tabs
const tabLinks = document.querySelectorAll('#ex1 .nav-link');
tabLinks.forEach(link => {
  link.addEventListener('click', function(e){
    e.preventDefault();
    tabLinks.forEach(l=>l.classList.remove('active'));
    this.classList.add('active');
    document.querySelectorAll('.tab-pane').forEach(pane=>pane.classList.remove('show','active'));
    const target = document.querySelector(this.getAttribute('href'));
    target.classList.add('show','active');
  });
});
</script>

</body>
</html>
