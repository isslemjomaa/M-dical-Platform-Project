<?php
session_start();
require_once 'includes/db.php';


// Récupérer l'ID du médecin depuis l'URL
$medecin_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($medecin_id === 0) {
  header('Location: doctors.php');
  exit();
}

// Requête pour récupérer les informations du médecin
$stmt = $pdo->prepare("SELECT * FROM medecins WHERE id = ?");
$stmt->execute([$medecin_id]);
$medecin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$medecin) {
  header('Location: doctors.php');
  exit();
}

// Requête pour récupérer les formations
$stmt = $pdo->prepare("SELECT * FROM formations WHERE medecin_id = ?");
$stmt->execute([$medecin_id]);
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Requête pour récupérer les expériences
$stmt = $pdo->prepare("SELECT * FROM experiences WHERE medecin_id = ?");
$stmt->execute([$medecin_id]);
$experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Requête pour récupérer les horaires de travail
$stmt = $pdo->prepare("SELECT jour, heure_debut, heure_fin FROM horaires_travail WHERE medecin_id = ? ORDER BY FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche')");
$stmt->execute([$medecin_id]);
$horaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Profile | DoctoCare</title>
  <link rel="stylesheet" href="css/special.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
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
      <h2>Our Doctors</h2>
      <div class="breadcrumb">Home / Doctors</div>
    </div>
  </header>

  <!-- Doctor Profile -->
  <main class="main-content">
    <div class="profile-container">
      <div class="doctor-info">
        <img src="uploads/doctors/<?= htmlspecialchars($medecin['photo_professionnelle']) ?>"
          alt="Dr. <?= htmlspecialchars($medecin['prenom'] . ' ' . $medecin['nom']) ?>"
          class="doctor-image">
        <h2><?= htmlspecialchars($medecin['prenom'] . ' ' . $medecin['nom']) ?></h2>
        <p class="title"><?= htmlspecialchars($medecin['specialite']) ?></p>
        <p class="specialty"><?= htmlspecialchars('Expérience: ' . $medecin['experience'] . ' ans') ?></p>

        <!-- Horaires de travail -->
        <div class="working-hours">
          <h3>Horaires de travail</h3>
          <ul>
            <?php foreach ($horaires as $horaire): ?>
              <li>
                <?= htmlspecialchars($horaire['jour']) ?> :
                <?= htmlspecialchars(substr($horaire['heure_debut'], 0, 5)) ?> -
                <?= htmlspecialchars(substr($horaire['heure_fin'], 0, 5)) ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="contact-section">
          <h3>Contact Info</h3>
          <ul>
            <li><i data-lucide="phone"></i> <?= htmlspecialchars($medecin['telephone_pro']) ?></li>
            <li><i data-lucide="mail"></i> <?= htmlspecialchars($medecin['email']) ?></li>
            <li><i data-lucide="map-pin"></i> <?= htmlspecialchars($medecin['adresse_cabinet']) ?></li>
          </ul>
          <div class="social-links">
            <a href="#" class="social-link"><i data-lucide="facebook"></i></a>
            <a href="#" class="social-link"><i data-lucide="twitter"></i></a>
            <a href="#" class="social-link"><i data-lucide="linkedin"></i></a>
          </div>
        </div>
      </div>

      <div class="doctor-details">
        <section class="about">
          <h3>About Me</h3>
          <p>Dr. <?= htmlspecialchars($medecin['prenom'] . ' ' . $medecin['nom']) ?> is a <?= htmlspecialchars($medecin['specialite']) ?> with <?= htmlspecialchars($medecin['experience']) ?> years of experience. Professional license: <?= htmlspecialchars($medecin['numero_licence']) ?>.</p>
        </section>

        <section class="education">
          <h3>Education</h3>
          <table>
            <thead>
              <tr>
                <th>Year's</th>
                <th>Degree</th>
                <th>Institution</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($formations as $formation): ?>
                <tr>
                  <td><?= htmlspecialchars($formation['annee_obtention']) ?></td>
                  <td><?= htmlspecialchars($formation['diplome']) ?></td>
                  <td><?= htmlspecialchars($formation['etablissement']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </section>

        <section class="experience">
          <h3>Experience</h3>
          <table>
            <thead>
              <tr>
                <th>Period</th>
                <th>Position</th>
                <th>Institution</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($experiences as $exp): ?>
                <tr>
                  <td>
                    <?= htmlspecialchars($exp['date_debut']) ?> -
                    <?= $exp['date_fin'] ? htmlspecialchars($exp['date_fin']) : 'Present' ?>
                  </td>
                  <td><?= htmlspecialchars($exp['poste']) ?></td>
                  <td><?= htmlspecialchars($exp['etablissement']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </section>

        <!-- Formulaire de rendez-vous -->
        <section class="appointment-form">
          <h3>Book An Appointment</h3>
          <form id="appointmentForm" action="book_appointment.php" method="POST">
            <input type="hidden" name="medecin_id" value="<?= $medecin_id ?>">
            <input type="hidden" name="patient_id" value="<?= $_SESSION['user_id'] ?>">

            <div class="form-row">
              <input type="text" name="name" placeholder="Full Name" value="<?= isset($_SESSION['prenom']) ? htmlspecialchars($_SESSION['prenom'] . ' ' . htmlspecialchars($_SESSION['nom'])) : '' ?>" required>
              <input type="tel" name="phone" placeholder="Phone Number" required>
            </div>

            <div class="form-row">
              <input type="email" name="email" placeholder="Email Address" value="<?= isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : '' ?>" required>
              <input type="date" name="date" id="appointmentDate" min="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-row">
              <select name="time_slot" id="timeSlot" required>
                <option value="" disabled selected>Select Time Slot</option>
              </select>
            </div>

            <textarea name="message" placeholder="Brief description of your symptoms" required></textarea>

            <button type="submit" class="submit-btn">
              <span id="submitText">Book Appointment</span>
              <span id="submitSpinner" class="spinner" style="display: none;"></span>
            </button>

            <!-- Lien vers le tableau de bord patient -->
            <!-- Bouton simple sans vérification -->
            <a href="patient_dashboard.php" class="simple-dashboard-btn">
              <i data-lucide="layout-dashboard"></i> My Dashboard
            </a>
          </form>
        </section>
      </div>
    </div>
  </main>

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

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Initialisation des icônes Lucide
      if (typeof lucide !== 'undefined') {
        lucide.createIcons();
      }

      // Mise à jour de l'année
      document.getElementById('year').textContent = new Date().getFullYear();

      // Gestion des créneaux horaires
      const appointmentDate = document.getElementById('appointmentDate');
      const timeSlotSelect = document.getElementById('timeSlot');
      const doctorId = <?= $medecin_id ?>;

      function generateTimeSlots() {
        timeSlotSelect.innerHTML = '<option value="" disabled selected>Select Time Slot</option>';

        // Heures d'ouverture (8h) et fermeture (18h)
        const startHour = 8;
        const endHour = 18;
        const slotDuration = 30; // en minutes

        for (let hour = startHour; hour < endHour; hour++) {
          for (let minute = 0; minute < 60; minute += slotDuration) {
            const timeString = `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`;
            const option = document.createElement('option');
            option.value = timeString;
            option.textContent = timeString;
            timeSlotSelect.appendChild(option);
          }
        }
      }

      // Vérifier les disponibilités
      async function checkAvailability() {
        const selectedDate = appointmentDate.value;
        if (!selectedDate) return;

        try {
          timeSlotSelect.disabled = true;
          timeSlotSelect.innerHTML = '<option value="" disabled selected>Loading available slots...</option>';

          const response = await fetch(`check_availability.php?doctor_id=${doctorId}&date=${selectedDate}`);
          const bookedSlots = await response.json();

          generateTimeSlots();

          if (bookedSlots.length > 0) {
            Array.from(timeSlotSelect.options).forEach(option => {
              if (bookedSlots.includes(option.value)) {
                option.disabled = true;
                option.textContent += ' (Booked)';
              }
            });
          }

          timeSlotSelect.disabled = false;
        } catch (error) {
          console.error('Error:', error);
          timeSlotSelect.innerHTML = '<option value="" disabled selected>Error loading slots</option>';
        }
      }

      // Événements
      appointmentDate.addEventListener('change', checkAvailability);
      generateTimeSlots();

      // Gestion du formulaire
      document.getElementById('appointmentForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const submitText = document.getElementById('submitText');
        const submitSpinner = document.getElementById('submitSpinner');

        submitText.textContent = 'Processing...';
        submitSpinner.style.display = 'inline-block';
        submitBtn.disabled = true;

        try {
          const response = await fetch('book_appointment.php', {
            method: 'POST',
            body: formData
          });

          const result = await response.json();

          if (result.success) {
            Swal.fire({
              title: 'Success!',
              text: 'Your appointment has been booked successfully',
              icon: 'success',
              confirmButtonText: 'OK'
            }).then(() => {
              this.reset();
              generateTimeSlots();
            });
          } else {
            throw new Error(result.message || 'Failed to book appointment');
          }
        } catch (error) {
          Swal.fire({
            title: 'Error',
            text: error.message,
            icon: 'error',
            confirmButtonText: 'OK'
          });
        } finally {
          submitText.textContent = 'Book Appointment';
          submitSpinner.style.display = 'none';
          submitBtn.disabled = false;
        }
      });

      // Confirmation de déconnexion
      window.confirmLogout = function() {
        Swal.fire({
          title: 'Logout Confirmation',
          text: 'Are you sure you want to logout?',
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Yes, Logout',
          cancelButtonText: 'Cancel'
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = 'logout.php';
          }
        });
      };

      // Gestion de la newsletter
      document.getElementById('newsletterForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
          title: 'Thank You!',
          text: 'You have been subscribed to our newsletter',
          icon: 'success'
        });
        this.reset();
      });
    });
  </script>
</body>

</html>