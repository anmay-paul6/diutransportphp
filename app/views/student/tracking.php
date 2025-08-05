<?php
if (!defined('BASE_URL')) {
    define('BASE_URL', '/diu/public');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Bus Tracking | Varsity Transport System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 2rem;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #0056b3;
            margin-bottom: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background: #f0f4f8;
            color: #333;
            width: 40%;
        }

        td {
            color: #444;
        }

        .message {
            text-align: center;
            font-size: 1.1rem;
            color: #c0392b;
            margin-bottom: 2rem;
        }

        .nav-links {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .nav-links a {
            flex: 1 1 30%;
            text-align: center;
            padding: 0.75rem;
            background-color: #0056b3;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .nav-links a:hover {
            background-color: #003d82;
        }

        @media (max-width: 480px) {
            .nav-links a {
                flex: 1 1 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-bus"></i> My Current Bus Assignment</h2>

        <?php if (!empty($currentBus)): ?>
            <table>
                <tr><th>Bus Number</th><td><?= htmlspecialchars($currentBus['bus_number']) ?></td></tr>
                <tr><th>Route</th><td><?= htmlspecialchars($currentBus['route']) ?></td></tr>
            </table>
        <?php else: ?>
            <p class="message">You are not assigned to any bus right now.</p>
        <?php endif; ?>

        <div class="nav-links">
            <a href="<?= BASE_URL ?>/student/index"><i class="fas fa-list"></i> All Buses</a>
            <a href="<?= BASE_URL ?>/student/schedule"><i class="fas fa-calendar-alt"></i> My Schedule</a>
            <a href="<?= BASE_URL ?>/student/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</body>
</html>
