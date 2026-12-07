# FitX Gym - Smart Gym Management System

A web-based Gym Management System developed for our Database Management Systems (DBMS) Lab project. The goal of this project is to digitize daily gym operations like member registration, floor check-in/out, class scheduling, workout tracking, and diet logging using a relational database.

## Features

- **Member Portal:** Members can register, log in, and view their active membership plan, trainer info, and daily calorie summary on the dashboard.
- **Membership & Payments:** Users can switch or upgrade plans (Basic, Standard, Premium, VIP), and the system automatically records the payment history.
- **Check-In / Check-Out System:** Tracks gym floor visits and calculates total workout duration in minutes.
- **Class Booking:** Members can view weekly group classes, check trainer schedules, and book or cancel slots.
- **Workout & Diet Tracker:** Built-in exercise and food libraries allow members to log daily workouts (calories burned) and meals (calories consumed with macros).
- **Progress Logs:** Keeps a record of body weight and body fat percentage over time.
- **Staff / Admin Panel:** Separate login system for gym managers and admins to manage members, trainers, and schedules.

## Technologies Used

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP (MySQLi with prepared statements)
- **Database:** MySQL (`gym_management`)
- **Local Server:** XAMPP

## Database Overview

The `gym_management` database contains **14 tables**:
- `members`, `membership_plans`, `payments`, `attendance`
- `trainers`, `trainer_assignments`, `class_schedule`, `bookings`
- `exercises`, `workout_entries`, `foods`, `diet_logs`
- `progress_logs`, `staff`

*(The complete `.sql` file with sample data is included in this repository.)*

## Setup Instructions

1. Download or clone this repository and put the project folder inside your XAMPP `htdocs` folder (e.g., `C:\xampp\htdocs\fitx-gym`).
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Go to `http://localhost/phpmyadmin` in your browser.
4. Click on **Import**, select the `.sql` file from the project folder, and click **Go**. It will create the `gym_management` database and insert all sample data automatically.
5. Check `includes/db.php` to make sure the database credentials match your local setup (default: `root` with no password).
6. Open `http://localhost/fitx-gym/` in your browser to run the project.

## Submitted By

- **Name: kyser Mahamod Tipu
- **ID: 0222420005101139
- **Course: Database Management Systems (DBMS)
