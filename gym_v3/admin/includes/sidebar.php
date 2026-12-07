<div class="staff-sidebar">
    <a href="dashboard.php" class="brand">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="1" y="9" width="3" height="6" fill="#EDE7DE"/>
            <rect x="5" y="7" width="2.4" height="10" fill="#EDE7DE"/>
            <rect x="7.4" y="10.6" width="9.2" height="2.8" fill="#4C8DFF"/>
            <rect x="16.6" y="7" width="2.4" height="10" fill="#EDE7DE"/>
            <rect x="20" y="9" width="3" height="6" fill="#EDE7DE"/>
        </svg>
        Fit<span>X</span> Staff
    </a>
    <div class="tag">Back Office</div>

    <nav>
        <a href="dashboard.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M4 13h6V4H4v9zm0 7h6v-5H4v5zm10 0h6V11h-6v9zm0-16v5h6V4h-6z" fill="currentColor"/></svg>Overview</a>
        <a href="members.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-4.4 0-8 2.2-8 5v2h16v-2c0-2.8-3.6-5-8-5z" fill="currentColor"/></svg>Members</a>
        <a href="trainers.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M9 16.2l-3.5-3.5L4 14.2 9 19.2 20 8.2l-1.5-1.5z" fill="currentColor"/></svg>Trainers</a>
        <a href="classes.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M7 2v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7zM5 9h14v11H5V9z" fill="currentColor"/></svg>Class Schedule</a>
        <a href="foods.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M11 3a8 8 0 0 0-8 8c0 4 3 8 8 10 5-2 8-6 8-10a8 8 0 0 0-8-8z" fill="currentColor"/></svg>Food Library</a>
        <a href="exercises.php"><svg class="nav-ic" viewBox="0 0 24 24"><path d="M2 11h2v2H2v-2zm3-3h2v8H5V8zm3-2h2v12H8V6zm3 1h2v10h-2V7zm3-3h2v16h-2V4zm3 5h2v6h-2V9zm3-1h2v8h-2V8z" fill="currentColor"/></svg>Exercise Library</a>
    </nav>

    <div class="staff-user">
        <strong><?php echo htmlspecialchars($_SESSION['staff_name']); ?></strong>
        <?php echo htmlspecialchars($_SESSION['staff_role']); ?> &middot; <a href="logout.php">Logout</a>
    </div>
</div>
