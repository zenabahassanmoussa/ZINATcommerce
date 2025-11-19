<?php
include 'config.php';
include 'includes/header.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    // Rediriger vers la page de connexion ou afficher un message
    header('Location: connexion.php');
    exit();
}

// Produits vedettes
$stmt = $conn->prepare("SELECT p.*, pi.image_path, c.name as category_name 
                       FROM products p 
                       LEFT JOIN product_images pi ON p.id=pi.product_id AND pi.is_main=1 
                       LEFT JOIN categories c ON p.category_id = c.id 
                       WHERE p.is_active=1 
                       GROUP BY p.id 
                       ORDER BY p.created_at DESC 
                       LIMIT 8");
$stmt->execute();
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Catégories principales
$categories_femme = $conn->query("SELECT * FROM categories WHERE id IN (1,2,3,4,5,6,7,8,9)")->fetchAll(PDO::FETCH_ASSOC);
$categories_homme = $conn->query("SELECT * FROM categories WHERE id IN (10,11,12,13)")->fetchAll(PDO::FETCH_ASSOC);

// Catégories supplémentaires (si elles n'existent pas en base)
$categories_supplementaires = [
    ['name' => 'Baya pour Hanche', 'icon' => '🎀', 'description' => 'Accessoire traditionnel élégant'],
    ['name' => 'Parfum Femme', 'icon' => '💫', 'description' => 'Fragrances exclusives pour femme'],
    ['name' => 'Perruque', 'icon' => '💇', 'description' => 'Style et variété capillaire'],
    ['name' => 'Crèmes & Soins', 'icon' => '🧴', 'description' => 'Visage, corps, savon, gel douche'],
    ['name' => 'Crèmes Spécialisées', 'icon' => '🌟', 'description' => 'Selon type de peau et problèmes'],
    ['name' => 'Draps & Moustiquaires', 'icon' => '🛏️', 'description' => 'Confort et protection'],
    ['name' => 'Doukhan', 'icon' => '🪔', 'description' => 'Parfum d\'ambiance traditionnel'],
    ['name' => 'Pochette', 'icon' => '👛', 'description' => 'Élégance et praticité'],
    ['name' => 'Foulard', 'icon' => '🧣', 'description' => 'Style et tradition africaine'],
    ['name' => 'Chapeau Féminin', 'icon' => '👒', 'description' => 'Élégance et protection solaire'],
    ['name' => 'Montre Féminine', 'icon' => '⌚', 'description' => 'Style et précision'],
    ['name' => 'Chapelet & Salaye', 'icon' => '📿', 'description' => 'Accessoires spirituels'],
    ['name' => 'Veste Féminine', 'icon' => '🧥', 'description' => 'Style pour toutes occasions'],
    ['name' => 'Parfum Masculin', 'icon' => '🌟', 'description' => 'Fragrances viriles et élégantes'],
    ['name' => 'Chapeau Masculin', 'icon' => '🎩', 'description' => 'Style et protection'],
    ['name' => 'Cravate', 'icon' => '👔', 'description' => 'Élégance professionnelle'],
    ['name' => 'Costume', 'icon' => '🤵', 'description' => 'Style et sophistication']
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique Africaine - Mode, Beauté & Artisanat</title>
    <style>
        :root {
            --primary-color: #d4af37; /* Or africain */
            --secondary-color: #8b4513; /* Marron terre */
            --accent-color: #e9c46a; /* Or clair */
            --dark-color: #2a2a2a; /* Noir profond */
            --light-color: #f8f9fa; /* Blanc cassé */
            --text-color: #333333;
            --text-light: #777777;
            --shadow: 0 5px 15px rgba(0,0,0,0.08);
            --transition: all 0.3s ease;
            --border-radius: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--light-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(42, 42, 42, 0.7), rgba(42, 42, 42, 0.8)), 
                        url('fff.jpeg') center/cover no-repeat;
            color: white;
            text-align: center;
            padding: 150px 20px;
            margin-bottom: 60px;
            border-radius: 0 0 20px 20px;
            position: relative;
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 20px;
            font-weight: 700;
            letter-spacing: 2px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            font-size: 1.4rem;
            max-width: 700px;
            margin: 0 auto 30px;
            font-weight: 300;
            opacity: 0.95;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .btn-hero {
            padding: 15px 35px;
            border: 2px solid var(--primary-color);
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary {
            background: var(--primary-color);
            color: var(--dark-color);
        }

        .btn-secondary {
            background: transparent;
            color: var(--primary-color);
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.4);
        }

        /* Sections */
        .section {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            font-size: 2.5rem;
            color: var(--dark-color);
            font-weight: 700;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            margin: 20px auto;
            border-radius: 2px;
        }

        .section-subtitle {
            text-align: center;
            color: var(--text-light);
            font-size: 1.2rem;
            margin-bottom: 60px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.8;
        }

        /* Categories Grid */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .category-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 2px solid transparent;
            text-align: center;
            padding: 40px 25px;
            position: relative;
        }

        .category-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-color);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .category-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
            display: block;
            transition: var(--transition);
        }

        .category-card:hover .category-icon {
            transform: scale(1.1);
        }

        .category-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 15px;
        }

        .category-description {
            color: var(--text-light);
            font-size: 0.95rem;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .category-link {
            display: inline-block;
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: var(--dark-color);
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .category-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .product-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .product-image {
            width: 100%;
            height: 250px;
            background: var(--light-color);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: var(--dark-color);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            z-index: 2;
        }

        .product-info {
            padding: 25px;
        }

        .product-category {
            color: var(--text-light);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .product-name {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--dark-color);
            line-height: 1.3;
        }

        .product-description {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.5;
            height: 42px;
            overflow: hidden;
        }

        .product-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .product-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: var(--border-radius);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            text-align: center;
            flex: 1;
            font-size: 0.9rem;
        }

        .btn-product {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: var(--dark-color);
        }

        .btn-product:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline:hover {
            background: var(--primary-color);
            color: var(--dark-color);
            transform: translateY(-2px);
        }

        /* Collection Sections */
        .collection-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 60px;
            margin-bottom: 60px;
            box-shadow: var(--shadow);
        }

        .collection-femme {
            border-left: 5px solid #e91e63;
        }

        .collection-homme {
            border-left: 5px solid #2196f3;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .categories-grid {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .hero {
                padding: 100px 20px;
                min-height: 70vh;
            }
            
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .categories-grid,
            .products-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            }
            
            .collection-section {
                padding: 40px 30px;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-hero {
                width: 220px;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .categories-grid,
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .section {
                padding: 60px 0;
            }
            
            .hero {
                padding: 80px 20px;
            }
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

        .category-card, .product-card {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Call to Action Section */
        .cta-section {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: var(--dark-color);
            padding: 80px 40px;
            border-radius: var(--border-radius);
            text-align: center;
            margin: 60px 0;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        .btn-cta {
            background: var(--dark-color);
            color: var(--primary-color);
            padding: 15px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: 2px solid var(--dark-color);
        }

        .btn-cta:hover {
            background: transparent;
            color: var(--dark-color);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(42, 42, 42, 0.3);
        }
    </style>
</head>
<body>
    <main class="container">
        <!-- Hero Section -->
        <section class="hero">
            <h1>ÉLÉGANCE AFRICAINE</h1>
            <p>Découvrez l'authenticité et le raffinement de la mode africaine contemporaine. Des créations uniques qui célèbrent notre héritage culturel.</p>
            <div class="hero-buttons">
                <a href="#femme" class="btn-hero btn-primary">Collection Femme</a>
                <a href="#homme" class="btn-hero btn-secondary">Collection Homme</a>
                <a href="#produits" class="btn-hero btn-secondary">Nos Vedettes</a>
            </div>
        </section>

        <!-- Collection Femme -->
        <section id="femme" class="section">
            <h2 class="section-title">Collection Femme</h2>
            <p class="section-subtitle">Explorez notre sélection exclusive dédiée à la femme africaine moderne, alliant tradition et contemporanéité</p>
            
            <div class="categories-grid">
                <?php foreach($categories_femme as $category): ?>
                <div class="category-card">
                    <span class="category-icon"><?= 
                        $category['name'] === 'Ibaya' ? '👗' :
                        ($category['name'] === 'Lafaya' ? '✨' :
                        ($category['name'] === 'Accessoires Femme' ? '💎' :
                        ($category['name'] === 'Sous-vêtements Femme' ? '👙' :
                        ($category['name'] === 'Pyjama Femme' ? '🌙' :
                        ($category['name'] === 'Chaussures Femme' ? '👠' :
                        ($category['name'] === 'Habits Traditionnels' ? '👘' :
                        ($category['name'] === 'Sacs Femme' ? '👜' :
                        ($category['name'] === 'Lunettes Femme' ? '👓' : '🌟')))))))) ?>
                    </span>
                    <h3 class="category-name"><?= htmlspecialchars($category['name']) ?></h3>
                    <p class="category-description"><?= htmlspecialchars($category['description']) ?></p>
                    <a href="categorie.php?slug=<?= $category['slug'] ?>" class="category-link">Explorer</a>
                </div>
                <?php endforeach; ?>
                
                <!-- Catégories supplémentaires femme -->
                <?php for($i = 0; $i < 13; $i++): ?>
                <div class="category-card">
                    <span class="category-icon"><?= $categories_supplementaires[$i]['icon'] ?></span>
                    <h3 class="category-name"><?= $categories_supplementaires[$i]['name'] ?></h3>
                    <p class="category-description"><?= $categories_supplementaires[$i]['description'] ?></p>
                    <a href="#" class="category-link">Découvrir</a>
                </div>
                <?php endfor; ?>
            </div>
        </section>

        <!-- Collection Homme -->
        <section id="homme" class="section" style="background: var(--light-color);">
            <h2 class="section-title">Collection Homme</h2>
            <p class="section-subtitle">Élégance et sophistication pour l'homme africain moderne. Des pièces qui allient style et confort.</p>
            
            <div class="categories-grid">
                <?php foreach($categories_homme as $category): ?>
                <div class="category-card">
                    <span class="category-icon"><?= 
                        $category['name'] === 'Boubou Homme' ? '👔' :
                        ($category['name'] === 'Jeans Homme' ? '👖' :
                        ($category['name'] === 'Montres Homme' ? '⌚' :
                        ($category['name'] === 'Chaussures Homme' ? '👞' : '💼'))) ?>
                    </span>
                    <h3 class="category-name"><?= htmlspecialchars($category['name']) ?></h3>
                    <p class="category-description"><?= htmlspecialchars($category['description']) ?></p>
                    <a href="categorie.php?slug=<?= $category['slug'] ?>" class="category-link">Explorer</a>
                </div>
                <?php endforeach; ?>
                
                <!-- Catégories supplémentaires homme -->
                <?php for($i = 13; $i < count($categories_supplementaires); $i++): ?>
                <div class="category-card">
                    <span class="category-icon"><?= $categories_supplementaires[$i]['icon'] ?></span>
                    <h3 class="category-name"><?= $categories_supplementaires[$i]['name'] ?></h3>
                    <p class="category-description"><?= $categories_supplementaires[$i]['description'] ?></p>
                    <a href="#" class="category-link">Découvrir</a>
                </div>
                <?php endfor; ?>
            </div>
        </section>

        <!-- Produits Vedettes -->
        <section id="produits" class="section">
            <h2 class="section-title">Produits Vedettes</h2>
            <p class="section-subtitle">Découvrez nos coups de cœur et best-sellers sélectionnés spécialement pour vous</p>
            
            <div class="products-grid">
                <?php foreach($produits as $p): ?>
                <article class="product-card">
                    <div class="product-image">
                        <img src="<?= htmlspecialchars($p['image_path'] ?? 'assets/images/default-product.jpg') ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                    </div>
                    <?php if($p['regular_price'] > $p['price']): ?>
                        <div class="product-badge">PROMOTION</div>
                    <?php endif; ?>
                    <div class="product-info">
                        <div class="product-category"><?= htmlspecialchars($p['category_name'] ?? 'Général') ?></div>
                        <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
                        <p class="product-description"><?= htmlspecialchars($p['short_description']) ?></p>
                        <div class="product-price">
                            <?= number_format($p['price'], 0, ',', ' ') ?> FCFA
                            <?php if($p['regular_price'] > $p['price']): ?>
                                <small style="color: var(--text-light); text-decoration: line-through; font-size: 0.9rem; margin-left: 10px;">
                                    <?= number_format($p['regular_price'], 0, ',', ' ') ?> FCFA
                                </small>
                            <?php endif; ?>
                        </div>
                        <div class="product-actions">
                            <a class="btn btn-product" href="produit.php?id=<?= $p['id'] ?>">Voir le produit</a>
                            <button class="btn btn-outline">♡</button>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Call to Action -->
        <section class="cta-section">
            <h2>Prêt à révéler votre style ?</h2>
            <p>Rejoignez notre communauté d'élégance africaine et bénéficiez de 10% de réduction sur votre première commande</p>
            <a href="inscription.php" class="btn-cta">
                Créer mon compte
            </a>
        </section>
    </main>

    <!-- Toast Container pour les notifications -->
    <div class="toast-container" id="toastContainer"></div>

    <script>
    // Fonction pour afficher les notifications
    function showToast(message, type = 'info') {
        const toastContainer = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle text-success' : 'fa-exclamation-triangle text-warning'} me-2"></i>
                <span>${message}</span>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        
        // Supprimer après 3 secondes
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }

    // Ajouter au panier
    function addToCart(productId, quantity = 1) {
        fetch('ajax/add_to_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}&quantity=${quantity}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                updateCartCount(data.cart_count);
            } else {
                showToast(data.message, 'warning');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Erreur lors de l\'ajout au panier', 'warning');
        });
    }

    // Ajouter aux favoris
    function addToWishlist(productId) {
        fetch('ajax/add_to_wishlist.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                // Mettre à jour l'icône du bouton
                const btn = event.target.closest('.btn-outline');
                if (btn) {
                    btn.innerHTML = '❤️';
                    btn.classList.add('active');
                }
            } else {
                if (data.redirect) {
                    window.location.href = 'connexion.php';
                } else {
                    showToast(data.message, 'warning');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Erreur lors de l\'ajout aux favoris', 'warning');
        });
    }

    // Mettre à jour le compteur du panier
    function updateCartCount(count) {
        const cartBadge = document.querySelector('.cart-badge');
        if (cartBadge) {
            cartBadge.textContent = count;
        }
    }

    // Initialiser les événements
    document.addEventListener('DOMContentLoaded', function() {
        // Remplacer les boutons favoris par des versions fonctionnelles
        document.querySelectorAll('.btn-outline').forEach(btn => {
            const productCard = btn.closest('.product-card');
            if (productCard) {
                const productLink = productCard.querySelector('a[href*="id="]');
                if (productLink) {
                    const productId = productLink.href.match(/id=(\d+)/)[1];
                    btn.innerHTML = '♡';
                    btn.onclick = () => addToWishlist(productId);
                }
            }
        });

        // Animation au scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.6s ease-out forwards';
                }
            });
        }, observerOptions);

        // Observer les cartes de catégories et produits
        document.querySelectorAll('.category-card, .product-card').forEach(el => {
            observer.observe(el);
        });
    });
    </script>

    <style>
    /* Styles pour le toast container */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
    }

    .toast {
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        padding: 15px 20px;
        margin-bottom: 10px;
        border-left: 4px solid var(--primary-color);
        animation: slideInRight 0.3s ease;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Style pour les boutons favoris actifs */
    .btn-outline.active {
        background: var(--primary-color);
        color: white;
    }

    /* Amélioration des animations */
    .category-card, .product-card {
        opacity: 0;
        transform: translateY(30px);
    }
    </style>
</body>
</html>