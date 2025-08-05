<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bus Schedule | Varsity Transport</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0056b3;
            --secondary: #00c9a7;
            --light: #f8f9fa;
            --gray: #6c757d;
            --border: #dcdcdc;
            --shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: #333;
            padding: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .schedule-container {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            max-width: 700px;
            width: 100%;
            box-shadow: var(--shadow);
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
        }

        thead {
            background: var(--light);
        }

        th, td {
            padding: 0.9rem;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }

        tr:hover {
            background-color: #f3f9ff;
        }

        .no-data {
            text-align: center;
            padding: 1rem;
            font-style: italic;
            color: var(--gray);
        }

        .actions {
            text-align: center;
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

        @media (max-width: 500px) {
            .schedule-container {
                padding: 1.2rem;
            }

            table, th, td {
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <div class="schedule-container">
        <h2><i class="fas fa-bus"></i> My Assigned Buses & Routes</h2>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Bus Number</th>
                    <th>Route</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($buses)): $i = 1; foreach ($buses as $bus): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($bus['bus_number']) ?></td>
                        <td><?= htmlspecialchars($bus['route']) ?></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr>
                        <td colspan="3" class="no-data">No assigned buses.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="actions">
            <a href="<?= BASE_URL ?>/driver/index"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/driver/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</body>
</html>
