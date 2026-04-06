<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Contact Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background: linear-gradient(135deg, #4a9b6f 0%, #2d6a4f 100%) !important; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; }
        .navbar-nav .nav-link { margin-left: 15px; font-weight: 500; }
        .navbar-nav .nav-link:hover { color: #ffc107 !important; }
        .navbar-nav .nav-link.active { color: #ffc107 !important; border-bottom: 2px solid #ffc107; }
        .hero-section { background: linear-gradient(135deg, #4a9b6f 0%, #2d6a4f 100%); color: white; padding: 40px 0; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        .hero-section h1 { font-weight: 700; margin-bottom: 10px; }
        .hero-section p { font-size: 1.1rem; margin: 0; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); border-radius: 10px; }
        .card-header { background: linear-gradient(135deg, #4a9b6f 0%, #2d6a4f 100%); color: white; border-radius: 10px 10px 0 0 !important; font-weight: 600; border: none; }
        .feature-icon { font-size: 2rem; color: #4a9b6f; margin-bottom: 15px; }
        .footer { background-color: #f8f9fa; border-top: 1px solid #dee2e6; padding: 30px 0; margin-top: 50px; color: #666; text-align: center; }
        .btn-primary { background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); border: none; font-weight: 600; }
        .btn-primary:hover { background: linear-gradient(135deg, #0056b3 0%, #003d82 100%); }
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
                        <a class="nav-link active" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="developers.php">Developers</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container-fluid">
            <h1><i class="fas fa-info-circle"></i> About This Project</h1>
            <p>Learn more about our Contact Management System</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-5">
        <!-- Project Overview -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-project-diagram"></i> Project Overview
                    </div>
                    <div class="card-body">
                        <p class="lead">The <strong>Contact Management System</strong> is a modern web application designed to help users efficiently manage their contacts.</p>
                        <p>This system provides a user-friendly interface for storing, organizing, searching, and managing contact information with ease.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="mb-4"><i class="fas fa-star"></i> Key Features</h2>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-plus-circle"></i>
                                </div>
                                <h5 class="card-title">Add Contacts</h5>
                                <p class="card-text">Easily add new contacts with their name, email, phone number, and address information.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-search"></i>
                                </div>
                                <h5 class="card-title">Search Contacts</h5>
                                <p class="card-text">Search for contacts by name, email, or phone number instantly.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-edit"></i>
                                </div>
                                <h5 class="card-title">Edit Contacts</h5>
                                <p class="card-text">Update contact information anytime with our easy-to-use edit feature.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-trash"></i>
                                </div>
                                <h5 class="card-title">Delete Contacts</h5>
                                <p class="card-text">Remove contacts that you no longer need from your system.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-list"></i>
                                </div>
                                <h5 class="card-title">View All Contacts</h5>
                                <p class="card-text">View all your contacts in a clean, organized table format.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <h5 class="card-title">Responsive Design</h5>
                                <p class="card-text">Works perfectly on desktop, tablet, and mobile devices.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Technologies Section -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-tools"></i> Technologies Used
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-3">Backend</h5>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success"></i> <strong>PHP</strong> - Server-side scripting</li>
                                    <li><i class="fas fa-check text-success"></i> <strong>MySQL</strong> - Database management</li>
                                    <li><i class="fas fa-check text-success"></i> <strong>WAMP</strong> - Development environment</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-3">Frontend</h5>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success"></i> <strong>HTML5</strong> - Structure</li>
                                    <li><i class="fas fa-check text-success"></i> <strong>Bootstrap 5</strong> - Styling</li>
                                    <li><i class="fas fa-check text-success"></i> <strong>JavaScript</strong> - Interactivity</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <a href="index.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2024 Contact Management System. All rights reserved.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>