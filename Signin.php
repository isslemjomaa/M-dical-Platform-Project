<?php
session_start();
require_once 'includes/db.php';

// Initialisation des variables
$error = '';
$email = '';

// Gérer la redirection après connexion
if (isset($_GET['redirect'])) {
  $_SESSION['redirect_after_login'] = $_GET['redirect'];
}

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
  $password = $_POST['password'] ?? '';
  $user_type = $_POST['user_type'] ?? 'patient'; // Récupération du type d'utilisateur

  if ($user_type === 'patient') {
    // Vérification des identifiants patient
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['id']; // Gardez cette ligne
      $_SESSION['id'] = $user['id']; // Ajoutez cette ligne pour la compatibilité
      $_SESSION['email'] = $user['email'];
      $_SESSION['nom'] = $user['nom'];
      $_SESSION['prenom'] = $user['prenom'];
      $_SESSION['user_type'] = 'doctor';

      // Redirection après connexion
      if (isset($_SESSION['redirect_after_login'])) {
        $redirect = $_SESSION['redirect_after_login'];
        unset($_SESSION['redirect_after_login']);
        header("Location: " . $redirect);
        exit;
      } else {
        header("Location: interface1.php");
        exit;
      }
    } else {
      $error = "Email ou mot de passe incorrect pour le patient";
    }
  } elseif ($user_type === 'doctor') {
    // Vérification des identifiants médecin
    $stmt = $pdo->prepare("SELECT * FROM medecins WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['email'] = $user['email'];
      $_SESSION['nom'] = $user['nom'];
      $_SESSION['prenom'] = $user['prenom'];
      $_SESSION['user_type'] = 'doctor';

      // Redirection après connexion
      if (isset($_SESSION['redirect_after_login'])) {
        $redirect = $_SESSION['redirect_after_login'];
        unset($_SESSION['redirect_after_login']);
        header("Location: " . $redirect);
        exit;
      } else {
        header("Location: doctor_edit.php");
        exit;
      }
    } else {
      $error = "Email ou mot de passe incorrect pour le médecin";
    }
  } else {
    $error = "Type d'utilisateur invalide";
  }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connexion Médicale</title>
  <link rel="stylesheet" href="css/signin.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
</head>

<body>
  <div class="container">
    <div class="left-panel">
      <h1>Bienvenue !</h1>
      <p>Créez un compte pour gérer vos consultations médicales facilement.</p>
      <img src="image/freepik__background__38608.png" alt="Doctors" />
    </div>

    <div class="right-panel">
      <div class="tabs">
        <div class="tab active">Sign In</div>
        <div class="tab" onclick="window.location.href='signup.php'">Sign Up</div>
      </div>
      <div class="form-box">
        <form id="authForm" method="POST" action="">
          <div class="form-group">
            <label>Type d'utilisateur</label>
            <select name="user_type" class="form-control" required>
              <option value="patient">Patient</option>
              <option value="doctor">Médecin</option>
            </select>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input
              type="email"
              name="email"
              placeholder="Entrez votre email"
              value="<?= htmlspecialchars($email) ?>"
              required />
            <div class="error" id="emailError"></div>
          </div>
          <div class="form-group">
            <label>Mot de passe</label>
            <input
              type="password"
              name="password"
              placeholder="********"
              required />
            <div class="error" id="passwordError"></div>
          </div>
          <button type="submit" class="submit-btn">Sign In</button>
          <div class="bottom-text" onclick="window.location.href='signup.php'">
            Créer un compte ?
          </div>
        </form>

        <div class="social-icons">
          <a href="#" class="social-icon"><i data-lucide="facebook"></i></a>
          <a href="#" class="social-icon"><i data-lucide="twitter"></i></a>
          <a href="#" class="social-icon"><i data-lucide="linkedin"></i></a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="js/signin.js"></script>
  <script>
    lucide.createIcons();

    // Afficher les erreurs avec SweetAlert
    <?php if (!empty($error)): ?>
      Swal.fire({
        title: 'Erreur',
        text: '<?= addslashes($error) ?>',
        icon: 'error',
        confirmButtonText: 'OK'
      });
    <?php endif; ?>
  </script>
</body>

</html>