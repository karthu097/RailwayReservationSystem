-- ============================================================
-- Railway Reservation System - Database Schema & Seed Data
-- ============================================================


-- -------------------------------------------------------
-- Table: user
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS user (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  emailid  VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  mobileno VARCHAR(15),
  dob      DATE
);

-- -------------------------------------------------------
-- Table: station
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS station (
  sname VARCHAR(50) PRIMARY KEY
);

-- -------------------------------------------------------
-- Table: train
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS train (
  trainno VARCHAR(10) PRIMARY KEY,
  tname   VARCHAR(100),
  sp      VARCHAR(50),
  dp      VARCHAR(50),
  st      TIME,
  dt      TIME
);

-- -------------------------------------------------------
-- Table: resv (reservations)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS resv (
  pnr     VARCHAR(15) PRIMARY KEY,
  id      INT,
  trainno VARCHAR(10),
  sp      VARCHAR(50),
  dp      VARCHAR(50),
  doj     DATE,
  tfare   DECIMAL(10,2),
  class   VARCHAR(20),
  nos     INT,
  status  VARCHAR(20) DEFAULT 'CONFIRMED',
  FOREIGN KEY (id)      REFERENCES user(id)  ON DELETE CASCADE,
  FOREIGN KEY (trainno) REFERENCES train(trainno) ON DELETE CASCADE
);

-- -------------------------------------------------------
-- Seed: Stations
-- -------------------------------------------------------
INSERT IGNORE INTO station (sname) VALUES
  ('Mumbai'),('Delhi'),('Chennai'),('Kolkata'),
  ('Bengaluru'),('Hyderabad'),('Pune'),('Ahmedabad'),
  ('Jaipur'),('Lucknow'),('Bhopal'),('Nagpur'),
  ('Surat'),('Kochi'),('Patna');

-- -------------------------------------------------------
-- Seed: Trains
-- -------------------------------------------------------
INSERT IGNORE INTO train (trainno, tname, sp, dp, st, dt) VALUES
  ('12301','Rajdhani Express','Mumbai','Delhi','06:00:00','22:00:00'),
  ('12302','Shatabdi Express','Delhi','Chennai','07:30:00','23:45:00'),
  ('12303','Duronto Express','Kolkata','Mumbai','08:00:00','00:30:00'),
  ('12304','Garib Rath','Bengaluru','Delhi','05:00:00','21:00:00'),
  ('12305','Jan Shatabdi','Hyderabad','Chennai','09:00:00','15:30:00'),
  ('12306','Mumbai Express','Pune','Mumbai','06:30:00','09:00:00'),
  ('12307','Gujarat Mail','Ahmedabad','Mumbai','22:00:00','05:30:00'),
  ('12308','Pink City Express','Jaipur','Delhi','07:00:00','11:30:00'),
  ('12309','Lucknow Mail','Lucknow','Delhi','20:00:00','06:00:00'),
  ('12310','Bhopal Express','Bhopal','Mumbai','16:00:00','23:30:00');

-- -------------------------------------------------------
-- Seed: Admin user (password: admin123)
-- -------------------------------------------------------
INSERT IGNORE INTO user (emailid, password, mobileno, dob) VALUES
  ('admin@railway.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9999999999', '1990-01-01');

-- -------------------------------------------------------
-- Seed: Demo user (password: demo123)
-- -------------------------------------------------------
INSERT IGNORE INTO user (emailid, password, mobileno, dob) VALUES
  ('demo@railway.com', '$2y$10$TKh8H1.PfR2dRN1xFUPIouKxvSZlLJc8NUJmrKJ7VPc5K3G4WBX.e', '9876543210', '1995-06-15');
