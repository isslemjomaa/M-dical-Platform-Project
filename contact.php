<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Medical Services</title>
  <link rel="stylesheet" href="css/contact.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
  <!-- navbar -->
  <nav class="navbar">
    <div class="container">
      <a href="interface1.php" class="logo">
        <img src="image/DoctoCare-removebg-preview.png" alt="HealthCare Logo" width="180">
      </a>
      <div class="nav-links">
        <a href="interface1.php">Home</a>
        <a href="about.php" class="active">About</a>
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
      <h1>Contact</h1>
      <h2>Us</h2>
      <div class="breadcrumb">Home / Contact</div>
    </div>
  </header>

  <!-- Help Section -->
  <section class="help-section">
    <div class="container">
      <h2>Let Us <span class="highlight">Help You</span></h2>

      <div class="support-card">
        <div class="support-icon">
          <i data-lucide="phone-call"></i>
        </div>
        <div class="support-content">
          <h3>Support Number <span class="highlight">__</span></h3>
          <p>+216 55 000 000</p>
        </div>
      </div>

      <div class="help-container">
        <div class="contact-cards">
          <div class="contact-card">
            <div class="icon-container">
              <i data-lucide="map-pin"></i>
            </div>
            <h3>Office Address</h3>
            <p>Sfax, Tunisia</p>
          </div>
          <div class="contact-card">
            <div class="icon-container">
              <i data-lucide="at-sign"></i>
            </div>
            <h3>Online Support</h3>
            <p>info@geisfi.com<br>support@geisfi.com</p>
          </div>
        </div>
        <div id="map" class="map-container"></div>
      </div>
    </div>
  </section>

  <!-- Contact Form Section -->
  <section class="contact-section">
    <div class="container">
      <div class="contact-grid">
        <div class="contact-image">
          <img src="image/portrait-professional-medical-worker-posing-picture-with-arms-folded.png" alt="Medical professional">
        </div>
        <div class="contact-form-container">
          <h3>Send a Message, Don't be shy</h3>
          <h2>Let's <span class="highlight">Talk Today!</span></h2>
          <form id="contactForm" class="contact-form">
            <input type="text" placeholder="Name" required>
            <div class="form-row">
              <input type="email" placeholder="Email Address" required>
              <input type="tel" placeholder="Phone Number" required>
            </div>
            <textarea placeholder="Enter Your Text" required rows="5"></textarea>
            <button type="submit" class="submit-btn">
              SEND NOW
              <i data-lucide="send"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Newsletter -->
  <div class="newsletter">
    <div class="container">
      <div class="newsletter-content">
        <h3>Subscribe To Our Newsletter</h3>
        <form id="newsletterForm" class="newsletter-form">
          <input type="email" placeholder="Enter your email address" required>
          <button type="submit" class="subscribe-btn">
            Subscribe
            <i data-lucide="send"></i>
          </button>
        </form>
      </div>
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

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="js/contact.js"></script>


</body>

</html>