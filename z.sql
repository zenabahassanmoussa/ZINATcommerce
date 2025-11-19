 USE ecommerce;

 -- Table des clients
 CREATE TABLE clients (
         id INT AUTO_INCREMENT PRIMARY KEY,
         nom VARCHAR(100) NOT NULL,
         email VARCHAR(150) UNIQUE NOT NULL,
        mot_de_passe VARCHAR(255) NOT NULL,
        adresse TEXT,
         telephone VARCHAR(20),
        date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
     );


    CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('superadmin', 'admin', 'moderator') DEFAULT 'admin',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insérer un admin de test (mot de passe en clair: admin123)
INSERT INTO admins (name, email, password, role) VALUES 
('Administrateur Principal', 'admin@boutique.fr', 'admin123', 'superadmin');


 CREATE TABLE categories (
         id INT AUTO_INCREMENT PRIMARY KEY,
         nom VARCHAR(100) NOT NULL,
         description TEXT
    );

 
CREATE TABLE produits (
        id INT AUTO_INCREMENT PRIMARY KEY,
         nom VARCHAR(200) NOT NULL,
         description TEXT,
        prix DECIMAL(10,2) NOT NULL,
        stock INT NOT NULL,
        image VARCHAR(255),
        categorie_id INT,
        date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (categorie_id) REFERENCES categories(id)
     );

 
 -- Table des commandes
 CREATE TABLE commandes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        client_id INT NOT NULL,
         date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
        statut ENUM('en_attente', 'confirmee', 'expediee', 'livree') DEFAULT 'en_attente',
        total DECIMAL(10,2) NOT NULL,
        adresse_livraison TEXT NOT NULL,
         FOREIGN KEY (client_id) REFERENCES clients(id)
     );

 CREATE TABLE details_commande (
         id INT AUTO_INCREMENT PRIMARY KEY,
         commande_id INT NOT NULL,
        produit_id INT NOT NULL,
        quantite INT NOT NULL,
        prix_unitaire DECIMAL(10,2) NOT NULL,
         FOREIGN KEY (commande_id) REFERENCES commandes(id),
        FOREIGN KEY (produit_id) REFERENCES produits(id)
    );

 -- Table du panier
 CREATE TABLE panier (
         id INT AUTO_INCREMENT PRIMARY KEY,
        client_id INT NOT NULL,
         produit_id INT NOT NULL,
        quantite INT NOT NULL,
        date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
         FOREIGN KEY (client_id) REFERENCES clients(id),
         FOREIGN KEY (produit_id) REFERENCES produits(id)
     );

CREATE TABLE contacts (
         id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
       email VARCHAR(150) NOT NULL,
       sujet VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
       date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
        lu BOOLEAN DEFAULT FALSE
    );

    CREATE TABLE adresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    type_adresse ENUM('livraison', 'facturation') DEFAULT 'livraison',
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    adresse TEXT NOT NULL,
    ville VARCHAR(100) NOT NULL,
    code_postal VARCHAR(20) NOT NULL,
    pays VARCHAR(100) DEFAULT 'Sénégal',
    telephone VARCHAR(20),
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

-- Insertion de données exemple
 INSERT INTO categories (nom, description) VALUES 
    ('Électronique', 'Produits électroniques et high-tech'),
    ('Vêtements', 'Vêtements pour hommes, femmes et enfants'),
    ('Maison', 'Articles pour la maison et décoration');

 INSERT INTO produits (nom, description, prix, stock, categorie_id, image) VALUES 
    ('Smartphone Android', 'Smartphone Android avec écran 6.5" et 128GB', 299.99, 50, 1, 'smartphone.jpg'),
    ('Casque Bluetooth', 'Casque sans fil avec réduction de bruit', 89.99, 30, 1, 'casque.jpg'),
    ('T-shirt Homme', 'T-shirt coton 100% qualité premium', 19.99, 100, 2, 'tshirt.jpg'),
    ('Livre PHP/MySQL', 'Guide complet de développement web', 29.99, 25, 3, 'livre.jpg');
