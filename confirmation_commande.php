<?php
session_start();
require_once 'config.php';

// Vérifier si le client est connecté et a une commande en cours
if(!isClient() || !isset($_SESSION['commande_id'])) {
    header('Location: index.php');
    exit;
}

$commande_id = $_SESSION['commande_id'];
unset($_SESSION['commande_id']); // Nettoyer la session

// Récupérer les détails de la commande
$commande_stmt = $pdo->prepare("
    SELECT c.*, cl.nom as client_nom, cl.email as client_email 
    FROM commandes c 
    JOIN clients cl ON c.client_id = cl.id 
    WHERE c.id = ? AND c.client_id = ?
");
$commande_stmt->execute([$commande_id, $_SESSION['client_id']]);
$commande = $commande_stmt->fetch();

if(!$commande) {
    header('Location: index.php');
    exit;
}

// Récupérer les produits de la commande
$produits_stmt = $pdo->prepare("
    SELECT dc.*, p.nom as produit_nom, p.image as produit_image 
    FROM details_commande dc 
    JOIN produits p ON dc.produit_id = p.id 
    WHERE dc.commande_id = ?
");
$produits_stmt->execute([$commande_id]);
$produits = $produits_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de commande - MaBoutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --accent: #06d6a0;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .confirmation-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .confirmation-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .confirmation-header {
            background: linear-gradient(135deg, var(--accent), #10b981);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
        }

        .confirmation-body {
            padding: 2rem;
        }

        .success-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .order-details {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
        }

        .next-steps {
            background: #f0f9ff;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
        }

        .btn-continue {
            background: var(--primary);
            color: white;
            padding: 1rem 2rem;
            border-radius: 12px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-continue:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
            color: white;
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
        </div>
    </nav>

    <div class="confirmation-container py-5">
        <div class="confirmation-card">
            <div class="confirmation-header">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1 class="h2 mb-3">Commande confirmée !</h1>
                <p class="lead mb-0">Merci pour votre achat. Votre commande a été enregistrée avec succès.</p>
            </div>
            
            <div class="confirmation-body">
                <!-- Détails de la commande -->
                <div class="order-details">
                    <h4 class="mb-4">Détails de votre commande</h4>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Numéro de commande:</strong> #<?= $commande['id'] ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Date:</strong> <?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Statut:</strong> 
                            <span class="badge bg-warning">En attente de traitement</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Total:</strong> <?= number_format($commande['total'], 0, ',', ' ') ?> FCFA
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <strong>Méthode de paiement:</strong> 
                            <?= ucfirst(str_replace('_', ' ', $commande['methode_livraison'])) ?>
                        </div>
                    </div>
                </div>

                <!-- Articles commandés -->
                <h5 class="mb-3">Articles commandés</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Prix unitaire</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($produits as $produit): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= $produit['produit_image'] ?: 'images/placeholder.jpg' ?>" 
                                             alt="<?= htmlspecialchars($produit['produit_nom']) ?>" 
                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; margin-right: 1rem;">
                                        <?= htmlspecialchars($produit['produit_nom']) ?>
                                    </div>
                                </td>
                                <td><?= $produit['quantite'] ?></td>
                                <td><?= number_format($produit['prix_unitaire'], 0, ',', ' ') ?> FCFA</td>
                                <td><?= number_format($produit['prix_unitaire'] * $produit['quantite'], 0, ',', ' ') ?> FCFA</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Prochaines étapes -->
                <div class="next-steps">
                    <h5 class="mb-3">Prochaines étapes</h5>
                    <div class="row">
                        <div class="col-md-4 text-center mb-3">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 60px; height: 60px;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <p class="mb-0"><strong>Email de confirmation</strong><br>Reçu immédiatement</p>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 60px; height: 60px;">
                                <i class="fas fa-cog"></i>
                            </div>
                            <p class="mb-0"><strong>Traitement</strong><br>Dans les 24 heures</p>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 60px; height: 60px;">
                                <i class="fas fa-truck"></i>
                            </div>
                            <p class="mb-0"><strong>Livraison</strong><br>2-3 jours ouvrés</p>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="text-center mt-4">
                    <a href="espace-client.php" class="btn-continue me-3">
                        <i class="fas fa-user me-2"></i>Voir mes commandes
                    </a>
                    <a href="boutique.php" class="btn btn-outline-primary">
                        <i class="fas fa-shopping-bag me-2"></i>Continuer mes achats
                    </a>
                </div>

                <!-- Contact -->
                <div class="text-center mt-4 pt-4 border-top">
                    <p class="text-muted">
                        Des questions ? <a href="contact.php">Contactez-nous</a><br>
                        <small>Email: contact@maboutique.com | Téléphone: +221 33 123 45 67</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>