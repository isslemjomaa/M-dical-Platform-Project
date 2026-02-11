<?php
require_once 'includes/db.php';

header('Content-Type: application/json');

$appointmentId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$appointmentId) {
    echo json_encode(['success' => false, 'message' => 'ID invalide']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT r.*, m.prenom AS medecin_prenom, m.nom AS medecin_nom, m.specialite
        FROM rendez_vous r
        JOIN medecins m ON r.medecin_id = m.id
        WHERE r.id = ?
    ");
    $stmt->execute([$appointmentId]);
    $rendezvous = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => !!$rendez_vous,
        'rendezvous' => $rendez_vous ?: null
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données']);
}
