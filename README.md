# 🏥 Hospital Management System (HMS)

## 📘 Overview
The **Hospital Management System (HMS)** is a PHP and MySQL-based web application designed to efficiently manage hospital operations.  
It allows administrators to manage **patients, doctors, visits, and billing** — all in one place.

This project demonstrates backend database integration, triggers, and stored procedures using **MySQL**, along with a simple yet functional **PHP front-end**.

---

## ⚙️ Features
- 👩‍⚕️ Add and manage **Patients**  
- 🧑‍⚕️ Add and manage **Doctors**  
- 📋 Record **Patient Visits** and treatment details  
- 💳 Generate and manage **Bills**  
- 🔁 **Automatic Discharge Trigger** when payment is marked as "Paid"  
- 📊 Generate **Appointment & Billing Reports**  
- 🧮 Stored Procedure for **Bill Calculation**  
- 🌐 MySQL integrated with PHP (XAMPP / DBeaver)

---

## 🗃️ Database Structure (MySQL)
**Database:** `hospitaldb`

### Tables:
- **patients** – stores patient details  
- **doctors** – stores doctor details  
- **visits** – tracks patient visits and doctor appointments  
- **bills** – records billing information  

### Stored Procedure:
```sql
CALL calculate_bill(1);
