<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tasks for Today</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }

        nav {
            background-color: #222;
            padding: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>

<body>

<nav>
    <a href="<?= base_url('/') ?>">Welcome</a>
    <a href="<?= base_url('/tasks') ?>">Task List</a>
    <a href="<?= base_url('/profile') ?>">Profile</a>
    <a href="<?= base_url('/about') ?>">About</a>
</nav>

<div class="container">

    <div class="card">

        <h1>Welcome</h1>

        <p>Tasks for Today Management System</p>

        <p>
            <strong>Today's Date:</strong>
            <?= date('Y-m-d') ?>
        </p>

        <?php if (empty($tasks)): ?>

            <p>No tasks scheduled for today.</p>

        <?php else: ?>

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Task Date</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($tasks as $task): ?>

                        <tr>

                            <td>
                                <?= esc($task['id']) ?>
                            </td>

                            <td>
                                <?= esc($task['title']) ?>
                            </td>

                            <td>
                                <?= esc($task['status']) ?>
                            </td>

                            <td>
                                <?= esc($task['task_date']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php endif; ?>

    </div>

</div>

</body>
</html>