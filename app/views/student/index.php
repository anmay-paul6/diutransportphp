<?php
if (!defined('BASE_URL')) {
    define('BASE_URL', '/diu/public');
}

$studentName = $_SESSION['user']['name'] ?? 'Student';
$busNumber = $data['bus_number'] ?? 'Not assigned';
$route = $data['route'] ?? 'Not assigned';
$driverName = $data['driver_name'] ?? 'Not assigned';
$driverEmail = $data['driver_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Student Dashboard | Varsity Transport System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" />
    <style>
        /* Your CSS styles from the provided code */
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #06d6a0;
            --accent: #ff6b6b;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --card-bg: #ffffff;
            --sidebar-bg: #2c3e50;
            --transition: all 0.3s ease;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.15);
            --border-radius: 12px;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            overflow-x: hidden;
        }
        /* Layout */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: white;
            padding: 1.5rem 0;
            position: fixed;
            height: 100vh;
            z-index: 100;
            transition: var(--transition);
            box-shadow: var(--shadow-lg);
        }
        .logo {
            display: flex;
            align-items: center;
            padding: 0 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .logo-icon {
            font-size: 1.8rem;
            margin-right: 12px;
            color: var(--secondary);
        }
        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
        }
        .nav-links {
            padding: 1.5rem 0;
        }
        .nav-links li {
            margin-bottom: 0.5rem;
        }
        .nav-links a {
            display: flex;
            align-items: center;
            padding: 0.8rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            transition: var(--transition);
            font-weight: 500;
        }
        .nav-links a:hover, .nav-links a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid var(--secondary);
        }
        .nav-links i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 1.5rem;
            transition: var(--transition);
        }
        /* Header */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 1.5rem;
        }
        .welcome h1 {
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        .welcome p {
            color: var(--gray);
        }
        .user-info {
            display: flex;
            align-items: center;
        }
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
            margin-left: 1rem;
        }
        /* Dashboard Cards */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .card {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.5s ease-out;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--primary);
        }
        .card-icon {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            font-size: 2.5rem;
            color: rgba(67, 97, 238, 0.1);
        }
        .card h3 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: var(--primary);
            display: flex;
            align-items: center;
        }
        .card h3 i {
            margin-right: 10px;
            color: var(--secondary);
        }
        .card-content {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        .card-subtext {
            color: var(--gray);
            font-size: 0.95rem;
        }
        .driver-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
        }
        .driver-card::before {
            background: var(--secondary);
        }
        .driver-card h3, .driver-card .card-content, .driver-card .card-subtext {
            color: white;
        }
        .driver-card .card-icon {
            color: rgba(255, 255, 255, 0.15);
        }
        /* Notifications */
        .notifications {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            animation: fadeIn 0.7s ease-out;
        }
        .notifications h2 {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }
        .notifications h2 i {
            margin-right: 10px;
            color: var(--accent);
        }
        .notification-list {
            list-style: none;
        }
        .notification-item {
            padding: 1rem;
            border-bottom: 1px solid var(--light-gray);
            display: flex;
            animation: slideIn 0.5s ease-out;
        }
        .notification-item:last-child {
            border-bottom: none;
        }
        .notification-icon {
            background: var(--light-gray);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
            color: var(--primary);
        }
        .notification-content h4 {
            margin-bottom: 0.3rem;
            color: var(--dark);
        }
        .notification-content p {
            color: var(--gray);
            font-size: 0.9rem;
        }
        .notification-time {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 0.3rem;
        }
        .no-notifications {
            text-align: center;
            padding: 2rem;
            color: var(--gray);
        }
        .no-notifications i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--light-gray);
        }
        /* Footer */
        footer {
            text-align: center;
            padding: 1.5rem;
            margin-top: 2rem;
            color: var(--gray);
            font-size: 0.9rem;
            border-top: 1px solid var(--light-gray);
        }
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        /* Responsive Design */
        @media (max-width: 992px) {
            .dashboard-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                overflow: hidden;
            }
            .logo-text, .nav-links span {
                display: none;
            }
            .logo {
                justify-content: center;
                padding: 0 0 1.5rem;
            }
            .nav-links a {
                justify-content: center;
                padding: 0.8rem;
            }
            .nav-links i {
                margin-right: 0;
                font-size: 1.5rem;
            }
            .main-content {
                margin-left: 70px;
            }
            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }
            .user-info {
                margin-top: 1rem;
            }
        }
        @media (max-width: 576px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            .dashboard-container {
                flex-direction: column;
            }
            .logo-text, .nav-links span {
                display: inline;
            }
            .nav-links {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
            }
            .nav-links li {
                margin: 0.5rem;
            }
            .nav-links a {
                border-radius: 50px;
                padding: 0.5rem 1rem;
                border-left: none !important;
            }
        }
        /* Custom utilities */
        .mb-3 {
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-bus"></i>
                </div>
                <div class="logo-text">Varsity Transport</div>
            </div>
            <ul class="nav-links">
                <li>
                    <a href="<?= BASE_URL ?>/student/index" class="active">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/student/schedule">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Schedule</span>
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/student/tracking">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Bus Tracking</span>
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/student/profile">
                        <i class="fas fa-user"></i>
                        <span>Profile</span>
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/student/notifications">
                        <i class="fas fa-bell"></i>
                        <span>Notifications</span>
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/student/logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </aside>
        <!-- Main Content -->
        <main class="main-content">
            <div class="topbar">
                <div class="welcome">
                    <h1>Welcome, <?= htmlspecialchars($studentName) ?>!</h1>
                    <p>Here's your transportation information for today</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar"><?= strtoupper(substr($studentName, 0, 1)) ?></div>
                </div>
            </div>
            <!-- Dashboard Cards -->
            <div class="dashboard-grid">
                <div class="card">
                    <i class="fas fa-bus card-icon"></i>
                    <h3><i class="fas fa-bus"></i> Your Bus</h3>
                    <div class="card-content"><?= htmlspecialchars($busNumber) ?></div>
                    <div class="card-subtext">Assigned Vehicle</div>
                </div>
                <div class="card">
                    <i class="fas fa-route card-icon"></i>
                    <h3><i class="fas fa-route"></i> Your Route</h3>
                    <div class="card-content"><?= htmlspecialchars($route) ?></div>
                    <div class="card-subtext">Daily Transportation Path</div>
                </div>
                <div class="card driver-card">
                    <i class="fas fa-user card-icon"></i>
                    <h3><i class="fas fa-user"></i> Driver Info</h3>
                    <div class="card-content">
                        <?= !empty($driverName) ? htmlspecialchars($driverName) : "Not assigned" ?>
                    </div>
                    <div class="card-subtext">
                        <?= !empty($driverEmail) ? htmlspecialchars($driverEmail) : "No contact information" ?>
                    </div>
                </div>
            </div>
            <!-- Notifications Section -->
            <div class="notifications">
                <h2><i class="fas fa-bell"></i> Notifications</h2>
                <ul class="notification-list">
                    <li class="notification-item">
                        <div class="notification-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="notification-content">
                            <h4>System Maintenance</h4>
                            <p>The transport portal will be temporarily unavailable this Sunday from 2 AM to 4 AM for maintenance.</p>
                            <div class="notification-time">2 hours ago</div>
                        </div>
                    </li>
                    <li class="notification-item">
                        <div class="notification-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="notification-content">
                            <h4>Route Change</h4>
                            <p>Route #42 will have a temporary detour next week due to road construction.</p>
                            <div class="notification-time">1 day ago</div>
                        </div>
                    </li>
                    <li class="notification-item">
                        <div class="notification-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="notification-content">
                            <h4>Payment Confirmed</h4>
                            <p>Your transportation fee for this semester has been processed successfully.</p>
                            <div class="notification-time">3 days ago</div>
                        </div>
                    </li>
                </ul>
            </div>
            <footer>
                <p>© 2025 Varsity Transport System. All Rights Reserved.</p>
            </footer>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animate cards with delay
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
            // Animate notifications
            const notifications = document.querySelectorAll('.notification-item');
            notifications.forEach((item, index) => {
                item.style.animationDelay = `${0.5 + (index * 0.1)}s`;
            });
        });
    </script>
</body>
</html>
