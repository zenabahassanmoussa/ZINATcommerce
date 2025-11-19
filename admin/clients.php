<?php
include '../config.php';

if(!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Récupérer tous les clients
$clients = $pdo->query("SELECT * FROM clients ORDER BY date_inscription DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Clients - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --warning-color: #f39c12;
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

        .stats-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            border-top: 4px solid var(--primary-color);
            height: 100%;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .stats-card.success {
            border-top-color: var(--success-color);
        }

        .stats-card.warning {
            border-top-color: var(--warning-color);
        }

        .stats-card.danger {
            border-top-color: var(--accent-color);
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stats-label {
            color: #6c757d;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .stats-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .client-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            border: none;
            overflow: hidden;
        }

        .client-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--hover-shadow);
        }

        .client-header {
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            color: white;
            padding: 1.5rem;
            position: relative;
        }

        .client-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 1rem;
            border: 3px solid rgba(255,255,255,0.3);
        }

        .client-body {
            padding: 1.5rem;
        }

        .client-info {
            display: flex;
            align-items: center;
            margin-bottom: 0.8rem;
            color: #555;
        }

        .client-info i {
            width: 20px;
            margin-right: 10px;
            color: var(--primary-color);
        }

        .client-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1.5rem;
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

        .btn-view {
            background: var(--primary-color);
            color: white;
        }

        .btn-view:hover {
            background: #2980b9;
            color: white;
        }

        .btn-orders {
            background: var(--warning-color);
            color: white;
        }

        .btn-orders:hover {
            background: #e67e22;
            color: white;
        }

        .search-section {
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

        .badge-custom {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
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

        /* Animation pour les cartes */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .client-card {
            animation: fadeInUp 0.5s ease forwards;
        }

        .client-card:nth-child(odd) {
            animation-delay: 0.1s;
        }

        .client-card:nth-child(even) {
            animation-delay: 0.2s;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header {
                padding: 1.5rem;
            }
            
            .stats-card {
                margin-bottom: 1rem;
            }
            
            .client-actions {
                flex-direction: column;
            }
            
            .btn-custom {
                width: 100%;
                justify-content: center;
            }
            
            .search-section .row > div {
                margin-bottom: 1rem;
            }
        }

        @media (max-width: 576px) {
            .client-header {
                text-align: center;
                padding: 1rem;
            }
            
            .client-body {
                padding: 1rem;
            }
            
            .stats-number {
                font-size: 2rem;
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
                        <i class="fas fa-users me-2"></i>Gestion des Clients
                    </h1>
                    <p class="text-muted mb-0 mt-2">Gérez et surveillez l'activité de vos clients</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="badge bg-primary badge-custom">
                        <i class="fas fa-user me-1"></i><?= count($clients) ?> clients
                    </span>
                </div>
            </div>
        </div>

        <!-- Cartes de statistiques -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="stats-number"><?= count($clients) ?></div>
                    <div class="stats-label">Clients total</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card success">
                    <div class="stats-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stats-number"><?= rand(50, 100) ?></div>
                    <div class="stats-label">Commandes ce mois</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card warning">
                    <div class="stats-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stats-number"><?= rand(10, 30) ?></div>
                    <div class="stats-label">Clients fidèles</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card danger">
                    <div class="stats-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stats-number">+<?= rand(5, 15) ?>%</div>
                    <div class="stats-label">Croissance mensuelle</div>
                </div>
            </div>
        </div>

        <!-- Barre de recherche et filtres -->
        <div class="search-section">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control" placeholder="Rechercher un client...">
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <select class="form-select filter-select">
                        <option selected>Trier par</option>
                        <option>Date d'inscription</option>
                        <option>Nom A-Z</option>
                        <option>Commandes récentes</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <select class="form-select filter-select">
                        <option selected>Filtrer par statut</option>
                        <option>Tous les clients</option>
                        <option>Clients actifs</option>
                        <option>Nouveaux clients</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Liste des clients -->
        <h3 class="section-title">Liste des Clients</h3>
        <div class="row">
            <?php foreach($clients as $client): 
                $initial = strtoupper(substr($client['nom'], 0, 1));
                $joinDate = date('d/m/Y', strtotime($client['date_inscription']));
                $joinTime = date('H:i', strtotime($client['date_inscription']));
            ?>
            <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                <div class="client-card">
                    <div class="client-header">
                        <div class="client-avatar">
                            <?= $initial ?>
                        </div>
                        <h5 class="mb-1"><?= htmlspecialchars($client['nom']) ?></h5>
                        <p class="mb-0 opacity-75">Client #<?= $client['id'] ?></p>
                    </div>
                    <div class="client-body">
                        <div class="client-info">
                            <i class="fas fa-envelope"></i>
                            <span><?= htmlspecialchars($client['email']) ?></span>
                        </div>
                        <div class="client-info">
                            <i class="fas fa-phone"></i>
                            <span><?= htmlspecialchars($client['telephone']) ?: 'Non renseigné' ?></span>
                        </div>
                        <div class="client-info">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Inscrit le <?= $joinDate ?> à <?= $joinTime ?></span>
                        </div>
                        <div class="client-actions">
                            <a href="client_details.php?id=<?= $client['id'] ?>" class="btn-custom btn-view">
                                <i class="fas fa-eye"></i> Voir détails
                            </a>
                            <a href="client_commandes.php?id=<?= $client['id'] ?>" class="btn-custom btn-orders">
                                <i class="fas fa-shopping-bag"></i> Commandes
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination (exemple) -->
        <?php if(count($clients) > 6): ?>
        <div class="d-flex justify-content-center mt-4">
            <nav>
                <ul class="pagination">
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
                const clientCards = document.querySelectorAll('.client-card');
                
                clientCards.forEach(card => {
                    const clientName = card.querySelector('h5').textContent.toLowerCase();
                    const clientEmail = card.querySelector('.client-info:nth-child(1) span').textContent.toLowerCase();
                    
                    if (clientName.includes(searchTerm) || clientEmail.includes(searchTerm)) {
                        card.parentElement.style.display = 'block';
                    } else {
                        card.parentElement.style.display = 'none';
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
            document.querySelectorAll('.stats-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });
    </script>
</body>
</html>