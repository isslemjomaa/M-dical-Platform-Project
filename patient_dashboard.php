<?php
session_start();
require_once 'includes/db.php';

// Configuration de base
$page_title = "Tableau de bord des rendez-vous";
$limit = 20; // Limite de rendez-vous affichés

// Récupération des rendez-vous
try {
    $stmt = $pdo->query("
        SELECT r.*, 
               m.prenom AS medecin_prenom, 
               m.nom AS medecin_nom, 
               m.specialite,
               m.photo_professionnelle
        FROM rendez_vous r
        JOIN medecins m ON r.medecin_id = m.id
        ORDER BY r.date_rdv DESC, r.heure_rendezvous DESC
        LIMIT $limit
    ");
    $rendezvous = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> | DoctoCare</title>
    <link rel="stylesheet" href="css/patient_dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
    <nav class="dashboard-nav">
        <div class="container">
            <a href="interface1.php" class="logo">
                <img src="image/DoctoCare-removebg-preview.png" alt="DoctoCare Logo" width="180">
            </a>
            <div class="nav-links">
                <a href="patient_dashboard.php" class="active"><i data-lucide="calendar"></i> Rendez-vous</a>
                <a href="book_appointment.php"><i data-lucide="plus-circle"></i> Nouveau RDV</a>
                <a href="interface1.php"><i data-lucide="home"></i> Accueil</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <main class="main-content">
            <div class="dashboard-header">
                <h1><i data-lucide="calendar"></i> Liste des rendez-vous</h1>
                <a href="book_appointment.php" class="btn-primary">
                    <i data-lucide="plus"></i> Prendre rendez-vous
                </a>
            </div>

            <div class="appointments-container">
                <div class="appointment-filters">
                    <button class="filter-btn active" data-filter="all">Tous</button>
                    <button class="filter-btn" data-filter="upcoming">À venir</button>
                    <button class="filter-btn" data-filter="past">Passés</button>
                </div>

                <div class="appointments-list">
                    <?php if (empty($rendezvous)): ?>
                        <div class="empty-state">
                            <i data-lucide="calendar-off"></i>
                            <h3>Aucun rendez-vous programmé</h3>
                            <a href="book_appointment.php" class="btn-primary">
                                <i data-lucide="plus"></i> Prendre un rendez-vous
                            </a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($rendezvous as $rdv): ?>
                            <div class="appointment-card" data-status="<?= htmlspecialchars($rdv['statut']) ?>">
                                <div class="appointment-info">
                                    <div class="doctor-info">
                                        <div class="doctor-avatar">
                                            <?php if (!empty($rdv['photo_professionnelle'])): ?>
                                                <img src="uploads/doctors/<?= htmlspecialchars($rdv['photo_professionnelle']) ?>"
                                                    alt="Dr. <?= htmlspecialchars($rdv['medecin_prenom']) ?>">
                                            <?php else: ?>
                                                <i data-lucide="user"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <h3>Dr. <?= htmlspecialchars($rdv['medecin_prenom'] . ' ' . htmlspecialchars($rdv['medecin_nom'])) ?></h3>
                                            <p class="specialty"><?= htmlspecialchars($rdv['specialite']) ?></p>
                                        </div>
                                    </div>
                                    <div class="appointment-details">
                                        <div class="detail">
                                            <i data-lucide="calendar"></i>
                                            <span><?= date('d/m/Y', strtotime($rdv['date_rdv'])) ?></span>
                                        </div>
                                        <div class="detail">
                                            <i data-lucide="clock"></i>
                                            <span><?= date('H:i', strtotime($rdv['heure_rendezvous'])) ?></span>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn-primary view-btn" data-id="<?= $rdv['id'] ?>">
                                    <i data-lucide="eye"></i> Détails
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <div class="modal" id="appointmentModal">
        <div class="modal-content">
            <button class="close-modal"><i data-lucide="x"></i></button>
            <div class="modal-body" id="modalBody"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation
            lucide.createIcons();

            // Filtrage
            const filterButtons = document.querySelectorAll('.filter-btn');
            filterButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    filterButtons.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');

                    const today = new Date().toISOString().split('T')[0];
                    const cards = document.querySelectorAll('.appointment-card');

                    cards.forEach(card => {
                        const status = card.dataset.status;
                        const date = card.querySelector('.detail:nth-child(1) span').textContent.split('/').reverse().join('-');

                        if (btn.dataset.filter === 'all') {
                            card.style.display = 'flex';
                        } else if (btn.dataset.filter === 'upcoming') {
                            card.style.display = date >= today ? 'flex' : 'none';
                        } else if (btn.dataset.filter === 'past') {
                            card.style.display = date < today ? 'flex' : 'none';
                        }
                    });
                });
            });

            // Modal de détails
            const modal = document.getElementById('appointmentModal');
            document.querySelectorAll('.view-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const appointmentId = this.dataset.id;

                    fetch(`get_appointment_details.php?id=${appointmentId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                document.getElementById('modalBody').innerHTML = `
                                    <h2>Détails du rendez-vous</h2>
                                    <div class="detail-row">
                                        <div class="detail-label">Médecin:</div>
                                        <div class="detail-value">Dr. ${data.rendezvous.medecin_prenom} ${data.rendezvous.medecin_nom}</div>
                                    </div>
                                    <div class="detail-row">
                                        <div class="detail-label">Date:</div>
                                        <div class="detail-value">${new Date(data.rendezvous.date_rendezvous).toLocaleDateString('fr-FR')} à ${data.rendezvous.heure_rendezvous.substr(0, 5)}</div>
                                    </div>
                                    <div class="detail-row">
                                        <div class="detail-label">Motif:</div>
                                        <div class="detail-value">${data.rendezvous.motif || 'Non spécifié'}</div>
                                    </div>
                                `;
                                modal.style.display = 'flex';
                                lucide.createIcons();
                            }
                        });
                });
            });

            // Fermeture du modal
            document.querySelector('.close-modal').addEventListener('click', () => {
                modal.style.display = 'none';
            });
            window.onclick = (e) => e.target === modal && (modal.style.display = 'none');
        });
    </script>
</body>

</html>