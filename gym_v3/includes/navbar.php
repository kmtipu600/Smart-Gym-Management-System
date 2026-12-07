<div class="navbar">
    <a href="dashboard.php" class="brand">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="1" y="9" width="3" height="6" fill="#EDE7DE"/>
            <rect x="5" y="7" width="2.4" height="10" fill="#EDE7DE"/>
            <rect x="7.4" y="10.6" width="9.2" height="2.8" fill="#FF4D2E"/>
            <rect x="16.6" y="7" width="2.4" height="10" fill="#EDE7DE"/>
            <rect x="20" y="9" width="3" height="6" fill="#EDE7DE"/>
        </svg>
        Fit<span>X</span> Gym
    </a>

    <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">&#9776;</button>

    <nav class="nav-links">
        <a href="dashboard.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M4 13h6V4H4v9zm0 7h6v-5H4v5zm10 0h6V11h-6v9zm0-16v5h6V4h-6z" fill="currentColor"/></svg>Dashboard</a>
        <a href="schedule.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M7 2v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7zM5 9h14v11H5V9z" fill="currentColor"/></svg>Schedule</a>
        <a href="bookings.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M9 16.2l-3.5-3.5L4 14.2 9 19.2 20 8.2l-1.5-1.5z" fill="currentColor"/></svg>Bookings</a>
        <a href="attendance.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 10.6l4 2.4-.8 1.3-4.2-2.6V6h1v6.6z" fill="currentColor"/></svg>Check In</a>
        <a href="workouts.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M2 11h2v2H2v-2zm3-3h2v8H5V8zm3-2h2v12H8V6zm3 1h2v10h-2V7zm3-3h2v16h-2V4zm3 5h2v6h-2V9zm3-1h2v8h-2V8z" fill="currentColor"/></svg>Workouts</a>
        <a href="nutrition.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M11 3a8 8 0 0 0-8 8c0 4 3 8 8 10 5-2 8-6 8-10a8 8 0 0 0-8-8zm0 3.5A1.5 1.5 0 1 1 11 10a1.5 1.5 0 0 1 0-3.5z" fill="currentColor"/></svg>Nutrition</a>
        <a href="progress.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M3 17l5-5 4 4 8-9 1.5 1.3L12 19l-4-4-4 4z" fill="currentColor"/></svg>Progress</a>
        <a href="plans.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M12 1l3 6 7 1-5 5 1.5 7L12 17l-6.5 3L7 13 2 8l7-1z" fill="currentColor"/></svg>Membership</a>
        <a href="trainers.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-4.4 0-8 2.2-8 5v2h16v-2c0-2.8-3.6-5-8-5z" fill="currentColor"/></svg>Trainers</a>
    </nav>

    <div class="nav-user">
        <div class="nav-avatar"><?php echo strtoupper(substr($_SESSION['member_name'], 0, 1)); ?></div>
        <span class="nav-user-name"><?php echo htmlspecialchars($_SESSION['member_name']); ?></span>
        <a href="logout.php" class="nav-logout" title="Logout">
            <svg viewBox="0 0 24 24" width="16" height="16"><path d="M10 17v-2H3v-6h7V7l5 5-5 5zM10 3h9v18h-9v-2h7V5h-7V3z" fill="currentColor"/></svg>
        </a>
    </div>
</div>
