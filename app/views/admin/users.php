<?php
if (!defined('BASE_URL')) {
    define('BASE_URL', '/diu/public');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Users | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 2rem;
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
            margin-bottom: 2rem;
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

        .no-data {
            text-align: center;
            padding: 1rem;
            color: #888;
        }

        .section {
            margin-bottom: 3rem;
        }

        .back-link {
            text-align: center;
            margin-top: 1rem;
        }

        .back-link a {
            background: #0056b3;
            color: white;
            padding: 0.7rem 1.4rem;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s ease;
            display: inline-block;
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
        <div class="section">
            <h2><i class="fas fa-user-graduate"></i> All Students</h2>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Student ID</th>
                        <th>Batch</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($students)): $i = 1; foreach ($students as $stu): ?>
                        <tr>
                            <td data-label="#"><?= $i++ ?></td>
                            <td data-label="Name"><?= htmlspecialchars($stu['name']) ?></td>
                            <td data-label="Email"><?= htmlspecialchars($stu['email']) ?></td>
                            <td data-label="Student ID"><?= htmlspecialchars($stu['student_id']) ?></td>
                            <td data-label="Batch"><?= htmlspecialchars($stu['batch']) ?></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5" class="no-data">No students found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2><i class="fas fa-id-card-alt"></i> All Drivers</h2>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>License No</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($drivers)): $j = 1; foreach ($drivers as $drv): ?>
                        <tr>
                            <td data-label="#"><?= $j++ ?></td>
                            <td data-label="Name"><?= htmlspecialchars($drv['name']) ?></td>
                            <td data-label="Email"><?= htmlspecialchars($drv['email']) ?></td>
                            <td data-label="License No"><?= htmlspecialchars($drv['license_no']) ?></td>
                            <td data-label="Phone"><?= htmlspecialchars($drv['phone']) ?></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5" class="no-data">No drivers found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="back-link">
            <a href="<?= BASE_URL ?>/admin/dashboard"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
