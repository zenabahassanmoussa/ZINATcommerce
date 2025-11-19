<?php
// Fichier de navigation pour le frontend
?>
<style>
/* Styles personnalisés pour la navigation */
:root {
    --primary-gold: #FFD700;
    --dark-bg: #1a1a1a;
    --light-text: #ffffff;
    --accent-color: #f8f9fa;
    --transition: all 0.3s ease;
}

.navbar-zinat {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%) !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    padding: 0.8rem 0;
    border-bottom: 3px solid var(--primary-gold);
    transition: var(--transition);
}

.navbar-zinat:hover {
    box-shadow: 0 6px 25px rgba(0,0,0,0.15);
}

.navbar-brand {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-weight: 700;
    font-size: 1.8rem !important;
    background: linear-gradient(45deg, var(--primary-gold), #FFEC8B);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: var(--transition);
}

.navbar-brand:hover {
    transform: scale(1.05);
}

.nav-link {
    color: var(--light-text) !important;
    font-weight: 500;
    padding: 0.5rem 1rem !important;
    margin: 0 0.2rem;
    border-radius: 8px;
    transition: var(--transition);
    position: relative;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.nav-link::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background: var(--primary-gold);
    transition: var(--transition);
    transform: translateX(-50%);
}

.nav-link:hover {
    background: rgba(255, 215, 0, 0.1);
    transform: translateY(-2px);
}

.nav-link:hover::before {
    width: 80%;
}

.nav-link i {
    font-size: 1.1rem;
    transition: var(--transition);
}

.nav-link:hover i {
    color: var(--primary-gold) !important;
    transform: scale(1.2);
}

/* Badge panier */
.cart-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    font-size: 0.7rem;
    padding: 0.25rem 0.4rem;
    border-radius: 50%;
    animation: pulse 2s infinite;
    box-shadow: 0 2px 8px rgba(220, 53, 69, 0.4);
}

@keyframes pulse {
    0% {
        transform: scale(1);
        box-shadow: 0 2px 8px rgba(220, 53, 69, 0.4);
    }
    50% {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.6);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 2px 8px rgba(220, 53, 69, 0.4);
    }
}

/* Lien admin */
.nav-link.text-warning {
    background: linear-gradient(45deg, #ffc107, #ffcd39);
    color: #000 !important;
    border-radius: 20px;
    padding: 0.5rem 1.2rem !important;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
}

.nav-link.text-warning:hover {
    background: linear-gradient(45deg, #ffcd39, #ffc107);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
}

/* Position relative pour le lien panier */
.nav-link.position-relative {
    padding-right: 1.5rem !important;
}

/* Responsive */
@media (max-width: 991.98px) {
    .navbar-nav {
        padding: 1rem 0;
    }
    
    .nav-link {
        margin: 0.2rem 0;
        padding: 0.8rem 1rem !important;
        border-radius: 5px;
    }
    
    .nav-link:hover {
        background: rgba(255, 215, 0, 0.15);
        transform: translateX(5px);
    }
    
    .navbar-collapse {
        background: rgba(44, 62, 80, 0.95);
        border-radius: 10px;
        margin-top: 1rem;
        padding: 1rem;
        backdrop-filter: blur(10px);
    }
}

/* Animation d'entrée */
.navbar-nav .nav-item {
    animation: slideIn 0.5s ease forwards;
    opacity: 0;
    transform: translateY(-10px);
}

.navbar-nav .nav-item:nth-child(1) { animation-delay: 0.1s; }
.navbar-nav .nav-item:nth-child(2) { animation-delay: 0.2s; }
.navbar-nav .nav-item:nth-child(3) { animation-delay: 0.3s; }
.navbar-nav .nav-item:nth-child(4) { animation-delay: 0.4s; }
.navbar-nav .nav-item:nth-child(5) { animation-delay: 0.5s; }
.navbar-nav .nav-item:nth-child(6) { animation-delay: 0.6s; }

@keyframes slideIn {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Toggler personnalisé */
.navbar-toggler {
    border: 2px solid var(--primary-gold);
    padding: 0.4rem 0.6rem;
}

.navbar-toggler:focus {
    box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
}

.navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 215, 0, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
}

/* Effet de brillance sur le brand */
.navbar-brand {
    position: relative;
    overflow: hidden;
}

.navbar-brand::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -60%;
    width: 20%;
    height: 200%;
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(30deg);
    transition: var(--transition);
}

.navbar-brand:hover::after {
    left: 120%;
}
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-zinat">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-gem me-2"></i>ZINAT-Commerce
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-home"></i> 
                    <span class="d-none d-sm-inline">Accueil</span>
                </a>
                <a class="nav-link" href="catalogue.php">
                    <i class="fas fa-store"></i> 
                    <span class="d-none d-sm-inline">Catalogue</span>
                </a>
                <a class="nav-link" href="contact.php">
                    <i class="fas fa-envelope"></i> 
                    <span class="d-none d-sm-inline">Contact</span>
                </a>
                
                <?php if(isClient()): ?>
                    <a class="nav-link position-relative" href="panier.php">
                        <i class="fas fa-shopping-cart"></i> 
                        <span class="d-none d-sm-inline">Panier</span>
                        <?php
                        $stmt = $pdo->prepare("SELECT SUM(quantite) as total FROM panier WHERE client_id = ?");
                        $stmt->execute([$_SESSION['client_id']]);
                        $panier_count = $stmt->fetch()['total'] ?? 0;
                        if($panier_count > 0): ?>
                            <span class="cart-badge badge bg-danger"><?= $panier_count ?></span>
                        <?php endif; ?>
                    </a>
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> 
                        <span class="d-none d-sm-inline">Déconnexion</span>
                    </a>
                <?php else: ?>
                    <a class="nav-link" href="login.php">
                        <i class="fas fa-sign-in-alt"></i> 
                        <span class="d-none d-sm-inline">Connexion</span>
                    </a>
                    <a class="nav-link" href="register.php">
                        <i class="fas fa-user-plus"></i> 
                        <span class="d-none d-sm-inline">Inscription</span>
                    </a>
                <?php endif; ?>
                
                <?php if(isAdmin()): ?>
                    <a class="nav-link text-warning" href="admin/">
                        <i class="fas fa-cog"></i> 
                        <span class="d-none d-sm-inline">Admin</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>