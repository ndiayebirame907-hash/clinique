-- ============================================================
--  CLINIQUE SANTÉ PLUS — Base de données
-- ============================================================

CREATE DATABASE IF NOT EXISTS clinique_sante_plus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinique_sante_plus;

-- -------------------------------------------------------
-- Table : utilisateurs (admin / médecin)
-- -------------------------------------------------------
CREATE TABLE utilisateurs (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100)  NOT NULL,
    prenom      VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role        ENUM('admin','medecin') NOT NULL DEFAULT 'medecin',
    actif       TINYINT(1) NOT NULL DEFAULT 1,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Table : medecins
-- -------------------------------------------------------
CREATE TABLE medecins (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id  INT NOT NULL,
    specialite      VARCHAR(100) NOT NULL,
    telephone       VARCHAR(20),
    bureau          VARCHAR(50),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Table : patients
-- -------------------------------------------------------
CREATE TABLE patients (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(100) NOT NULL,
    prenom          VARCHAR(100) NOT NULL,
    date_naissance  DATE,
    sexe            ENUM('M','F') DEFAULT 'M',
    telephone       VARCHAR(20),
    email           VARCHAR(150),
    adresse         TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Table : rendez_vous
-- -------------------------------------------------------
CREATE TABLE rendez_vous (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    patient_id  INT NOT NULL,
    medecin_id  INT NOT NULL,
    date_rdv    DATE NOT NULL,
    heure_rdv   TIME NOT NULL,
    motif       TEXT,
    statut      ENUM('programmé','effectué','annulé','absent') NOT NULL DEFAULT 'programmé',
    note        TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id)  ON DELETE CASCADE,
    FOREIGN KEY (medecin_id) REFERENCES medecins(id)  ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Données de démonstration
-- -------------------------------------------------------

-- Mots de passe : password  (hashés avec password_hash)
-- Compte admin    : admin@clinique.sn
-- Compte médecin  : a.diallo@clinique.sn  /  f.ndiaye@clinique.sn  /  m.fall@clinique.sn
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('Sarr',    'Aminata',   'admin@clinique.sn',        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Diallo',  'Abdoulaye', 'a.diallo@clinique.sn',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'medecin'),
('Ndiaye',  'Fatou',     'f.ndiaye@clinique.sn',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'medecin'),
('Fall',    'Moussa',    'm.fall@clinique.sn',        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'medecin');

INSERT INTO medecins (utilisateur_id, specialite, telephone, bureau) VALUES
(2, 'Médecine Générale',  '771234567', 'Bureau 101'),
(3, 'Cardiologie',        '782345678', 'Bureau 201'),
(4, 'Pédiatrie',          '763456789', 'Bureau 102');

INSERT INTO patients (nom, prenom, date_naissance, sexe, telephone, email, adresse) VALUES
('Mbaye',    'Ibrahima',  '1980-03-15', 'M', '771001122', 'ibrahima.mbaye@gmail.com',  'Rue 10, Médina, Dakar'),
('Diop',     'Rokhaya',   '1995-07-22', 'F', '782223344', 'rokhaya.diop@gmail.com',    'Cité Keur Gorgui, Dakar'),
('Sow',      'Ousmane',   '2010-11-08', 'M', '763334455', '',                           'HLM Grand Yoff, Dakar'),
('Ndiaye',   'Mariama',   '1972-01-30', 'F', '774445566', 'mariama.ndiaye@gmail.com',  'Sacré-Cœur 3, Dakar'),
('Gueye',    'Cheikh',    '1965-05-19', 'M', '785556677', 'cheikh.gueye@gmail.com',    'Liberté 6, Dakar'),
('Diouf',    'Ndéye',     '1990-09-04', 'F', '776667788', 'ndeye.diouf@gmail.com',     'Parcelles Assainies, Dakar'),
('Ba',       'Mamadou',   '1975-12-20', 'M', '707778899', 'mamadou.ba@gmail.com',      'Thiès, Région de Thiès'),
('Cissé',    'Aïssatou',  '2005-04-17', 'F', '781112233', '',                           'Saint-Louis, Région Nord'),
('Faye',     'Pape',      '1988-08-11', 'M', '772223344', 'pape.faye@gmail.com',        'Ziguinchor, Casamance'),
('Diallo',   'Khady',     '1999-02-28', 'F', '763334477', 'khady.diallo@gmail.com',    'Plateau, Dakar');

INSERT INTO rendez_vous (patient_id, medecin_id, date_rdv, heure_rdv, motif, statut) VALUES
(1, 1, CURDATE(), '08:30:00', 'Consultation de routine', 'programmé'),
(2, 2, CURDATE(), '09:00:00', 'Bilan cardiaque', 'programmé'),
(3, 3, CURDATE(), '10:00:00', 'Visite pédiatrique', 'effectué'),
(4, 1, CURDATE(), '11:30:00', 'Renouvellement ordonnance', 'programmé'),
(5, 2, CURDATE(), '14:00:00', 'Suivi tension artérielle', 'programmé'),
(6, 3, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '08:30:00', 'Douleurs abdominales', 'programmé'),
(7, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', 'Diabète — suivi mensuel', 'programmé'),
(8, 2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '09:30:00', 'Palpitations cardiaques', 'programmé'),
(9, 3, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '11:00:00', 'Vaccination enfant', 'programmé'),
(10, 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY), '09:00:00', 'Fièvre persistante', 'effectué'),
(1, 3, DATE_SUB(CURDATE(), INTERVAL 5 DAY), '10:30:00', 'Rhume et toux sèche', 'effectué'),
(2, 1, DATE_SUB(CURDATE(), INTERVAL 7 DAY), '14:00:00', 'Hypertension artérielle', 'annulé'),
(4, 2, DATE_SUB(CURDATE(), INTERVAL 10 DAY), '09:00:00', 'Contrôle post-opératoire', 'absent');
