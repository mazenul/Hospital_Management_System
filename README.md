# Hospital Management System

A web application for everyday hospital tasks: finding doctors, booking appointments, ordering medical tests, paying bills and managing a blood bank. Built with PHP and MySQL as a group project for CSE 311 (Database Management System).

![Home page](docs/images/home.png)

## Features

| Role | What they can do |
| --- | --- |
| Visitor | See doctors, medical tests and prices, and the blood bank. Buy or donate blood. Sign up |
| Patient | Book appointments, add medical tests, see medical history, pay bills |
| Doctor | See personal details and appointments, clear all appointments |
| Admin | Manage doctors, patients, the blood bank and medical tests |

![Patient dashboard](docs/images/patient-dashboard.png)

## Requirements

- PHP 8.0 or newer with the `mysqli` extension
- MySQL or MariaDB

[XAMPP](https://www.apachefriends.org/) includes everything.

## Setup

1. Put this folder in your web root (`htdocs` in XAMPP) and start Apache and MySQL.
2. Import `database/schema.sql` in phpMyAdmin. This creates the `hospital` database.
3. Optional: import `database/sample_data.sql`. It adds two doctors and one patient (`dr.rahman`, `dr.hasan`, `patient1`), all with the password `change-me`.
4. Open `http://localhost/Hospital_Management_System/`.

The database settings default to a standard XAMPP installation (user `root`, no password). To change them, set `DB_HOST`, `DB_USER`, `DB_PASSWORD` and `DB_NAME`.

### Create an administrator

Sign up as a patient, then change the role in the database:

```sql
UPDATE Users SET Role = 'Admin' WHERE Username = 'your-username';
```

## Project structure

```
├── index.html      Home page
├── pages/          Sign in, sign up and emergency contacts
├── php/            Application pages and actions
│   ├── connect.php    Database connection and query helper
│   └── layout.php     Shared header, footer and access checks
├── assets/         Stylesheet and images
└── database/       Schema and sample data
```

## Database

```mermaid
erDiagram
    Users ||--o{ Appointments : "doctor or patient"
    Users ||--o{ PatientMedicalHistory : has
    Users ||--o{ Bills : receives
    MedicalTests ||--o{ PatientMedicalHistory : "is recorded in"
    MedicalTests ||--o{ Bills : "is charged in"
    BloodBank {
        int BloodID PK
        string BloodType
        int UnitsAvailable
        decimal CostPerUnit
    }
```

## Known limitations

This is a student project. Do not use it with real patient data.

- Passwords are stored as MD5 hashes, which are not safe by today's standards. `password_hash()` should replace them.
- Forms have no CSRF protection.
- Payment only marks a bill as paid. No money is moved.
- The blood bank accepts orders without signing in, and does not check that enough units are left.

## Image credits

Photos by Ani Kolleshi (Unsplash), Olly (Pexels) and Pixabay (Pexels).

## Changes

See [CHANGELOG.md](CHANGELOG.md) for what changed and why.
