<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config.php';

// Vérifier si l'admin est connecté
if(!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Vérifier que l'ID client est présent
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: clients.php');
    exit;
}

$client_id = intval($_GET['id']);

try {
    // Récupérer les informations du client
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
    $stmt->execute([$client_id]);
    $client = $stmt->fetch();

    // Vérifier si le client existe
    if(!$client) {
        header('Location: clients.php');
        exit;
    }

    // Récupérer les commandes du client
    $commandes_stmt = $pdo->prepare("
        SELECT * FROM commandes 
        WHERE client_id = ? 
        ORDER BY date_commande DESC
    ");
    $commandes_stmt->execute([$client_id]);
    $commandes = $commandes_stmt->fetchAll();

    // Récupérer les statistiques du client
    $stats_stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_commandes,
            SUM(total) as chiffre_affaire,
            AVG(total) as panier_moyen,
            MAX(date_commande) as derniere_commande
        FROM commandes 
        WHERE client_id = ?
    ");
    $stats_stmt->execute([$client_id]);
    $stats = $stats_stmt->fetch();

    // Récupérer les adresses du client
    $adresses_stmt = $pdo->prepare("
        SELECT * FROM adresses 
        WHERE client_id = ? 
        ORDER BY type_adresse
    ");
    $adresses_stmt->execute([$client_id]);
    $adresses = $adresses_stmt->fetchAll();

} catch (PDOException $e) {
    die("Erreur base de données: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Client - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-bg: #f8f9fa;
            --card-shadow: 0 8px 30px rgba(0,0,0,0.08);
            --border-radius: 16px;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--card-shadow);
            border-left: 5px solid var(--primary-color);
        }

        .stats-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            text-align: center;
            height: 100%;
            border-top: 4px solid var(--primary-color);
        }

        .stats-card.success {
            border-top-color: var(--success-color);
        }

        .stats-card.warning {
            border-top-color: var(--warning-color);
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--secondary-color);
        }

        .client-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 600;
            color: white;
            margin: 0 auto 1rem;
        }

        .badge-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .badge-en_attente { background: #fff3cd; color: #856404; }
        .badge-confirmee { background: #cce7ff; color: #004085; }
        .badge-expediee { background: #d1ecf1; color: #0c5460; }
        .badge-livree { background: #d4edda; color: #155724; }
        .badge-annulee { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <?php 
    if(file_exists('navbar.php')) {
        include 'navbar.php';
    }
    ?>

    <div class="admin-container py-4">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-user-circle me-2"></i>Détails du Client
                    </h1>
                    <p class="text-muted mb-0 mt-2">Informations détaillées du client</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="clients.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Retour à la liste
                    </a>
                </div>
            </div>
        </div>

        <!-- Carte client -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <div class="text-center">
                    <div class="client-avatar">
                        <?= strtoupper(substr($client['nom'], 0, 1)) ?>
                    </div>
                    <h4 class="mb-1"><?= htmlspecialchars($client['nom']) ?></h4>
                    <p class="mb-0">Client #<?= $client['id'] ?></p>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Informations personnelles -->
                <h5 class="mb-3">Informations Personnelles</h5>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-envelope me-2"></i>Email:</strong> <?= htmlspecialchars($client['email']) ?></p>
                        <p><strong><i class="fas fa-phone me-2"></i>Téléphone:</strong> <?= htmlspecialchars($client['telephone'] ?? 'Non renseigné') ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-calendar me-2"></i>Date d'inscription:</strong> <?= date('d/m/Y à H:i', strtotime($client['date_inscription'])) ?></p>
                        <p><strong><i class="fas fa-map-marker-alt me-2"></i>Adresse:</strong> <?= htmlspecialchars($client['adresse'] ?? 'Non renseignée') ?></p>
                    </div>
                </div>

                <!-- Statistiques -->
                <h5 class="mb-3">Statistiques des Commandes</h5>
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stats-card">
                            <div class="stats-number"><?= $stats['total_commandes'] ?? 0 ?></div>
                            <div class="text-muted">Commandes totales</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card success">
                            <div class="stats-number"><?= number_format($stats['chiffre_affaire'] ?? 0, 0, ',', ' ') ?> FCFA</div>
                            <div class="text-muted">Chiffre d'affaires</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card warning">
                            <div class="stats-number"><?= number_format($stats['panier_moyen'] ?? 0, 0, ',', ' ') ?> FCFA</div>
                            <div class="text-muted">Panier moyen</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card">
                            <div class="stats-number">
                                <?= isset($stats['derniere_commande']) ? date('d/m/Y', strtotime($stats['derniere_commande'])) : '---' ?>
                            </div>
                            <div class="text-muted">Dernière commande</div>
                        </div>
                    </div>
                </div>

                <!-- Historique des commandes -->
                <h5 class="mb-3">Historique des Commandes</h5>
                <?php if($commandes && count($commandes) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>N° Commande</th>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($commandes as $commande): ?>
                                <tr>
                                    <td>#<?= $commande['id'] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></td>
                                    <td><?= number_format($commande['total'], 0, ',', ' ') ?> FCFA</td>
                                    <td>
                                        <span class="badge-status badge-<?= $commande['statut'] ?>">
                                            <?= str_replace('_', ' ', ucfirst($commande['statut'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="commande_details.php?id=<?= $commande['id'] ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Voir
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>Ce client n'a pas encore passé de commande.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>