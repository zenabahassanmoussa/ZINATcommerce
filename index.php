<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZINAT Commerce - Boutique de Luxe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #0a0a0a;
            --secondary: #1a1a1a;
            --accent: #d4af37;
            --accent-light: #f4e4a6;
            --text: #333333;
            --text-light: #666666;
            --white: #ffffff;
            --gradient: linear-gradient(135deg, #d4af37 0%, #f4e4a6 50%, #d4af37 100%);
            --radius: 24px;
            --shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 30px 80px rgba(0, 0, 0, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            background: var(--white);
            color: var(--text);
            line-height: 1.7;
            overflow-x: hidden;
        }

        /* Navigation Luxueuse */
        .navbar {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(30px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            padding: 1.2rem 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar.scrolled {
            padding: 0.8rem 0;
            box-shadow: var(--shadow);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 2.2rem !important;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            letter-spacing: -0.5px;
        }

        .navbar-brand::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--gradient);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .navbar-brand:hover::after {
            transform: scaleX(1);
        }

        .nav-link {
            font-weight: 500;
            color: var(--text) !important;
            margin: 0 0.3rem;
            padding: 0.8rem 1.2rem !important;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--gradient);
            transition: left 0.4s ease;
            z-index: -1;
            opacity: 0.1;
        }

        .nav-link:hover {
            color: var(--accent) !important;
            transform: translateY(-2px);
        }

        .nav-link:hover::before {
            left: 0;
        }

        .nav-link i {
            transition: transform 0.3s ease;
        }

        .nav-link:hover i {
            transform: scale(1.2);
        }

        /* Hero Section Élégante */
        .hero {
            background: linear-gradient(135deg, var(--white) 0%, #f8f9fa 100%);
            min-height: 90vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 60%;
            height: 100%;
            background: var(--gradient);
            clip-path: polygon(25% 0%, 100% 0%, 100% 100%, 0% 100%);
            opacity: 0.03;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 4.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--text) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            font-size: 1.3rem;
            color: var(--text-light);
            margin-bottom: 2.5rem;
            max-width: 500px;
        }

        .btn-luxury {
            background: var(--gradient);
            color: var(--text);
            border: none;
            padding: 1.2rem 3rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .btn-luxury::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.8s ease;
        }

        .btn-luxury:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: var(--shadow-hover);
        }

        .btn-luxury:hover::before {
            left: 100%;
        }

        /* Cartes Produits Premium */
        .product-card {
            border: none;
            border-radius: var(--radius);
            background: var(--white);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow);
            overflow: hidden;
            position: relative;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .product-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: var(--shadow-hover);
        }

        .product-card:hover::before {
            transform: scaleX(1);
        }

        .product-card img {
            border-radius: var(--radius) var(--radius) 0 0;
            transition: transform 0.6s ease;
            height: 280px;
            object-fit: cover;
            width: 100%;
        }

        .product-card:hover img {
            transform: scale(1.08);
        }

        .product-card .card-body {
            padding: 2rem;
            position: relative;
        }

        .product-card .card-title {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--text);
            margin-bottom: 0.8rem;
        }

        .product-card .price {
            font-size: 1.8rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }

        .product-card .btn-view {
            background: transparent;
            color: var(--accent);
            border: 2px solid var(--accent);
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
        }

        .product-card .btn-view:hover {
            background: var(--accent);
            color: var(--white);
            transform: translateY(-2px);
        }

        /* Badge Panier Élégant */
        .cart-badge {
            background: var(--gradient);
            color: var(--text);
            border-radius: 50px;
            font-size: 0.75rem;
            padding: 0.4rem 0.7rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
            animation: pulse-gold 2s infinite;
        }

        @keyframes pulse-gold {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Section Compte Premium */
        .account-section {
            background: var(--white);
            border-radius: var(--radius);
            padding: 4rem 3rem;
            margin: 4rem auto;
            box-shadow: var(--shadow);
            border: 1px solid rgba(212, 175, 55, 0.1);
            position: relative;
            overflow: hidden;
        }

        .account-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--gradient);
        }

        .account-info {
            background: linear-gradient(135deg, #fafafa 0%, #f0f0f0 100%);
            border-radius: 20px;
            padding: 2.5rem;
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(212, 175, 55, 0.1);
        }

        .info-label {
            font-weight: 600;
            color: var(--text);
            font-size: 1.1rem;
        }

        .info-value {
            color: var(--accent);
            font-weight: 500;
            font-size: 1.1rem;
        }

        /* Footer Luxueux */
        footer {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 4rem 0 2rem;
            margin-top: 6rem;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient);
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: rgba(212, 175, 55, 0.1);
            border-radius: 50%;
            color: var(--accent-light);
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 0 0.5rem;
        }

        .social-links a:hover {
            background: var(--accent);
            color: var(--primary);
            transform: translateY(-3px);
        }

        /* Animations Modernes */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(60px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 3rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .navbar-brand {
                font-size: 1.8rem !important;
            }
            
            .account-section {
                padding: 2rem 1.5rem;
                margin: 2rem 1rem;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .product-card .card-body {
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .btn-luxury {
                padding: 1rem 2rem;
                font-size: 1rem;
            }
            
            .nav-link {
                padding: 0.6rem 1rem !important;
                margin: 0.2rem 0;
            }
        }

        /* Effets de Scroll */
        .scroll-fade {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .scroll-fade.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Loading élégant */
        .loading-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: var(--gradient);
            z-index: 9999;
            transition: width 0.4s ease;
        }
    </style>
</head>
<body>
    <!-- Barre de chargement -->
    <div class="loading-bar"></div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-gem me-2"></i>ZINAT
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="index.php"><i class="fas fa-home me-2"></i>Accueil</a>
                    <a class="nav-link" href="catalogue.php"><i class="fas fa-store me-2"></i>Catalogue</a>
                    <a class="nav-link" href="contact.php"><i class="fas fa-envelope me-2"></i>Contact</a>
                    
                    <?php if(isClient()): ?>
                        <a class="nav-link" href="index.php?section=compte"><i class="fas fa-user me-2"></i>Mon Compte</a>
                        <a class="nav-link position-relative" href="panier.php">
                            <i class="fas fa-shopping-cart me-2"></i>Panier
                            <?php
                            $stmt = $pdo->prepare("SELECT SUM(quantite) as total FROM panier WHERE client_id = ?");
                            $stmt->execute([$_SESSION['client_id']]);
                            $panier_count = $stmt->fetch()['total'] ?? 0;
                            if($panier_count > 0): ?>
                                <span class="cart-badge badge"><?= $panier_count ?></span>
                            <?php endif; ?>
                        </a>
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a>
                    <?php else: ?>
                        <a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt me-2"></i>Connexion</a>
                        <a class="nav-link" href="register.php"><i class="fas fa-user-plus me-2"></i>Inscription</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <?php if(isset($_GET['section']) && $_GET['section'] == 'compte' && isClient()): ?>
        <!-- Section Compte -->
        <div class="container" style="padding-top: 120px;">
            <section class="account-section fade-in-up">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <h2 class="text-center mb-5 fw-bold">
                            <i class="fas fa-crown me-3"></i>Mon Espace Privilège
                        </h2>
                        
                        <?php
                        // Récupérer les informations du client
                        $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
                        $stmt->execute([$_SESSION['client_id']]);
                        $client = $stmt->fetch();
                        ?>
                        
                        <div class="account-info">
                            <div class="info-item">
                                <span class="info-label">Nom complet:</span>
                                <span class="info-value"><?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?></span>
                            </div>
                            
                            <div class="info-item">
                                <span class="info-label">Email:</span>
                                <span class="info-value"><?= htmlspecialchars($client['email']) ?></span>
                            </div>
                            
                            <div class="info-item">
                                <span class="info-label">Téléphone:</span>
                                <span class="info-value"><?= htmlspecialchars($client['telephone'] ?? 'Non renseigné') ?></span>
                            </div>
                            
                            <div class="info-item">
                                <span class="info-label">Adresse:</span>
                                <span class="info-value">
                                    <?= htmlspecialchars($client['adresse'] ?? 'Non renseignée') ?>
                                </span>
                            </div>
                            
                            <div class="info-item">
                                <span class="info-label">Ville:</span>
                                <span class="info-value">
                                    <?= htmlspecialchars($client['ville'] ?? 'Non renseignée') ?>
                                    <?= $client['code_postal'] ? ' - ' . htmlspecialchars($client['code_postal']) : '' ?>
                                </span>
                            </div>
                            
                            <div class="info-item">
                                <span class="info-label">Membre depuis:</span>
                                <span class="info-value">
                                    <?= date('d/m/Y', strtotime($client['date_inscription'])) ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="text-center mt-5">
                            <a href="index.php" class="btn btn-luxury me-3">
                                <i class="fas fa-arrow-left me-2"></i> Retour à l'accueil
                            </a>
                            <a href="modifier-compte.php" class="btn btn-view">
                                <i class="fas fa-edit me-2"></i> Modifier mes informations
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    <?php else: ?>
        <!-- Hero Section -->
        <section class="hero" style="padding-top: 80px;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-content fade-in-up">
                            <h1>L'Excellence<br>à Votre Portée</h1>
                            <p>Découvrez une collection exclusive de produits d'exception, où l'élégance rencontre l'innovation.</p>
                            <a href="catalogue.php" class="btn btn-luxury">
                                Explorer la Collection <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="floating">
                            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                                 alt="ZINAT Collection" class="img-fluid rounded-3 shadow-lg">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Produits d'Exception -->
        <section class="py-5" style="background: linear-gradient(135deg, #fafafa 0%, #f0f0f0 100%);">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="display-4 fw-bold mb-3">Nos Créations Exclusives</h2>
                    <p class="lead text-muted">Des pièces uniques sélectionnées avec passion</p>
                </div>
                <div class="row g-4">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM produits LIMIT 4");
                    while($produit = $stmt->fetch()):
                    ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card product-card h-100 scroll-fade">
                            <div class="overflow-hidden">
                                <img src="images/<?= $produit['image'] ?: 'smart.jpeg' ?>" class="card-img-top" alt="<?= $produit['nom'] ?>">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold"><?= $produit['nom'] ?></h5>
                                <p class="card-text flex-grow-1 text-muted"><?= substr($produit['description'], 0, 100) ?>...</p>
                                <div class="mt-auto">
                                    <p class="price mb-3"><?= number_format($produit['prix'], 2, ',', ' ') ?> €</p>
                                    <a href="produits.php?id=<?= $produit['id'] ?>" class="btn btn-view">
                                        <i class="fas fa-eye me-2"></i>Découvrir
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h4 class="mb-4">ZINAT Commerce</h4>
                    <p class="mb-4 text-light">L'excellence n'est pas un acte, mais une habitude.</p>
                    <div class="social-links mb-4">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                    <p class="mb-0">&copy; 2025 ZINAT Commerce. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation de la barre de chargement
        window.addEventListener('load', function() {
            document.querySelector('.loading-bar').style.width = '100%';
            setTimeout(() => {
                document.querySelector('.loading-bar').style.opacity = '0';
            }, 500);
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.querySelector('.navbar').classList.add('scrolled');
            } else {
                document.querySelector('.navbar').classList.remove('scrolled');
            }
        });

        // Scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.scroll-fade').forEach(el => {
            observer.observe(el);
        });

        // Smooth scrolling pour les ancres
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>