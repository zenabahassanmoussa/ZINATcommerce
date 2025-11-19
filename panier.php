<?php include 'config.php'; 

if(!isClient()) {
    header('Location: login.php');
    exit;
}

// Supprimer un article
if(isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM panier WHERE id = ? AND client_id = ?");
    $stmt->execute([$_GET['supprimer'], $_SESSION['client_id']]);
    header('Location: panier.php');
    exit;
}

// Mettre à jour les quantités
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['quantites'])) {
    foreach($_POST['quantites'] as $panier_id => $quantite) {
        if($quantite > 0) {
            $stmt = $pdo->prepare("UPDATE panier SET quantite = ? WHERE id = ? AND client_id = ?");
            $stmt->execute([$quantite, $panier_id, $_SESSION['client_id']]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM panier WHERE id = ? AND client_id = ?");
            $stmt->execute([$panier_id, $_SESSION['client_id']]);
        }
    }
    header('Location: panier.php');
    exit;
}

// Récupérer le panier
$stmt = $pdo->prepare("SELECT p.*, panier.id as panier_id, panier.quantite 
                      FROM panier 
                      JOIN produits p ON panier.produit_id = p.id 
                      WHERE panier.client_id = ?");
$stmt->execute([$_SESSION['client_id']]);
$panier = $stmt->fetchAll();

$total = 0;
foreach($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - MaBoutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <h1 class="mb-4">Mon Panier</h1>

        <?php if(count($panier) > 0): ?>
        <form method="POST">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($panier as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="images/<?= $item['image'] ?: 'placeholder.jpg' ?>" 
                                         alt="<?= $item['nom'] ?>" 
                                         style="width: 50px; height: 50px; object-fit: cover;" 
                                         class="me-3">
                                    <div>
                                        <h6 class="mb-0"><?= $item['nom'] ?></h6>
                                        <small class="text-muted">Stock: <?= $item['stock'] ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?= number_format($item['prix'], 2, ',', ' ') ?> €</td>
                            <td>
                                <input type="number" name="quantites[<?= $item['panier_id'] ?>]" 
                                       value="<?= $item['quantite'] ?>" 
                                       min="1" max="<?= $item['stock'] ?>" 
                                       class="form-control" style="width: 80px;">
                            </td>
                            <td><?= number_format($item['prix'] * $item['quantite'], 2, ',', ' ') ?> €</td>
                            <td>
                                <a href="panier.php?supprimer=<?= $item['panier_id'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Supprimer cet article ?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Total général:</strong></td>
                            <td colspan="2"><strong><?= number_format($total, 2, ',', ' ') ?> €</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-between">
                <a href="catalogue.php" class="btn btn-secondary">Continuer mes achats</a>
                <div>
                    <button type="submit" class="btn btn-warning">Actualiser le panier</button>
                    <a href="commander.php" class="btn btn-success">Passer la commande</a>
                </div>
            </div>
        </form>
        <?php else: ?>
        <div class="alert alert-info text-center">
            <h4>Votre panier est vide</h4>
            <p>Découvrez nos produits et ajoutez-les à votre panier !</p>
            <a href="catalogue.php" class="btn btn-primary">Voir le catalogue</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>