-- Fichier: sgiep_modules.sql
-- Ajoute les tables minimales pour RH, Comptabilité/Banque, CRM, Ventes (devis et lignes)

-- RH: salaires et retards
CREATE TABLE IF NOT EXISTS salaries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  base_salary DECIMAL(12,2) NOT NULL,
  bonus DECIMAL(12,2) DEFAULT 0,
  month VARCHAR(7) NOT NULL, -- format YYYY-MM
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS attendance_delays (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  date DATE NOT NULL,
  minutes_delay INT NOT NULL,
  reason TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Comptabilité / Banque
CREATE TABLE IF NOT EXISTS bank_accounts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  account_number VARCHAR(128),
  bank_name VARCHAR(255),
  currency VARCHAR(10) DEFAULT 'EUR',
  balance DECIMAL(15,2) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS bank_transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  bank_account_id INT NOT NULL,
  date DATE NOT NULL,
  amount DECIMAL(15,2) NOT NULL,
  type ENUM('credit','debit') NOT NULL,
  label VARCHAR(255),
  external_ref VARCHAR(255),
  reconciled TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- CRM / Tiers
CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('client','supplier','prospect') NOT NULL,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255),
  phone VARCHAR(64),
  address TEXT,
  fiscal_number VARCHAR(128),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Ventes: devis et lignes
CREATE TABLE IF NOT EXISTS quotes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(64) UNIQUE,
  contact_id INT,
  status ENUM('draft','sent','accepted','rejected') DEFAULT 'draft',
  total DECIMAL(15,2) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS quote_lines (
  id INT AUTO_INCREMENT PRIMARY KEY,
  quote_id INT NOT NULL,
  product VARCHAR(255),
  description TEXT,
  unit_price DECIMAL(12,2) NOT NULL,
  quantity INT DEFAULT 1,
  multiplier_type ENUM('none','days','participants','custom') DEFAULT 'none',
  multiplier_value DECIMAL(12,2) DEFAULT 1,
  line_total DECIMAL(15,2) DEFAULT 0
);

-- Indexes et FK (optionnels, ajouter si vous gérez les contraintes)
-- ALTER TABLE salaries ADD INDEX(user_id);
-- ALTER TABLE attendance_delays ADD INDEX(user_id);
-- ALTER TABLE bank_transactions ADD INDEX(bank_account_id);
-- ALTER TABLE quotes ADD INDEX(contact_id);
-- ALTER TABLE quote_lines ADD INDEX(quote_id);
