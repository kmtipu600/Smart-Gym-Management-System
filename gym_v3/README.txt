FITX GYM — MEMBER PORTAL + STAFF BACK OFFICE
================================================
A PHP + MySQL (mysqli) project built around real gym operations:
membership plans, class bookings, personal trainer assignment, a
workout log with auto-calculated calories, a food/nutrition tracker,
gym floor check-in, payments, and body-progress tracking — plus a
genuinely separate staff back office for running the gym.

FOLDER LAYOUT
--------------
gym_v3/
 |- database.sql              -> full schema + sample data (14 tables)
 |- index.php, login.php, register.php, logout.php   -> member auth
 |- dashboard.php              -> member home: plan, trainer, calories,
 |                                 gym floor status
 |- schedule.php, bookings.php  -> browse & book weekly classes
 |- attendance.php               -> gym floor check-in / check-out
 |- workouts.php                  -> log exercises, auto-calculated calories
 |- nutrition.php                  -> log meals from a food library, track calories
 |- progress.php                    -> weight/body-fat log + trend chart
 |- plans.php                        -> membership plans, upgrade/switch
 |- trainers.php                      -> browse trainers, hire one as yours
 |- style.css, app.js                  -> shared design system + behavior
 |- includes/                           -> db.php, auth.php, navbar.php,
 |                                          head-assets.php, auth-hero.php,
 |                                          footer.php
 |- admin/                               -> SEPARATE staff back office
     |- login.php, register.php, logout.php  -> staff-only auth (own
     |                                            "staff" table & session)
     |- dashboard.php    -> revenue analytics, live gym stats
     |- members.php       -> searchable member directory
     |- trainers.php        -> manage trainer roster
     |- classes.php           -> manage the weekly class schedule
     |- foods.php               -> manage the food/nutrition library
     |- exercises.php             -> manage the exercise library
     |- includes/                   -> db.php, auth.php, sidebar.php, head-assets.php

HOW TO RUN (XAMPP / WAMP)
--------------------------
1. Copy the "gym_v3" folder into your htdocs directory
   (e.g. C:\xampp\htdocs\gym_v3 — rename to "gym" for a shorter URL).
2. Start Apache and MySQL from the XAMPP control panel.
3. Open http://localhost/phpmyadmin, click "Import", and select
   database.sql. This creates the "gym_management" database with
   14 tables and sample plans/trainers/classes/exercises/foods.
4. Visit http://localhost/gym_v3 -> click "Sign Up" -> pick a plan
   -> sign in. This is the MEMBER portal.
5. For the STAFF back office, go to http://localhost/gym_v3/admin/login.php
   (also linked at the bottom of every member page as "Staff Login").
   Click "Create a staff account" the first time to set one up, then
   sign in. This is a completely separate login system from members —
   it uses its own "staff" database table, not a flag on a member.

PHOTOGRAPHY
------------
Login, Sign Up, Dashboard, Trainers, Workout Log, and Nutrition each
have a real photo banner (free-license stock photos from Pexels,
hotlinked directly — no download needed, but internet access is
required for them to load). The purely functional pages (Schedule,
Bookings, Check In/Out, Progress, Membership Plans) were kept as a
plain heading with no banner, since a photo there added visual noise
without helping the task.

To swap a photo, find the `style="background-image:url('...')"` on
that page's `<div class="page-hero">` (or `<div class="auth-hero">`
in includes/auth-hero.php) and replace the URL with your own gym's
photos — ideally hosted locally, e.g. `assets/img/your-photo.jpg`,
once you have real photos of your gym to use for the demo.

WHY TWO SEPARATE PORTALS?
---------------------------
Real gym software separates the member-facing app from the back
office staff use to run the business. This project mirrors that:
- Different URL (/admin/ vs the site root)
- Different database table for login (staff vs members) — a staff
  account is not a member account with a permission bit flipped
- Different session key (staff_id vs member_id), so being logged in
  as one never grants access to the other
- Different visual theme (cool blue/graphite sidebar layout for staff,
  vs the ember/lime top-nav layout members see) so it's immediately
  obvious which system you're in

DATABASE DESIGN (14 TABLES)
------------------------------
membership_plans     -- Basic / Standard / Premium / VIP, price, duration
trainers               -- staff who run classes and take on personal clients
members                 -- gym members (member portal login), FK -> membership_plans
class_schedule            -- recurring weekly class slots, FK -> trainers
bookings                   -- a member books a schedule slot for a specific date
attendance                  -- gym floor check-in / check-out timestamps
payments                     -- one row per plan purchase/upgrade (revenue history)
progress_logs                  -- member weight / body-fat logs over time
trainer_assignments              -- a member's personal trainer (one Active at a time)
exercises                          -- exercise library (name, category, kcal/min)
workout_entries                      -- a member's logged exercise on a date
foods                                  -- food library (name, serving, kcal, macros)
diet_logs                                -- a member's logged meal on a date
staff                                      -- back-office login, separate from members

Relationships worth pointing out in your demo:
- members --< bookings >-- class_schedule (many-to-many via a
  junction table, further scoped by booking_date)
- members --< trainer_assignments >-- trainers (many-to-many over
  time, but only one row per member has status = 'Active')
- members --< workout_entries >-- exercises (each entry snapshots
  calories_burned at log time, so it doesn't change retroactively if
  an exercise's kcal/min rate is edited later — a real data-integrity
  consideration worth explaining to faculty)
- members --< diet_logs >-- foods (same snapshot pattern for
  calories_consumed)
- staff is intentionally NOT connected to members by a foreign key —
  it's a separate login system entirely

FEATURE WALKTHROUGH FOR YOUR DEMO
-------------------------------------
Member side:
1. Register, pick a plan -> a payments row is created automatically.
2. "Trainers" -> click "Choose as My Trainer" on one -> it now shows
   on your Dashboard. Pick a different one -> the old assignment is
   marked Ended and a new Active one is created (show this in
   phpMyAdmin: trainer_assignments).
3. "Class Schedule" -> book a class on a date matching its weekday.
4. "Workout Log" -> pick an exercise (e.g. Treadmill Running, 30 min)
   -> calories are calculated automatically from the exercise's
   kcal/min rate. Log two or three -> see them grouped by date.
5. "Nutrition" -> log a couple of meals from the food cards -> watch
   the "Calories Today" counter update, and the Dashboard's Net
   Calories stat reflect burned vs consumed.
6. "Progress Tracker" -> log two weight entries -> see the animated
   trend chart and the auto "overall change" summary.
7. "Check In/Out" -> check in, then out -> duration auto-computed.

Staff side (open a new browser tab/private window for this so you're
not logged out of the member account):
8. Go to /admin/login.php -> create a staff account -> sign in.
9. "Overview" -> point out the numbers counting up, and that this is
   a completely different login from the member you just used.
10. "Members" -> search for the member you just registered, show
    their assigned trainer appears here too.
11. "Food Library" / "Exercise Library" -> add a new item live -> go
    back to the member tab, refresh Nutrition/Workout Log, and show
    the new item is instantly available to members.

TALKING POINTS
--------------
- Normalization: plans, trainers, exercises, and foods are separate
  tables so a single update (e.g. a price or calorie rate change)
  propagates everywhere instead of being duplicated per row.
- Snapshotting calculated values (calories_burned, calories_consumed,
  amount) at the time of the transaction, rather than recalculating
  from current rates — a common real-world data integrity pattern.
- Prepared statements (bind_param) throughout -> SQL injection safety.
- password_hash()/password_verify() for both members AND staff.
- Constraints: FOREIGN KEY ... ON DELETE CASCADE, UNIQUE keys prevent
  duplicate bookings, duplicate member emails, duplicate usernames.
- Aggregates: SUM(), COUNT(), GROUP BY for the staff revenue report.
- True separation of concerns between the member-facing app and the
  internal staff tool — different auth, different theme, different URL.
- Front-end: no framework — CSS custom properties for theming, vanilla
  JS for interactivity (count-up numbers, animated bar chart, mobile
  nav, active-link highlighting) — easy to explain line by line.

POSSIBLE EXTENSIONS
--------------------
- Auto-expire memberships based on duration_days + join_date
- Waitlist when a class session is full
- Staff can mark bookings as "Attended" from the Class Schedule page
- A daily calorie goal per member, with progress toward it
- Email/SMS reminders for upcoming bookings
