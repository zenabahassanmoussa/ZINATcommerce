<?php
session_start();
require_once 'config.php';

// Vérifier si le client est connecté
if(!isClient()) {
    header('Location: login.php');
    exit;
}

$client_id = $_SESSION['client_id'];

// Récupérer le panier du client
$stmt = $pdo->prepare("
    SELECT p.*, pan.quantite, pan.id as panier_id
    FROM panier pan 
    JOIN produits p ON pan.produit_id = p.id 
    WHERE pan.client_id = ?
");
$stmt->execute([$client_id]);
$panier = $stmt->fetchAll();

// Vérifier que le panier n'est pas vide
if(empty($panier)) {
    header('Location: panier.php');
    exit;
}

// Récupérer les informations du client
$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$client_id]);
$client = $stmt->fetch();

// Traitement de la commande
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $methode_paiement = $_POST['methode_paiement'];
    $notes = trim($_POST['notes']);
    
    try {
        // Calculer le total
        $sous_total = 0;
        foreach($panier as $item) {
            $sous_total += $item['prix'] * $item['quantite'];
        }
        
        // Frais de livraison
        $frais_livraison = $sous_total > 50000 ? 0 : 2500;
        $total_commande = $sous_total + $frais_livraison;
        
        // Construire l'adresse de livraison
        $adresse_complete = $client['prenom'] . ' ' . $client['nom'] . "\n" .
                           ($client['adresse'] ?? '') . "\n" .
                           ($client['code_postal'] ?? '') . ' ' . ($client['ville'] ?? '');
        
        // Commencer la transaction
        $pdo->beginTransaction();
        
        // Vérifier quelles colonnes existent dans la table commandes
        $stmt = $pdo->query("DESCRIBE commandes");
        $colonnes = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // Construire la requête INSERT dynamiquement en fonction des colonnes existantes
        $colonnes_insert = ['client_id', 'total', 'statut', 'date_commande'];
        $valeurs_insert = [$client_id, $total_commande, 'en_attente', date('Y-m-d H:i:s')];
        $placeholders = ['?', '?', '?', '?'];
        
        // Ajouter les colonnes optionnelles si elles existent
        if (in_array('frais_livraison', $colonnes)) {
            $colonnes_insert[] = 'frais_livraison';
            $valeurs_insert[] = $frais_livraison;
            $placeholders[] = '?';
        }
        
        if (in_array('adresse_livraison', $colonnes)) {
            $colonnes_insert[] = 'adresse_livraison';
            $valeurs_insert[] = $adresse_complete;
            $placeholders[] = '?';
        }
        
        if (in_array('methode_paiement', $colonnes)) {
            $colonnes_insert[] = 'methode_paiement';
            $valeurs_insert[] = $methode_paiement;
            $placeholders[] = '?';
        }
        
        if (in_array('notes', $colonnes)) {
            $colonnes_insert[] = 'notes';
            $valeurs_insert[] = $notes;
            $placeholders[] = '?';
        }
        
        // Construire et exécuter la requête INSERT
        $sql = "INSERT INTO commandes (" . implode(', ', $colonnes_insert) . ") 
                VALUES (" . implode(', ', $placeholders) . ")";
        
        $commande_stmt = $pdo->prepare($sql);
        $commande_stmt->execute($valeurs_insert);
        $commande_id = $pdo->lastInsertId();
        
        // Ajouter les produits de la commande
        foreach($panier as $item) {
            // Vérifier le stock
            if($item['stock'] < $item['quantite']) {
                throw new Exception("Stock insuffisant pour: " . $item['nom']);
            }
            
            // Ajouter au détail de commande
            $detail_stmt = $pdo->prepare("
                INSERT INTO details_commande (commande_id, produit_id, quantite, prix_unitaire) 
                VALUES (?, ?, ?, ?)
            ");
            $detail_stmt->execute([
                $commande_id, 
                $item['id'], 
                $item['quantite'], 
                $item['prix']
            ]);
            
            // Mettre à jour le stock
            $update_stock = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id = ?");
            $update_stock->execute([$item['quantite'], $item['id']]);
        }
        
        // Vider le panier
        $delete_panier = $pdo->prepare("DELETE FROM panier WHERE client_id = ?");
        $delete_panier->execute([$client_id]);
        
        // Valider la transaction
        $pdo->commit();
        
        // Rediriger vers la page de confirmation
        $_SESSION['commande_id'] = $commande_id;
        header('Location: confirmation_commande.php');
        exit;
        
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Erreur lors de la commande: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finaliser la commande - MaBoutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #8b5cf6;
            --accent: #06d6a0;
            --dark: #1e293b;
            --radius: 12px;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .checkout-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .checkout-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .checkout-body {
            padding: 2rem;
        }

        .product-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .product-item:last-child {
            border-bottom: none;
        }

        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 1rem;
        }

        .summary-card {
            background: #f8fafc;
            border-radius: var(--radius);
            padding: 1.5rem;
            position: sticky;
            top: 2rem;
        }

        .btn-confirm {
            background: linear-gradient(135deg, var(--accent), #10b981);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: var(--radius);
            font-size: 1.1rem;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(6, 214, 160, 0.3);
        }

        @media (max-width: 768px) {
            .checkout-body {
                padding: 1rem;
            }
            
            .checkout-header {
                padding: 1.5rem;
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
        </div>
    </nav>

    <div class="checkout-container py-4">
        <div class="checkout-card">
            <div class="checkout-header">
                <h1 class="h3 mb-2">Finaliser votre commande</h1>
                <p class="mb-0">Révisez vos articles et complétez votre commande</p>
            </div>
            
            <div class="checkout-body">
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="commandeForm">
                    <div class="row">
                        <!-- Informations de livraison -->
                        <div class="col-lg-8">
                            <h4 class="mb-4">Informations de livraison</h4>
                            
                            <!-- Affichage des informations du client -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="card-title">Vos informations</h5>
                                    <p class="mb-1"><strong>Nom :</strong> <?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?></p>
                                    <p class="mb-1"><strong>Email :</strong> <?= htmlspecialchars($client['email']) ?></p>
                                    <p class="mb-1"><strong>Téléphone :</strong> <?= htmlspecialchars($client['telephone'] ?? 'Non renseigné') ?></p>
                                    <?php if($client['adresse']): ?>
                                        <p class="mb-1"><strong>Adresse :</strong> <?= htmlspecialchars($client['adresse']) ?></p>
                                    <?php endif; ?>
                                    <?php if($client['ville']): ?>
                                        <p class="mb-0"><strong>Ville :</strong> <?= htmlspecialchars($client['ville']) ?> <?= $client['code_postal'] ? ' - ' . htmlspecialchars($client['code_postal']) : '' ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Méthode de paiement -->
                            <h4 class="mb-4 mt-5">Méthode de paiement</h4>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="methode_paiement" 
                                               id="orange_money" value="orange_money" checked>
                                        <label class="form-check-label" for="orange_money">
                                            <i class="fas fa-mobile-alt me-2"></i>Orange Money
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="methode_paiement" 
                                               id="wave" value="wave">
                                        <label class="form-check-label" for="wave">
                                            <i class="fas fa-wave-square me-2"></i>Wave
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="methode_paiement" 
                                               id="virement" value="virement">
                                        <label class="form-check-label" for="virement">
                                            <i class="fas fa-university me-2"></i>Virement Bancaire
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="methode_paiement" 
                                               id="especes" value="especes">
                                        <label class="form-check-label" for="especes">
                                            <i class="fas fa-money-bill me-2"></i>Paiement en espèces
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Notes -->
                            <div class="mb-4">
                                <label for="notes" class="form-label">Notes pour la commande (optionnel)</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3" 
                                          placeholder="Instructions spéciales pour la livraison..."></textarea>
                            </div>
                        </div>

                        <!-- Récapitulatif -->
                        <div class="col-lg-4">
                            <div class="summary-card">
                                <h4 class="mb-4">Récapitulatif</h4>
                                
                                <!-- Articles -->
                                <div class="mb-4">
                                    <?php 
                                    $sous_total = 0;
                                    foreach($panier as $item): 
                                        $sous_total += $item['prix'] * $item['quantite'];
                                    ?>
                                    <div class="product-item">
                                        <img src="images/<?= $item['image'] ?: 'placeholder.jpg' ?>" 
                                             alt="<?= htmlspecialchars($item['nom']) ?>" 
                                             class="product-image">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?= htmlspecialchars($item['nom']) ?></h6>
                                            <p class="text-muted mb-1"><?= number_format($item['prix'], 0, ',', ' ') ?> FCFA × <?= $item['quantite'] ?></p>
                                        </div>
                                        <div class="fw-bold">
                                            <?= number_format($item['prix'] * $item['quantite'], 0, ',', ' ') ?> FCFA
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Totaux -->
                                <div class="border-top pt-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Sous-total:</span>
                                        <span><?= number_format($sous_total, 0, ',', ' ') ?> FCFA</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Frais de livraison:</span>
                                        <span>
                                            <?php 
                                            $frais_livraison = $sous_total > 50000 ? 0 : 2500;
                                            echo $frais_livraison == 0 ? 'Gratuit' : number_format($frais_livraison, 0, ',', ' ') . ' FCFA';
                                            ?>
                                        </span>
                                    </div>
                                    <?php if($sous_total < 50000): ?>
                                        <div class="alert alert-info small">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Livraison gratuite à partir de 50 000 FCFA
                                        </div>
                                    <?php endif; ?>
                                    <div class="d-flex justify-content-between fw-bold fs-5 mt-3 pt-3 border-top">
                                        <span>Total:</span>
                                        <span><?= number_format($sous_total + $frais_livraison, 0, ',', ' ') ?> FCFA</span>
                                    </div>
                                </div>

                                <!-- Bouton de confirmation -->
                                <button type="submit" class="btn btn-confirm mt-4">
                                    <i class="fas fa-check me-2"></i>Confirmer la commande
                                </button>

                                <div class="text-center mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-lock me-1"></i>
                                        Paiement sécurisé
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Confirmation avant soumission
        document.getElementById('commandeForm').addEventListener('submit', function(e) {
            if (!confirm('Confirmer le passage de commande ? Cette action est définitive.')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>