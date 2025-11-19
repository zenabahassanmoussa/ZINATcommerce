<?php
include '../config.php';

if(!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Changer le statut d'une commande
if(isset($_POST['changer_statut'])) {
    $commande_id = intval($_POST['commande_id']);
    $nouveau_statut = $_POST['statut'];
    
    $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?")->execute([$nouveau_statut, $commande_id]);
    $success = "Statut de la commande mis à jour!";
}

// Supprimer une commande
if(isset($_GET['supprimer'])) {
    $commande_id = intval($_GET['supprimer']);
    
    // Supprimer d'abord les détails de la commande
    $pdo->prepare("DELETE FROM details_commande WHERE commande_id = ?")->execute([$commande_id]);
    // Puis la commande
    $pdo->prepare("DELETE FROM commandes WHERE id = ?")->execute([$commande_id]);
    
    header('Location: commandes.php');
    exit;
}

// Récupérer les commandes avec les informations clients
$commandes = $pdo->query("
    SELECT c.*, cl.nom as client_nom, cl.email as client_email,
           COUNT(dc.id) as nb_produits, SUM(dc.quantite) as total_articles
    FROM commandes c 
    JOIN clients cl ON c.client_id = cl.id 
    LEFT JOIN details_commande dc ON c.id = dc.commande_id
    GROUP BY c.id
    ORDER BY c.date_commande DESC
")->fetchAll();

// Statistiques
$commandes_total = $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
$commandes_en_attente = $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut = 'en_attente'")->fetchColumn();
$commandes_livrees = $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut = 'livree'")->fetchColumn();
$chiffre_affaires = $pdo->query("SELECT SUM(total) FROM commandes WHERE statut = 'livree'")->fetchColumn() ?? 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes - Admin</title>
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

        .admin-navbar {
            background: linear-gradient(135deg, var(--dark), #0f172a);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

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
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--dark), #374151);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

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

        .commande-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .commande-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-action {
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }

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

        .filter-section {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            padding: 1.5rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 2rem;
        }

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
        }
    </style>
</head>
<body>
    <!-- Navigation Admin -->
    <nav class="navbar navbar-expand-lg admin-navbar">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">⚡ Admin MaBoutique</a>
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
                    <a class="nav-link text-white active" href="commandes.php">
                        <i class="fas fa-shopping-cart me-1"></i> Commandes
                    </a>
                    <a class="nav-link text-white" href="produits.php">
                        <i class="fas fa-box me-1"></i> Produits
                    </a>
                    <a class="nav-link text-white" href="contacts.php">
                        <i class="fas fa-envelope me-1"></i> Contacts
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
            <h1 class="page-title fade-in-up">
                <i class="fas fa-shopping-cart me-2"></i>Gestion des Commandes
            </h1>

            <?php if(isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Statistiques -->
            <div class="row stats-grid fade-in-up">
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $commandes_total ?></div>
                        <div class="text-muted">Commandes totales</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $commandes_en_attente ?></div>
                        <div class="text-muted">En attente</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $commandes_livrees ?></div>
                        <div class="text-muted">Commandes livrées</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= number_format($chiffre_affaires, 0, ',', ' ') ?> FCFA</div>
                        <div class="text-muted">Chiffre d'affaires</div>
                    </div>
                </div>
            </div>

            <!-- Filtres -->
            <div class="filter-section fade-in-up">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" class="form-control" placeholder="Rechercher une commande...">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select">
                            <option value="">Tous les statuts</option>
                            <option value="en_attente">En attente</option>
                            <option value="confirmee">Confirmée</option>
                            <option value="expediee">Expédiée</option>
                            <option value="livree">Livrée</option>
                            <option value="annulee">Annulée</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i>Filtrer
                        </button>
                    </div>
                </div>
            </div>

            <!-- Liste des commandes -->
            <div class="table-card fade-in-up">
                <div class="table-header">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Liste des Commandes</h5>
                </div>
                <div class="p-3">
                    <?php if(empty($commandes)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <h5>Aucune commande</h5>
                            <p class="text-muted">Aucune commande n'a été passée pour le moment.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($commandes as $commande): ?>
                        <div class="commande-card">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center mb-2">
                                            <h6 class="mb-0 me-3">Commande #<?= $commande['id'] ?></h6>
                                            <span class="status-badge bg-<?= 
                                                $commande['statut'] == 'livree' ? 'success' : 
                                                ($commande['statut'] == 'expediee' ? 'info' : 
                                                ($commande['statut'] == 'confirmee' ? 'warning' : 
                                                ($commande['statut'] == 'annulee' ? 'danger' : 'secondary'))) 
                                            ?> text-white">
                                                <?= ucfirst(str_replace('_', ' ', $commande['statut'])) ?>
                                            </span>
                                        </div>
                                        <p class="text-muted mb-1">
                                            <i class="fas fa-user me-1"></i><?= htmlspecialchars($commande['client_nom']) ?>
                                            • <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($commande['client_email']) ?>
                                        </p>
                                        <p class="mb-1">
                                            <strong><?= number_format($commande['total'], 0, ',', ' ') ?> FCFA</strong>
                                            • <?= $commande['nb_produits'] ?> produit(s) • <?= $commande['total_articles'] ?> article(s)
                                        </p>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            <?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?>
                                        </small>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <div class="btn-group">
                                            <button class="btn btn-primary btn-action me-1" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#commandeModal<?= $commande['id'] ?>">
                                                <i class="fas fa-eye me-1"></i>Détails
                                            </button>
                                            <a href="commande_details.php?id=<?= $commande['id'] ?>" 
                                               class="btn btn-info btn-action me-1">
                                                <i class="fas fa-edit me-1"></i>Modifier
                                            </a>
                                            <a href="?supprimer=<?= $commande['id'] ?>" 
                                               class="btn btn-danger btn-action"
                                               onclick="return confirm('Supprimer cette commande ?')">
                                                <i class="fas fa-trash me-1"></i>Supprimer
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal pour modifier le statut -->
                        <div class="modal fade" id="commandeModal<?= $commande['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Commande #<?= $commande['id'] ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST">
                                            <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Changer le statut</label>
                                                <select name="statut" class="form-select">
                                                    <option value="en_attente" <?= $commande['statut'] == 'en_attente' ? 'selected' : '' ?>>En attente</option>
                                                    <option value="confirmee" <?= $commande['statut'] == 'confirmee' ? 'selected' : '' ?>>Confirmée</option>
                                                    <option value="expediee" <?= $commande['statut'] == 'expediee' ? 'selected' : '' ?>>Expédiée</option>
                                                    <option value="livree" <?= $commande['statut'] == 'livree' ? 'selected' : '' ?>>Livrée</option>
                                                    <option value="annulee" <?= $commande['statut'] == 'annulee' ? 'selected' : '' ?>>Annulée</option>
                                                </select>
                                            </div>
                                            
                                            <div class="d-flex gap-2">
                                                <button type="submit" name="changer_statut" class="btn btn-primary">
                                                    <i class="fas fa-save me-1"></i>Enregistrer
                                                </button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Fermer
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>