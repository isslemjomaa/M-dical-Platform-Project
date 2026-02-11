<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us Page</title>
  <link rel="stylesheet" href="css/Aboutstyle.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
  <!-- navbar -->
  <nav class="navbar">
    <div class="container">
      <a href="index.html" class="logo">
        <img src="image/DoctoCare-removebg-preview.png" alt="HealthCare Logo" width="180">
      </a>
      <div class="nav-links">
        <a href="interface1.php">Home</a>
        <a href="Aboutus.php" class="active">About</a>
        <a href="services.php">Service</a>
        <a href="doctors.php">Doctor</a>
        <a href="signin.php" class="sign-in">Sign In</a>
      </div>
      <div class="mobile-menu-btn">
        <i class="fas fa-bars"></i>
      </div>
    </div>
  </nav>


  <!-- Hero Section -->
  <header class="hero">
    <div class="hero-content">
      <h1>About</h1>
      <h2>Us</h2>
      <div class="breadcrumb">Home / About Us</div>
    </div>
  </header>

  <!-- Booking Form -->
  <section class="booking">
    <form class="booking-form">
      <input type="text" placeholder="Full Name" required>
      <input type="tel" placeholder="Phone Number" required>
      <select required>
        <option value="" disabled selected>Select Service</option>
        <option value="dental">Dental Surgery</option>
        <option value="cardio">Cardiology</option>
        <option value="ortho">Orthopedics</option>
        <option value="neuro">Neurology</option>
      </select>
      <button type="submit" class="booking-btn">Booking Now</button>
    </form>
  </section>

  <section class="about">
    <div class="about-content">
      <div class="doctor-image">
        <img src="image/portrait-professional-medical-worker-posing-picture-with-arms-folded.png" alt="Doctor Image">
      </div>
      <div class="about-text">
        <h2>Quality Helthcare Starts With <span>Quality Doctors</span></h2>
        <p>As any doctor can tell you, the most crucial step toward healing is having the ridiagnosis. If the disease is precisely identified, a good resolution is far more likely. Conversely, a bad diagnosis usually means a bad outcome, no matter how skilled the physician.</p>
        <p>Discover how our platform ensures accurate diagnoses through expert consultations.</p>
        <button class="contact-btn">CONTACT NOW</button>
      </div>
    </div>
  </section>


  <!-- Stats Section -->
  <section class="stats">
    <div class="stats-grid">
      <div class="stat-card">
        <img src="image/stethoscope (1).png" alt="Doctors Icon">
        <div class="stat-number" data-count="240">0</div>
        <div class="stat-label">Quality Doctors</div>
      </div>
      <div class="stat-card">
        <img src="image/patient.png" alt="Patients Icon">
        <div class="stat-number" data-count="1650">0</div>
        <div class="stat-label">Our Patients</div>
      </div>
      <div class="stat-card">
        <img src="image/patient (1).png" alt="Medical Icon">
        <div class="stat-number" data-count="1100000">0</div>
        <div class="stat-label">Medical Filled</div>
      </div>
      <div class="stat-card">
        <img src="image/happy.png" alt="Happy Icon">
        <div class="stat-number" data-count="2300000">0</div>
        <div class="stat-label">Happy Patients</div>
      </div>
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

  <script src="/js/Aboutscript.js"></script>


  <script>
    lucide.createIcons();
  </script>

</html>