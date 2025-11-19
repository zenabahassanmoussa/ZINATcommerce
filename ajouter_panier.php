<?php
include 'config.php';

if(!isClient()) {
    header('Location: login.php');
    exit;
}

if(isset($_GET['id'])) {
    $produit_id = $_GET['id'];
    
    // Vérifier si le produit existe et est en stock
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ? AND stock > 0");
    $stmt->execute([$produit_id]);
    $produit = $stmt->fetch();
    
    if($produit) {
        // Vérifier si le produit est déjà dans le panier
        $stmt = $pdo->prepare("SELECT * FROM panier WHERE client_id = ? AND produit_id = ?");
        $stmt->execute([$_SESSION['client_id'], $produit_id]);
        $existant = $stmt->fetch();
        
        if($existant) {
            // Mettre à jour la quantité
            $stmt = $pdo->prepare("UPDATE panier SET quantite = quantite + 1 WHERE id = ?");
            $stmt->execute([$existant['id']]);
        } else {
            // Ajouter au panier
            $stmt = $pdo->prepare("INSERT INTO panier (client_id, produit_id, quantite) VALUES (?, ?, 1)");
            $stmt->execute([$_SESSION['client_id'], $produit_id]);
        }
        
        $_SESSION['success'] = "Produit ajouté au panier !";
    } else {
        $_SESSION['error'] = "Produit indisponible";
    }
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'catalogue.php'));
exit;
?>