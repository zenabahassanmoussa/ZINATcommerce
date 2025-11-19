<?php
include '../config.php';

if(!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

if(!isset($_GET['id'])) {
    header('Location: commandes.php');
    exit;
}

$commande_id = $_GET['id'];

// Récupérer les détails de la commande
$stmt = $pdo->prepare("SELECT c.*, cl.nom as client_nom, cl.email, cl.telephone 
                      FROM commandes c 
                      JOIN clients cl ON c.client_id = cl.id 
                      WHERE c.id = ?");
$stmt->execute([$commande_id]);
$commande = $stmt->fetch();

if(!$commande) {
    header('Location: commandes.php');
    exit;
}

// Récupérer les produits de la commande
$stmt = $pdo->prepare("SELECT dc.*, p.nom as produit_nom, p.image 
                      FROM details_commande dc 
                      JOIN produits p ON dc.produit_id = p.id 
                      WHERE dc.commande_id = ?");
$stmt->execute([$commande_id]);
$produits = $stmt->fetchAll();

// Changer le statut
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['statut'])) {
    $new_statut = $_POST['statut'];
    $stmt = $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
    $stmt->execute([$new_statut, $commande_id]);
    $commande['statut'] = $new_statut;
    $success = "Statut de la commande mis à jour !";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Commande - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Détails de la Commande #<?= $commande['id'] ?></h1>
            <a href="commandes.php" class="btn btn-secondary">Retour</a>
        </div>

        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Informations client</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Nom:</strong> <?= $commande['client_nom'] ?></p>
                        <p><strong>Email:</strong> <?= $commande['email'] ?></p>
                        <p><strong>Téléphone:</strong> <?= $commande['telephone'] ?></p>
                        <p><strong>Date de commande:</strong> <?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Statut de la commande</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" class="d-flex align-items-center">
                            <select name="statut" class="form-select me-2">
                                <option value="en_attente" <?= $commande['statut'] == 'en_attente' ? 'selected' : '' ?>>En attente</option>
                                <option value="confirmee" <?= $commande['statut'] == 'confirmee' ? 'selected' : '' ?>>Confirmée</option>
                                <option value="expediee" <?= $commande['statut'] == 'expediee' ? 'selected' : '' ?>>Expédiée</option>
                                <option value="livree" <?= $commande['statut'] == 'livree' ? 'selected' : '' ?>>Livrée</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </form>
                        <p class="mt-2">
                            Statut actuel: 
                            <span class="badge bg-<?= 
                                $commande['statut'] == 'livree' ? 'success' : 
                                ($commande['statut'] == 'expediee' ? 'info' : 
                                ($commande['statut'] == 'confirmee' ? 'warning' : 'secondary')) 
                            ?>">
                                <?= str_replace('_', ' ', $commande['statut']) ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Produits commandés</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($produits as $produit): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="../images/<?= $produit['image'] ?: 'placeholder.jpg' ?>" 
                                             alt="<?= $produit['produit_nom'] ?>" 
                                             style="width: 50px; height: 50px; object-fit: cover;" 
                                             class="me-3">
                                        <div><?= $produit['produit_nom'] ?></div>
                                    </div>
                                </td>
                                <td><?= number_format($produit['prix_unitaire'], 2, ',', ' ') ?> €</td>
                                <td><?= $produit['quantite'] ?></td>
                                <td><?= number_format($produit['prix_unitaire'] * $produit['quantite'], 2, ',', ' ') ?> €</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total général:</strong></td>
                                <td><strong><?= number_format($commande['total'], 2, ',', ' ') ?> €</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5>Adresse de livraison</h5>
            </div>
            <div class="card-body">
                <p><?= nl2br($commande['adresse_livraison']) ?></p>
            </div>
        </div>
    </div>
</body>
</html>