-- Base de données StepUp (à importer dans phpMyAdmin)
CREATE DATABASE IF NOT EXISTS stepup CHARACTER SET utf8mb4;
USE stepup;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL
);

CREATE TABLE clients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  adresse VARCHAR(255) DEFAULT '',
  telephone VARCHAR(30) DEFAULT ''
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL UNIQUE,
  nom VARCHAR(100) NOT NULL,
  description TEXT
);

CREATE TABLE produits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(30) NOT NULL UNIQUE,
  designation VARCHAR(150) NOT NULL,
  description TEXT,
  stock INT NOT NULL DEFAULT 0,
  prix DECIMAL(10,3) NOT NULL,
  prix_promo DECIMAL(10,3) DEFAULT NULL,
  photo VARCHAR(255) DEFAULT '',
  disponible TINYINT(1) NOT NULL DEFAULT 1,
  en_promotion TINYINT(1) NOT NULL DEFAULT 0,
  categorie_id INT NOT NULL,
  FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

CREATE TABLE commandes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  client_id INT NOT NULL,
  date_commande DATETIME NOT NULL,
  total DECIMAL(10,3) NOT NULL,
  statut VARCHAR(20) NOT NULL DEFAULT 'En attente',  -- En attente / Validée / Annulée
  mode_paiement VARCHAR(30) NOT NULL,
  adresse_livraison VARCHAR(255) NOT NULL,
  date_livraison DATE DEFAULT NULL,
  FOREIGN KEY (client_id) REFERENCES clients(id)
);

CREATE TABLE lignes_commande (
  id INT AUTO_INCREMENT PRIMARY KEY,
  commande_id INT NOT NULL,
  produit_id INT NOT NULL,
  quantite INT NOT NULL,
  prix_unitaire DECIMAL(10,3) NOT NULL,
  FOREIGN KEY (commande_id) REFERENCES commandes(id),
  FOREIGN KEY (produit_id) REFERENCES produits(id)
);

-- Administrateur : admin@stepup.tn / admin123
INSERT INTO admins (nom, email, mot_de_passe) VALUES
('Administrateur', 'admin@stepup.tn', '$2y$10$icWVxF48Od2YH5c80MEt7OVi8L8Kj69jZ/Rti3eVswspOD8YKSJou');

INSERT INTO categories (code, nom, description) VALUES
('RUN', 'Running', 'Chaussures de running légères et confortables'),
('VILLE', 'Ville', 'Chaussures de tous les jours'),
('SNK', 'Sneakers', 'Sneakers tendance'),
('SAND', 'Sandales', 'Sandales et claquettes'),
('ENF', 'Enfants', 'Chaussures pour enfants');

INSERT INTO produits (reference, designation, description, stock, prix, prix_promo, photo, disponible, en_promotion, categorie_id) VALUES
('SU-RN-0042', 'Runner Flex 2', 'Chaussure de running légère et respirante, conçue pour le confort au quotidien comme pour l''entraînement.', 24, 159.900, 129.900, 'runner-flex-2.svg', 1, 1, 1),
('SU-UB-0011', 'Urban Classic', 'Un modèle classique pour la ville.', 12, 189.000, NULL, 'urban-classic.svg', 1, 0, 2),
('SU-TP-0006', 'Trail Pro 6', 'Pour les sentiers et le terrain accidenté.', 9, 259.900, 219.900, 'trail-pro-6.svg', 1, 1, 1),
('SU-CW-0021', 'Cloud Walk', 'Semelle ultra douce pour marcher toute la journée.', 31, 149.000, NULL, 'cloud-walk.svg', 1, 0, 3),
('SU-SL-0033', 'Street Low', 'Sneaker basse au style urbain.', 0, 119.900, NULL, 'street-low.svg', 0, 0, 3),
('SU-SM-0045', 'Summer Slide', 'Claquette légère pour l''été.', 45, 59.900, NULL, 'summer-slide.svg', 1, 0, 4),
('SU-KS-0017', 'Kids Sprint', 'Chaussure de sport pour enfants.', 17, 89.900, 79.900, 'kids-sprint.svg', 1, 1, 5),
('SU-CF-0052', 'Court Flite', 'Sneaker inspirée du tennis.', 14, 175.000, NULL, 'court-flite.svg', 1, 0, 3);
