<?php
if (!defined('BASE_URL')) {
    define('BASE_URL', '/diu/public');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Buses | Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 2rem;
            background: #f5f7fa;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        h2 {
            text-align: center;
            color: #0056b3;
            margin-bottom: 1.5rem;
        }

        .add-btn {
            display: inline-block;
            background: #0056b3;
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s ease;
            margin-bottom: 1rem;
        }

        .add-btn:hover {
            background: #003d82;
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
            background: #f1f5ff;
        }

        .actions a {
            margin-right: 10px;
            text-decoration: none;
            font-weight: 600;
            color: #0056b3;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        .no-data {
            text-align: center;
            padding: 1rem;
            color: #888;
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
        <h2><i class="fas fa-bus"></i> All Buses</h2>
        <a class="add-btn" href="<?= BASE_URL ?>/admin/buses/add"><i class="fas fa-plus-circle"></i> Add New Bus</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Bus Number</th>
                    <th>Route</th>
                    <th>Driver ID</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($buses)): foreach ($buses as $bus): ?>
                    <tr>
                        <td data-label="ID"><?= htmlspecialchars($bus['id']) ?></td>
                        <td data-label="Bus Number"><?= htmlspecialchars($bus['bus_number']) ?></td>
                        <td data-label="Route"><?= htmlspecialchars($bus['route']) ?></td>
                        <td data-label="Driver ID"><?= htmlspecialchars($bus['driver_id']) ?></td>
                        <td data-label="Actions" class="actions">
                            <a href="<?= BASE_URL ?>/admin/buses/edit/<?= $bus['id'] ?>"><i class="fas fa-edit"></i> Edit</a>
                            <a href="<?= BASE_URL ?>/admin/buses/delete/<?= $bus['id'] ?>" onclick="return confirm('Delete this bus?')"><i class="fas fa-trash"></i> Delete</a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" class="no-data">No buses found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
