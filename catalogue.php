<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue - MaBoutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #8b5cf6;
            --accent: #06d6a0;
            --dark: #1e293b;
            --light: #f8fafc;
            --radius: 16px;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Header */
        .page-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: var(--radius);
            padding: 3rem 2rem;
            margin: 2rem auto;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,0 1000,1000 0,1000"/></svg>');
        }

        .page-header h1 {
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
        }

        /* Filtres */
        .filter-section {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
        }

        /* Product Cards */
        .product-card {
            border: none;
            border-radius: var(--radius);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            transition: all 0.4s ease;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .product-card img {
            border-radius: var(--radius) var(--radius) 0 0;
            transition: transform 0.4s ease;
            height: 280px;
            object-fit: cover;
        }

        .product-card:hover img {
            transform: scale(1.1);
        }

        .card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .card-title {
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }

        .card-text {
            color: #64748b;
            line-height: 1.6;
            flex-grow: 1;
        }

        .price {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .category-badge {
            background: linear-gradient(135deg, var(--accent), #10b981);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .stock-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-add-cart {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
        }

        .btn-disabled {
            background: #94a3b8;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
        }

        /* Alert */
        .alert-info {
            background: linear-gradient(135deg, #67e8f9, #22d3ee);
            border: none;
            border-radius: var(--radius);
            color: white;
            font-weight: 600;
            text-align: center;
            padding: 2rem;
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
            .page-header {
                padding: 2rem 1rem;
                margin: 1rem;
            }
            
            .filter-section {
                padding: 1.5rem;
            }
            
            .product-card {
                margin-bottom: 1.5rem;
            }
        }

        /* Grid spacing */
        .products-grid {
            gap: 2rem;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <!-- Header -->
    <div class="container">
        <div class="page-header fade-in-up">
            <h1 class="display-4">🎯 Notre Catalogue</h1>
            <p class="lead mb-0">Découvrez tous nos produits exceptionnels</p>
        </div>
    </div>

    <div class="container">
        <!-- Filtres -->
        <div class="filter-section fade-in-up">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <form method="GET" class="d-flex gap-2">
                        <div class="flex-grow-1">
                            <input type="text" name="search" class="form-control" placeholder="🔍 Rechercher un produit..." value="<?= $_GET['search'] ?? '' ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Rechercher</button>
                    </form>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filtrer par catégorie</label>
                    <select class="form-select" onchange="window.location.href=this.value">
                        <option value="catalogue.php">📂 Toutes les catégories</option>
                        <?php
                        $categories = $pdo->query("SELECT * FROM categories")->fetchAll();
                        foreach($categories as $categorie):
                        ?>
                        <option value="catalogue.php?categorie=<?= $categorie['id'] ?>" 
                            <?= isset($_GET['categorie']) && $_GET['categorie'] == $categorie['id'] ? 'selected' : '' ?>>
                            <?= $categorie['nom'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 text-md-end">
                    <span class="text-muted">
                        <?php
                        $sql_count = "SELECT COUNT(*) as total FROM produits p WHERE 1=1";
                        $params_count = [];
                        
                        if(isset($_GET['search']) && !empty($_GET['search'])) {
                            $sql_count .= " AND (p.nom LIKE ? OR p.description LIKE ?)";
                            $search = "%{$_GET['search']}%";
                            $params_count[] = $search;
                            $params_count[] = $search;
                        }

                        if(isset($_GET['categorie']) && !empty($_GET['categorie'])) {
                            $sql_count .= " AND p.categorie_id = ?";
                            $params_count[] = $_GET['categorie'];
                        }

                        $stmt_count = $pdo->prepare($sql_count);
                        $stmt_count->execute($params_count);
                        $total_products = $stmt_count->fetch()['total'];
                        ?>
                        <strong><?= $total_products ?></strong> produit(s) trouvé(s)
                    </span>
                </div>
            </div>
        </div>

        <!-- Produits -->
        <div class="row products-grid">
            <?php
            $sql = "SELECT p.*, c.nom as categorie_nom FROM produits p 
                    LEFT JOIN categories c ON p.categorie_id = c.id 
                    WHERE 1=1";
            $params = [];

            if(isset($_GET['search']) && !empty($_GET['search'])) {
                $sql .= " AND (p.nom LIKE ? OR p.description LIKE ?)";
                $search = "%{$_GET['search']}%";
                $params[] = $search;
                $params[] = $search;
            }

            if(isset($_GET['categorie']) && !empty($_GET['categorie'])) {
                $sql .= " AND p.categorie_id = ?";
                $params[] = $_GET['categorie'];
            }

            $sql .= " ORDER BY p.date_ajout DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $produits = $stmt->fetchAll();

            if(count($produits) > 0):
                foreach($produits as $produit):
            ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card product-card h-100 fade-in-up">
                    <div class="overflow-hidden">
                        <img src="images/<?= $produit['image'] ?: 'placeholder.jpg' ?>" class="card-img-top" alt="<?= $produit['nom'] ?>">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title"><?= $produit['nom'] ?></h5>
                            <span class="category-badge"><?= $produit['categorie_nom'] ?></span>
                        </div>
                        <p class="card-text"><?= substr($produit['description'], 0, 120) ?><?= strlen($produit['description']) > 120 ? '...' : '' ?></p>
                        
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="price"><?= number_format($produit['prix'], 2, ',', ' ') ?> €</span>
                                <span class="stock-badge badge bg-<?= $produit['stock'] > 0 ? 'success' : 'danger' ?>">
                                    <?= $produit['stock'] > 0 ? '✓ En stock' : '✗ Rupture' ?>
                                </span>
                            </div>
                            <?php if($produit['stock'] > 0): ?>
                                <a href="ajouter_panier.php?id=<?= $produit['id'] ?>" class="btn btn-add-cart w-100">
                                    <i class="fas fa-cart-plus me-2"></i>Ajouter au panier
                                </a>
                            <?php else: ?>
                                <button class="btn btn-disabled w-100" disabled>
                                    <i class="fas fa-times me-2"></i>Indisponible
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center fade-in-up">
                    <i class="fas fa-search fa-2x mb-3"></i>
                    <h4>Aucun produit trouvé</h4>
                    <p class="mb-0">Essayez de modifier vos critères de recherche</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>