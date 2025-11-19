<?php
include '../config.php';

if(!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Actions CRUD
$success = '';
$error = '';

// Ajouter un produit
if(isset($_POST['ajouter_produit'])) {
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $prix = floatval($_POST['prix']);
    $stock = intval($_POST['stock']);
    $categorie_id = intval($_POST['categorie_id']);
    $image = ''; // Gérer l'upload d'image plus tard

    try {
        $stmt = $pdo->prepare("INSERT INTO produits (nom, description, prix, stock, categorie_id, image, date_ajout) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$nom, $description, $prix, $stock, $categorie_id, $image]);
        $success = "Produit ajouté avec succès!";
    } catch(PDOException $e) {
        $error = "Erreur lors de l'ajout: " . $e->getMessage();
    }
}

// Modifier un produit
if(isset($_POST['modifier_produit'])) {
    $id = intval($_POST['id']);
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $prix = floatval($_POST['prix']);
    $stock = intval($_POST['stock']);
    $categorie_id = intval($_POST['categorie_id']);

    try {
        $stmt = $pdo->prepare("UPDATE produits SET nom = ?, description = ?, prix = ?, stock = ?, categorie_id = ? WHERE id = ?");
        $stmt->execute([$nom, $description, $prix, $stock, $categorie_id, $id]);
        $success = "Produit modifié avec succès!";
    } catch(PDOException $e) {
        $error = "Erreur lors de la modification: " . $e->getMessage();
    }
}

// Supprimer un produit
if(isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    
    try {
        $pdo->prepare("DELETE FROM produits WHERE id = ?")->execute([$id]);
        $success = "Produit supprimé avec succès!";
    } catch(PDOException $e) {
        $error = "Erreur lors de la suppression: " . $e->getMessage();
    }
}

// Récupérer les produits avec leurs catégories
$produits = $pdo->query("
    SELECT p.*, c.nom as categorie_nom 
    FROM produits p 
    LEFT JOIN categories c ON p.categorie_id = c.id 
    ORDER BY p.date_ajout DESC
")->fetchAll();

// Récupérer les catégories pour les formulaires
$categories = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll();

// Statistiques
$total_produits = $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$produits_stock = $pdo->query("SELECT COUNT(*) FROM produits WHERE stock > 0")->fetchColumn();
$produits_rupture = $pdo->query("SELECT COUNT(*) FROM produits WHERE stock = 0")->fetchColumn();
$valeur_stock = $pdo->query("SELECT SUM(prix * stock) FROM produits")->fetchColumn() ?? 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Produits - Admin</title>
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

        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .badge-stock {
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

        .modal-content {
            border-radius: var(--radius);
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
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

        .product-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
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
                    <a class="nav-link text-white" href="commandes.php">
                        <i class="fas fa-shopping-cart me-1"></i> Commandes
                    </a>
                    <a class="nav-link text-white active" href="produits.php">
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
                <i class="fas fa-box me-2"></i>Gestion des Produits
            </h1>

            <?php if(isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Statistiques -->
            <div class="row stats-grid fade-in-up">
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $total_produits ?></div>
                        <div class="text-muted">Produits total</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $produits_stock ?></div>
                        <div class="text-muted">En stock</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $produits_rupture ?></div>
                        <div class="text-muted">En rupture</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= number_format($valeur_stock, 0, ',', ' ') ?> FCFA</div>
                        <div class="text-muted">Valeur stock</div>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="d-flex justify-content-between align-items-center mb-4 fade-in-up">
                <div class="filter-section flex-grow-1 me-3">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" class="form-control" placeholder="Rechercher un produit...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select">
                                <option value="">Toutes les catégories</option>
                                <?php foreach($categories as $categorie): ?>
                                    <option value="<?= $categorie['id'] ?>"><?= htmlspecialchars($categorie['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="stock">En stock</option>
                                <option value="rupture">Rupture</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100">
                                <i class="fas fa-filter me-1"></i>Filtrer
                            </button>
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#ajouterProduitModal">
                    <i class="fas fa-plus me-2"></i>Nouveau Produit
                </button>
            </div>

            <!-- Liste des produits -->
            <div class="table-card fade-in-up">
                <div class="table-header">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Liste des Produits</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Nom</th>
                                <th>Catégorie</th>
                                <th>Prix</th>
                                <th>Stock</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($produits as $produit): ?>
                            <tr>
                                <td>
                                    <img src="<?= $produit['image'] ?: '../images/placeholder.jpg' ?>" 
                                         alt="<?= htmlspecialchars($produit['nom']) ?>" 
                                         class="product-image">
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($produit['nom']) ?></strong>
                                    <?php if(strlen($produit['description']) > 50): ?>
                                        <br><small class="text-muted"><?= substr($produit['description'], 0, 50) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($produit['categorie_nom']) ?></span>
                                </td>
                                <td>
                                    <strong><?= number_format($produit['prix'], 0, ',', ' ') ?> FCFA</strong>
                                </td>
                                <td>
                                    <span class="badge-stock bg-<?= $produit['stock'] > 0 ? 'success' : 'danger' ?>">
                                        <?= $produit['stock'] > 0 ? $produit['stock'] . ' en stock' : 'Rupture' ?>
                                    </span>
                                </td>
                                <td>
                                    <small><?= date('d/m/Y', strtotime($produit['date_ajout'])) ?></small>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-primary btn-action me-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modifierProduitModal<?= $produit['id'] ?>">
                                            <i class="fas fa-edit me-1"></i>Modifier
                                        </button>
                                        <a href="?supprimer=<?= $produit['id'] ?>" 
                                           class="btn btn-danger btn-action"
                                           onclick="return confirm('Supprimer ce produit ?')">
                                            <i class="fas fa-trash me-1"></i>Supprimer
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal de modification -->
                            <div class="modal fade" id="modifierProduitModal<?= $produit['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Modifier le produit</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST">
                                            <input type="hidden" name="id" value="<?= $produit['id'] ?>">
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Nom du produit</label>
                                                        <input type="text" class="form-control" name="nom" 
                                                               value="<?= htmlspecialchars($produit['nom']) ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Catégorie</label>
                                                        <select class="form-select" name="categorie_id" required>
                                                            <option value="">Sélectionner une catégorie</option>
                                                            <?php foreach($categories as $categorie): ?>
                                                                <option value="<?= $categorie['id'] ?>" 
                                                                    <?= $produit['categorie_id'] == $categorie['id'] ? 'selected' : '' ?>>
                                                                    <?= htmlspecialchars($categorie['nom']) ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Prix (FCFA)</label>
                                                        <input type="number" class="form-control" name="prix" 
                                                               value="<?= $produit['prix'] ?>" step="0.01" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Stock</label>
                                                        <input type="number" class="form-control" name="stock" 
                                                               value="<?= $produit['stock'] ?>" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Description</label>
                                                    <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($produit['description']) ?></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" name="modifier_produit" class="btn btn-primary">
                                                    <i class="fas fa-save me-1"></i>Enregistrer
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal d'ajout de produit -->
    <div class="modal fade" id="ajouterProduitModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un nouveau produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nom du produit</label>
                                <input type="text" class="form-control" name="nom" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Catégorie</label>
                                <select class="form-select" name="categorie_id" required>
                                    <option value="">Sélectionner une catégorie</option>
                                    <?php foreach($categories as $categorie): ?>
                                        <option value="<?= $categorie['id'] ?>"><?= htmlspecialchars($categorie['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Prix (FCFA)</label>
                                <input type="number" class="form-control" name="prix" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stock</label>
                                <input type="number" class="form-control" name="stock" value="0" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="4" placeholder="Description détaillée du produit..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image du produit</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                            <small class="text-muted">Formats acceptés: JPG, PNG, GIF. Taille max: 2MB</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" name="ajouter_produit" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Ajouter le produit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Recherche en temps réel
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[type="text"]');
            const rows = document.querySelectorAll('tbody tr');
            
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                
                rows.forEach(row => {
                    const productName = row.querySelector('td:nth-child(2) strong').textContent.toLowerCase();
                    if (productName.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            // Filtre par catégorie
            const categorySelect = document.querySelector('select');
            categorySelect.addEventListener('change', function() {
                const selectedCategory = this.value;
                
                rows.forEach(row => {
                    if (!selectedCategory) {
                        row.style.display = '';
                        return;
                    }
                    
                    const categoryBadge = row.querySelector('td:nth-child(3) .badge');
                    if (categoryBadge) {
                        const categoryText = categoryBadge.textContent.toLowerCase();
                        if (categoryText.includes(selectedCategory.toLowerCase())) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>