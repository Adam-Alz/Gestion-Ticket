-- ==========================
-- Création de la base
-- ==========================
CREATE DATABASE IF NOT EXISTS gestion_tickets;
USE gestion_tickets;
 
-- ==========================
-- Table users
-- ==========================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    mail VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user'
);

 
-- ==========================
-- Table tickets
-- ==========================
CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    technical_context TEXT NULL, -- AJOUT : Colonne pour le contexte technique
    status ENUM('Ouvert','En cours','Résolu') DEFAULT 'Ouvert',
    categorie ENUM('Téléphonie','Réseau','Matériel','Autre') NOT NULL,
    priority ENUM('Faible','Moyenne','Haute','Urgente') DEFAULT 'Moyenne',
    creation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_id INT NOT NULL,         -- créateur du ticket
    assigned_id INT,              -- utilisateur assigné
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (assigned_id) REFERENCES users(id)
);

-- ==========================
-- NOUVELLE TABLE : ticket_images
-- ==========================
CREATE TABLE ticket_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE
);

 
/* -- ==========================
-- Insertion d’un admin par défaut
-- ==========================
-- Dé-commentez cette section pour insérer un utilisateur de test.
-- Le mot de passe 'password' sera haché.
-- INSERT INTO users (first_name, last_name, mail, password, role)
-- VALUES ('Admin', 'User', 'admin@univ.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'); -- password
 
-- ==========================
-- Tickets de test
-- ==========================
-- Dé-commentez si vous avez besoin de tickets de test (assurez-vous que user_id=1 existe)
-- INSERT INTO tickets (title, description, categorie, priority, status, user_id, assigned_id)
-- VALUES 
-- ('Téléphone non reconnu', 'Un poste téléphonique du bâtiment A ne fonctionne pas', 'Téléphonie', 'Haute', 'Ouvert', 1, NULL),
-- ('Problème VLAN bâtiment C', 'Un port réseau est configuré sur le mauvais VLAN', 'Réseau', 'Urgente', 'En cours', 1, 1);
*/