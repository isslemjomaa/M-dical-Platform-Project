<?php
require_once 'includes/db.php';

header('Content-Type: application/json');

try {
    $doctor_id = isset($_GET['doctor_id']) ? intval($_GET['doctor_id']) : 0;
    $date = isset($_GET['date']) ? $_GET['date'] : '';

    if (!$doctor_id || !$date) {
        throw new Exception('Invalid parameters');
    }

    $stmt = $pdo->prepare("SELECT time_slot FROM rendez_vous 
                        WHERE medecin_id = :doctor_id 
                        AND date = :date
                        AND status != 'annulé'");
    $stmt->bindParam(':doctor_id', $doctor_id, PDO::PARAM_INT);
    $stmt->bindParam(':date', $date, PDO::PARAM_STR);
    $stmt->execute();

    $bookedSlots = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode($bookedSlots);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
