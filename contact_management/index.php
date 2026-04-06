<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Management System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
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
            padding: 40px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .hero-section h1 {
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .hero-section p {
            font-size: 1.1rem;
            margin: 0;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            background: linear-gradient(135deg, #4a9b6f 0%, #2d6a4f 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            border: none;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #0056b3 0%, #003d82 100%);
        }
        
        .btn-warning {
            background-color: #ffc107;
            color: #333;
            font-weight: 600;
            border: none;
        }
        
        .btn-warning:hover {
            background-color: #e0a800;
            color: #333;
        }
        
        .btn-danger {
            background-color: #dc3545;
            border: none;
            font-weight: 600;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
        
        .table {
            background-color: white;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-top: 2px solid #dee2e6;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .form-control:focus {
            border-color: #4a9b6f;
            box-shadow: 0 0 0 0.2rem rgba(74, 155, 111, 0.25);
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding-right: 40px;
        }
        
        .search-btn {
            position: absolute;
            right: 0;
            top: 0;
            background: #007bff;
            border: 1px solid #007bff;
        }
        
        .search-btn:hover {
            background: #0056b3;
        }
        
        .footer {
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
            padding: 30px 0;
            margin-top: 50px;
            color: #666;
            text-align: center;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            font-weight: 500;
        }
        
        .modal-content {
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #f04832 0%, #2d6a4f 100%);
            color: white;
            border: none;
            border-radius: 10px 10px 0 0;
        }
        
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
        
        .actions {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
        
        .actions .btn {
            padding: 5px 10px;
            font-size: 0.875rem;
        }
        
        @media (max-width: 768px) {
            .actions {
                flex-direction: column;
            }
            
            .navbar-nav .nav-link {
                margin-left: 0;
                padding: 0.5rem 0;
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
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                   <li class="nav-item">
    <a class="nav-link" href="about.php">About the Project</a>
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
            <h1><i class="fas fa-users"></i> Contact Management System</h1>
            <p>Manage Your Contacts Efficiently</p>
        </div>
    </div>

    <!-- Main Container -->
    <div class="container-fluid py-4">
        <!-- Alert Container -->
        <div id="alertContainer"></div>

        <!-- Main Content -->
        <div class="row">
            <!-- Add Contact Form -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-plus-circle"></i> Add New Contact
                    </div>
                    <div class="card-body">
                        <form id="addContactForm">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="phone" name="phone">
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save"></i> Add Contact
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contacts List -->
            <div class="col-lg-8 col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-list"></i> Contact List
                    </div>
                    <div class="card-body">
                        <!-- Search Bar -->
                        <div class="mb-3 search-box">
                            <input type="text" class="form-control" id="searchInput" placeholder="Search by name, email, or phone...">
                            <button class="btn btn-primary search-btn" id="searchBtn" title="Search">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-user"></i> Name</th>
                                        <th><i class="fas fa-envelope"></i> Email</th>
                                        <th><i class="fas fa-phone"></i> Phone</th>
                                        <th><i class="fas fa-map-marker-alt"></i> Address</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="contactsTableBody">
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fas fa-spinner fa-spin"></i> Loading...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit"></i> Edit Contact
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="editContactForm">
                        <input type="hidden" id="editId">

                        <div class="mb-3">
                            <label for="editName" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editName" required>
                        </div>

                        <div class="mb-3">
                            <label for="editEmail" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="editEmail" required>
                        </div>

                        <div class="mb-3">
                            <label for="editPhone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="editPhone">
                        </div>

                        <div class="mb-3">
                            <label for="editAddress" class="form-label">Address</label>
                            <textarea class="form-control" id="editAddress" rows="3"></textarea>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveContact()">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2026 Contact Management System.  </p>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>