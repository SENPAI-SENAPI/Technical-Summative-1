<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Task List</title>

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
            background-color: white;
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

    <a href="<?= base_url('/') ?>">
        Welcome
    </a>

    <a href="<?= base_url('/tasks') ?>">
        Task List
    </a>

    <a href="<?= base_url('/profile') ?>">
        Profile
    </a>

    <a href="<?= base_url('/about') ?>">
        About
    </a>

</nav>

<div class="container">

    <div class="card">

        <h1>Task List</h1>

        <p>
            All tasks stored in the database.
        </p>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Task Date</th>
                    <th>Created At</th>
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

                        <td>
                            <?= esc($task['created_at']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>