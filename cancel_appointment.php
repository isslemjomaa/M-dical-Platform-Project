<?php
session_start();
require_once 'includes/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$appointmentId = isset($data['id']) ? intval($data['id']) : 0;

try {
    // Vérifier que le rendez-vous appartient bien au patient
    $stmt = $pdo->prepare("SELECT patient_id FROM rendez_vous WHERE id = :id");
    $stmt->bindParam(':id', $appointmentId, PDO::PARAM_INT);
    $stmt->execute();
    $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$appointment || $appointment['patient_id'] != $_SESSION['id']) {
        echo json_encode(['success' => false, 'message' => 'Rendez-vous non trouvé ou non autorisé']);
        exit();
    }

    // Mettre à jour le statut
    $stmt = $pdo->prepare("UPDATE rendez_vous SET statut = 'cancelled' WHERE id = :id");
    $stmt->bindParam(':id', $appointmentId, PDO::PARAM_INT);
    $stmt->execute();

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données']);
}
