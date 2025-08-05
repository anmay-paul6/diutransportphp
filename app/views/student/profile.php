<?php
if (!defined('BASE_URL')) {
    define('BASE_URL', '/diu/public');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Student Profile | Varsity Transport System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
            padding: 2rem;
            margin: 0;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 2rem 2.5rem;
            border-radius: 16px;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #0056b3;
            margin-bottom: 2rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e1e1e1;
        }

        th {
            background: #f9f9f9;
            font-weight: 600;
            color: #333;
            width: 40%;
        }

        td {
            color: #444;
        }

        .nav-links {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .nav-links a {
            flex: 1 1 30%;
            text-align: center;
            padding: 0.75rem;
            background: #0056b3;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .nav-links a:hover {
            background: #003d82;
        }

        .not-found {
            text-align: center;
            font-size: 1.2rem;
            color: #c0392b;
        }

        @media (max-width: 480px) {
            .container {
                padding: 1.5rem;
            }

            th, td {
                padding: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-user-graduate"></i> My Profile</h2>

        <?php if ($student): ?>
            <table>
                <tr><th>Name</th><td><?= htmlspecialchars($student['name']) ?></td></tr>
                <tr><th>Email</th><td><?= htmlspecialchars($student['email']) ?></td></tr>
                <tr><th>Student ID</th><td><?= htmlspecialchars($student['student_id']) ?></td></tr>
                <tr><th>Batch</th><td><?= htmlspecialchars($student['batch']) ?></td></tr>
            </table>
        <?php else: ?>
            <p class="not-found">Profile not found.</p>
        <?php endif; ?>

        <div class="nav-links">
            <a href="<?= BASE_URL ?>/student/index"><i class="fas fa-bus"></i> All Buses</a>
            <a href="<?= BASE_URL ?>/student/schedule"><i class="fas fa-calendar-alt"></i> My Schedule</a>
            <a href="<?= BASE_URL ?>/student/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</body>
</html>
