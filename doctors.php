<?php
session_start();
require_once 'includes/db.php';

// Récupérer tous les médecins actifs
$stmt = $pdo->prepare("SELECT id, nom, prenom, email, specialite, photo_professionnelle FROM medecins WHERE statut = 'validé'");
$stmt->execute();
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Page - DoctoCare</title>
  <link rel="stylesheet" href="css/doctors.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
  <!-- Navigation Bar -->
  <nav class="navbar">
    <div class="container">
      <a href="interface1.php" class="logo">
        <img src="image/DoctoCare-removebg-preview.png" alt="DoctoCare Logo" width="180">
      </a>
      <div class="nav-links">
        <a href="interface1.php">Home</a>
        <a href="Aboutus.php">About</a>
        <a href="services.php">Service</a>
        <a href="doctors.php">Doctor</a>
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="#" onclick="confirmLogout()" class="sign-in">Logout</a>
        <?php else: ?>
          <a href="signin.php" class="sign-in">Sign In</a>
        <?php endif; ?>
      </div>
      <button class="mobile-menu-btn">
        <i data-lucide="menu"></i>
      </button>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="hero">
    <div class="hero-content">
      <h1>MEET</h1>
      <h2>Our Specialists</h2>
      <div class="breadcrumb">Home / Doctor</div>
    </div>
  </header>

  <!-- Department Filters -->
  <div class="departments">
    <div class="department-filters">
      <button class="department-btn active" data-department="all">All Departments</button>
      <button class="department-btn" data-department="cardiologue">Cardiology</button>
      <button class="department-btn" data-department="psychiatre">Psychiatry</button>
      <button class="department-btn" data-department="generaliste">General Medicine</button>
      <button class="department-btn" data-department="dermatologue">Dermatology</button>
    </div>
  </div>

  <!-- Doctors Grid -->
  <div class="doctors-grid" id="doctorsGrid">
    <?php foreach ($doctors as $doctor): ?>
      <div class="doctor-card" data-department="<?= htmlspecialchars($doctor['specialite']) ?>">
        <div class="doctor-image">
          <img src="uploads/doctors/<?= htmlspecialchars($doctor['photo_professionnelle']) ?>"
            alt="Dr. <?= htmlspecialchars($doctor['prenom'] . ' ' . $doctor['nom']) ?>">
        </div>
        <div class="doctor-info">
          <h3>Dr. <?= htmlspecialchars($doctor['prenom'] . ' ' . $doctor['nom']) ?></h3>
          <p><?= htmlspecialchars(ucfirst($doctor['specialite'])) ?></p>
          <a href="<?= isset($_SESSION['user_id']) ? 'special.php?id=' . htmlspecialchars($doctor['id']) : 'signin.php?redirect=special.php?id=' . htmlspecialchars($doctor['id']) ?>" class="learn-more">
            Learn More →
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Newsletter Section -->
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

  <script>
    // Initialisation après chargement du DOM
    document.addEventListener('DOMContentLoaded', function() {
      // Mise à jour de l'année
      document.getElementById('year').textContent = new Date().getFullYear();

      // Initialisation des icônes Lucide
      if (typeof lucide !== 'undefined') {
        lucide.createIcons();
      }

      // Filtrage des médecins par spécialité
      const filterButtons = document.querySelectorAll('.department-btn');
      const doctorCards = document.querySelectorAll('.doctor-card');

      filterButtons.forEach(button => {
        button.addEventListener('click', () => {
          filterButtons.forEach(btn => btn.classList.remove('active'));
          button.classList.add('active');

          const department = button.dataset.department;

          doctorCards.forEach(card => {
            card.style.display = (department === 'all' || card.dataset.department === department) ?
              'block' :
              'none';
          });
        });
      });

      // Gestion de la newsletter
      document.getElementById('newsletterForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
          title: 'Thank You!',
          text: 'You have been subscribed to our newsletter',
          icon: 'success',
          confirmButtonColor: '#4CAF50',
          customClass: {
            popup: 'custom-swal-popup',
            confirmButton: 'custom-swal-confirm-btn'
          }
        });

        this.reset();
      });
    });

    // Confirmation de déconnexion
    function confirmLogout() {
      Swal.fire({
        title: 'Déconnexion',
        text: 'Êtes-vous sûr de vouloir vous déconnecter ?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Oui, se déconnecter',
        cancelButtonText: 'Annuler',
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