<?php
session_start();
include '../config.php';

// Vérifier si l'utilisateur est admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: ../connexion.php');
    exit();
}

// Récupérer les statistiques
$stats = [
    'total_clients' => $conn->query("SELECT COUNT(*) FROM clients WHERE is_active = 1")->fetchColumn(),
    'total_products' => $conn->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn(),
    'total_orders' => $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'total_revenue' => $conn->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed'")->fetchColumn() ?? 0
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Admin</title>
    <style>
        :root {
            --primary-color: #d4af37;
            --secondary-color: #8b4513;
            --accent-color: #e9c46a;
            --dark-color: #2a2a2a;
            --light-color: #f8f9fa;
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
            background-color: #f5f5f5;
            color: var(--text-color);
        }

        .admin-header {
            background: var(--dark-color);
            color: white;
            padding: 15px 0;
            box-shadow: var(--shadow);
        }

        .admin-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .admin-nav h1 {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.5rem;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-user span {
            color: var(--light-color);
        }

        .btn-logout {
            background: var(--primary-color);
            color: var(--dark-color);
            border: none;
            padding: 8px 15px;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
        }

        .btn-logout:hover {
            background: var(--accent-color);
        }

        .admin-container {
            display: flex;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .admin-sidebar {
            width: 250px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 20px;
            margin-right: 20px;
        }

        .admin-menu {
            list-style: none;
        }

        .admin-menu li {
            margin-bottom: 10px;
        }

        .admin-menu a {
            display: block;
            padding: 12px 15px;
            color: var(--text-color);
            text-decoration: none;
            border-radius: var(--border-radius);
            transition: var(--transition);
            font-weight: 500;
        }

        .admin-menu a:hover,
        .admin-menu a.active {
            background: var(--primary-color);
            color: var(--dark-color);
        }

        .admin-content {
            flex: 1;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 1.8rem;
            color: var(--dark-color);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: center;
            border-left: 4px solid var(--primary-color);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .stat-label {
            color: var(--text-light);
            font-weight: 600;
        }

        .dashboard-section {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 25px;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--dark-color);
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
        }

        .welcome-message {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 30px;
            text-align: center;
            margin-bottom: 30px;
        }

        .welcome-message h2 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            
            .admin-sidebar {
                width: 100%;
                margin-right: 0;
                margin-bottom: 20px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <nav class="admin-nav">
            <h1>PANEL ADMINISTRATEUR</h1>
            <div class="admin-user">
                <span>Bienvenue, <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
                <a href="../deconnexion.php" class="btn-logout">Déconnexion</a>
            </div>
        </nav>
    </header>

    <div class="admin-container">
        <aside class="admin-sidebar">
            <ul class="admin-menu">
                <li><a href="dashboard.php" class="active">Tableau de Bord</a></li>
                <li><a href="products.php">Gestion Produits</a></li>
                <li><a href="categories.php">Catégories</a></li>
                <li><a href="orders.php">Commandes</a></li>
                <li><a href="clients.php">Clients</a></li>
                <li><a href="contacts.php">Messages Clients</a></li>
                <li><a href="admins.php">Administrateurs</a></li>
                <li><a href="../index.php">Retour au Site</a></li>
            </ul>
        </aside>

        <main class="admin-content">
            <div class="welcome-message">
                <h2>Bienvenue dans votre espace administrateur</h2>
                <p>Gérez facilement votre boutique africaine depuis ce panel.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?= $stats['total_clients'] ?></div>
                    <div class="stat-label">Clients</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $stats['total_products'] ?></div>
                    <div class="stat-label">Produits</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $stats['total_orders'] ?></div>
                    <div class="stat-label">Commandes</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= number_format($stats['total_revenue'], 0, ',', ' ') ?> FCFA</div>
                    <div class="stat-label">Chiffre d'Affaires</div>
                </div>
            </div>

            <div class="dashboard-section">
                <h2 class="section-title">Actions Rapides</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <a href="products.php" class="btn" style="background: var(--primary-color); color: var(--dark-color); padding: 15px; text-align: center; text-decoration: none; border-radius: var(--border-radius); font-weight: 600;">
                        ➕ Ajouter un Produit
                    </a>
                    <a href="products.php" class="btn" style="background: #27ae60; color: white; padding: 15px; text-align: center; text-decoration: none; border-radius: var(--border-radius); font-weight: 600;">
                        📦 Voir les Produits
                    </a>
                    <a href="contacts.php" class="btn" style="background: #3498db; color: white; padding: 15px; text-align: center; text-decoration: none; border-radius: var(--border-radius); font-weight: 600;">
                        📧 Messages Clients
                    </a>
                    <a href="clients.php" class="btn" style="background: #9b59b6; color: white; padding: 15px; text-align: center; text-decoration: none; border-radius: var(--border-radius); font-weight: 600;">
                        👥 Gérer les Clients
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>