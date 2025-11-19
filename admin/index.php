<?php
include '../config.php';

if(!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Statistiques
$clients_count = $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$produits_count = $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$commandes_count = $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
$contacts_count = $pdo->query("SELECT COUNT(*) FROM contacts WHERE lu = 0")->fetchColumn();

// Chiffre d'affaires du mois
$ca_mois = $pdo->query("SELECT SUM(total) FROM commandes WHERE MONTH(date_commande) = MONTH(CURRENT_DATE()) AND statut = 'livree'")->fetchColumn() ?? 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - MaBoutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #8b5cf6;
            --accent: #06d6a0;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #1e293b;
            --light: #f8fafc;
            --radius: 16px;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            min-height: 100vh;
        }

        /* Navigation Admin */
        .admin-navbar {
            background: linear-gradient(135deg, var(--dark), #0f172a);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .admin-navbar .navbar-brand {
            font-weight: 700;
            background: linear-gradient(135deg, var(--accent), #10b981);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.5rem;
        }

        .nav-link {
            font-weight: 500;
            margin: 0 0.25rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .badge {
            font-size: 0.7rem;
            padding: 4px 8px;
        }

        /* Main Content */
        .admin-container {
            padding: 2rem 0;
        }

        .page-title {
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 2rem;
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Stats Cards */
        .stats-grid {
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        .stat-card.clients::before { background: linear-gradient(135deg, var(--primary), var(--secondary)); }
        .stat-card.products::before { background: linear-gradient(135deg, var(--accent), #10b981); }
        .stat-card.orders::before { background: linear-gradient(135deg, var(--warning), #d97706); }
        .stat-card.messages::before { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .stat-card.revenue::before { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.8rem;
            color: white;
        }

        .stat-card.clients .stat-icon { background: linear-gradient(135deg, var(--primary), var(--secondary)); }
        .stat-card.products .stat-icon { background: linear-gradient(135deg, var(--accent), #10b981); }
        .stat-card.orders .stat-icon { background: linear-gradient(135deg, var(--warning), #d97706); }
        .stat-card.messages .stat-icon { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .stat-card.revenue .stat-icon { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--dark), #374151);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-label {
            color: #64748b;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .stat-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .stat-link:hover {
            color: var(--secondary);
            transform: translateX(5px);
        }

        /* Table Card */
        .table-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
        }

        .table-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 1.5rem 2rem;
        }

        .table-header h5 {
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
        }

        .table-header h5 i {
            margin-right: 0.75rem;
        }

        .table-body {
            padding: 0;
        }

        .table {
            margin: 0;
        }

        .table th {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 700;
            color: var(--dark);
            padding: 1rem 1.5rem;
        }

        .table td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            border-color: #e2e8f0;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-sm {
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-sm:hover {
            transform: translateY(-2px);
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-container {
                padding: 1rem;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .stat-card {
                padding: 1.5rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .table-header {
                padding: 1rem 1.5rem;
            }
            
            .table th, .table td {
                padding: 0.75rem 1rem;
            }
        }

        /* Quick Actions */
        .quick-actions {
            margin-bottom: 2rem;
        }

        .action-btn {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: var(--radius);
            padding: 1.5rem;
            text-decoration: none;
            color: var(--dark);
            transition: all 0.3s ease;
            display: block;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .action-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            color: var(--primary);
        }

        .action-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>
    <!-- Navigation Admin -->
    <nav class="navbar navbar-expand-lg admin-navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">⚡ ZINAT-Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <span class="navbar-toggler-icon text-white">☰</span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link text-white" href="../index.php">
                        <i class="fas fa-store me-1"></i> Boutique
                    </a>
                    <a class="nav-link text-white" href="clients.php">
                        <i class="fas fa-users me-1"></i> Clients
                    </a>
                    <a class="nav-link text-white" href="commandes.php">
                        <i class="fas fa-shopping-cart me-1"></i> Commandes
                    </a>
                    <a class="nav-link text-white" href="produits.php">
                        <i class="fas fa-box me-1"></i> Produits
                    </a>
                    <a class="nav-link text-white" href="contacts.php">
                        <i class="fas fa-envelope me-1"></i> Contacts
                        <?php if($contacts_count > 0): ?>
                            <span class="badge bg-danger ms-1"><?= $contacts_count ?></span>
                        <?php endif; ?>
                    </a>
                    <a class="nav-link text-warning" href="../logout.php">
                        <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <div class="container">
            <h1 class="page-title fade-in-up">📊 Tableau de bord</h1>
            
            <!-- Quick Actions -->
            <div class="row quick-actions fade-in-up">
                <div class="col-md-2 col-6 mb-3">
                    <a href="produits.php?action=add" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <small>Nouveau Produit</small>
                    </a>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <a href="commandes.php" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <small>Gérer Commandes</small>
                    </a>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <a href="clients.php" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <small>Voir Clients</small>
                    </a>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <a href="contacts.php" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <small>Messages</small>
                    </a>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <a href="../index.php" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <small>Voir Boutique</small>
                    </a>
                </div>
                <div class="col-md-2 col-6 mb-3">
                   
                </div>
            </div>

            <!-- Statistiques -->
            <div class="row stats-grid">
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="stat-card clients fade-in-up">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-number"><?= $clients_count ?></div>
                        <div class="stat-label">Clients inscrits</div>
                        <a href="clients.php" class="stat-link">
                            Voir détails <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="stat-card products fade-in-up">
                        <div class="stat-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-number"><?= $produits_count ?></div>
                        <div class="stat-label">Produits</div>
                        <a href="produits.php" class="stat-link">
                            Voir détails <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="stat-card orders fade-in-up">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-number"><?= $commandes_count ?></div>
                        <div class="stat-label">Commandes</div>
                        <a href="commandes.php" class="stat-link">
                            Voir détails <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="stat-card messages fade-in-up">
                        <div class="stat-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="stat-number"><?= $contacts_count ?></div>
                        <div class="stat-label">Nouveaux messages</div>
                        <a href="contacts.php" class="stat-link">
                            Voir détails <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="stat-card revenue fade-in-up">
                        <div class="stat-icon">
                            <i class="fas fa-euro-sign"></i>
                        </div>
                        <div class="stat-number"><?= number_format($ca_mois, 0, ',', ' ') ?>€</div>
                        <div class="stat-label">CA ce mois</div>
                        <a href="stats.php" class="stat-link">
                            Voir stats <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Dernières commandes -->
            <div class="table-card fade-in-up">
                <div class="table-header">
                    <h5><i class="fas fa-clock"></i> Dernières commandes</h5>
                </div>
                <div class="table-body">
                    <?php
                    $commandes = $pdo->query("SELECT c.*, cl.nom as client_nom 
                                            FROM commandes c 
                                            JOIN clients cl ON c.client_id = cl.id 
                                            ORDER BY c.date_commande DESC 
                                            LIMIT 5")->fetchAll();
                    ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Client</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($commandes as $commande): ?>
                                <tr>
                                    <td><strong>#<?= $commande['id'] ?></strong></td>
                                    <td><?= $commande['client_nom'] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></td>
                                    <td><strong><?= number_format($commande['total'], 2, ',', ' ') ?> €</strong></td>
                                    <td>
                                        <span class="status-badge bg-<?= 
                                            $commande['statut'] == 'livree' ? 'success' : 
                                            ($commande['statut'] == 'expediee' ? 'info' : 
                                            ($commande['statut'] == 'confirmee' ? 'warning' : 'secondary')) 
                                        ?> text-white">
                                            <?= ucfirst(str_replace('_', ' ', $commande['statut'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="commande_details.php?id=<?= $commande['id'] ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye me-1"></i>Voir
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>