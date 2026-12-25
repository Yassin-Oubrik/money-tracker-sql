DROP DATABASE IF EXISTS money_tracker;
CREATE DATABASE money_tracker;
USE money_tracker;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL UNIQUE,
    description VARCHAR(200)
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(10, 2) NOT NULL CHECK (amount > 0),
    description VARCHAR(200) NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    transaction_date DATE NOT NULL,
    category_id INT NOT NULL,
    CONSTRAINT fk_transactions_category -- optionel si ne pas utliser constraint le champ prend un nom aleatoir
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE ON UPDATE CASCADE -- cle etranger il prend les valeur avec un autre table reference difini ou il prend la valeur 
);
INSERT INTO categories (name, description) VALUES
('Alimentation', 'Courses, repas et produits alimentaires'),
('Transport', 'Bus, taxi, carburant et déplacements'),
('Logement', 'Loyer, charges, eau et électricité'),
('Santé', 'Pharmacie, consultations médicales et analyses'),
('Salaire', 'Revenu mensuel principal et primes'),
('Loisirs', 'Sorties, cinéma, sport et divertissement');
INSERT INTO transactions (amount, description, type, transaction_date, category_id) VALUES
(6500.00, 'Salaire mensuel octobre', 'income', '2026-10-01', 5),
(1800.00, 'Loyer appartement octobre', 'expense', '2026-10-03', 3),
(420.00, 'Courses supermarché Marjane', 'expense', '2026-10-05', 1),
(150.00, 'Recharge carte transport et carburant', 'expense', '2026-10-07', 2),
(230.00, 'Consultation médicale et pharmacie', 'expense', '2026-10-12', 4),
(190.00, 'Cinéma et dîner entre amis', 'expense', '2026-10-18', 6),
(560.00, 'Achat provisions alimentaires', 'expense', '2026-10-22', 1),
(95.00, 'Trajet taxi et bus', 'expense', '2026-10-27', 2),
(6500.00, 'Salaire mensuel novembre', 'income', '2026-11-01', 5),
(850.00, 'Prime projet freelance', 'income', '2026-11-02', 5),
(1800.00, 'Loyer appartement novembre', 'expense', '2026-11-03', 3),
(310.00, 'Facture électricité et eau', 'expense', '2026-11-06', 3),
(640.00, 'Courses mensuelles alimentation', 'expense', '2026-11-09', 1),
(140.00, 'Carburant voiture', 'expense', '2026-11-13', 2),
(280.00, 'Médicaments et analyses', 'expense', '2026-11-16', 4),
(350.00, 'Abonnement salle de sport et loisirs', 'expense', '2026-11-19', 6),
(520.00, 'Grand marché produits frais', 'expense', '2026-11-23', 1),
(110.00, 'Déplacement interurbain', 'expense', '2026-11-26', 2),
(210.00, 'Sortie café et jeu entre amis', 'expense', '2026-11-29', 6),
(6800.00, 'Salaire mensuel décembre', 'income', '2026-12-01', 5),
(1200.00, 'Bonus fin d année', 'income', '2026-12-02', 5),
(1800.00, 'Loyer appartement décembre', 'expense', '2026-12-03', 3),
(340.00, 'Facture électricité et internet', 'expense', '2026-12-04', 3),
(720.00, 'Courses alimentaires décembre', 'expense', '2026-12-05', 1),
(160.00, 'Carburant et transport', 'expense', '2026-12-06', 2),
(490.00, 'Soins dentaires et pharmacie', 'expense', '2026-12-07', 4),
(260.00, 'Sortie cinéma et restaurant', 'expense', '2026-12-08', 6),
(610.00, 'Achat courses alimentaires', 'expense', '2026-12-09', 1),
(125.00, 'Transport quotidien', 'expense', '2026-12-10', 2),
(85.00, 'Achat livre et loisirs', 'expense', '2026-12-11', 6),
(590.00, 'Courses alimentaires fin de semaine', 'expense', '2026-12-12', 1),
(400.00, 'Remboursement partiel ami', 'income', '2026-12-12', 5);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    pwd VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE transactions
ADD user_id INT;

ALTER TABLE transactions
ADD CONSTRAINT fk_transactions_users
FOREIGN KEY (user_id) REFERENCES users(id);

ALTER TABLE categories
ADD user_id INT;

ALTER TABLE categories
ADD CONSTRAINT fk_categories_users
FOREIGN KEY (user_id) REFERENCES users(id);