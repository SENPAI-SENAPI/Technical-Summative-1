<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>About | Tasks for Today</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            color: #222;
        }

        /* NAVIGATION */

        nav {
            background: #222;
            padding: 18px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            color: white;
            font-size: 21px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 25px;
        }

        .nav-links a {
            color: #ddd;
            text-decoration: none;
            font-size: 15px;
        }

        .nav-links a:hover {
            color: white;
        }

        /* MAIN */

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 50px auto;
        }

        .hero {
            background: white;
            padding: 50px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 38px;
            margin-bottom: 10px;
        }

        .hero p {
            color: #666;
            font-size: 17px;
            line-height: 1.6;
        }

        .badge {
            display: inline-block;
            background: #222;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        /* INFORMATION CARDS */

        .cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        .card p {
            color: #555;
            line-height: 1.7;
        }

        .developer {
            text-align: center;
        }

        .developer-icon {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: #222;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            font-weight: bold;
        }

        .developer h2 {
            margin-bottom: 5px;
        }

        .developer .role {
            color: #777;
            margin-bottom: 20px;
        }

        /* TECHNOLOGY */

        .tech-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .tech {
            padding: 8px 14px;
            background: #f0f0f0;
            border-radius: 20px;
            font-size: 13px;
        }

        /* FOOTER */

        footer {
            text-align: center;
            padding: 30px;
            color: #777;
            font-size: 14px;
        }

        /* MOBILE */

        @media (max-width: 700px) {

            nav {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                gap: 12px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                padding: 30px 20px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>


<!-- NAVIGATION -->

<nav>

    <div class="logo">
        Tasks for Today
    </div>

    <div class="nav-links">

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

    </div>

</nav>


<!-- MAIN CONTENT -->

<div class="container">


    <!-- HERO -->

    <div class="hero">

        <div class="badge">
            IT0049 Web System Technologies
        </div>

        <h1>
            About the System
        </h1>

        <p>
            The <strong>Tasks for Today Management System</strong>
            is a simple task-management application designed
            to organize and display daily tasks.
        </p>

        <p>
            The system uses CodeIgniter and a MySQL database
            to retrieve and display task and user information.
        </p>

    </div>


    <!-- CARDS -->

    <div class="cards">


        <!-- DEVELOPER -->

        <div class="card developer">

            <div class="developer-icon">
                YN
            </div>

            <h2>
                Mark Samuel Coralde
            </h2>

            <p class="role">
                System Developer
            </p>

            <p>
                This system was developed as part of the
                IT0049 Web System Technologies Technical
                Summative Assessment.
            </p>

        </div>


        <!-- PROJECT -->

        <div class="card">

            <h2>
                About the Project
            </h2>

            <p>
                The system provides four main pages:
                Welcome, Task List, Profile, and About.
            </p>

            <p>
                The Welcome page displays tasks scheduled
                for the current date, while the Task List
                page displays all tasks stored in the database.
            </p>

            <p>
                The Profile page displays the information
                of the system's demo user.
            </p>

        </div>


        <!-- TECHNOLOGY -->

        <div class="card">

            <h2>
                Technologies Used
            </h2>

            <p>
                The application was developed using the
                following technologies:
            </p>

            <div class="tech-list">

                <span class="tech">
                    PHP
                </span>

                <span class="tech">
                    CodeIgniter 4
                </span>

                <span class="tech">
                    MySQL
                </span>

                <span class="tech">
                    HTML
                </span>

                <span class="tech">
                    CSS
                </span>

                <span class="tech">
                    XAMPP
                </span>

            </div>

        </div>


        <!-- SYSTEM STRUCTURE -->

        <div class="card">

            <h2>
                System Structure
            </h2>

            <p>
                This application follows the Model-View-
                Controller (MVC) architecture of CodeIgniter.
            </p>

            <p>
                Models communicate with the database,
                Controllers handle application logic, and
                Views display the information to users.
            </p>

        </div>

    </div>

</div>


<!-- FOOTER -->

<footer>

    Tasks for Today Management System

    <br>

    IT0049 - Web System Technologies

</footer>


</body>

</html>