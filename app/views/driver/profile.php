<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Driver Profile | Varsity Transport</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0056b3;
            --secondary: #00c9a7;
            --light: #f9f9f9;
            --dark: #1a1a2e;
            --border: #dcdcdc;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            margin: 0;
            padding: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .profile-container {
            background: white;
            padding: 2rem 2.5rem;
            border-radius: 12px;
            box-shadow: var(--shadow);
            max-width: 600px;
            width: 100%;
            text-align: center;
            animation: fadeIn 0.4s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: var(--primary);
            margin-bottom: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
        }

        th, td {
            padding: 1rem;
            text-align: left;
        }

        th {
            background: var(--light);
            width: 40%;
            color: var(--dark);
        }

        td {
            background: #fff;
            border-bottom: 1px solid var(--border);
        }

        .actions a {
            display: inline-block;
            margin: 0.4rem 0.6rem;
            padding: 0.6rem 1.2rem;
            background: var(--primary);
            color: white;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .actions a:hover {
            background: #003d82;
        }

        .no-profile {
            color: white;
            font-size: 1.2rem;
        }

        @media (max-width: 480px) {
            body {
                padding: 1rem;
            }

            table, th, td {
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <h2><i class="fas fa-user-circle"></i> My Profile</h2>

        <?php if ($driver): ?>
            <table>
                <tr><th>Name</th><td><?= htmlspecialchars($driver['name']) ?></td></tr>
                <tr><th>Email</th><td><?= htmlspecialchars($driver['email']) ?></td></tr>
                <tr><th>License No</th><td><?= htmlspecialchars($driver['license_no']) ?></td></tr>
                <tr><th>Phone</th><td><?= htmlspecialchars($driver['phone']) ?></td></tr>
            </table>
            <div class="actions">
                <a href="<?= BASE_URL ?>/driver/index"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="<?= BASE_URL ?>/driver/schedule"><i class="fas fa-calendar-alt"></i> My Schedule</a>
                <a href="<?= BASE_URL ?>/driver/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        <?php else: ?>
            <p class="no-profile"><i class="fas fa-exclamation-triangle"></i> Profile not found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
