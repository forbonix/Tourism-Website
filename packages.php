<?php
session_start();

// Packages array
$packages = [
    ["name"=>"Paris, France", "desc"=>"", "img"=>"paris.jpg"],
    ["name"=>"New York, USA", "desc"=>"", "img"=>"new_york.jpeg"],
    ["name"=>"Tokyo, Japan", "desc"=>"", "img"=>"Tokio.jpg"],
    ["name"=>"Rome, Italy", "desc"=>"", "img"=>"rome.jpg"],
    ["name"=>"Bali, Indonesia", "desc"=>"", "img"=>"bali.webp"],
    ["name"=>"Sydney, Australia", "desc"=>"", "img"=>"sydney.jpeg"],
    ["name"=>"Cape Town, South Africa", "desc"=>"", "img"=>"cape.avif"],
    ["name"=>"Maldives", "desc"=>"", "img"=>"maldives.jpg"],
    ["name"=>"Dubai, UAE", "desc"=>"", "img"=>"dubai.jpeg"],
    ["name"=>"Switzerland", "desc"=>"", "img"=>"switzerland.webp"],
    ["name"=>"Singapore", "desc"=>"", "img"=>"singapore.jpg"],
    ["name"=>"Cairo, Egypt", "desc"=>"", "img"=>"cairo.jpg"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GlobeTrek Holidays - Packages</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f8f9fa; }
.card img { height:200px; object-fit:cover; }
footer { background: #212529; color: white; padding: 20px 0; text-align: center; cursor: default; }
.package-card { cursor: pointer; transition: transform 0.2s; }
.package-card:hover { transform: scale(1.02); }

/* Overlay for login/register */
#pillsOverlay {
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.7);
    z-index:9999;
    overflow:auto;
    padding:50px 20px;
}
#pillsOverlay .card { max-width:420px; margin:auto; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
  <a class="navbar-brand" href="#">GlobeTrek Holidays</a>
  <div class="ms-auto">
    <?php if(isset($_SESSION['username'])): ?>
      <span class="me-3 text-white">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> !</span>
      <a href="logout.php" class="btn btn-danger btn-sm fw-bold rounded-pill px-4 py-2">
        Logout
      </a>
    <?php else: ?>
      <button id="showPillsBtn" class="btn btn-primary btn-lg text-white px-4 py-2">
        Register / Login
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
          <button type="submit" class="btn btn-primary w-100">Login</button>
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
          <button type="submit" class="btn btn-success w-100">Register</button>
        </form>
      </div>
    </div>

    <button id="closePillsBtn" class="btn btn-danger w-100 mt-3">Close</button>
  </div>
</div>

<!-- Packages -->
<div class="container mt-4">
<h1 class="text-center mb-4">Top Travel Destinations</h1>
<div class="row g-4">
    <?php foreach($packages as $pkg): ?>
    <div class="col-md-4">
      <a href="package_details.php?place=<?php echo urlencode($pkg['name']); ?>" class="text-decoration-none text-dark">
        <div class="card shadow package-card">
          <img src="<?php echo $pkg['img']; ?>" class="card-img-top" alt="<?php echo $pkg['name']; ?>">
          <div class="card-body">
            <h5 class="card-title"><?php echo $pkg['name']; ?></h5>
            <p class="card-text"><?php echo $pkg['desc']; ?></p>
          </div>
        </div>
      </a>
    </div>
    <?php endforeach; ?>
</div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; <?php echo date("Y"); ?> GlobeTrek Holidays. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Show overlay
document.getElementById('showPillsBtn')?.addEventListener('click', function(){
  document.getElementById('pillsOverlay').style.display = 'block';
});

// Close overlay
document.getElementById('closePillsBtn').addEventListener('click', function(){
  document.getElementById('pillsOverlay').style.display = 'none';
});

// Tab switching
document.querySelectorAll('#ex1 .nav-link').forEach(link => {
  link.addEventListener('click', function(e){
    e.preventDefault();
    document.querySelectorAll('#ex1 .nav-link').forEach(l => l.classList.remove('active'));
    this.classList.add('active');
    document.querySelectorAll('.tab-pane').forEach(tp => tp.classList.remove('show','active'));
    const target = document.querySelector(this.getAttribute('href'));
    target.classList.add('show','active');
  });
});
</script>
</body>
</html>
