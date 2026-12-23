-- Optional sample data for trying the application locally. All people are fictional.
USE hospital;

INSERT INTO Users (Username, Password, Role, FirstName, LastName, DOB, Gender, Address, Phone, Email, Specialty) VALUES
    ('dr.rahman', MD5('change-me'), 'Doctor',  'Anika',  'Rahman', '1984-03-12', 'Female', 'Dhaka', '000-0001', 'anika@example.com',  'Cardiology'),
    ('dr.hasan',  MD5('change-me'), 'Doctor',  'Tariq',  'Hasan',  '1979-08-25', 'Male',   'Dhaka', '000-0002', 'tariq@example.com',  'Pediatrics'),
    ('patient1',  MD5('change-me'), 'Patient', 'Nadia',  'Karim',  '1996-11-02', 'Female', 'Dhaka', '000-0003', 'nadia@example.com',  '');

INSERT INTO MedicalTests (TestName, TestPrice) VALUES
    ('Complete Blood Count', 400.00),
    ('Chest X-Ray', 700.00),
    ('ECG', 500.00);

INSERT INTO BloodBank (BloodType, UnitsAvailable, CostPerUnit) VALUES
    ('A+', 12, 1000.00),
    ('O+', 20, 1000.00),
    ('B+', 9, 1000.00),
    ('AB+', 4, 1200.00);
