<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developers - Contact Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f8f9fa; 
        }

        .navbar { 
            background: linear-gradient(135deg, #4a9b6f 0%, #2d6a4f 100%) !important; 
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
        }

        .navbar-brand { 
            font-weight: 700; 
            font-size: 1.5rem; 
        }

        .navbar-nav .nav-link { 
            margin-left: 15px; 
            font-weight: 500; 
        }

        .navbar-nav .nav-link:hover { 
            color: #ffc107 !important; 
        }

        .navbar-nav .nav-link.active { 
            color: #ffc107 !important; 
            border-bottom: 2px solid #ffc107; 
        }

        .hero-section { 
            background: linear-gradient(135deg, #4a9b6f 0%, #2d6a4f 100%); 
            color: white; 
            padding: 20px 0; 
            margin-bottom: 20px; 
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
        }

        .hero-section h1 { 
            font-weight: 700; 
            margin-bottom: 5px; 
        }

        .hero-section p { 
            font-size: 1.1rem; 
            margin: 0; 
        }

        /* Flip Card Container */
        .flip-card {
            background-color: transparent;
            width: 100%;
            height: 400px;
            perspective: 1000px;
            cursor: pointer;
            transform: translateY(-20px);
            transition: transform 0.3s ease;
        }

        .flip-card:hover {
            transform: translateY(-25px);
        }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.6s;
            transform-style: preserve-3d;
        }

        .flip-card.flipped .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-card-front, .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .flip-card-front {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: box-shadow 0.3s;
        }

        .flip-card:hover .flip-card-front {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .flip-card-back {
            background: linear-gradient(135deg, #4a9b6f 0%, #2d6a4f 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            transform: rotateY(180deg);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .developer-avatar { 
            width: 150px; 
            height: 150px; 
            margin: 20px auto; 
            background: linear-gradient(135deg, #4a9b6f 0%, #2d6a4f 100%); 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: white; 
            font-size: 4rem; 
        }

        .developer-name { 
            font-weight: 700; 
            color: #333; 
            margin: 15px 0; 
            font-size: 1.2rem;
        }

        .developer-role { 
            color: #4a9b6f; 
            font-weight: 600; 
            margin-bottom: 10px; 
        }

        .developer-bio { 
            color: #666; 
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .flip-card-back .developer-bio {
            color: white;
            font-size: 1rem;
            line-height: 1.6;
            text-align: center;
        }

        .footer { 
            background-color: #f8f9fa; 
            border-top: 1px solid #dee2e6; 
            padding: 20px 0; 
            margin-top: 30px; 
            color: #666; 
            text-align: center; 
        }

        .btn-primary { 
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); 
            border: none; 
            font-weight: 600; 
        }

        .btn-primary:hover { 
            background: linear-gradient(135deg, #0056b3 0%, #003d82 100%); 
        }

        .flip-hint {
            font-size: 0.8rem;
            color: #999;
            margin-top: 10px;
        }

        /* Add padding to container to prevent cutoff */
        .developers-container {
            padding-top: 15px;
            padding-bottom: 15px;
        }

        /* Reduce spacing between rows */
        .row {
            margin-bottom: 1rem !important;
        }

        /* Mobile optimization */
        @media (max-width: 768px) {
            .flip-card {
                height: 350px;
                transform: translateY(-15px);
            }

            .flip-card:hover {
                transform: translateY(-20px);
            }

            .developer-avatar {
                width: 120px;
                height: 120px;
                font-size: 3rem;
            }

            .developer-name {
                font-size: 1rem;
            }

            .developer-role {
                font-size: 0.9rem;
            }

            .flip-hint {
                display: none;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            body {
                background-color: #212529;
            }

            .flip-card-front {
                background: #2d3035;
                color: #e0e0e0;
            }

            .developer-name {
                color: #e0e0e0;
            }

            .developer-role {
                color: #4a9b6f;
            }

            .developer-bio {
                color: #aaa;
            }

            .flip-hint {
                color: #666;
            }

            .footer {
                background-color: #2d3035;
                color: #999;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-address-book"></i> Contact Management System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="developers.php">Developers</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container-fluid">
            <h1><i class="fas fa-code"></i> Development Team</h1>
            <p>Meet the talented developers behind this project</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-3">
        <!-- Team Introduction -->
        <div class="row mb-2">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="mb-3"><i class="fas fa-users-cog"></i> Our Team</h2>
                <p class="lead mb-3">This Contact Management System was built with passion and dedication by a talented team of developers. We focused on creating a simple yet powerful solution for managing contacts efficiently.</p>
            </div>
        </div>

        <!-- Developers Section -->
        <div class="developers-container">
            <div class="container">
                <!-- TOP ROW (centered) -->
                <div class="row justify-content-center mb-2">
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="flip-card" onclick="this.classList.toggle('flipped')">
                            <div class="flip-card-inner">
                                <!-- Front -->
                                <div class="flip-card-front">
                                    <div class="developer-avatar">
                                        <i class="fas fa-user-tie"></i>
                                    </div>
                                    <h4 class="developer-name">Rafaela Angelina Baltazar</h4>
                                    <p class="developer-role">Junior Developer</p>
                                    <p class="flip-hint">Click to see more</p>
                                </div>
                                <!-- Back -->
                                <div class="flip-card-back">
                                    <p class="developer-bio">Experienced in PHP, MySQL, and modern web technologies. Passionate about creating clean, efficient code and user-friendly interfaces.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="flip-card" onclick="this.classList.toggle('flipped')">
                            <div class="flip-card-inner">
                                <!-- Front -->
                                <div class="flip-card-front">
                                    <div class="developer-avatar">
                                        <i class="fas fa-laptop-code"></i>
                                    </div>
                                    <h4 class="developer-name">Don Jared Villaflor</h4>
                                    <p class="developer-role">Junior Developer</p>
                                    <p class="flip-hint">Click to see more</p>
                                </div>
                                <!-- Back -->
                                <div class="flip-card-back">
                                    <p class="developer-bio">Skilled in PHP, MySQL, and modern web technologies. Dedicated to building robust applications and solving complex problems with creative solutions.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BOTTOM ROW (centered) -->
                <div class="row justify-content-center mb-2">
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="flip-card" onclick="this.classList.toggle('flipped')">
                            <div class="flip-card-inner">
                                <!-- Front -->
                                <div class="flip-card-front">
                                    <div class="developer-avatar">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <h4 class="developer-name">Karl Eiscen Reyes</h4>
                                    <p class="developer-role">Database Developer</p>
                                    <p class="flip-hint">Click to see more</p>
                                </div>
                                <!-- Back -->
                                <div class="flip-card-back">
                                    <p class="developer-bio">Ensures data is stored securely, efficiently, and easily accessible for the system. Expert in database design, optimization, and management with MySQL.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="flip-card" onclick="this.classList.toggle('flipped')">
                            <div class="flip-card-inner">
                                <!-- Front -->
                                <div class="flip-card-front">
                                    <div class="developer-avatar">
                                        <i class="fas fa-palette"></i>
                                    </div>
                                    <h4 class="developer-name">Kiethn Nicole Medrano</h4>
                                    <p class="developer-role">Web Designer</p>
                                    <p class="flip-hint">Click to see more</p>
                                </div>
                                <!-- Back -->
                                <div class="flip-card-back">
                                    <p class="developer-bio">Focuses on creating clean and user-friendly designs. Ensures a smooth user experience through effective layout, color, and visual elements that engage users.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Project Statistics -->
        <div class="row mb-3 mt-3">
            <div class="col-lg-8 mx-auto">
                <h2 class="mb-3 text-center"><i class="fas fa-chart-bar"></i> Project Statistics</h2>
                <div class="row g-2">
                    <div class="col-md-4 mb-2">
                        <div class="card text-center">
                            <div class="card-body py-3">
                                <h3 class="text-primary mb-1">4</h3>
                                <p class="card-text mb-0">Dedicated Developers</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="card text-center">
                            <div class="card-body py-3">
                                <h3 class="text-success mb-1">4</h3>
                                <p class="card-text mb-0">Key Features</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="card text-center">
                            <div class="card-body py-3">
                                <h3 class="text-info mb-1">2026</h3>
                                <p class="card-text mb-0">Year Released</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="row mb-3">
            <div class="col-lg-8 mx-auto text-center">
                <a href="index.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2026 Contact Management System. All rights reserved.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>