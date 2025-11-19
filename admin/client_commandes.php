<?php
include '../config.php';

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

// Récupérer les informations du client
$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$client_id]);
$client = $stmt->fetch();

// Vérifier si le client existe
if(!$client) {
    header('Location: clients.php');
    exit;
}

// Récupérer les commandes du client avec les détails
$commandes = $pdo->prepare("
    SELECT 
        c.*,
        COUNT(ci.id) as nb_produits,
        SUM(ci.quantite) as total_articles
    FROM commandes c
    LEFT JOIN commande_items ci ON c.id = ci.commande_id
    WHERE c.client_id = ? 
    GROUP BY c.id
    ORDER BY c.date_commande DESC
");
$commandes->execute([$client_id]);
$commandes = $commandes->fetchAll();

// Statistiques des commandes
$stats = $pdo->prepare("
    SELECT 
        COUNT(*) as total_commandes,
        SUM(montant_total) as chiffre_affaire,
        AVG(montant_total) as panier_moyen,
        MIN(date_commande) as premiere_commande,
        MAX(date_commande) as derniere_commande,
        SUM(CASE WHEN statut = 'livrée' THEN 1 ELSE 0 END) as commandes_livrees,
        SUM(CASE WHEN statut = 'annulée' THEN 1 ELSE 0 END) as commandes_annulees
    FROM commandes 
    WHERE client_id = ?
");
$stats->execute([$client_id]);
$stats = $stats->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes Client - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #17a2b8;
            --light-bg: #f8f9fa;
            --card-shadow: 0 8px 30px rgba(0,0,0,0.08);
            --hover-shadow: 0 12px 40px rgba(0,0,0,0.15);
            --border-radius: 16px;
            --transition: all 0.3s ease;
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

        .client-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .client-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            margin-right: 1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            text-align: center;
            transition: var(--transition);
            border-top: 4px solid var(--primary-color);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--hover-shadow);
        }

        .stat-card.success {
            border-top-color: var(--success-color);
        }

        .stat-card.warning {
            border-top-color: var(--warning-color);
        }

        .stat-card.danger {
            border-top-color: var(--danger-color);
        }

        .stat-card.info {
            border-top-color: var(--info-color);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: #6c757d;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .table-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .table-card-header {
            background: var(--light-bg);
            padding: 1.5rem;
            border-bottom: 1px solid #dee2e6;
        }

        .badge-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .badge-delivered {
            background: #d4edda;
            color: #155724;
        }

        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }

        .badge-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-processing {
            background: #cce7ff;
            color: #004085;
        }

        .btn-custom {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
            color: white;
        }

        .btn-back {
            background: #6c757d;
            color: white;
        }

        .btn-back:hover {
            background: #5a6268;
            color: white;
        }

        .btn-success {
            background: var(--success-color);
            color: white;
        }

        .btn-success:hover {
            background: #219a52;
        }

        .section-title {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary-color);
            border-radius: 2px;
        }

        .commande-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            margin-bottom: 1.5rem;
            overflow: hidden;
            transition: var(--transition);
        }

        .commande-card:hover {
            box-shadow: var(--hover-shadow);
        }

        .commande-header {
            background: var(--light-bg);
            padding: 1.5rem;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .commande-body {
            padding: 1.5rem;
        }

        .produit-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .produit-item:last-child {
            border-bottom: none;
        }

        .produit-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 1rem;
        }

        .produit-info {
            flex: 1;
        }

        .produit-quantite {
            background: var(--light-bg);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .no-data {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }

        .no-data i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }

        .filter-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 12px;
            color: #6c757d;
        }

        .search-box input {
            padding-left: 45px;
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: var(--transition);
        }

        .search-box input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .filter-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: var(--transition);
        }

        .filter-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header {
                padding: 1.5rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .client-card {
                padding: 1rem;
            }
            
            .commande-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .table-responsive {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .stat-number {
                font-size: 1.5rem;
            }
            
            .commande-body {
                padding: 1rem;
            }
            
            .produit-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="admin-container py-4">
        <!-- En-tête de page -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-shopping-cart me-2"></i>Commandes du Client
                    </h1>
                    <p class="text-muted mb-0 mt-2">Historique complet des commandes</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <a href="client_details.php?id=<?= $client_id ?>" class="btn btn-back btn-custom">
                            <i class="fas fa-user me-1"></i> Profil Client
                        </a>
                        <a href="clients.php" class="btn btn-back btn-custom">
                            <i class="fas fa-arrow-left me-1"></i> Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte client -->
        <div class="client-card">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <div class="client-avatar">
                            <?= strtoupper(substr($client['nom'], 0, 1)) ?>
                        </div>
                        <div>
                            <h4 class="mb-1"><?= htmlspecialchars($client['nom']) ?></h4>
                            <p class="text-muted mb-0">
                                <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($client['email']) ?>
                                <?php if($client['telephone']): ?>
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-phone me-1"></i><?= htmlspecialchars($client['telephone']) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="text-muted">
                        Client depuis <?= date('d/m/Y', strtotime($client['date_inscription'])) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques des commandes -->
        <h4 class="section-title">Statistiques des Commandes</h4>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $stats['total_commandes'] ?: 0 ?></div>
                <div class="stat-label">Commandes Total</div>
            </div>
            <div class="stat-card success">
                <div class="stat-number"><?= number_format($stats['chiffre_affaire'] ?: 0, 0, ',', ' ') ?> FCFA</div>
                <div class="stat-label">Chiffre d'Affaires</div>
            </div>
            <div class="stat-card info">
                <div class="stat-number"><?= number_format($stats['panier_moyen'] ?: 0, 0, ',', ' ') ?> FCFA</div>
                <div class="stat-label">Panier Moyen</div>
            </div>
            <div class="stat-card warning">
                <div class="stat-number"><?= $stats['commandes_livrees'] ?: 0 ?></div>
                <div class="stat-label">Commandes Livrées</div>
            </div>
            <div class="stat-card danger">
                <div class="stat-number"><?= $stats['commandes_annulees'] ?: 0 ?></div>
                <div class="stat-label">Commandes Annulées</div>
            </div>
        </div>

        <!-- Filtres et recherche -->
        <div class="filter-section">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control" placeholder="Rechercher une commande...">
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <select class="form-select filter-select">
                        <option selected>Tous les statuts</option>
                        <option>En attente</option>
                        <option>En traitement</option>
                        <option>Livrée</option>
                        <option>Annulée</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <select class="form-select filter-select">
                        <option selected>Trier par date</option>
                        <option>Plus récentes</option>
                        <option>Plus anciennes</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <button class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i> Filtrer
                    </button>
                </div>
            </div>
        </div>

        <!-- Liste des commandes -->
        <h4 class="section-title">Historique des Commandes</h4>

        <?php if($commandes): ?>
            <?php foreach($commandes as $commande): 
                // Déterminer la classe du badge selon le statut
                $status_class = '';
                switch($commande['statut']) {
                    case 'livrée':
                        $status_class = 'badge-delivered';
                        break;
                    case 'annulée':
                        $status_class = 'badge-cancelled';
                        break;
                    case 'en traitement':
                        $status_class = 'badge-processing';
                        break;
                    default:
                        $status_class = 'badge-pending';
                }

                // Récupérer les produits de la commande
                $produits = $pdo->prepare("
                    SELECT ci.*, p.nom as produit_nom, p.image as produit_image 
                    FROM commande_items ci 
                    LEFT JOIN products p ON ci.produit_id = p.id 
                    WHERE ci.commande_id = ?
                ");
                $produits->execute([$commande['id']]);
                $produits = $produits->fetchAll();
            ?>
            <div class="commande-card">
                <div class="commande-header">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div>
                            <strong>Commande #<?= $commande['id'] ?></strong>
                        </div>
                        <span class="badge-status <?= $status_class ?>">
                            <?= ucfirst($commande['statut']) ?>
                        </span>
                        <div class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            <?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-end">
                            <div class="fw-bold"><?= number_format($commande['montant_total'], 0, ',', ' ') ?> FCFA</div>
                            <small class="text-muted">
                                <?= $commande['nb_produits'] ?> produit(s) • <?= $commande['total_articles'] ?> article(s)
                            </small>
                        </div>
                    </div>
                </div>

                <div class="commande-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="mb-3">Produits commandés :</h6>
                            <?php foreach($produits as $produit): ?>
                            <div class="produit-item">
                                <img src="../<?= $produit['produit_image'] ?: 'images/placeholder.jpg' ?>" 
                                     alt="<?= htmlspecialchars($produit['produit_nom']) ?>" 
                                     class="produit-image">
                                <div class="produit-info">
                                    <h6 class="mb-1"><?= htmlspecialchars($produit['produit_nom']) ?></h6>
                                    <p class="text-muted mb-0"><?= number_format($produit['prix_unitaire'], 0, ',', ' ') ?> FCFA × <?= $produit['quantite'] ?></p>
                                </div>
                                <div class="produit-quantite">
                                    <?= number_format($produit['prix_unitaire'] * $produit['quantite'], 0, ',', ' ') ?> FCFA
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded">
                                <h6 class="mb-3">Informations livraison :</h6>
                                <?php if($commande['adresse_livraison']): ?>
                                    <p class="mb-2 small"><?= nl2br(htmlspecialchars($commande['adresse_livraison'])) ?></p>
                                <?php else: ?>
                                    <p class="mb-2 small text-muted">Adresse non spécifiée</p>
                                <?php endif; ?>
                                
                                <?php if($commande['methode_livraison']): ?>
                                    <p class="mb-1 small">
                                        <strong>Méthode :</strong> <?= htmlspecialchars($commande['methode_livraison']) ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if($commande['date_livraison']): ?>
                                    <p class="mb-0 small">
                                        <strong>Livrée le :</strong> <?= date('d/m/Y', strtotime($commande['date_livraison'])) ?>
                                    </p>
                                <?php endif; ?>

                                <div class="mt-3">
                                    <a href="commande_details.php?id=<?= $commande['id'] ?>" class="btn btn-primary btn-custom w-100">
                                        <i class="fas fa-eye me-1"></i> Voir les détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Pagination -->
            <nav aria-label="Navigation des commandes">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Précédent</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Suivant</a>
                    </li>
                </ul>
            </nav>

        <?php else: ?>
            <div class="no-data">
                <i class="fas fa-shopping-cart"></i>
                <h4>Aucune commande trouvée</h4>
                <p class="text-muted">Ce client n'a pas encore passé de commande.</p>
                <a href="clients.php" class="btn btn-primary btn-custom mt-2">
                    <i class="fas fa-arrow-left me-1"></i> Retour à la liste des clients
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fonctionnalité de recherche en temps réel
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-box input');
            
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const commandeCards = document.querySelectorAll('.commande-card');
                
                commandeCards.forEach(card => {
                    const commandeId = card.querySelector('.commande-header strong').textContent.toLowerCase();
                    
                    if (commandeId.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });

            // Animation au scroll
            const observerOptions = {
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observer les cartes de statistiques
            document.querySelectorAll('.stat-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });

            // Observer les cartes de commandes
            document.querySelectorAll('.commande-card').forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateX(-20px)';
                card.style.transition = `opacity 0.6s ease, transform 0.6s ease`;
                card.style.transitionDelay = `${index * 0.1}s`;
                observer.observe(card);
            });
        });
    </script>
</body>
</html>