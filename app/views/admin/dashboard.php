<?php
if (!defined('BASE_URL')) {
    define('BASE_URL', '/diu/public');
}

// Make sure these variables are defined from the controller, or set defaults
$total_users = $data['total_users'] ?? 0;
$total_students = $data['total_students'] ?? 0;
$total_drivers = $data['total_drivers'] ?? 0;
$total_buses = $data['total_buses'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard | Varsity Transport System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
     <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --success: #06d6a0;
            --info: #118ab2;
            --warning: #ffd166;
            --danger: #ef476f;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #f1f3f9;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            height: 100vh;
            position: fixed;
            transition: var(--transition);
            z-index: 100;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            font-size: 28px;
            color: var(--warning);
        }

        .logo-text {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .nav-links {
            padding: 20px 0;
        }

        .nav-item {
            list-style: none;
            margin-bottom: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 24px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            gap: 12px;
            border-left: 4px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid var(--warning);
        }

        .nav-link i {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 260px;
            transition: var(--transition);
        }

        /* Topbar Styles */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            height: 80px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .welcome h2 {
            font-size: 22px;
            font-weight: 600;
            color: var(--dark);
        }

        .welcome p {
            font-size: 14px;
            color: var(--gray);
            margin-top: 4px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--light-gray);
            padding: 8px 16px;
            border-radius: 30px;
            cursor: pointer;
            transition: var(--transition);
        }

        .admin-profile:hover {
            background: #e9ecef;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
        }

        .admin-name {
            font-weight: 500;
        }

        /* Dashboard Content */
        .dashboard-content {
            padding: 30px;
        }

        /* Stats Section */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            position: absolute;
            right: 20px;
            top: 20px;
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            opacity: 0.15;
        }

        .stat-card.users .stat-icon {
            background: var(--primary);
            color: var(--primary);
        }

        .stat-card.drivers .stat-icon {
            background: var(--info);
            color: var(--info);
        }

        .stat-card.students .stat-icon {
            background: var(--success);
            color: var(--success);
        }

        .stat-card.buses .stat-icon {
            background: var(--warning);
            color: var(--warning);
        }

        .stat-title {
            font-size: 16px;
            color: var(--gray);
            margin-bottom: 8px;
            font-weight: 500;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--dark);
        }

        .stat-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--gray);
        }

        .stat-info i {
            font-size: 12px;
        }

        /* Quick Actions */
        .actions-container {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: var(--card-shadow);
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 24px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: var(--primary);
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .action-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 24px 16px;
            border-radius: 12px;
            background: var(--light-gray);
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
            color: var(--dark);
        }

        .action-card:hover {
            background: var(--primary);
            transform: translateY(-5px);
            color: white;
        }

        .action-card:hover .action-icon {
            background: white;
            color: var(--primary);
        }

        .action-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: var(--primary);
            color: white;
            margin-bottom: 16px;
            transition: var(--transition);
        }

        .action-title {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 16px;
        }

        .action-desc {
            font-size: 14px;
            color: var(--gray);
            line-height: 1.5;
        }

        .action-card:hover .action-desc {
            color: rgba(255, 255, 255, 0.9);
        }

        /* Footer */
        footer {
            background: white;
            padding: 20px 30px;
            text-align: center;
            color: var(--gray);
            font-size: 14px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
            }
            .sidebar .logo-text, .nav-link span {
                display: none;
            }
            .sidebar-header {
                justify-content: center;
                padding: 24px 0;
            }
            .nav-link {
                justify-content: center;
                padding: 16px;
            }
            .main-content {
                margin-left: 80px;
            }
        }

        @media (max-width: 768px) {
            .topbar {
                flex-direction: column;
                height: auto;
                padding: 15px;
                gap: 15px;
            }
            .welcome {
                text-align: center;
            }
            .dashboard-content {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }
            .main-content {
                margin-left: 0;
            }
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-bus"></i>
                </div>
                <div class="logo-text">Varsity Transport</div>
            </div>
        </div>
        <ul class="nav-links">
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/dashboard" class="nav-link active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/users" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Manage Users</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/buses" class="nav-link">
                    <i class="fas fa-bus-alt"></i>
                    <span>Manage Buses</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/transports" class="nav-link">
                    <i class="fas fa-route"></i>
                    <span>Routes & Schedules</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-chart-line"></i>
                    <span>Analytics</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/logout" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="welcome">
                <h2>Welcome back, Admin!</h2>
                <p>Here's what's happening with your system today</p>
            </div>
            <div class="admin-info">
                <div class="admin-profile">
                    <div class="admin-avatar">A</div>
                    <div class="admin-name">Admin</div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Stats Cards -->
            <div class="stats-container">
                <div class="stat-card users">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-title">Total Users</div>
                    <div class="stat-value"><?= htmlspecialchars($total_users) ?></div>
                    <div class="stat-info">
                        <i class="fas fa-arrow-up"></i>
                        <span>12% increase this month</span>
                    </div>
                </div>
                <div class="stat-card drivers">
                    <div class="stat-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-title">Total Drivers</div>
                    <div class="stat-value"><?= htmlspecialchars($total_drivers) ?></div>
                    <div class="stat-info">
                        <i class="fas fa-arrow-up"></i>
                        <span>2 new drivers this week</span>
                    </div>
                </div>
                <div class="stat-card students">
                    <div class="stat-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-title">Total Students</div>
                    <div class="stat-value"><?= htmlspecialchars($total_students) ?></div>
                    <div class="stat-info">
                        <i class="fas fa-arrow-up"></i>
                        <span>8% increase this month</span>
                    </div>
                </div>
                <div class="stat-card buses">
                    <div class="stat-icon">
                        <i class="fas fa-bus"></i>
                    </div>
                    <div class="stat-title">Total Buses</div>
                    <div class="stat-value"><?= htmlspecialchars($total_buses) ?></div>
                    <div class="stat-info">
                        <i class="fas fa-circle"></i>
                        <span>All buses operational</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="actions-container">
                <h2 class="section-title">
                    <i class="fas fa-bolt"></i>
                    Quick Actions
                </h2>
                <div class="actions-grid">
                    <a href="<?= BASE_URL ?>/admin/users/add" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h3 class="action-title">Add User</h3>
                        <p class="action-desc">Create new user accounts</p>
                    </a>
                    <a href="<?= BASE_URL ?>/admin/buses/add" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-bus"></i>
                        </div>
                        <h3 class="action-title">Manage Buses</h3>
                        <p class="action-desc">Add or edit bus information</p>
                    </a>
                    <a href="<?= BASE_URL ?>/admin/routes" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-route"></i>
                        </div>
                        <h3 class="action-title">View Routes</h3>
                        <p class="action-desc">Check transport routes</p>
                    </a>
                    <a href="<?= BASE_URL ?>/admin/reports" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3 class="action-title">View Reports</h3>
                        <p class="action-desc">System performance reports</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer>
            <p>© 2025 Varsity Transport System. All Rights Reserved.</p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = "0";
                    card.style.transform = "translateY(20px)";
                    card.style.transition = "opacity 0.5s ease, transform 0.5s ease";

                    setTimeout(() => {
                        card.style.opacity = "1";
                        card.style.transform = "translateY(0)";
                    }, 100);
                }, index * 150);
            });

            const actionCards = document.querySelectorAll('.action-card');
            actionCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = "translateY(-8px)";
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = "translateY(0)";
                });
            });
        });
    </script>
</body>
</html>
