<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Services Page</title>
  <link rel="stylesheet" href="css/services.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
  <!-- navbar -->
  <nav class="navbar">
    <div class="container">
      <a href="index.php" class="logo">
        <img src="image/DoctoCare-removebg-preview.png" alt="HealthCare Logo" width="180">
      </a>
      <div class="nav-links">
        <a href="interface1.php">Home</a>
        <a href="Aboutus.php" class="active">About</a>
        <a href="services.php">Service</a>
        <a href="doctors.php">Doctor</a>
        <?php if (isset($_SESSION['id'])): ?>
          <a href="#" onclick="confirmLogout()" class="sign-in">Logout</a>
        <?php else: ?>
          <a href="signin.php" class="sign-in">Sign In</a>
        <?php endif; ?>
      </div>
      <div class="mobile-menu-btn">
        <i data-lucide="menu"></i>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="hero">
    <div class="hero-content">
      <h1>MEET</h1>
      <h2>Our Services</h2>
      <div class="breadcrumb">Home / Service</div>
    </div>
  </header>

  <!-- Booking Form -->
  <section class="booking">
    <form class="booking-form" id="bookingForm">
      <input type="text" name="fullname" placeholder="Full Name" required>
      <input type="tel" name="phone" placeholder="Phone Number" required>
      <select name="service" required>
        <option value="" disabled selected>Select Service</option>
        <option value="cardiologue">Cardiology</option>
        <option value="psychiatre">Psychiatry</option>
        <option value="generaliste">General Medicine</option>
        <option value="dermatologue">Dermatology</option>
        <!-- Ajoutez d'autres options correspondant aux data-department -->
      </select>
      <button type="submit" class="booking-btn">Booking Now</button>
    </form>
  </section>

  <section class="services">
    <h2>Special Service <span>For Patients</span></h2>
    <p>Because every patient is unique, we offer personalized services tailored to your specific needs</p>

    <div class="services-grid">
      <!-- Les cartes seront générées par JavaScript -->
    </div>
  </section>

  <!-- Newsletter -->
  <div class="newsletter">
    <div class="newsletter-content">
      <h3>Subscribe To Our Newsletter</h3>
      <form class="newsletter-form" id="newsletterForm">
        <input type="email" placeholder="Enter your email address" required>
        <button type="submit" class="subscribe-btn">Subscribe</button>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-content">
      <div class="footer-section">
        <img src="image/DoctoCare-removebg-preview.png" alt="Logo" class="footer-logo" width="180">
        <p>Quality healthcare from specialized experts.</p>
        <div class="social-icons">
          <a href="#" class="social-icon"><i data-lucide="facebook"></i></a>
          <a href="#" class="social-icon"><i data-lucide="twitter"></i></a>
          <a href="#" class="social-icon"><i data-lucide="linkedin"></i></a>
        </div>
      </div>

      <div class="footer-section">
        <h4>Useful Links</h4>
        <ul>
          <li><a href="interface1.php">Home</a></li>
          <li><a href="Aboutus.php">About Us</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="#">FAQs</a></li>
          <li><a href="doctors.php">Doctors</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Our Services</h4>
        <ul>
          <li><a href="#">Cardiology</a></li>
          <li><a href="#">Psychiatry</a></li>
          <li><a href="#">General Medicine</a></li>
          <li><a href="#">Dermatology</a></li>
          <li><a href="#">Pediatrics</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Get In Touch</h4>
        <ul class="contact-info">
          <li><i data-lucide="phone"></i> +216 55 000 000</li>
          <li><i data-lucide="mail"></i> contact@doctocare.com</li>
          <li><i data-lucide="map-pin"></i> Sfax, Tunisia</li>
        </ul>
      </div>
    </div>

    <div class="copyright">
      <p>Copyright © <span id="year"></span> by <span class="highlight">DoctoCare</span></p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="js/services.js"></script>

  <script>
    // Initialisation des icônes Lucide
    lucide.createIcons();

    // Mise à jour de l'année dans le footer
    document.getElementById('year').textContent = new Date().getFullYear();

    // Newsletter form handling
    document.getElementById('newsletterForm')?.addEventListener('submit', function(e) {
      e.preventDefault();
      Swal.fire({
        title: 'Thank You!',
        text: 'You have been subscribed to our newsletter',
        icon: 'success'
      });
      this.reset();
    });

    // Fonction de confirmation de déconnexion
    function confirmLogout() {
      Swal.fire({
        title: 'Logout Confirmation',
        text: 'Are you sure you want to logout?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Logout',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = 'logout.php';
        }
      });
    }
  </script>
</body>

</html>