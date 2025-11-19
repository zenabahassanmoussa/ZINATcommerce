<?php
// Fichier de navigation pour l'admin
// Inclure dans toutes les pages admin
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Admin MaBoutique</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="../index.php"><i class="fas fa-store"></i> Boutique</a>
            <a class="nav-link" href="clients.php"><i class="fas fa-users"></i> Clients</a>
            <a class="nav-link" href="commandes.php"><i class="fas fa-shopping-cart"></i> Commandes</a>
            <a class="nav-link" href="produits.php"><i class="fas fa-box"></i> Produits</a>
            <a class="nav-link" href="contacts.php">
                <i class="fas fa-envelope"></i> Contacts
                <?php
                $contacts_count = $pdo->query("SELECT COUNT(*) FROM contacts WHERE lu = 0")->fetchColumn();
                if($contacts_count > 0): ?>
                    <span class="badge bg-danger"><?= $contacts_count ?></span>
                <?php endif; ?>
            </a>
            <a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
        </div>
    </div>
</nav>