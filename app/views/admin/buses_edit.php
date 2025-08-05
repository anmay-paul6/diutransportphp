<?php
if (!defined('BASE_URL')) {
    define('BASE_URL', '/diu/public');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Bus | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-container {
            background: #ffffff;
            padding: 2.5rem 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #0056b3;
        }

        label {
            display: block;
            margin-bottom: 1rem;
            font-weight: 600;
            color: #333;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            transition: 0.3s ease;
            margin-top: 0.3rem;
        }

        input:focus,
        select:focus {
            border-color: #0056b3;
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 86, 179, 0.2);
        }

        .btn-submit {
            width: 100%;
            padding: 0.75rem;
            background: #0056b3;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 1rem;
            transition: background 0.3s ease;
        }

        .btn-submit:hover {
            background: #004099;
        }

        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }

        .back-link a {
            text-decoration: none;
            color: #0056b3;
            font-weight: 600;
        }

        .error-msg {
            background: #ffe5e5;
            border-left: 4px solid red;
            padding: 0.75rem;
            margin-bottom: 1rem;
            color: red;
            border-radius: 6px;
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2><i class="fas fa-edit"></i> Edit Bus</h2>

        <?php if (!empty($error)): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/admin/buses/edit/<?= $bus['id'] ?>" method="POST">
            <label for="bus_number">Bus Number:
                <input type="text" id="bus_number" name="bus_number" value="<?= htmlspecialchars($bus['bus_number']) ?>" required>
            </label>

            <label for="route">Route:
                <input type="text" id="route" name="route" value="<?= htmlspecialchars($bus['route']) ?>" required>
            </label>

            <label for="driver_id">Driver:
                <select name="driver_id" id="driver_id" required>
                    <option value="">-- Select Driver --</option>
                    <?php foreach ($drivers as $driver): ?>
                        <option value="<?= $driver['id'] ?>" <?= ($bus['driver_id'] == $driver['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($driver['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <button type="submit" class="btn-submit">Update Bus</button>
        </form>

        <div class="back-link">
            <a href="<?= BASE_URL ?>/admin/buses"><i class="fas fa-arrow-left"></i> Back to Bus List</a>
        </div>
    </div>
</body>
</html>
