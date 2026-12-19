<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Health Clinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        min-height: 100vh;
        background: #f4f6f9;
    }

    .dashboard-container {
        display: flex;
    }

    /* Sidebar Styles */
    .sidebar {
        width: 250px;
        background: #2c3e50;
        min-height: 100vh;
        color: white;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .sidebar-header {
        padding: 20px 0;
        text-align: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-header h2 {
        font-size: 24px;
        margin-bottom: 10px;
    }

    .user-info {
        display: flex;
        align-items: center;
        padding: 20px 0;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #34495e;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
    }

    .user-details h4 {
        font-size: 16px;
        margin-bottom: 5px;
    }

    .user-details p {
        font-size: 12px;
        color: #95a5a6;
    }

    .menu-items {
        margin-top: 20px;
    }

    .menu-item {
        padding: 15px;
        display: flex;
        align-items: center;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .menu-item:hover,
    .menu-item.active {
        background: #34495e;
    }

    .tab-panel {
        display: none;
    }

    .tab-panel.active {
        display: block;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .data-table th,
    .data-table td {
        text-align: left;
        padding: 12px 10px;
        border-bottom: 1px solid #ecf0f1;
        font-size: 14px;
    }

    .data-table th {
        color: #7f8c8d;
        font-weight: 600;
    }

    .status-pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-ok {
        background: #e8f8f5;
        color: #1abc9c;
    }

    .status-warn {
        background: #fef9e7;
        color: #f39c12;
    }

    .notif-dropdown {
        position: absolute;
        top: 32px;
        right: 0;
        width: 260px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        padding: 12px;
        display: none;
        z-index: 100;
    }

    .notif-dropdown.open {
        display: block;
    }

    .notif-dropdown h5 {
        font-size: 13px;
        margin-bottom: 8px;
        color: #2c3e50;
    }

    .notif-dropdown p {
        font-size: 12px;
        color: #7f8c8d;
        padding: 6px 0;
        border-top: 1px solid #ecf0f1;
    }

    .menu-item i {
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }

    /* Main Content Styles */
    .main-content {
        flex: 1;
        padding: 20px;
    }

    .top-bar {
        background: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .search-bar {
        display: flex;
        align-items: center;
        background: #f8f9fa;
        padding: 8px 15px;
        border-radius: 5px;
    }

    .search-bar input {
        border: none;
        background: none;
        margin-left: 10px;
        outline: none;
    }

    .top-bar-actions {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .notification-icon {
        position: relative;
        cursor: pointer;
    }

    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #e74c3c;
        color: white;
        font-size: 10px;
        padding: 2px 5px;
        border-radius: 10px;
    }

    /* Dashboard Cards */
    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .card-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .patients-icon {
        background: #3498db;
    }

    .appointments-icon {
        background: #2ecc71;
    }

    .revenue-icon {
        background: #f1c40f;
    }

    .staff-icon {
        background: #9b59b6;
    }

    .card-title {
        font-size: 14px;
        color: #7f8c8d;
    }

    .card-value {
        font-size: 24px;
        font-weight: 600;
        margin: 10px 0;
    }

    .card-change {
        font-size: 12px;
        color: #2ecc71;
    }

    /* Recent Activity */
    .recent-activity {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .activity-list {
        list-style: none;
    }

    .activity-item {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #ecf0f1;
    }

    .activity-icon {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: white;
    }

    .activity-details h4 {
        font-size: 14px;
        margin-bottom: 5px;
    }

    .activity-details p {
        font-size: 12px;
        color: #95a5a6;
    }

    .activity-time {
        margin-left: auto;
        font-size: 12px;
        color: #95a5a6;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .dashboard-container {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            min-height: auto;
        }

        .dashboard-cards {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Health Clinic</h2>
            </div>
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-details">
                    <h4><?php echo htmlspecialchars($_SESSION['username']); ?></h4>
                    <p>Administrator</p>
                </div>
            </div>
            <div class="menu-items">
                <a href="#dashboard" class="menu-item active" data-section="dashboard">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
                <a href="#patients" class="menu-item" data-section="patients">
                    <i class="fas fa-user-injured"></i>
                    Patients
                </a>
                <a href="#appointments" class="menu-item" data-section="appointments">
                    <i class="fas fa-calendar-check"></i>
                    Appointments
                </a>
                <a href="#doctors" class="menu-item" data-section="doctors">
                    <i class="fas fa-user-md"></i>
                    Doctors
                </a>
                <a href="#medicines" class="menu-item" data-section="medicines">
                    <i class="fas fa-pills"></i>
                    Medicines
                </a>
                <a href="#reports" class="menu-item" data-section="reports">
                    <i class="fas fa-file-medical"></i>
                    Reports
                </a>
                <a href="#settings" class="menu-item" data-section="settings">
                    <i class="fas fa-cog"></i>
                    Settings
                </a>
                <a href="logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search...">
                </div>
                <div class="top-bar-actions">
                    <div class="notification-icon" data-dropdown="notifMenu">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                        <div class="notif-dropdown" id="notifMenu">
                            <h5>Notifications</h5>
                            <p>New patient registered: John Doe</p>
                            <p>Appointment confirmed with Dr. Smith</p>
                            <p>Lab report #12345 ready for review</p>
                        </div>
                    </div>
                    <div class="notification-icon" data-dropdown="msgMenu">
                        <i class="fas fa-envelope"></i>
                        <span class="notification-badge">2</span>
                        <div class="notif-dropdown" id="msgMenu">
                            <h5>Messages</h5>
                            <p>Dr. Elena: Schedule updated for tomorrow</p>
                            <p>Pharmacy: Paracetamol stock restocked</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-panel active" id="section-dashboard">
            <!-- Dashboard Cards -->
            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon patients-icon">
                            <i class="fas fa-user-injured"></i>
                        </div>
                    </div>
                    <div class="card-title">Total Patients</div>
                    <div class="card-value">1,234</div>
                    <div class="card-change">
                        <i class="fas fa-arrow-up"></i> 12.5% increase
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-icon appointments-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                    <div class="card-title">Appointments</div>
                    <div class="card-value">42</div>
                    <div class="card-change">
                        <i class="fas fa-arrow-up"></i> 8.2% increase
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-icon revenue-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <div class="card-title">Revenue</div>
                    <div class="card-value">$12,345</div>
                    <div class="card-change">
                        <i class="fas fa-arrow-up"></i> 15.7% increase
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-icon staff-icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                    </div>
                    <div class="card-title">Staff Members</div>
                    <div class="card-value">48</div>
                    <div class="card-change">
                        <i class="fas fa-arrow-up"></i> 5.3% increase
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="recent-activity">
                <div class="activity-header">
                    <h3>Recent Activity</h3>
                    <a href="#appointments" class="view-all-link" data-goto="appointments" style="color: #3498db; text-decoration: none;">View All</a>
                </div>
                <ul class="activity-list">
                    <li class="activity-item">
                        <div class="activity-icon" style="background: #3498db;">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-details">
                            <h4>New Patient Registration</h4>
                            <p>John Doe registered as a new patient</p>
                        </div>
                        <span class="activity-time">2 minutes ago</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon" style="background: #2ecc71;">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="activity-details">
                            <h4>Appointment Scheduled</h4>
                            <p>Dr. Smith - Dental Checkup</p>
                        </div>
                        <span class="activity-time">1 hour ago</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon" style="background: #e74c3c;">
                            <i class="fas fa-file-medical"></i>
                        </div>
                        <div class="activity-details">
                            <h4>Medical Report Updated</h4>
                            <p>Lab results updated for Patient ID #12345</p>
                        </div>
                        <span class="activity-time">3 hours ago</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon" style="background: #f1c40f;">
                            <i class="fas fa-pills"></i>
                        </div>
                        <div class="activity-details">
                            <h4>Medication Prescribed</h4>
                            <p>New prescription added for Jane Smith</p>
                        </div>
                        <span class="activity-time">5 hours ago</span>
                    </li>
                </ul>
            </div>
            </div>

            <div class="tab-panel" id="section-patients">
                <div class="card">
                    <h3>Patients Directory</h3>
                    <table class="data-table searchable-table">
                        <thead><tr><th>Patient ID</th><th>Name</th><th>Age</th><th>Visit Type</th><th>Status</th></tr></thead>
                        <tbody>
                            <tr><td>#P-1001</td><td>John Doe</td><td>34</td><td>General Checkup</td><td><span class="status-pill status-ok">Active</span></td></tr>
                            <tr><td>#P-1002</td><td>Jane Smith</td><td>28</td><td>Dental Care</td><td><span class="status-pill status-ok">Active</span></td></tr>
                            <tr><td>#P-1003</td><td>Budi Santoso</td><td>45</td><td>Cardiology</td><td><span class="status-pill status-warn">Follow-up</span></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-panel" id="section-appointments">
                <div class="card">
                    <h3>Appointments Schedule</h3>
                    <table class="data-table searchable-table">
                        <thead><tr><th>Time</th><th>Patient</th><th>Doctor</th><th>Department</th><th>Status</th></tr></thead>
                        <tbody>
                            <tr><td>09:00 AM</td><td>John Doe</td><td>Dr. Smith</td><td>Dental</td><td><span class="status-pill status-ok">Confirmed</span></td></tr>
                            <tr><td>10:30 AM</td><td>Jane Smith</td><td>Dr. Elena</td><td>General</td><td><span class="status-pill status-ok">Confirmed</span></td></tr>
                            <tr><td>01:00 PM</td><td>Budi Santoso</td><td>Dr. Ardi</td><td>Cardiology</td><td><span class="status-pill status-warn">Pending</span></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-panel" id="section-doctors">
                <div class="card">
                    <h3>Doctors On Duty</h3>
                    <table class="data-table searchable-table">
                        <thead><tr><th>Doctor</th><th>Specialty</th><th>Schedule</th><th>Availability</th></tr></thead>
                        <tbody>
                            <tr><td>Dr. Smith</td><td>Dentist</td><td>Mon - Fri (08:00 - 15:00)</td><td><span class="status-pill status-ok">Available</span></td></tr>
                            <tr><td>Dr. Elena</td><td>General Physician</td><td>Mon - Sat (09:00 - 17:00)</td><td><span class="status-pill status-ok">Available</span></td></tr>
                            <tr><td>Dr. Ardi</td><td>Cardiologist</td><td>Tue - Thu (10:00 - 16:00)</td><td><span class="status-pill status-warn">In Consultation</span></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-panel" id="section-medicines">
                <div class="card">
                    <h3>Medicines Inventory</h3>
                    <table class="data-table searchable-table">
                        <thead><tr><th>Medicine</th><th>Category</th><th>Stock</th><th>Status</th></tr></thead>
                        <tbody>
                            <tr><td>Paracetamol 500mg</td><td>Analgesic</td><td>320 strips</td><td><span class="status-pill status-ok">In Stock</span></td></tr>
                            <tr><td>Amoxicillin 500mg</td><td>Antibiotic</td><td>140 strips</td><td><span class="status-pill status-ok">In Stock</span></td></tr>
                            <tr><td>Vitamin C 1000mg</td><td>Supplement</td><td>25 bottles</td><td><span class="status-pill status-warn">Low Stock</span></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-panel" id="section-reports">
                <div class="card">
                    <h3>Monthly Clinic Reports</h3>
                    <table class="data-table searchable-table">
                        <thead><tr><th>Report</th><th>Period</th><th>Total Visits</th><th>Revenue</th></tr></thead>
                        <tbody>
                            <tr><td>Outpatient Summary</td><td>This Month</td><td>1,234</td><td>$12,345</td></tr>
                            <tr><td>Dental Care Summary</td><td>This Month</td><td>312</td><td>$4,820</td></tr>
                            <tr><td>Pharmacy Dispense</td><td>This Month</td><td>890</td><td>$3,150</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-panel" id="section-settings">
                <div class="card">
                    <h3>Clinic Settings</h3>
                    <form id="settingsForm" style="margin-top: 15px; display: grid; gap: 12px; max-width: 420px;">
                        <label style="font-size: 13px; color: #7f8c8d;">Clinic Name
                            <input type="text" value="Health Clinic" style="width: 100%; padding: 8px 10px; border: 1px solid #dcdde1; border-radius: 5px; margin-top: 4px;">
                        </label>
                        <label style="font-size: 13px; color: #7f8c8d;">Admin Username
                            <input type="text" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly style="width: 100%; padding: 8px 10px; border: 1px solid #dcdde1; border-radius: 5px; margin-top: 4px; background: #f8f9fa;">
                        </label>
                        <div>
                            <button type="submit" style="padding: 8px 16px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer;">Save Settings</button>
                            <span id="settingsSaved" style="margin-left: 10px; font-size: 13px; color: #1abc9c; display: none;">Settings saved (Demo Mode)</span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuLinks = document.querySelectorAll('.menu-item[data-section]');
        const panels = document.querySelectorAll('.tab-panel');

        function switchSection(sectionName) {
            menuLinks.forEach(link => {
                link.classList.toggle('active', link.getAttribute('data-section') === sectionName);
            });
            panels.forEach(panel => {
                panel.classList.toggle('active', panel.id === 'section-' + sectionName);
            });
        }

        menuLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                switchSection(this.getAttribute('data-section'));
            });
        });

        const viewAllLink = document.querySelector('.view-all-link');
        if (viewAllLink) {
            viewAllLink.addEventListener('click', function(e) {
                e.preventDefault();
                switchSection(this.getAttribute('data-goto'));
            });
        }

        // Notification dropdown toggles
        const notifTriggers = document.querySelectorAll('.notification-icon[data-dropdown]');
        notifTriggers.forEach(trigger => {
            trigger.addEventListener('click', function(e) {
                e.stopPropagation();
                const targetId = this.getAttribute('data-dropdown');
                document.querySelectorAll('.notif-dropdown').forEach(dd => {
                    if (dd.id === targetId) {
                        dd.classList.toggle('open');
                    } else {
                        dd.classList.remove('open');
                    }
                });
            });
        });

        document.addEventListener('click', function() {
            document.querySelectorAll('.notif-dropdown').forEach(dd => dd.classList.remove('open'));
        });

        // Real-time search filter for activity items and table rows
        const searchInput = document.querySelector('.search-bar input');
        searchInput.addEventListener('input', function(e) {
            const q = e.target.value.trim().toLowerCase();
            document.querySelectorAll('.activity-item').forEach(item => {
                item.style.display = item.textContent.toLowerCase().includes(q) ? 'flex' : 'none';
            });
            document.querySelectorAll('.searchable-table tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });

        const settingsForm = document.getElementById('settingsForm');
        if (settingsForm) {
            settingsForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const saved = document.getElementById('settingsSaved');
                saved.style.display = 'inline';
                setTimeout(() => { saved.style.display = 'none'; }, 3000);
            });
        }
    });
    </script>
</body>

</html>