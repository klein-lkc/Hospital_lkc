# Lendzondo Hospital — Appointment Management System

A simple web application for registering, viewing, and managing hospital patient appointments.

| **Student** | LENDZONDZO KLEIN |
| **Registration No.** | 27226 |
| **Project Type** | Web Design Final Exam Project |


##  Table of Contents

- [Features](#-features)
- [Technologies](#-technologies)
- [Project Structure](#-project-structure)
- [Requirements](#-requirements)
- [Setup](#-setup)
- [Database Schema](#-database-schema)
- [How to Use](#-how-to-use)
- [Departments](#-departments)
- [Author](#-author)


##  Features

- **Home page** — Quick access to main actions
- **Add appointment** — Register a new patient appointment (name, phone, gender, age, department, doctor, date, time, symptoms)
- **Save appointment** — Validate and store records in MySQL (default status: `Pending`)
- **View appointments** — List all appointments (newest first)
- **Filter & search** — Filter by department or search by patient name, phone, doctor, or symptoms
- **Update status** — Change status to `Pending`, `Approved`, `Cancelled`, or `Completed`


##  Technologies

| Layer      | Technology                          |
|------------|-------------------------------------|
| Frontend   | HTML5, CSS3                         |
| Backend    | PHP (mysqli)                        |
| Database   | MySQL                               |
| Server     | Apache (XAMPP / WAMP or similar)    |

##  Project Structure

27226_lendzondo_hospital/
├── index.php                 # Home page
├── add_appointment.php       # Appointment registration form
├── save_appointment.php      # Insert appointment into database
├── view_appointments.php     # List, filter, and search appointments
├── update_status.php         # Update appointment status
├── db.php                    # Database connection & student constants
├── style.css                 # Stylesheet
├── database_hospital.sql     # Database & table creation script
└── README.md                 # This file

##  Requirements

- PHP 7.4 or higher
- MySQL / MariaDB
- Apache web server (e.g. XAMPP, WAMP, Laragon)

##  Setup

### 1. Place the project

Copy the project folder into your web server root, for example:

- **XAMPP:** `C:\xampp\htdocs\27226_lendzondo_hospital`
- **WAMP:** `C:\wamp64\www\27226_lendzondo_hospital`

### 2. Create the database

1. Start MySQL from your local server control panel.
2. Open phpMyAdmin (or the MySQL CLI).
3. Import `database_hospital.sql`, **or** run its contents manually.

This creates:

- Database: `27226_LENDZONDZO_KLEIN_hospital`
- Table: `appointments`

### 3. Configure the connection

Edit `db.php` if your MySQL settings differ from the defaults:

```php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "27226_LENDZONDZO_KLEIN_hospital";
$db_port = 3307;   // Change if your MySQL port is 3306
```

### 4. Run the application

Open in your browser:

```
http://localhost/27226_lendzondo_hospital/index.php
```

> Adjust the path if your folder name or virtual host is different.

---

##  Database Schema

**Table:** `appointments`

| Column               | Type         | Description                                |
|-----------------------|--------------|---------------------------------------------|
| `id`                  | INT (PK)     | Auto-increment primary key                  |
| `patient_name`        | VARCHAR(150) | Patient full name                           |
| `phone_number`        | VARCHAR(30)  | Contact phone number                        |
| `gender`              | VARCHAR(20)  | Male / Female / Other                       |
| `age`                 | INT          | Patient age                                 |
| `department`          | VARCHAR(100) | Hospital department                         |
| `doctor_name`         | VARCHAR(150) | Assigned doctor                             |
| `appointment_date`    | DATE         | Appointment date                            |
| `appointment_time`    | TIME         | Appointment time                            |
| `symptoms`            | TEXT         | Symptoms / reason for visit                 |
| `status`              | VARCHAR(30)  | Pending / Approved / Cancelled / Completed  |
| `student_identifier`  | VARCHAR(100) | Student ID (`27226_LENDZONDZO_KLEIN`)       |
| `created_at`          | TIMESTAMP    | Record creation time                        |

---

##  How to Use

1. Open **Home** and choose **Add Appointment** or **View Appointments**.
2. On **Add Appointment**, fill in all required fields and submit.
3. On **View Appointments**, browse records, filter by department, or search.
4. Use the status dropdown on each row and click **Update** to change the status.

---

##  Departments

General Medicine · Pediatrics · Cardiology · Dermatology · Gynecology · Ophthalmology · Emergency

---

##  Author

**LENDZONDZO KLEIN CHRIST** — Registration No. **27226**
Web Design Final Exam Project
