<?php
include '../config.php';

if(!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Marquer un message comme lu
if(isset($_GET['marquer_lu'])) {
    $message_id = intval($_GET['marquer_lu']);
    $pdo->prepare("UPDATE contacts SET lu = 1 WHERE id = ?")->execute([$message_id]);
    header('Location: contacts.php');
    exit;
}

// Supprimer un message
if(isset($_GET['supprimer'])) {
    $message_id = intval($_GET['supprimer']);
    $pdo->prepare("DELETE FROM contacts WHERE id = ?")->execute([$message_id]);
    header('Location: contacts.php');
    exit;
}

// Répondre à un message (simulation d'envoi d'email)
if(isset($_POST['repondre'])) {
    $message_id = intval($_POST['message_id']);
    $reponse = trim($_POST['reponse']);
    
    // Marquer comme répondu et lu
    $pdo->prepare("UPDATE contacts SET lu = 1, repondu = 1 WHERE id = ?")->execute([$message_id]);
    
    // Ici, vous intégreriez votre système d'envoi d'email
    // mail($email, "Réponse à votre message", $reponse);
    
    $success = "Réponse envoyée avec succès!";
}

// Récupérer les messages
$messages = $pdo->query("
    SELECT * FROM contacts 
    ORDER BY date_envoi DESC
")->fetchAll();

// Compter les messages non lus
$messages_non_lus = $pdo->query("SELECT COUNT(*) FROM contacts WHERE lu = 0")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages Clients - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #8b5cf6;
            --accent: #06d6a0;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #1e293b;
            --light: #f8fafc;
            --radius: 16px;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            min-height: 100vh;
        }

        .admin-navbar {
            background: linear-gradient(135deg, var(--dark), #0f172a);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .admin-container {
            padding: 2rem 0;
        }

        .page-title {
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 2rem;
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .table-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
        }

        .table-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 1.5rem 2rem;
        }

        .message-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary);
            transition: all 0.3s ease;
        }

        .message-card.non-lu {
            border-left-color: var(--accent);
            background: #f0f9ff;
        }

        .message-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .badge-non-lu {
            background: var(--accent);
        }

        .badge-repondu {
            background: var(--primary);
        }

        .btn-action {
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }

        .modal-content {
            border-radius: var(--radius);
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        .message-content {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1rem 0;
        }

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

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            padding: 1.5rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
            margin-bottom: 2rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--dark), #374151);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @media (max-width: 768px) {
            .admin-container {
                padding: 1rem;
            }
            
            .page-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Admin -->
    <nav class="navbar navbar-expand-lg admin-navbar">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">⚡ Admin MaBoutique</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <span class="navbar-toggler-icon text-white">☰</span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link text-white" href="../index.php">
                        <i class="fas fa-store me-1"></i> Boutique
                    </a>
                    <a class="nav-link text-white" href="clients.php">
                        <i class="fas fa-users me-1"></i> Clients
                    </a>
                    <a class="nav-link text-white" href="commandes.php">
                        <i class="fas fa-shopping-cart me-1"></i> Commandes
                    </a>
                    <a class="nav-link text-white" href="produits.php">
                        <i class="fas fa-box me-1"></i> Produits
                    </a>
                    <a class="nav-link text-white active" href="contacts.php">
                        <i class="fas fa-envelope me-1"></i> Contacts
                        <?php if($messages_non_lus > 0): ?>
                            <span class="badge bg-danger ms-1"><?= $messages_non_lus ?></span>
                        <?php endif; ?>
                    </a>
                    <a class="nav-link text-warning" href="../logout.php">
                        <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <div class="container">
            <h1 class="page-title fade-in-up">
                <i class="fas fa-envelope me-2"></i>Messages des Clients
            </h1>

            <?php if(isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Statistiques -->
            <div class="row fade-in-up">
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stat-number"><?= count($messages) ?></div>
                        <div class="text-muted">Total messages</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stat-number"><?= $messages_non_lus ?></div>
                        <div class="text-muted">Messages non lus</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stat-number"><?= count($messages) - $messages_non_lus ?></div>
                        <div class="text-muted">Messages lus</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stat-number"><?= date('d/m/Y') ?></div>
                        <div class="text-muted">Aujourd'hui</div>
                    </div>
                </div>
            </div>

            <!-- Liste des messages -->
            <div class="table-card fade-in-up">
                <div class="table-header">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Liste des Messages</h5>
                </div>
                <div class="p-3">
                    <?php if(empty($messages)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-envelope-open fa-3x text-muted mb-3"></i>
                            <h5>Aucun message</h5>
                            <p class="text-muted">Aucun client n'a contacté pour le moment.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($messages as $message): ?>
                        <div class="message-card <?= !$message['lu'] ? 'non-lu' : '' ?>">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center mb-2">
                                            <h6 class="mb-0 me-3"><?= htmlspecialchars($message['nom']) ?></h6>
                                            <span class="badge badge-<?= !$message['lu'] ? 'non-lu' : 'repondu' ?> text-white">
                                                <?= !$message['lu'] ? 'Nouveau' : 'Lu' ?>
                                            </span>
                                        </div>
                                        <p class="text-muted mb-1">
                                            <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($message['email']) ?>
                                        </p>
                                        <p class="mb-1"><strong><?= htmlspecialchars($message['sujet']) ?></strong></p>
                                        <p class="text-muted mb-0">
                                            <?= nl2br(htmlspecialchars(substr($message['message'], 0, 150))) ?>...
                                        </p>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            <?= date('d/m/Y H:i', strtotime($message['date_envoi'])) ?>
                                        </small>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <button class="btn btn-primary btn-action me-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#messageModal<?= $message['id'] ?>">
                                            <i class="fas fa-eye me-1"></i>Voir
                                        </button>
                                        <?php if(!$message['lu']): ?>
                                            <a href="?marquer_lu=<?= $message['id'] ?>" class="btn btn-success btn-action me-1">
                                                <i class="fas fa-check me-1"></i>Lu
                                            </a>
                                        <?php endif; ?>
                                        <a href="?supprimer=<?= $message['id'] ?>" 
                                           class="btn btn-danger btn-action"
                                           onclick="return confirm('Supprimer ce message ?')">
                                            <i class="fas fa-trash me-1"></i>Supprimer
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal pour voir le message -->
                        <div class="modal fade" id="messageModal<?= $message['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Message de <?= htmlspecialchars($message['nom']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <strong>Nom:</strong> <?= htmlspecialchars($message['nom']) ?>
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Email:</strong> <?= htmlspecialchars($message['email']) ?>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <strong>Sujet:</strong> <?= htmlspecialchars($message['sujet']) ?>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <strong>Date:</strong> <?= date('d/m/Y H:i', strtotime($message['date_envoi'])) ?>
                                            </div>
                                        </div>
                                        <div class="message-content">
                                            <strong>Message:</strong><br>
                                            <?= nl2br(htmlspecialchars($message['message'])) ?>
                                        </div>
                                        
                                        <!-- Formulaire de réponse -->
                                        <form method="POST">
                                            <input type="hidden" name="message_id" value="<?= $message['id'] ?>">
                                            <div class="mb-3">
                                                <label for="reponse<?= $message['id'] ?>" class="form-label">Réponse</label>
                                                <textarea class="form-control" id="reponse<?= $message['id'] ?>" 
                                                          name="reponse" rows="4" 
                                                          placeholder="Tapez votre réponse ici..."></textarea>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button type="submit" name="repondre" class="btn btn-primary">
                                                    <i class="fas fa-paper-plane me-1"></i>Envoyer la réponse
                                                </button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Fermer
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-ouvrir le modal si un message est non lu
        document.addEventListener('DOMContentLoaded', function() {
            const nonLuCards = document.querySelectorAll('.message-card.non-lu');
            if (nonLuCards.length > 0) {
                // Vous pourriez automatiquement ouvrir le premier message non lu
                // nonLuCards[0].querySelector('button[data-bs-toggle="modal"]').click();
            }
        });
    </script>
</body>
</html>