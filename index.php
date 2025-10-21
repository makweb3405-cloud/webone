<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Car Maintenance & Inventory System</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <!-- Swiper CSS -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css"
  />

  <style>
    /* Fade & slide animation for hero */
    .fade-slide-up {
      opacity: 0;
      transform: translateY(20px);
      animation-fill-mode: forwards;
      animation-timing-function: ease-out;
      animation-duration: 1s;
      animation-name: fadeSlideUp;
    }
    @keyframes fadeSlideUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Navbar and footer fade-in */
    .fade-in {
      opacity: 0;
      animation-fill-mode: forwards;
      animation-timing-function: ease-in;
      animation-duration: 1s;
      animation-name: fadeIn;
      animation-delay: 0.3s;
    }
    @keyframes fadeIn {
      to {
        opacity: 1;
      }
    }

    /* Button hover effect */
    .btn-primary:hover,
    .btn-primary:focus {
      transform: translateY(-3px);
      transition: transform 0.3s ease;
      box-shadow: 0 5px 10px rgba(0, 123, 255, 0.3);
    }

    /* Swiper container styling */
    .swiper {
      width: 100%;
      max-width: 900px;
      margin: 0 auto;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .swiper-slide {
      position: relative;
      text-align: center;
      color: #fff;
    }

    .swiper-slide img {
      width: 100%;
      height: 400px;
      object-fit: cover;
      filter: brightness(0.7);
    }

    /* Caption styles */
    .slide-caption {
      position: absolute;
      bottom: 30px;
      left: 20px;
      right: 20px;
      background: rgba(0, 0, 0, 0.55);
      border-radius: 8px;
      padding: 20px;
      text-align: left;
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.6s ease;
    }

    /* Show caption when active slide */
    .swiper-slide-active .slide-caption {
      opacity: 1;
      transform: translateY(0);
    }

    .slide-caption h5 {
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
    }

    .slide-caption p {
      font-size: 1rem;
    }

    /* Navigation buttons color */
    .swiper-button-prev,
    .swiper-button-next {
      color: #007bff;
      filter: drop-shadow(0 0 1px rgba(0,0,0,0.5));
    }

    /* Pagination bullets */
    .swiper-pagination-bullet {
      background: #007bff;
      opacity: 0.7;
    }
    .swiper-pagination-bullet-active {
      opacity: 1;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fade-in">
  <div class="container">
    <a class="navbar-brand" href="#">CarMaintSys</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['login_username'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="dashboard.php">
              <i class="bi bi-speedometer2"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <span class="nav-link text-white">
              <i class="bi bi-person-circle"></i>
              <?= htmlspecialchars($_SESSION['login_username']) ?>
              (<?= htmlspecialchars($_SESSION['user_role']) ?>)
            </span>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
              <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="register.php"><i class="bi bi-person-plus"></i> Register</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<header class="bg-light text-center py-5">
  <div class="container">
    <h1 class="display-4 fade-slide-up" style="animation-delay: 0.2s;">Welcome to Car Maintenance & Inventory System</h1>
    <p class="lead fade-slide-up" style="animation-delay: 0.4s;">Manage vehicle repairs, maintenance, and inventory with ease.</p>
    <?php if (!isset($_SESSION['login_username'])): ?>
      <button class="btn btn-primary btn-lg fade-slide-up" style="animation-delay: 0.6s;" data-bs-toggle="modal" data-bs-target="#loginModal">
        <i class="bi bi-box-arrow-in-right"></i> Login Now
      </button>
    <?php endif; ?>
  </div>
</header>

<!-- Swiper Slider Section -->
<div class="container mt-5">
  <h2 class="mb-4 text-center fade-slide-up" style="animation-delay: 0.8s;">Our Services</h2>

  <div class="swiper" aria-label="Car Maintenance Features">
    <div class="swiper-wrapper">
      <div class="swiper-slide">
        <img src="images/image1.png" alt="Mechanical Work" />
        <div class="slide-caption">
          <h5><i class="bi bi-tools"></i> Mechanical Work</h5>
          <p>Expert repair and diagnostics to keep your vehicles running smoothly.</p>
        </div>
      </div>
      <div class="swiper-slide">
        <img src="images/image2.png" alt="Maintenance Services" />
        <div class="slide-caption">
          <h5><i class="bi bi-wrench-adjustable"></i> Maintenance Services</h5>
          <p>Regular upkeep and inspections to prevent breakdowns.</p>
        </div>
      </div>
      <div class="swiper-slide">
        <img src="images/image3.png" alt="Inventory Management" />
        <div class="slide-caption">
          <h5><i class="bi bi-box-seam"></i> Inventory Management</h5>
          <p>Track parts and supplies efficiently with our inventory system.</p>
        </div>
      </div>
    </div>

    <!-- Navigation buttons -->
    <div class="swiper-button-prev" tabindex="0" role="button" aria-label="Previous slide"></div>
    <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"></div>

    <!-- Pagination -->
    <div class="swiper-pagination"></div>
  </div>
</div>

<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="loginForm" method="POST" action="login.php" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="loginModalLabel"><i class="bi bi-box-arrow-in-right"></i> Login</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div id="loginError" class="alert alert-danger <?php if(!isset($_SESSION['login_error'])) echo 'd-none'; ?>">
  <?= $_SESSION['login_error'] ?? '' ?>
</div>
<?php unset($_SESSION['login_error']); ?>


        <div class="mb-3">
          <label for="loginUsername" class="form-label">Username</label>
          <input type="text" class="form-control" id="loginUsername" name="username" required />
        </div>

        <div class="mb-3">
          <label for="loginPassword" class="form-label">Password</label>
          <div class="input-group">
            <input type="password" class="form-control" id="loginPassword" name="password" required />
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <div class="form-check mb-3">
          <input type="checkbox" class="form-check-input" id="rememberMe" name="remember" />
          <label class="form-check-label" for="rememberMe">Remember Me</label>
        </div>

      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Login</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </form>
  </div>
</div>

<!-- Footer -->
<footer class="bg-primary text-white text-center py-3 mt-5 fade-in" style="animation-delay: 0.5s;">
  &copy; <?= date('Y') ?> Car Maintenance & Inventory System. All rights reserved.
</footer>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
  const swiper = new Swiper('.swiper', {
    effect: 'fade',
    loop: true,
    autoplay: {
      delay: 4500,
      disableOnInteraction: false,
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      dynamicBullets: true,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    fadeEffect: {
      crossFade: true
    },
    keyboard: {
      enabled: true,
      onlyInViewport: true,
    },
  });
</script>

<!-- Password Toggle Script -->
<script>
  document.getElementById('togglePassword').addEventListener('click', function () {
    const passwordInput = document.getElementById('loginPassword');
    const icon = this.querySelector('i');
    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      icon.classList.remove('bi-eye');
      icon.classList.add('bi-eye-slash');
    } else {
      passwordInput.type = 'password';
      icon.classList.remove('bi-eye-slash');
      icon.classList.add('bi-eye');
    }
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch('login.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      Swal.fire({
        icon: 'success',
        title: 'Welcome ' + (formData.get('username')),
        text: data.message,
        timer: 1500,
        showConfirmButton: false
      }).then(() => {
        window.location.href = data.redirect; // dashboard.php or welcome.php
      });
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Login Failed',
        text: data.message
      });
    }
  })
  .catch(err => {
    console.error(err);
    Swal.fire('Error', 'Something went wrong.', 'error');
  });
});
</script>




</body>
</html>
