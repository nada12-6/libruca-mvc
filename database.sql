CREATE DATABASE IF NOT EXISTS libruca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE libruca;

DROP TABLE IF EXISTS emprunts;
DROP TABLE IF EXISTS livre_auteur;
DROP TABLE IF EXISTS livres;
DROP TABLE IF EXISTS auteurs;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    cne VARCHAR(50) UNIQUE NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','etudiant') NOT NULL DEFAULT 'etudiant',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE auteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL
);

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    isbn VARCHAR(40) NULL,
    description TEXT NULL,
    categorie_id INT NULL,
    annee_publication INT NULL,
    exemplaires_total INT NOT NULL DEFAULT 1,
    exemplaires_disponibles INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE livre_auteur (
    livre_id INT NOT NULL,
    auteur_id INT NOT NULL,
    PRIMARY KEY (livre_id, auteur_id),
    FOREIGN KEY (livre_id) REFERENCES livres(id) ON DELETE CASCADE,
    FOREIGN KEY (auteur_id) REFERENCES auteurs(id) ON DELETE CASCADE
);

CREATE TABLE emprunts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    livre_id INT NOT NULL,
    date_emprunt DATE NOT NULL,
    date_retour_prevue DATE NOT NULL,
    date_retour_effective DATE NULL,
    statut ENUM('actif','retourne') NOT NULL DEFAULT 'actif',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (livre_id) REFERENCES livres(id) ON DELETE CASCADE
);

INSERT INTO users (nom, prenom, cne, email, password, role) VALUES
('Admin', 'LibrUCA', NULL, 'admin@libruca.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Alaoui', 'Yassine', 'CNE001', 'yassine@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant');

INSERT INTO categories (nom) VALUES
('Informatique'), ('Mathematiques'), ('Reseaux'), ('Management');

INSERT INTO auteurs (nom, prenom) VALUES
('Gamma', 'Erich'), ('Martin', 'Robert'), ('Tanenbaum', 'Andrew'), ('Knuth', 'Donald'), ('Drucker', 'Peter');

INSERT INTO livres (titre, isbn, description, categorie_id, annee_publication, exemplaires_total, exemplaires_disponibles) VALUES
('Design Patterns', '9780201633610', 'Catalogue de patrons de conception objet.', 1, 1994, 3, 3),
('Clean Code', '9780132350884', 'Bonnes pratiques pour ecrire un code maintenable.', 1, 2008, 4, 4),
('Computer Networks', '9780132126953', 'Introduction complete aux reseaux informatiques.', 3, 2010, 2, 2),
('The Art of Computer Programming', '9780201896831', 'Reference algorithmique classique.', 2, 1997, 1, 1),
('The Effective Executive', '9780060833459', 'Gestion du temps, decision et efficacite.', 4, 1967, 2, 2);

INSERT INTO livre_auteur (livre_id, auteur_id) VALUES
(1,1), (2,2), (3,3), (4,4), (5,5);

