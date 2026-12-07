-- ============================================
-- FitX Gym - Full Database Schema (Member Portal + Staff Back Office)
-- Import this file in phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS gym_management;
USE gym_management;

-- ---------------------------
-- Table: membership_plans
-- ---------------------------
CREATE TABLE membership_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plan_name VARCHAR(50) NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    duration_days INT NOT NULL,
    class_limit_per_week INT NOT NULL
);

-- ---------------------------
-- Table: trainers
-- ---------------------------
CREATE TABLE trainers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100)
);

-- ---------------------------
-- Table: members (also acts as user/auth table)
-- ---------------------------
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    gender ENUM('Male','Female','Other') NOT NULL,
    plan_id INT NOT NULL,
    join_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (plan_id) REFERENCES membership_plans(id)
);

-- ---------------------------
-- Table: class_schedule (recurring weekly slots)
-- ---------------------------
CREATE TABLE class_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(100) NOT NULL,
    trainer_id INT NOT NULL,
    day_of_week ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    capacity INT NOT NULL,
    FOREIGN KEY (trainer_id) REFERENCES trainers(id)
);

-- ---------------------------
-- Table: bookings (a member books a schedule slot on a specific date)
-- ---------------------------
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    schedule_id INT NOT NULL,
    booking_date DATE NOT NULL,
    status ENUM('Booked','Attended','Cancelled') NOT NULL DEFAULT 'Booked',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (schedule_id) REFERENCES class_schedule(id) ON DELETE CASCADE,
    UNIQUE KEY unique_booking (member_id, schedule_id, booking_date)
);

-- ---------------------------
-- Table: attendance (gym floor check-in / check-out, separate from classes)
-- ---------------------------
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    check_in DATETIME NOT NULL,
    check_out DATETIME NULL,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

-- ---------------------------
-- Table: payments (membership fee history)
-- ---------------------------
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    plan_id INT NOT NULL,
    amount DECIMAL(8,2) NOT NULL,
    payment_date DATE NOT NULL,
    method ENUM('Cash','Card','Mobile Banking') NOT NULL DEFAULT 'Cash',
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES membership_plans(id)
);

-- ---------------------------
-- Table: progress_logs (body measurements over time)
-- ---------------------------
CREATE TABLE progress_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    log_date DATE NOT NULL,
    weight_kg DECIMAL(5,2) NOT NULL,
    body_fat_percent DECIMAL(4,1),
    notes VARCHAR(255),
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

-- ---------------------------
-- Table: staff (separate login/table for the admin back office —
-- intentionally NOT the same as members, so the staff portal is a
-- truly separate system, not just a flag on a member account)
-- ---------------------------
CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('Admin','Manager') NOT NULL DEFAULT 'Manager',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------
-- Table: trainer_assignments (a member can hire/select a personal trainer;
-- only one Active assignment per member at a time)
-- ---------------------------
CREATE TABLE trainer_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    trainer_id INT NOT NULL,
    assigned_date DATE NOT NULL,
    ended_date DATE NULL,
    status ENUM('Active','Ended') NOT NULL DEFAULT 'Active',
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON DELETE CASCADE
);

-- ---------------------------
-- Table: exercises (exercise library, used for workout logging)
-- ---------------------------
CREATE TABLE exercises (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exercise_name VARCHAR(100) NOT NULL,
    category ENUM('Strength','Cardio','Flexibility','HIIT') NOT NULL,
    target_muscle VARCHAR(60),
    calories_per_min DECIMAL(4,1) NOT NULL
);

-- ---------------------------
-- Table: workout_entries (a member logs an exercise performed on a date;
-- calories_burned is stored at log time so historical totals stay
-- accurate even if the exercise's calorie rate is edited later)
-- ---------------------------
CREATE TABLE workout_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    exercise_id INT NOT NULL,
    log_date DATE NOT NULL,
    sets INT,
    reps INT,
    duration_mins INT NOT NULL,
    calories_burned DECIMAL(6,1) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (exercise_id) REFERENCES exercises(id)
);

-- ---------------------------
-- Table: foods (food library with calories per serving, used for
-- diet/nutrition logging)
-- ---------------------------
CREATE TABLE foods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_name VARCHAR(100) NOT NULL,
    serving_size VARCHAR(50) NOT NULL,
    calories_per_serving DECIMAL(6,1) NOT NULL,
    protein_g DECIMAL(5,1),
    carbs_g DECIMAL(5,1),
    fat_g DECIMAL(5,1)
);

-- ---------------------------
-- Table: diet_logs (a member logs a food eaten; calories_consumed is
-- stored at log time for the same reason as workout_entries)
-- ---------------------------
CREATE TABLE diet_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    food_id INT NOT NULL,
    log_date DATE NOT NULL,
    meal_type ENUM('Breakfast','Lunch','Dinner','Snack') NOT NULL,
    quantity DECIMAL(4,1) NOT NULL DEFAULT 1,
    calories_consumed DECIMAL(6,1) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES foods(id)
);

-- ---------------------------
-- Sample data
-- ---------------------------
INSERT INTO membership_plans (plan_name, price, duration_days, class_limit_per_week) VALUES
('Basic',    1500.00, 30, 2),
('Standard', 2500.00, 30, 5),
('Premium',  4000.00, 30, 10),
('VIP',      6000.00, 30, 999);

INSERT INTO trainers (full_name, specialization, phone, email) VALUES
('Coach Rafiqul Islam', 'Strength & Conditioning', '01700000001', 'rafiqul@gym.local'),
('Coach Nasrin Akter',  'Yoga & Flexibility',      '01700000002', 'nasrin@gym.local'),
('Coach Kamrul Hasan',  'CrossFit & HIIT',         '01700000003', 'kamrul@gym.local'),
('Coach Sadia Rahman',  'Cardio & Dance Fitness',  '01700000004', 'sadia@gym.local');

INSERT INTO class_schedule (class_name, trainer_id, day_of_week, start_time, end_time, capacity) VALUES
('CrossFit Bootcamp',     3, 'Monday',    '07:00:00', '07:50:00', 15),
('Power Yoga',            2, 'Monday',    '18:00:00', '19:00:00', 20),
('Weight Training Basics',1, 'Tuesday',   '17:00:00', '18:00:00', 12),
('Zumba Dance Fitness',   4, 'Wednesday', '19:00:00', '19:45:00', 25),
('CrossFit Bootcamp',     3, 'Thursday',  '07:00:00', '07:50:00', 15),
('Core Pilates',          2, 'Friday',    '18:00:00', '19:00:00', 18),
('Spin Cycling Class',    4, 'Saturday',  '09:00:00', '09:40:00', 20),
('Weight Training Basics',1, 'Sunday',    '10:00:00', '11:00:00', 12);

INSERT INTO exercises (exercise_name, category, target_muscle, calories_per_min) VALUES
('Barbell Squat',        'Strength',    'Legs',        8.0),
('Bench Press',          'Strength',    'Chest',       6.5),
('Deadlift',             'Strength',    'Back/Legs',   9.0),
('Pull-Ups',             'Strength',    'Back',        7.5),
('Shoulder Press',       'Strength',    'Shoulders',   6.0),
('Treadmill Running',    'Cardio',      'Full Body',   11.0),
('Stationary Cycling',   'Cardio',      'Legs',        9.5),
('Jump Rope',            'HIIT',        'Full Body',   12.5),
('Burpees',              'HIIT',        'Full Body',   13.0),
('Plank',                'Strength',    'Core',        4.0),
('Yoga Flow',            'Flexibility', 'Full Body',   3.5),
('Rowing Machine',       'Cardio',      'Full Body',   10.0);

INSERT INTO foods (food_name, serving_size, calories_per_serving, protein_g, carbs_g, fat_g) VALUES
('Steamed Rice',            '1 cup (150g)',      205, 4.3, 45.0, 0.4),
('Grilled Chicken Breast',  '100g',              165, 31.0, 0.0, 3.6),
('Boiled Egg',               '1 piece',           78,  6.3, 0.6, 5.3),
('Roti (Flatbread)',         '1 piece',           120, 3.1, 18.0, 3.7),
('Lentil Dal',                '1 cup (200g)',     180, 12.0, 27.0, 3.0),
('Beef Curry',                '100g',             250, 20.0, 4.0, 17.0),
('Fish Curry (Rui)',          '100g',             160, 18.0, 3.0, 8.0),
('Banana',                     '1 medium',        105, 1.3, 27.0, 0.4),
('Apple',                       '1 medium',       95,  0.5, 25.0, 0.3),
('Mixed Vegetable Curry',        '1 cup',         140, 4.0, 18.0, 6.0),
('Whole Milk',                    '1 glass (250ml)',150, 8.0, 12.0, 8.0),
('Yogurt (Plain)',                 '1 cup (200g)',150, 8.5, 11.0, 8.0),
('Grilled Fish (Tilapia)',          '100g',       128, 26.0, 0.0, 2.7),
('Peanuts',                          '30g',       170, 7.0, 5.0, 14.0),
('Potato Curry (Aloo Bhaji)',        '1 cup',     190, 3.0, 30.0, 6.5),
('Chicken Biryani',                    '1 plate', 450, 22.0, 55.0, 15.0),
('Samosa',                               '1 piece',132, 3.0, 15.0, 7.0),
('Green Salad',                           '1 bowl',45, 2.0, 8.0, 0.5),
('Protein Shake (Whey)',                   '1 scoop',120, 24.0, 3.0, 1.5),
('Orange Juice',                            '1 glass (250ml)',110, 1.7, 26.0, 0.5);

