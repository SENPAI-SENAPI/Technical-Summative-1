<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Profile</title>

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
            max-width: 700px;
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
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #eee;
            width: 30%;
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

        <h1>Profile</h1>

        <?php if ($user): ?>

            <table>

                <tr>
                    <th>Username</th>
                    <td><?= esc($user['username']) ?></td>
                </tr>

                <tr>
                    <th>Full Name</th>
                    <td><?= esc($user['full_name']) ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?= esc($user['email']) ?></td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td><?= esc($user['created_at']) ?></td>
                </tr>

            </table>

        <?php else: ?>

            <p>No user record found.</p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>