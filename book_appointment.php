<?php
header('Content-Type: application/json');

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medical_platform";

try {
    // Create connection
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get form data
    $medecin_id = $_POST['medecin_id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $message = $_POST['message'] ?? '';

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO rendez_vous 
                           (medecin_id, patient_name, patient_phone, patient_email, date_rdv, message, statut) 
                           VALUES (:medecin_id, :name, :phone, :email, :date, :message, 'en attente')");

    $stmt->bindParam(':medecin_id', $medecin_id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':message', $message);

    $stmt->execute();

    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Rendez-vous enregistré avec succès',
        'appointment_id' => $conn->lastInsertId()
    ]);
} catch (PDOException $e) {
    // Return error response
    echo json_encode([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
    ]);
}
