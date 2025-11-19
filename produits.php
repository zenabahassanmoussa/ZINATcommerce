<?php
session_start();
require_once 'config.php';

// Vérifier si l'ID du produit est présent
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: boutique.php');
    exit;
}

$produit_id = intval($_GET['id']);

try {
    // Vérifier si la colonne is_active existe
    $check_column = $pdo->query("SHOW COLUMNS FROM produits LIKE 'is_active'")->fetch();
    $has_is_active = ($check_column !== false);
    
    // Construire la requête dynamiquement
    $sql = "
        SELECT p.*, c.nom as categorie_nom 
        FROM produits p 
        LEFT JOIN categories c ON p.categorie_id = c.id 
        WHERE p.id = ?
    ";
    
    if ($has_is_active) {
        $sql .= " AND p.is_active = 1";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$produit_id]);
    $produit = $stmt->fetch();

    // Vérifier si le produit existe
    if(!$produit) {
        header('Location: boutique.php');
        exit;
    }

    // Récupérer les produits similaires
    $sql_similaires = "
        SELECT * FROM produits 
        WHERE categorie_id = ? AND id != ? AND stock > 0
    ";
    
    if ($has_is_active) {
        $sql_similaires .= " AND is_active = 1";
    }
    
    $sql_similaires .= " ORDER BY RAND() LIMIT 4";
    
    $produits_similaires = $pdo->prepare($sql_similaires);
    $produits_similaires->execute([$produit['categorie_id'], $produit_id]);
    $produits_similaires = $produits_similaires->fetchAll();

} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage());
}

// Gestion de l'ajout au panier
if(isset($_POST['ajouter_panier']) && isClient()) {
    $quantite = intval($_POST['quantite']);
    
    if($quantite > 0 && $quantite <= $produit['stock']) {
        // Vérifier si le produit est déjà dans le panier
        $check_panier = $pdo->prepare("SELECT * FROM panier WHERE client_id = ? AND produit_id = ?");
        $check_panier->execute([$_SESSION['client_id'], $produit_id]);
        $existe_panier = $check_panier->fetch();
        
        if($existe_panier) {
            // Mettre à jour la quantité
            $update_panier = $pdo->prepare("UPDATE panier SET quantite = quantite + ? WHERE client_id = ? AND produit_id = ?");
            $update_panier->execute([$quantite, $_SESSION['client_id'], $produit_id]);
        } else {
            // Ajouter au panier
            $insert_panier = $pdo->prepare("INSERT INTO panier (client_id, produit_id, quantite) VALUES (?, ?, ?)");
            $insert_panier->execute([$_SESSION['client_id'], $produit_id, $quantite]);
        }
        
        $success = "Produit ajouté au panier avec succès!";
    } else {
        $error = "Quantité invalide ou stock insuffisant";
    }
}

// Vérifier l'existence des colonnes optionnelles
$has_short_description = $pdo->query("SHOW COLUMNS FROM produits LIKE 'short_description'")->fetch() !== false;
$has_regular_price = $pdo->query("SHOW COLUMNS FROM produits LIKE 'regular_price'")->fetch() !== false;
$has_sku = $pdo->query("SHOW COLUMNS FROM produits LIKE 'sku'")->fetch() !== false;
$has_is_featured = $pdo->query("SHOW COLUMNS FROM produits LIKE 'is_featured'")->fetch() !== false;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produit['nom']) ?> - Boutique</title>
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
            --hover-shadow: 0 12px 40px rgba(0,0,0,0.15);
            --border-radius: 16px;
            --transition: all 0.3s ease;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .product-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .product-header {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--card-shadow);
        }

        .product-image {
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            overflow: hidden;
            background: white;
        }

        .product-image img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            transition: var(--transition);
        }

        .product-image:hover img {
            transform: scale(1.05);
        }

        .product-info {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--card-shadow);
            height: fit-content;
        }

        .product-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .product-old-price {
            font-size: 1.5rem;
            color: #6c757d;
            text-decoration: line-through;
            margin-left: 1rem;
        }

        .product-badge {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .badge-stock {
            background: var(--success-color);
            color: white;
        }

        .badge-outofstock {
            background: var(--danger-color);
            color: white;
        }

        .badge-category {
            background: var(--secondary-color);
            color: white;
        }

        .badge-featured {
            background: var(--warning-color);
            color: white;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 2rem 0;
        }

        .quantity-btn {
            width: 45px;
            height: 45px;
            border: 2px solid #e9ecef;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition);
        }

        .quantity-btn:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .quantity-input {
            width: 80px;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.5rem;
        }

        .btn-add-cart {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            transition: var(--transition);
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-add-cart:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
        }

        .btn-add-cart:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .product-details {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--card-shadow);
            margin-top: 2rem;
        }

        .nav-tabs-custom {
            border-bottom: 2px solid #e9ecef;
        }

        .nav-tabs-custom .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
            padding: 1rem 1.5rem;
            transition: var(--transition);
        }

        .nav-tabs-custom .nav-link.active {
            color: var(--primary-color);
            background: none;
            border-bottom: 3px solid var(--primary-color);
        }

        .nav-tabs-custom .nav-link:hover {
            color: var(--primary-color);
            background: rgba(52, 152, 219, 0.1);
        }

        .similar-products {
            margin-top: 4rem;
        }

        .product-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .product-card-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .product-card-body {
            padding: 1.5rem;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 1rem;
        }

        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
        }

        .alert {
            border-radius: var(--border-radius);
            border: none;
            padding: 1rem 1.5rem;
            font-weight: 500;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-list li {
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .feature-list li i {
            color: var(--success-color);
        }

        .stock-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .product-image img {
                height: 300px;
            }
            
            .product-price {
                font-size: 2rem;
            }
            
            .product-info {
                margin-top: 2rem;
            }
            
            .quantity-selector {
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .product-header {
                padding: 1rem;
            }
            
            .product-info {
                padding: 1.5rem;
            }
            
            .nav-tabs-custom .nav-link {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-store me-2"></i>Ma Boutique
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="boutique.php">Boutique</a>
                    </li>
                  
            
                <ul class="navbar-nav">
                    <?php if (isClient()): ?>
                        <li class="nav-item">
                            
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="panier.php">
                                <i class="fas fa-shopping-cart me-1"></i>Panier
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="deconnexion.php">
                                <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="connexion.php">
                                <i class="fas fa-sign-in-alt me-1"></i>Connexion
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="inscription.php">
                                <i class="fas fa-user-plus me-1"></i>Inscription
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="product-container py-4">
        <!-- Fil d'Ariane -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                <li class="breadcrumb-item"><a href="index.php">Boutique</a></li>
                <li class="breadcrumb-item"><a href="categorie.php?id=<?= $produit['categorie_id'] ?>"><?= htmlspecialchars($produit['categorie_nom']) ?></a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($produit['nom']) ?></li>
            </ol>
        </nav>

        <!-- Messages d'alerte -->
        <?php if(isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?= $success ?>
            </div>
        <?php endif; ?>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Détails du produit -->
        <div class="row">
            <!-- Image du produit -->
            <div class="col-lg-6">
                <div class="product-image">
                    <img src="<?= $produit['image'] ?: 'images/placeholder.jpg' ?>" 
                         alt="<?= htmlspecialchars($produit['nom']) ?>"
                         class="img-fluid">
                </div>
            </div>

            <!-- Informations du produit -->
            <div class="col-lg-6">
                <div class="product-info">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="product-badge badge-category">
                            <?= htmlspecialchars($produit['categorie_nom']) ?>
                        </span>
                        <?php if($has_is_featured && $produit['is_featured']): ?>
                            <span class="product-badge badge-featured">
                                <i class="fas fa-star me-1"></i>Vedette
                            </span>
                        <?php endif; ?>
                        <span class="product-badge badge-<?= $produit['stock'] > 0 ? 'stock' : 'outofstock' ?>">
                            <?= $produit['stock'] > 0 ? 'En stock' : 'Rupture de stock' ?>
                        </span>
                    </div>

                    <h1 class="h2 mb-3"><?= htmlspecialchars($produit['nom']) ?></h1>
                    
                    <div class="product-price mb-4">
                        <?= number_format($produit['prix'], 0, ',', ' ') ?> FCFA
                        <?php if($has_regular_price && $produit['regular_price'] && $produit['regular_price'] > $produit['prix']): ?>
                            <span class="product-old-price">
                                <?= number_format($produit['regular_price'], 0, ',', ' ') ?> FCFA
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if($has_short_description && $produit['short_description']): ?>
                        <p class="lead mb-4"><?= htmlspecialchars($produit['short_description']) ?></p>
                    <?php endif; ?>

                    <!-- Informations stock -->
                    <div class="stock-info">
                        <i class="fas fa-box text-<?= $produit['stock'] > 0 ? 'success' : 'danger' ?>"></i>
                        <span class="fw-bold">Stock:</span>
                        <span><?= $produit['stock'] ?> unités disponibles</span>
                        <?php if($produit['stock'] > 0 && $produit['stock'] <= 10): ?>
                            <span class="badge bg-warning">Stock faible</span>
                        <?php endif; ?>
                    </div>

                    <?php if($produit['stock'] > 0): ?>
                        <!-- Sélecteur de quantité -->
                        <form method="POST" action="">
                            <div class="quantity-selector">
                                <span class="fw-bold">Quantité:</span>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="quantity-btn" onclick="decreaseQuantity()">-</button>
                                    <input type="number" name="quantite" id="quantite" value="1" min="1" max="<?= $produit['stock'] ?>" class="quantity-input">
                                    <button type="button" class="quantity-btn" onclick="increaseQuantity()">+</button>
                                </div>
                            </div>

                            <!-- Bouton d'ajout au panier -->
                            <?php if(isClient()): ?>
                                <button type="submit" name="ajouter_panier" class="btn-add-cart">
                                    <i class="fas fa-cart-plus"></i>
                                    Ajouter au panier
                                </button>
                            <?php else: ?>
                                <a href="login.php" class="btn-add-cart">
                                    <i class="fas fa-sign-in-alt"></i>
                                    Se connecter pour acheter
                                </a>
                            <?php endif; ?>
                        </form>
                    <?php else: ?>
                        <button class="btn-add-cart" disabled>
                            <i class="fas fa-times"></i>
                            Produit en rupture de stock
                        </button>
                    <?php endif; ?>

                    <!-- Caractéristiques rapides -->
                    <div class="mt-4">
                        <ul class="feature-list">
                            <li><i class="fas fa-shipping-fast"></i> Livraison gratuite à partir de 50 000 FCFA</li>
                            <li><i class="fas fa-undo"></i> Retour gratuit sous 30 jours</li>
                            <li><i class="fas fa-shield-alt"></i> Garantie 1 an incluse</li>
                            <li><i class="fas fa-headset"></i> Support client 24/7</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Détails supplémentaires -->
        <div class="product-details">
            <ul class="nav nav-tabs nav-tabs-custom" id="productTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab">
                        <i class="fas fa-file-alt me-2"></i>Description
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button" role="tab">
                        <i class="fas fa-list me-2"></i>Spécifications
                    </button>
                </li>
            </ul>

            <div class="tab-content mt-4" id="productTabsContent">
                <!-- Description -->
                <div class="tab-pane fade show active" id="description" role="tabpanel">
                    <div class="row">
                        <div class="col-lg-8">
                            <h4>Description du produit</h4>
                            <p><?= nl2br(htmlspecialchars($produit['description'])) ?></p>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Informations produit</h5>
                                    <ul class="list-unstyled">
                                        <?php if($has_sku && $produit['sku']): ?>
                                            <li><strong>Référence:</strong> <?= $produit['sku'] ?></li>
                                        <?php endif; ?>
                                        <li><strong>Catégorie:</strong> <?= htmlspecialchars($produit['categorie_nom']) ?></li>
                                        <li><strong>Date d'ajout:</strong> <?= date('d/m/Y', strtotime($produit['date_ajout'])) ?></li>
                                        <?php if($has_is_active): ?>
                                            <li><strong>Statut:</strong> 
                                                <span class="badge bg-<?= $produit['is_active'] ? 'success' : 'danger' ?>">
                                                    <?= $produit['is_active'] ? 'Actif' : 'Inactif' ?>
                                                </span>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Spécifications -->
                <div class="tab-pane fade" id="specs" role="tabpanel">
                    <h4>Spécifications techniques</h4>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <td><strong>Nom</strong></td>
                                    <td><?= htmlspecialchars($produit['nom']) ?></td>
                                </tr>
                                <?php if($has_sku && $produit['sku']): ?>
                                <tr>
                                    <td><strong>Référence</strong></td>
                                    <td><?= $produit['sku'] ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <td><strong>Catégorie</strong></td>
                                    <td><?= htmlspecialchars($produit['categorie_nom']) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Prix</strong></td>
                                    <td><?= number_format($produit['prix'], 0, ',', ' ') ?> FCFA</td>
                                </tr>
                                <tr>
                                    <td><strong>Stock disponible</strong></td>
                                    <td><?= $produit['stock'] ?> unités</td>
                                </tr>
                                <?php if($has_is_active): ?>
                                <tr>
                                    <td><strong>Statut</strong></td>
                                    <td>
                                        <span class="badge bg-<?= $produit['is_active'] ? 'success' : 'danger' ?>">
                                            <?= $produit['is_active'] ? 'En vente' : 'Hors vente' ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Produits similaires -->
        <?php if(!empty($produits_similaires)): ?>
        <div class="similar-products">
            <h3 class="text-center mb-4">Produits similaires</h3>
            <div class="row">
                <?php foreach($produits_similaires as $produit_similaire): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <img src="<?= $produit_similaire['image'] ?: 'images/placeholder.jpg' ?>" 
                             alt="<?= htmlspecialchars($produit_similaire['nom']) ?>" 
                             class="product-card-img">
                        <div class="product-card-body">
                            <h5 class="card-title"><?= htmlspecialchars($produit_similaire['nom']) ?></h5>
                            <p class="card-text text-muted">
                                <?= substr($produit_similaire['description'], 0, 80) ?>...
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0">
                                    <?= number_format($produit_similaire['prix'], 0, ',', ' ') ?> FCFA
                                </span>
                                <a href="produits.php?id=<?= $produit_similaire['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    Voir
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Ma Boutique</h5>
                    <p>Votre boutique en ligne de confiance pour tous vos besoins.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5>Contact</h5>
                    <p>Email: contact@maboutique.com<br>Téléphone: +221 33 123 45 67</p>
                </div>
            </div>
            <div class="text-center mt-3">
                <p>&copy; 2024 Ma Boutique. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Gestion de la quantité
        function increaseQuantity() {
            const input = document.getElementById('quantite');
            const max = parseInt(input.getAttribute('max'));
            let value = parseInt(input.value);
            
            if(value < max) {
                input.value = value + 1;
            }
        }

        function decreaseQuantity() {
            const input = document.getElementById('quantite');
            let value = parseInt(input.value);
            
            if(value > 1) {
                input.value = value - 1;
            }
        }

        // Validation de la quantité
        document.getElementById('quantite').addEventListener('change', function() {
            let value = parseInt(this.value);
            const max = parseInt(this.getAttribute('max'));
            const min = parseInt(this.getAttribute('min'));
            
            if(value < min) this.value = min;
            if(value > max) this.value = max;
        });
    </script>
</body>
</html>