<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once 'includes/db.php';

// Traitement du formulaire s'il a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $errors = [];

  // Récupération des données communes
  $userType = $_POST['userType'] ?? '';
  $fullName = trim($_POST['fullName'] ?? '');
  $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
  $phone = trim($_POST['phone'] ?? '');
  $birthDate = $_POST['birthDate'] ?? '';
  $gender = $_POST['gender'] ?? '';
  $password = $_POST['password'] ?? '';
  $confirmPassword = $_POST['confirmPassword'] ?? '';

  // Validation des champs communs
  if (empty($userType)) $errors[] = "Veuillez sélectionner un type d'utilisateur";
  if (empty($fullName)) $errors[] = "Le nom complet est requis";
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "L'email n'est pas valide";
  if (empty($phone)) $errors[] = "Le téléphone est requis";
  if (empty($birthDate)) $errors[] = "La date de naissance est requise";
  if (empty($gender)) $errors[] = "Le sexe est requis";
  if (strlen($password) < 8) $errors[] = "Le mot de passe doit contenir au moins 8 caractères";
  if ($password !== $confirmPassword) $errors[] = "Les mots de passe ne correspondent pas";

  // Vérification si l'email existe déjà
  $stmt = $pdo->prepare("SELECT email FROM patients WHERE email = ? UNION SELECT email FROM medecins WHERE email = ?");
  $stmt->execute([$email, $email]);
  if ($stmt->fetch()) {
    $errors[] = "Cet email est déjà utilisé";
  }

  // Validation spécifique selon le type d'utilisateur
  if ($userType === 'patient') {
    $address = trim($_POST['address'] ?? '');
    $bloodGroup = $_POST['bloodGroup'] ?? '';

    if (empty($address)) $errors[] = "L'adresse est requise";
  } elseif ($userType === 'doctor') {
    $medicalLicense = trim($_POST['medicalLicense'] ?? '');
    $specialty = $_POST['specialty'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $officeAddress = trim($_POST['officeAddress'] ?? '');
    $professionalPhone = trim($_POST['professionalPhone'] ?? '');

    if (empty($medicalLicense)) $errors[] = "Le numéro de licence est requis";
    if (empty($specialty)) $errors[] = "La spécialité est requise";
    if (!is_numeric($experience) || $experience < 0) $errors[] = "L'expérience doit être un nombre positif";
    if (empty($officeAddress)) $errors[] = "L'adresse du cabinet est requise";
    if (empty($professionalPhone)) $errors[] = "Le téléphone professionnel est requis";

    // Gestion de l'upload de la photo
    if (isset($_FILES['doctorPhoto']) && $_FILES['doctorPhoto']['error'] === UPLOAD_ERR_OK) {
      $allowedTypes = ['image/jpeg', 'image/png'];
      $maxSize = 2 * 1024 * 1024; // 2MB

      if (!in_array($_FILES['doctorPhoto']['type'], $allowedTypes)) {
        $errors[] = "Seuls les formats JPG et PNG sont acceptés";
      } elseif ($_FILES['doctorPhoto']['size'] > $maxSize) {
        $errors[] = "La taille maximale est de 2MB";
      }
    } else {
      $errors[] = "La photo professionnelle est requise";
    }
  }

  // Si pas d'erreurs, procéder à l'inscription
  if (empty($errors)) {
    try {
      // Hachage du mot de passe
      $passwordHash = password_hash($password, PASSWORD_BCRYPT);

      // Séparation du nom complet
      $nameParts = explode(' ', $fullName, 2);
      $nom = $nameParts[0];
      $prenom = $nameParts[1] ?? '';

      if ($userType === 'patient') {
        // Insertion patient
        $stmt = $pdo->prepare("INSERT INTO patients (nom, prenom, email, telephone, date_naissance, sexe, adresse, groupe_sanguin, password) 
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $phone, $birthDate, $gender, $address, $bloodGroup, $passwordHash]);

        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['user_type'] = 'patient';
        $_SESSION['success'] = "Inscription réussie !";
        header("Location: interface1.php");
        exit();
      } else {
        // Insertion médecin
        $photoName = uniqid() . '_' . basename($_FILES['doctorPhoto']['name']);
        $targetFile = "uploads/doctors/" . $photoName;

        if (move_uploaded_file($_FILES['doctorPhoto']['tmp_name'], $targetFile)) {
          $stmt = $pdo->prepare("INSERT INTO medecins (nom, prenom, email, telephone, telephone_pro, date_naissance, sexe, numero_licence, specialite, experience, adresse_cabinet, photo_professionnelle, password, statut) 
                                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'en attente')");
          $stmt->execute([$nom, $prenom, $email, $phone, $professionalPhone, $birthDate, $gender, $medicalLicense, $specialty, $experience, $officeAddress, $targetFile, $passwordHash]);

          $_SESSION['user_id'] = $pdo->lastInsertId();
          $_SESSION['user_type'] = 'doctor';
          $_SESSION['success'] = "Inscription envoyée ! Votre compte sera activé après validation.";
          header("Location: interface1.php");
          exit();
        } else {
          $errors[] = "Erreur lors de l'upload de la photo";
        }
      }
    } catch (PDOException $e) {
      $errors[] = "Erreur technique : " . $e->getMessage();
    }
  }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription Médicale</title>
  <link rel="stylesheet" href="css/signup.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
  <div class="min-h-screen bg-blue-light">
    <div class="container">
      <div class="signup-container">
        <!-- Left Panel -->
        <div class="left-panel animate-fadeIn">
          <h1 class="animate-slideInDown">Bienvenue !</h1>
          <p class="animate-slideInUp">Créez un compte pour gérer vos consultations médicales facilement.</p>
          <img src="image/freepik__background__38608.png" alt="Medical Team" class="animate-float">
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
          <div class="tabs">
            <div class="tab" onclick="window.location.href='signin.php'">Sign In</div>
            <div class="tab active">Sign Up</div>
          </div>
          <div class="form-container animate-fadeIn">
            <?php if (!empty($errors)): ?>
              <div class="alert error">
                <?php foreach ($errors as $error): ?>
                  <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <!-- Progress Indicator -->
            <div class="progress-container">
              <div class="progress-bar">
                <div class="progress" id="progress"></div>
              </div>
              <div class="step-indicators">
                <div class="step active">1</div>
                <div class="step">2</div>
                <div class="step">3</div>
                <div class="step">4</div>
              </div>
            </div>

            <!-- Signup Form -->
            <form id="signupForm" method="POST" enctype="multipart/form-data" class="animate-fadeIn">
              <input type="hidden" name="userType" id="formUserType" value="<?= htmlspecialchars($userType ?? 'patient') ?>">

              <!-- Step 1: User Type -->
              <div class="form-step active" data-step="0">
                <h2>Choisissez votre profil</h2>
                <div class="user-type-selection">
                  <div class="user-type-card <?= ($userType ?? 'patient') === 'patient' ? 'active' : '' ?>" data-type="patient">
                    <i data-lucide="user"></i>
                    <h3>Patient</h3>
                    <p>Je souhaite prendre rendez-vous avec un médecin</p>
                    <div class="selected-badge">Sélectionné</div>
                  </div>
                  <div class="user-type-card <?= ($userType ?? '') === 'doctor' ? 'active' : '' ?>" data-type="doctor">
                    <i data-lucide="stethoscope"></i>
                    <h3>Médecin</h3>
                    <p>Je suis un professionnel de santé</p>
                    <div class="selected-badge">Sélectionné</div>
                  </div>
                </div>
                <div class="error-message" id="userTypeError"></div>
              </div>

              <!-- Step 2: Basic Information -->
              <div class="form-step" data-step="1">
                <h2>Informations personnelles</h2>
                <div class="input-group">
                  <label>Nom complet<span class="required">*</span></label>
                  <input type="text" name="fullName" value="<?= htmlspecialchars($fullName ?? '') ?>" required>
                  <div class="error-message"></div>
                </div>
                <div class="input-group">
                  <label>Email<span class="required">*</span></label>
                  <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
                  <div class="error-message"></div>
                </div>
                <div class="input-group">
                  <label>Téléphone<span class="required">*</span></label>
                  <input type="tel" name="phone" value="<?= htmlspecialchars($phone ?? '') ?>" required>
                  <div class="error-message"></div>
                </div>
                <div class="input-group">
                  <label>Date de naissance<span class="required">*</span></label>
                  <input type="date" name="birthDate" value="<?= htmlspecialchars($birthDate ?? '') ?>" required>
                  <div class="error-message"></div>
                </div>
                <div class="input-group">
                  <label>Sexe<span class="required">*</span></label>
                  <select name="gender" required>
                    <option value="">Sélectionnez</option>
                    <option value="homme" <?= ($gender ?? '') === 'homme' ? 'selected' : '' ?>>Homme</option>
                    <option value="femme" <?= ($gender ?? '') === 'femme' ? 'selected' : '' ?>>Femme</option>
                    <option value="autre" <?= ($gender ?? '') === 'autre' ? 'selected' : '' ?>>Autre</option>
                  </select>
                  <div class="error-message"></div>
                </div>
              </div>

              <!-- Step 3: Specific Information (Patient/Doctor) -->
              <div class="form-step" data-step="2">
                <!-- Patient Fields -->
                <div id="patientFields" style="<?= ($userType ?? 'patient') === 'patient' ? '' : 'display: none;' ?>">
                  <h2>Informations Patient</h2>
                  <div class="input-group">
                    <label>Adresse complète<span class="required">*</span></label>
                    <textarea name="address" required><?= htmlspecialchars($address ?? '') ?></textarea>
                    <div class="error-message"></div>
                  </div>
                  <div class="input-group">
                    <label>Groupe sanguin</label>
                    <select name="bloodGroup">
                      <option value="">Sélectionnez</option>
                      <?php
                      $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                      foreach ($bloodGroups as $group): ?>
                        <option value="<?= $group ?>" <?= ($bloodGroup ?? '') === $group ? 'selected' : '' ?>><?= $group ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>

                <!-- Doctor Fields -->
                <div id="doctorFields" style="<?= ($userType ?? '') === 'doctor' ? '' : 'display: none;' ?>">
                  <h2>Informations Médecin</h2>
                  <div class="input-group">
                    <label>Numéro d'enregistrement médical<span class="required">*</span></label>
                    <input type="text" name="medicalLicense" value="<?= htmlspecialchars($medicalLicense ?? '') ?>" required>
                    <div class="error-message"></div>
                  </div>
                  <div class="input-group">
                    <label>Spécialité médicale<span class="required">*</span></label>
                    <select name="specialty" required>
                      <option value="">Sélectionnez</option>
                      <?php
                      $specialties = [
                        'generaliste' => 'Médecin généraliste',
                        'cardiologue' => 'Cardiologue',
                        'dermatologue' => 'Dermatologue',
                        'pediatre' => 'Pédiatre',
                        'psychiatre' => 'Psychiatre',
                        'autre' => 'Autre'
                      ];
                      foreach ($specialties as $value => $label): ?>
                        <option value="<?= $value ?>" <?= ($specialty ?? '') === $value ? 'selected' : '' ?>><?= $label ?></option>
                      <?php endforeach; ?>
                    </select>
                    <div class="error-message"></div>
                  </div>
                  <div class="input-group">
                    <label>Années d'expérience<span class="required">*</span></label>
                    <input type="number" name="experience" min="0" value="<?= htmlspecialchars($experience ?? '') ?>" required>
                    <div class="error-message"></div>
                  </div>
                  <div class="input-group">
                    <label>Adresse du cabinet<span class="required">*</span></label>
                    <textarea name="officeAddress" required><?= htmlspecialchars($officeAddress ?? '') ?></textarea>
                    <div class="error-message"></div>
                  </div>
                  <div class="input-group">
                    <label>Téléphone professionnel<span class="required">*</span></label>
                    <input type="tel" name="professionalPhone" value="<?= htmlspecialchars($professionalPhone ?? '') ?>" required>
                    <div class="error-message"></div>
                  </div>
                  <label>Photo professionnelle<span class="required">*</span></label>
                  <div class="file-upload">
                    <input type="file" name="doctorPhoto" accept="image/*" <?= !isset($userType) || $userType === 'doctor' ? 'required' : '' ?>>
                    <div class="upload-area">
                      <i data-lucide="upload"></i>
                      <span>Glissez-déposez ou cliquez pour uploader</span>
                    </div>
                    <div class="preview-container">
                      <img id="photoPreview" class="hidden">
                      <button type="button" class="btn-remove-photo hidden">
                        <i data-lucide="x"></i>
                      </button>
                    </div>
                  </div>
                  <div class="error-message"></div>
                  <small>Formats acceptés : JPG, PNG (max 2MB)</small>
                </div>
              </div>

              <!-- Step 4: Security -->
              <div class="form-step" data-step="3">
                <h2>Sécurisez votre compte</h2>
                <div class="input-group">
                  <label>Mot de passe<span class="required">*</span></label>
                  <input type="password" name="password" required pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$">
                  <div class="error-message"></div>
                  <div class="password-requirements">
                    Le mot de passe doit contenir :
                    <ul>
                      <li data-requirement="length">Minimum 8 caractères</li>
                      <li data-requirement="uppercase">Au moins une majuscule</li>
                      <li data-requirement="lowercase">Au moins une minuscule</li>
                      <li data-requirement="number">Au moins un chiffre</li>
                      <li data-requirement="special">Au moins un caractère spécial (@$!%*?&)</li>
                    </ul>
                  </div>
                </div>
                <div class="input-group">
                  <label>Confirmer le mot de passe<span class="required">*</span></label>
                  <input type="password" name="confirmPassword" required>
                  <div class="error-message"></div>
                </div>
              </div>

              <!-- Navigation Buttons -->
              <div class="form-navigation">
                <button type="button" id="prevBtn" class="btn btn-secondary">Retour</button>
                <button type="button" id="nextBtn" class="btn btn-primary">Suivant</button>
                <button type="submit" id="submitBtn" class="btn btn-primary hidden">S'inscrire</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="js/signup.js"></script>
  <script>
    lucide.createIcons();

    // Gestion de la sélection du type d'utilisateur
    document.querySelectorAll('.user-type-card').forEach(card => {
      card.addEventListener('click', function() {
        const userType = this.dataset.type;
        document.getElementById('formUserType').value = userType;

        // Mise à jour de l'affichage
        document.querySelectorAll('.user-type-card').forEach(c => c.classList.remove('active'));
        this.classList.add('active');

        // Afficher les champs spécifiques
        document.getElementById('patientFields').style.display = userType === 'patient' ? 'block' : 'none';
        document.getElementById('doctorFields').style.display = userType === 'doctor' ? 'block' : 'none';
      });
    });

    // Prévisualisation de la photo
    const photoInput = document.querySelector('input[name="doctorPhoto"]');
    if (photoInput) {
      photoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(event) {
            const preview = document.getElementById('photoPreview');
            preview.src = event.target.result;
            preview.classList.remove('hidden');
            document.querySelector('.btn-remove-photo').classList.remove('hidden');
          };
          reader.readAsDataURL(file);
        }
      });

      document.querySelector('.btn-remove-photo').addEventListener('click', function() {
        photoInput.value = '';
        document.getElementById('photoPreview').classList.add('hidden');
        this.classList.add('hidden');
      });
    }
  </script>
</body>

</html>