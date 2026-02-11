<?php
session_start();
require_once 'includes/db.php';
// Add verification at the beginning of the file:
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'doctor') {
    header("Location: signin.php");
    exit();
}

// Debug information - you can remove this after debugging
$debug = false; // Set to true to see debugging info
if ($debug) {
    echo "<pre>";
    echo "SESSION DATA: ";
    print_r($_SESSION);
    echo "</pre>";
}

$doctor_id = $_SESSION['user_id'] ?? $_SESSION['id'] ?? null;
$doctor = null;
$educations = [];
$experiences = [];
$schedules = [];
$error_message = "";

// Database connection
try {
    $conn = new PDO("mysql:host=localhost;dbname=medical_platform", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve doctor information
    $stmt = $conn->prepare("SELECT * FROM medecins WHERE id = :id");
    $stmt->bindParam(':id', $doctor_id, PDO::PARAM_INT);
    $stmt->execute();
    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    // If no doctor found with this ID
    if (!$doctor) {
        $error_message = "Doctor profile not found. Please contact the administrator.";
        if ($debug) {
            $error_message .= " (ID: $doctor_id)";
        }
    } else {
        // Retrieve educations
        $stmt = $conn->prepare("SELECT * FROM formations WHERE medecin_id = :id ORDER BY annee_obtention DESC");
        $stmt->bindParam(':id', $doctor_id, PDO::PARAM_INT);
        $stmt->execute();
        $educations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Retrieve experiences
        $stmt = $conn->prepare("SELECT * FROM experiences WHERE medecin_id = :id ORDER BY date_debut DESC");
        $stmt->bindParam(':id', $doctor_id, PDO::PARAM_INT);
        $stmt->execute();
        $experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Retrieve work schedules
        $stmt = $conn->prepare("SELECT * FROM horaires_travail WHERE medecin_id = :id ORDER BY FIELD(jour, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')");
        $stmt->bindParam(':id', $doctor_id, PDO::PARAM_INT);
        $stmt->execute();
        $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    $error_message = "Database connection error: " . $e->getMessage();
    if ($debug) {
        $error_message .= " (Line: " . $e->getLine() . ")";
    }
}

// Form processing for updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Verify that the doctor exists
        if (!$doctor) {
            throw new Exception("Unable to update: doctor profile not found.");
        }

        // Start a transaction
        $conn->beginTransaction();

        // Update basic doctor information
        $stmt = $conn->prepare("UPDATE medecins SET 
            nom = :last_name, 
            prenom = :first_name, 
            email = :email, 
            telephone = :phone, 
            telephone_pro = :professional_phone, 
            date_naissance = :birth_date, 
            sexe = :gender, 
            numero_licence = :license_number, 
            specialite = :specialty, 
            experience = :experience, 
            adresse_cabinet = :office_address 
            WHERE id = :id");

        $stmt->execute([
            ':last_name' => $_POST['last_name'],
            ':first_name' => $_POST['first_name'],
            ':email' => $_POST['email'],
            ':phone' => $_POST['phone'],
            ':professional_phone' => $_POST['professional_phone'],
            ':birth_date' => $_POST['birth_date'],
            ':gender' => $_POST['gender'],
            ':license_number' => $_POST['license_number'],
            ':specialty' => $_POST['specialty'],
            ':experience' => $_POST['experience'],
            ':office_address' => $_POST['office_address'],
            ':id' => $doctor_id
        ]);

        // Professional photo handling
        if (!empty($_FILES['professional_photo']['name'])) {
            $target_dir = "uploads/doctors/";

            // Create directory if it doesn't exist
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $target_file = $target_dir . basename($_FILES["professional_photo"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // File verification
            $check = getimagesize($_FILES["professional_photo"]["tmp_name"]);
            if ($check !== false && in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
                if (move_uploaded_file($_FILES["professional_photo"]["tmp_name"], $target_file)) {
                    $stmt = $conn->prepare("UPDATE medecins SET photo_professionnelle = :photo WHERE id = :id");
                    $stmt->execute([':photo' => $target_file, ':id' => $doctor_id]);
                }
            }
        }

        // Password update if provided
        if (!empty($_POST['password'])) {
            $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE medecins SET password = :password WHERE id = :id");
            $stmt->execute([':password' => $hashed_password, ':id' => $doctor_id]);
        }

        // Delete old educations and add new ones
        $conn->prepare("DELETE FROM formations WHERE medecin_id = :id")->execute([':id' => $doctor_id]);
        if (!empty($_POST['educations'])) {
            $stmt = $conn->prepare("INSERT INTO formations (medecin_id, diplome, etablissement, annee_obtention) VALUES (:medecin_id, :degree, :institution, :year)");
            foreach ($_POST['educations'] as $education) {
                if (!empty($education['degree']) && !empty($education['institution'])) {
                    $stmt->execute(
                        [
                            ':medecin_id' => $doctor_id,
                            ':degree' => $education['degree'],
                            ':institution' => $education['institution'],
                            ':year' => $education['year']
                        ]
                    );
                }
            }
        }

        // Delete old experiences and add new ones
        $conn->prepare("DELETE FROM experiences WHERE medecin_id = :id")->execute([':id' => $doctor_id]);
        if (!empty($_POST['experiences'])) {
            $stmt = $conn->prepare("INSERT INTO experiences (medecin_id, poste, etablissement, date_debut, date_fin) VALUES (:medecin_id, :position, :institution, :start_date, :end_date)");
            foreach ($_POST['experiences'] as $experience) {
                if (!empty($experience['position']) && !empty($experience['institution'])) {
                    $stmt->execute([
                        ':medecin_id' => $doctor_id,
                        ':position' => $experience['position'],
                        ':institution' => $experience['institution'],
                        ':start_date' => $experience['start_date'],
                        ':end_date' => $experience['end_date']
                    ]);
                }
            }
        }

        // Delete old schedules and add new ones
        $conn->prepare("DELETE FROM horaires_travail WHERE medecin_id = :id")->execute([':id' => $doctor_id]);
        if (!empty($_POST['schedules'])) {
            $stmt = $conn->prepare("INSERT INTO horaires_travail (medecin_id, jour, heure_debut, heure_fin) VALUES (:medecin_id, :day, :start_time, :end_time)");
            foreach ($_POST['schedules'] as $schedule) {
                if (!empty($schedule['day']) && !empty($schedule['start_time']) && !empty($schedule['end_time'])) {
                    $stmt->execute([
                        ':medecin_id' => $doctor_id,
                        ':day' => $schedule['day'],
                        ':start_time' => $schedule['start_time'],
                        ':end_time' => $schedule['end_time']
                    ]);
                }
            }
        }

        // Commit transaction
        $conn->commit();

        // Redirect to avoid form resubmission
        header("Location: doctor_edit.php?success=1");
        exit();
    } catch (Exception $e) {
        $conn->rollBack();
        $error_message = "Update error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit My Profile | DoctoCare</title>
    <link rel="stylesheet" href="css/special.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6
        }

        .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem
        }

        .hero {
            background: linear-gradient(135deg, #4a90e2 0%, #3a7bc8 100%);
            color: #fff;
            padding: 60px 0;
            text-align: center;
            margin-bottom: 40px
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px
        }

        .hero h2 {
            font-size: 1.8rem;
            font-weight: 500;
            margin-bottom: 15px
        }

        .breadcrumb {
            font-size: .9rem;
            opacity: .9
        }

        .success-message,
        .error-message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-weight: 500;
            box-shadow: 0 4px 6px rgba(0, 0, 0, .1)
        }

        .success-message {
            background-color: #4CAF50;
            color: #fff
        }

        .error-message {
            background-color: #f44336;
            color: #fff
        }

        .edit-form {
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            margin-bottom: 50px
        }

        .edit-form h2 {
            color: #2c3e50;
            font-size: 1.5rem;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eaeaea
        }

        .profile-image-container {
            text-align: center;
            margin-bottom: 30px
        }

        .profile-image {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #e0e6ed;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
            transition: all .3s ease
        }

        .profile-image:hover {
            border-color: #4a90e2
        }

        .file-label {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4a90e2;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
            font-weight: 500;
            transition: all .3s ease
        }

        .file-label:hover {
            background-color: #3a7bc8;
            transform: translateY(-2px)
        }

        .form-group {
            margin-bottom: 25px;
            margin-left: 210px
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 300;
            color: #2c3e50
        }

        .form-control {
            width: 50%;
            padding: 14px 16px;
            border: 2px solid #e0e6ed;
            border-radius: 8px;
            font-size: 16px;
            transition: all .3s ease;
            background-color: #f8fafc
        }

        .form-control:focus {
            border-color: #4a90e2;
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, .2);
            background-color: #fff
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical
        }

        .form-row {
            display: flex;
            gap: 25px;
            margin-bottom: 25px
        }

        .form-row .form-group {
            flex: 1
        }

        .btn {
            background-color: #4a90e2;
            color: #fff;
            border: none;
            padding: 14px 28px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all .3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, .1)
        }

        .btn:hover {
            background-color: #3a7bc8;
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, .15)
        }

        .btn:active {
            transform: translateY(0)
        }

        .btn-danger {
            background-color: red
        }

        .btn-danger:hover {
            background-color: red
        }

        .dynamic-list {
            margin-top: 30px
        }

        .dynamic-list-item {
            background-color: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            position: relative;
            border: 1px solid #e0e6ed;
            transition: all .3s ease
        }

        .dynamic-list-item:hover {
            border-color: #4a90e2
        }

        .remove-item {
            position: absolute;
            top: 15px;
            right: 15px;
            color: red;
            cursor: pointer;
            background: none;
            border: none;
            font-size: 20px;
            font-weight: 700;
            transition: all .3s ease
        }

        .remove-item:hover {
            color: #c0392b;
            transform: scale(1.2)
        }

        .add-item {
            margin-top: 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px
        }

        .working-hours-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px
        }

        .working-hours-grid .form-row {
            margin-bottom: 0
        }

        .working-hours-grid .form-row span {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7f8c8d
        }

        @media (max-width:768px) {
            .form-row {
                flex-direction: column;
                gap: 0
            }

            .working-hours-grid {
                grid-template-columns: 1fr
            }

            .hero h1 {
                font-size: 2rem
            }

            .hero h2 {
                font-size: 1.5rem
            }

            .edit-form {
                padding: 25px
            }
        }

        @media (max-width:480px) {
            .hero {
                padding: 40px 0
            }

            .hero h1 {
                font-size: 1.8rem
            }

            .hero h2 {
                font-size: 1.3rem
            }

            .profile-image {
                width: 150px;
                height: 150px
            }
        }

        @media (max-width:768px) {
            .form-row {
                flex-direction: column;
                gap: 0
            }

            .working-hours-grid {
                grid-template-columns: 1fr
            }
        }
    </style>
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
                <a href="services.php">Services</a>
                <a href="doctors.php">Doctors</a>
                <?php if (isset($_SESSION['id'])): ?>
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
            <h1>EDIT</h1>
            <h2>My Profile</h2>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <?php if (isset($_GET['success'])): ?>
                <div class="success-message">
                    Your profile has been successfully updated!
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="error-message">
                    <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <?php if (!$doctor): ?>
                <div class="error-message">
                    <p><strong>Failed to load data:</strong> Unable to load your profile information.</p>
                    <p>Please try logging in again or contact technical support.</p>
                    <div style="margin-top: 15px">
                        <a href="signin.php" class="btn">Sign In Again</a>
                        <a href="interface1.php" class="btn" style="margin-left: 10px;">Return to Home</a>
                    </div>
                </div>
            <?php else: ?>
                <form class="edit-form" method="POST" enctype="multipart/form-data">
                    <h2>Basic Information</h2>

                    <div class="profile-image-container">
                        <img src="<?= !empty($doctor['photo_professionnelle']) ? htmlspecialchars($doctor['photo_professionnelle']) : 'uploads/doctors/default.jpg' ?>"
                            alt="Profile Photo"
                            class="profile-image"
                            id="profileImage">
                        <input type="file" name="professional_photo" id="photoInput" class="file-input" accept="image/*">
                        <label for="photoInput" class="file-label">Change Photo</label>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" class="form-control"
                                value="<?= htmlspecialchars($doctor['nom'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" class="form-control"
                                value="<?= htmlspecialchars($doctor['prenom'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="<?= htmlspecialchars($doctor['email'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Personal Phone</label>
                            <input type="tel" id="phone" name="phone" class="form-control"
                                value="<?= htmlspecialchars($doctor['telephone'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="professional_phone">Professional Phone</label>
                            <input type="tel" id="professional_phone" name="professional_phone" class="form-control"
                                value="<?= htmlspecialchars($doctor['telephone_pro'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="birth_date">Date of Birth</label>
                            <input type="date" id="birth_date" name="birth_date" class="form-control"
                                value="<?= htmlspecialchars($doctor['date_naissance'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender" class="form-control" required>
                                <option value="M" <?= ($doctor['sexe'] ?? '') === 'M' ? 'selected' : '' ?>>Male</option>
                                <option value="F" <?= ($doctor['sexe'] ?? '') === 'F' ? 'selected' : '' ?>>Female</option>
                                <option value="O" <?= ($doctor['sexe'] ?? '') === 'A' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="license_number">License Number</label>
                            <input type="text" id="license_number" name="license_number" class="form-control"
                                value="<?= htmlspecialchars($doctor['numero_licence'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="specialty">Specialty</label>
                            <input type="text" id="specialty" name="specialty" class="form-control"
                                value="<?= htmlspecialchars($doctor['specialite'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="experience">Years of Experience</label>
                            <input type="number" id="experience" name="experience" class="form-control"
                                value="<?= htmlspecialchars($doctor['experience'] ?? '') ?>" min="0" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="office_address">Office Address</label>
                        <textarea id="office_address" name="office_address" class="form-control"
                            rows="3" required><?= htmlspecialchars($doctor['adresse_cabinet'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="password">New Password (leave blank to keep current)</label>
                        <input type="password" id="password" name="password" class="form-control">
                    </div>

                    <h2>Education</h2>
                    <div class="dynamic-list" id="educationsList">
                        <?php foreach ($educations as $index => $education): ?>
                            <div class="dynamic-list-item">
                                <button type="button" class="remove-item" onclick="removeEducation(this)">×</button>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Degree</label>
                                        <input type="text" name="educations[<?= $index ?>][degree]" class="form-control"
                                            value="<?= htmlspecialchars($education['diplome'] ?? '') ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Institution</label>
                                        <input type="text" name="educations[<?= $index ?>][institution]" class="form-control"
                                            value="<?= htmlspecialchars($education['etablissement'] ?? '') ?>" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Year Obtained</label>
                                    <input type="number" name="educations[<?= $index ?>][year]" class="form-control"
                                        value="<?= htmlspecialchars($education['annee_obtention'] ?? '') ?>" min="1900" max="<?= date('Y') ?>" required>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <?php if (empty($educations)): ?>
                            <div class="dynamic-list-item">
                                <button type="button" class="remove-item" onclick="removeEducation(this)">×</button>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Degree</label>
                                        <input type="text" name="educations[0][degree]" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Institution</label>
                                        <input type="text" name="educations[0][institution]" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Year Obtained</label>
                                    <input type="number" name="educations[0][year]" class="form-control" min="1900" max="<?= date('Y') ?>" required>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn add-item" onclick="addEducation()">Add Education</button>

                    <h2>Professional Experience</h2>
                    <div class="dynamic-list" id="experiencesList">
                        <?php foreach ($experiences as $index => $experience): ?>
                            <div class="dynamic-list-item">
                                <button type="button" class="remove-item" onclick="removeExperience(this)">×</button>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Position</label>
                                        <input type="text" name="experiences[<?= $index ?>][position]" class="form-control"
                                            value="<?= htmlspecialchars($experience['poste'] ?? '') ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Institution</label>
                                        <input type="text" name="experiences[<?= $index ?>][institution]" class="form-control"
                                            value="<?= htmlspecialchars($experience['etablissement'] ?? '') ?>" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input type="date" name="experiences[<?= $index ?>][start_date]" class="form-control"
                                            value="<?= htmlspecialchars($experience['date_debut'] ?? '') ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>End Date (leave blank if current)</label>
                                        <input type="date" name="experiences[<?= $index ?>][end_date]" class="form-control"
                                            value="<?= htmlspecialchars($experience['date_fin'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <?php if (empty($experiences)): ?>
                            <div class="dynamic-list-item">
                                <button type="button" class="remove-item" onclick="removeExperience(this)">×</button>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Position</label>
                                        <input type="text" name="experiences[0][position]" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Institution</label>
                                        <input type="text" name="experiences[0][institution]" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input type="date" name="experiences[0][start_date]" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>End Date (leave blank if current)</label>
                                        <input type="date" name="experiences[0][end_date]" class="form-control">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn add-item" onclick="addExperience()">Add Experience</button>

                    <h2>Working Hours</h2>
                    <div class="working-hours-grid">
                        <?php
                        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        foreach ($days as $index => $day):
                            $schedule = array_filter($schedules, function ($h) use ($day) {
                                return $h['jour'] === $day;
                            });
                            $schedule = !empty($schedule) ? reset($schedule) : null;
                        ?>
                            <div class="form-group">
                                <label><?= $day ?></label>
                                <input type="hidden" name="schedules[<?= $index ?>][day]" value="<?= $day ?>">
                                <div class="form-row">
                                    <input type="time" name="schedules[<?= $index ?>][start_time]" class="form-control"
                                        value="<?= !empty($schedule) ? substr($schedule['heure_debut'], 0, 5) : '08:00' ?>">
                                    <span style="align-self: center;">to</span>
                                    <input type="time" name="schedules[<?= $index ?>][end_time]" class="form-control"
                                        value="<?= !empty($schedule) ? substr($schedule['heure_fin'], 0, 5) : '17:00' ?>">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-group" style="margin-top: 30px;">
                        <button type="submit" class="btn">Save Changes</button>
                        <a href="doctor_profile.php?id=<?= $doctor_id ?>" class="btn btn-danger" style="margin-left: 10px;">Cancel</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <img src="image/DoctoCare-removebg-preview.png" alt="Logo" class="footer-logo" width="180">
                <p>Quality care from specialized experts.</p>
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
                    <li><a href="Aboutus.php">About</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="#">FAQ</a></li>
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
                <h4>Contact</h4>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Lucide icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Update year
            document.getElementById('year').textContent = new Date().getFullYear();

            // Display messages
            const successMessage = document.querySelector('.success-message');
            if (successMessage) {
                setTimeout(() => {
                    successMessage.style.display = 'none';
                }, 5000);
            }

            // Image preview
            const photoInput = document.getElementById('photoInput');
            const profileImage = document.getElementById('profileImage');

            if (photoInput && profileImage) {
                photoInput.addEventListener('change', function(e) {
                    if (e.target.files && e.target.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            profileImage.src = event.target.result;
                        };
                        reader.readAsDataURL(e.target.files[0]);
                    }
                });
            }

            // Logout confirmation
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
                        window.location.href = 'signin.php';
                    }
                });
            };
        });

        // Education dynamic management
        let educationIndex = <?= max(count($educations), 1) ?>;

        function addEducation() {
            const container = document.getElementById('educationsList');
            const newItem = document.createElement('div');
            newItem.className = 'dynamic-list-item';
            newItem.innerHTML = `
                <button type="button" class="remove-item" onclick="removeEducation(this)">×</button>
                <div class="form-row">
                  <div class="form-group">
                    <label>Degree</label>
                    <input type="text" name="educations[${educationIndex}][degree]" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Institution</label>
                    <input type="text" name="educations[${educationIndex}][institution]" class="form-control" required>
                  </div>
                </div>
                <div class="form-group">
                  <label>Year Obtained</label>
                  <input type="number" name="educations[${educationIndex}][year]" class="form-control" min="1900" max="<?= date('Y') ?>" required>
                </div>
            `;
            container.appendChild(newItem);
            educationIndex++;
        }

        function removeEducation(button) {
            const container = document.getElementById('educationsList');
            if (container.children.length > 1) {
                button.parentElement.remove();
            } else {
                Swal.fire({
                    title: 'Warning',
                    text: 'You must have at least one education entry',
                    icon: 'warning'
                });
            }
        }

        // Experience dynamic management
        let experienceIndex = <?= max(count($experiences), 1) ?>;

        function addExperience() {
            const container = document.getElementById('experiencesList');
            const newItem = document.createElement('div');
            newItem.className = 'dynamic-list-item';
            newItem.innerHTML = `
                <button type="button" class="remove-item" onclick="removeExperience(this)">×</button>
                <div class="form-row">
                  <div class="form-group">
                    <label>Position</label>
                    <input type="text" name="experiences[${experienceIndex}][position]" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Institution</label>
                    <input type="text" name="experiences[${experienceIndex}][institution]" class="form-control" required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="experiences[${experienceIndex}][start_date]" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>End Date (leave blank if current)</label>
                    <input type="date" name="experiences[${experienceIndex}][end_date]" class="form-control">
                  </div>
                </div>
            `;
            container.appendChild(newItem);
            experienceIndex++;
        }

        function removeExperience(button) {
            const container = document.getElementById('experiencesList');
            if (container.children.length > 1) {
                button.parentElement.remove();
            } else {
                Swal.fire({
                    title: 'Warning',
                    text: 'You must have at least one experience entry',
                    icon: 'warning'
                });
            }
        }
    </script>
</body>

</html>