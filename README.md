# SlotFlow — B1 Appointment Booking System

A simple, full-stack appointment booking web application built for the **Web Design and Internet Programming** course (Topic B1).

**Author:** Metehan Salih Toprak  
**Repository:** `tpu-ims-web-2026/b1-appointments`

---

## Features

- **User Authentication:** Register (with optional profile photo upload up to 1 MB) and login with secure session management.
- **Service Listing & Search:** Browse available services and filter them using the search bar.
- **Appointment Booking & Conflict Prevention (Signature Feature):** Users can book appointments by selecting a service, date, and time. The system prevents double-booking / overlapping slots for the same service, date, and time.
- **My Appointments:** Authenticated users can view and delete their own appointments.
- **Admin Panel:** Administrators can view all appointments, update statuses (`pending`, `confirmed`, `cancelled`), and delete records.

---

## Tech Stack

- **Backend:** Plain PHP (PDO)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, Vanilla JavaScript

---

## Local Setup Instructions

1. Start **Apache** and **MySQL** in **XAMPP**.
2. Open `http://localhost/phpmyadmin` and create a database named `b1_appointments` with collation `utf8mb4_unicode_ci`.
3. Import `database.sql` into `b1_appointments`.
4. Open a terminal inside the project folder and run:
   ```bash
   php -S localhost:8000
