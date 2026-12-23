-- Hospital Management System: database schema (MySQL / MariaDB)
-- Import with phpMyAdmin, or: mysql -u root < database/schema.sql

CREATE DATABASE IF NOT EXISTS hospital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hospital;

CREATE TABLE IF NOT EXISTS Users (
    UserID    INT AUTO_INCREMENT PRIMARY KEY,
    Username  VARCHAR(50)  NOT NULL UNIQUE,
    Password  VARCHAR(255) NOT NULL,
    Role      ENUM('Admin', 'Doctor', 'Patient') NOT NULL,
    FirstName VARCHAR(50)  NOT NULL,
    LastName  VARCHAR(50)  NOT NULL,
    DOB       DATE,
    Gender    ENUM('Male', 'Female', 'Other'),
    Address   VARCHAR(255),
    Phone     VARCHAR(20),
    Email     VARCHAR(100),
    Specialty VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS Appointments (
    AppointmentID   INT AUTO_INCREMENT PRIMARY KEY,
    DoctorID        INT  NOT NULL,
    PatientID       INT  NOT NULL,
    AppointmentDate DATE NOT NULL,
    AppointmentTime TIME NOT NULL,
    Status          VARCHAR(20) NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (DoctorID)  REFERENCES Users (UserID) ON DELETE CASCADE,
    FOREIGN KEY (PatientID) REFERENCES Users (UserID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS MedicalTests (
    TestID    INT AUTO_INCREMENT PRIMARY KEY,
    TestName  VARCHAR(100)   NOT NULL,
    TestPrice DECIMAL(10, 2) NOT NULL
);

CREATE TABLE IF NOT EXISTS PatientMedicalHistory (
    HistoryID   INT AUTO_INCREMENT PRIMARY KEY,
    PatientID   INT NOT NULL,
    TestID      INT NOT NULL,
    Description TEXT,
    Date        DATE NOT NULL,
    FOREIGN KEY (PatientID) REFERENCES Users (UserID) ON DELETE CASCADE,
    FOREIGN KEY (TestID)    REFERENCES MedicalTests (TestID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Bills (
    BillID        INT AUTO_INCREMENT PRIMARY KEY,
    PatientID     INT NOT NULL,
    TestID        INT,
    Amount        DECIMAL(10, 2) NOT NULL,
    PaymentStatus ENUM('Unpaid', 'Paid') NOT NULL DEFAULT 'Unpaid',
    PaymentDate   DATE,
    FOREIGN KEY (PatientID) REFERENCES Users (UserID) ON DELETE CASCADE,
    FOREIGN KEY (TestID)    REFERENCES MedicalTests (TestID) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS BloodBank (
    BloodID        INT AUTO_INCREMENT PRIMARY KEY,
    BloodType      VARCHAR(5)     NOT NULL,
    UnitsAvailable INT            NOT NULL DEFAULT 0,
    CostPerUnit    DECIMAL(10, 2) NOT NULL
);
