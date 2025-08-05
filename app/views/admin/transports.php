<?php
if (!defined('BASE_URL')) {
    define('BASE_URL', '/diu/public');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transport Assignments | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 2rem;
            background: #f4f6f9;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        h2 {
            text-align: center;
            color: #0056b3;
            margin-bottom: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        thead {
            background: #0056b3;
            color: white;
        }

        th, td {
            padding: 0.9rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        tbody tr:hover {
            background-color: #f1f5ff;
        }

        .actions a {
            color: #e74c3c;
            font-weight: bold;
            text-decoration: none;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        .no-data {
            text-align: center;
            padding: 1rem;
            color: #888;
        }

        .back-link {
            margin-top: 2rem;
            text-align: center;
        }

        .back-link a {
            background: #0056b3;
            color: white;
            padding: 0.7rem 1.4rem;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            display: inline-block;
            transition: background 0.3s ease;
        }

        .back-link a:hover {
            background: #003d82;
        }

        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 1rem;
                background: #f9f9f9;
                border-radius: 8px;
                padding: 1rem;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            }

            td {
                padding: 0.6rem 0;
                border: none;
                position: relative;
                padding-left: 50%;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 1rem;
                font-weight: bold;
                color: #555;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-route"></i> Transport Assignments</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Student ID</th>
                    <th>Bus Number</th>
                    <th>Route</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($transports)): foreach ($transports as $row): ?>
                    <tr>
                        <td data-label="ID"><?= htmlspecialchars($row['id']) ?></td>
                        <td data-label="Student Name"><?= htmlspecialchars($row['student_name']) ?></td>
                        <td data-label="Student ID"><?= htmlspecialchars($row['student_id_val']) ?></td>
                        <td data-label="Bus Number"><?= htmlspecialchars($row['bus_number']) ?></td>
                        <td data-label="Route"><?= htmlspecialchars($row['route']) ?></td>
                        <td data-label="Actions" class="actions">
                            <a href="<?= BASE_URL ?>/admin/transports/delete/<?= $row['id'] ?>" onclick="return confirm('Delete this transport assignment?')">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="6" class="no-data">No transport assignments found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="back-link">
            <a href="<?= BASE_URL ?>/admin/dashboard"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
