<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "12345";
$dbname = "fas_medical_lab";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$errors = [];
$success = false;
$customer = [];

// Fetch customer data if ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $customer = $result->fetch_assoc();
    } else {
        header("Location: customers.php");
        exit();
    }
    $stmt->close();
} else {
    header("Location: customers.php");
    exit();
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize inputs
    $full_name = trim($_POST['full_name']);
    $age = trim($_POST['age']);
    $address = trim($_POST['address']);
    $gender = trim($_POST['gender']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    
    // Validate Full Name (no numbers or special characters)
    if (!preg_match("/^[a-zA-Z ]*$/", $full_name)) {
        $errors['full_name'] = "Only letters and white space allowed";
    }
    
    // Validate Age (positive number, not zero)
    if (!is_numeric($age) || $age <= 0) {
        $errors['age'] = "Age must be a positive number";
    }
    
    // Validate Phone (starts with 07 and 10 digits)
    if (!preg_match("/^07\d{8}$/", $phone)) {
        $errors['phone'] = "Phone must start with 07 and be 10 digits";
    }
    
    // Validate Email (must contain @gmail.com)
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !strpos($email, '@gmail.com')) {
        $errors['email'] = "Valid @gmail.com email required";
    }
    
    // Check if username already exists (excluding current customer)
    $stmt = $conn->prepare("SELECT id FROM customers WHERE username = ? AND id != ?");
    $stmt->bind_param("si", $username, $id);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $errors['username'] = "Username already taken";
    }
    $stmt->close();
    
    // If no errors, update the customer
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE customers SET full_name = ?, age = ?, address = ?, gender = ?, phone = ?, email = ?, username = ? WHERE id = ?");
        $stmt->bind_param("sisssssi", $full_name, $age, $address, $gender, $phone, $email, $username, $id);
        
        if ($stmt->execute()) {
            $success = true;
            // Update the customer array with new values
            $customer['full_name'] = $full_name;
            $customer['age'] = $age;
            $customer['address'] = $address;
            $customer['gender'] = $gender;
            $customer['phone'] = $phone;
            $customer['email'] = $email;
            $customer['username'] = $username;
        } else {
            $errors['database'] = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAS Medical Laboratory - Edit Customer</title>
    <link rel="icon" type="image/jpeg" href="Images/faslogo.jpeg">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #03989e;
            --secondary-color: #004aad;
            --white-color: #ffffff;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            background-color: #f8f9fa;
        }
        
        /* Header Styles (same as index.php) */
        .header {
            background-color: var(--white-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 15px 0;
        }
        
        .logo {
            height: 80px;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: 700;
            font-size: 24px;
            display: flex;
            align-items: center;
        }
        
        .logo img {
            height: 100%;
            width: 80px;
            margin-right: 10px;
        }
        
        .nav-link {
            color: #333;
            font-weight: 500;
            margin: 0 10px;
            position: relative;
            transition: color 0.3s;
        }
        
        .nav-link:hover {
            color: var(--primary-color);
        }
        
        .nav-link.active {
            color: var(--primary-color);
        }
        
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }
        
        .sign-in-btn {
            display: flex;
            align-items: center;
            color: var(--secondary-color);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            margin-left: 200px;
        }
        
        .sign-in-btn:hover {
            color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .sign-in-btn i {
            margin-right: 8px;
            font-size: 18px;
        }
        
        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: var(--secondary-color);
        }
        
        /* Mobile Sidebar */
        .mobile-sidebar {
            position: fixed;
            top: 0;
            left: -300px;
            width: 280px;
            height: 100vh;
            background-color: var(--white-color);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1100;
            transition: left 0.3s ease;
            padding: 20px;
            overflow-y: auto;
        }
        
        .mobile-sidebar.active {
            left: 0;
        }
        
        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .sidebar-logo {
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .close-sidebar {
            background: none;
            border: none;
            font-size: 24px;
            color: #666;
        }
        
        .sidebar-nav {
            list-style: none;
            padding: 0;
        }
        
        .sidebar-nav li {
            margin-bottom: 15px;
        }
        
        .sidebar-nav a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            font-size: 18px;
            transition: color 0.3s;
        }
        
        .sidebar-nav a:hover {
            color: var(--primary-color);
        }
        
        .sidebar-nav a.active {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1050;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
        }
        
        .overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        /* Edit Form Styles */
        .edit-container {
            max-width: 600px;
            margin: 80px auto;
            padding: 40px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .edit-title {
            color: var(--secondary-color);
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-control {
            height: 50px;
            border-radius: 8px;
            border: 1px solid #ddd;
            padding-left: 15px;
            margin-bottom: 20px;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(3, 152, 158, 0.25);
        }
        
        .form-select {
            height: 50px;
            border-radius: 8px;
            border: 1px solid #ddd;
            padding-left: 15px;
            margin-bottom: 20px;
        }
        
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(3, 152, 158, 0.25);
        }
        
        .btn-update {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 74, 173, 0.4);
            color: white;
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
            color: white;
        }
        
        .is-invalid {
            border-color: #dc3545;
        }
        
        .invalid-feedback {
            color: #dc3545;
            margin-top: -15px;
            margin-bottom: 15px;
            font-size: 0.875em;
        }
        
        .alert-success {
            background-color: #d1e7dd;
            color: #0f5132;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        /* Footer Styles (same as index.php) */
        .footer {
            background-color: #f8f9fa;
            padding: 60px 0 20px;
            color: #555;
        }
        
        .footer-title {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
        }
        
        .footer-links i {
            margin-top: 3px;
            min-width: 20px;
        }
        
        .footer-links a {
            color: #555;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: var(--primary-color);
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-icons a {
            color: var(--secondary-color);
            font-size: 1.5rem;
            transition: all 0.3s;
        }
        
        .social-icons a:hover {
            color: var(--primary-color);
            transform: translateY(-3px);
        }
        
        .copyright {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #777;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .edit-container {
                margin: 40px auto;
                padding: 30px 20px;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .desktop-nav {
                display: none;
            }
            
            .sign-in-btn {
                margin-left: 0;
            }
        }
        
        @media (max-width: 576px) {
            .edit-container {
                margin: 30px 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Sidebar -->
    <div class="mobile-sidebar" id="mobileSidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="Images/faslogo.jpg" alt="Testing.com Logo">
            </div>
            <button class="close-sidebar" id="closeSidebar">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <ul class="sidebar-nav">
            <li><a href="index.php">Home</a></li>
            <li><a href="ourtests.php">Our Tests</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
            <li><a href="aboutus.php">About Us</a></li>
            <li><a href="signin.php"><i class="fas fa-user-circle me-2"></i>Sign In</a></li>
        </ul>
    </div>
    
    <div class="overlay" id="overlay"></div>

    <!-- Header Section -->
    <header class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-6 col-md-3">
                    <button class="mobile-menu-btn me-3" id="mobileMenuBtn">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="logo">
                        <img src="Images/faslogo.jpg" alt="FAS Medical Laboratory Logo">
                    </div>
                </div>
                <div class="col-md-6 d-none d-md-block">
                    <nav class="navbar navbar-expand-lg justify-content-center desktop-nav">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="ourtests.php">Our Tests</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="services.php">Services</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contactus.php">Contact Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="aboutus.php">About Us</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="col-6 col-md-3 text-end">
                    <a href="signin.php" class="sign-in-btn">
                        <i class="fas fa-user-circle"></i>
                        <span class="d-none d-md-inline">Sign In</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Edit Customer Form Section -->
    <div class="container">
        <div class="edit-container">
            <h2 class="edit-title">Edit Customer</h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    Customer updated successfully!
                </div>
            <?php endif; ?>
            
            <form id="editForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . '?id=' . $customer['id']); ?>">
                <div class="mb-3">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" class="form-control <?php echo isset($errors['full_name']) ? 'is-invalid' : ''; ?>" 
                           id="full_name" name="full_name" placeholder="Full Name" 
                           value="<?php echo htmlspecialchars($customer['full_name']); ?>" required>
                    <?php if (isset($errors['full_name'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['full_name']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <label for="age" class="form-label">Age</label>
                    <input type="number" class="form-control <?php echo isset($errors['age']) ? 'is-invalid' : ''; ?>" 
                           id="age" name="age" placeholder="Age" 
                           value="<?php echo $customer['age']; ?>" required>
                    <?php if (isset($errors['age'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['age']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control" id="address" name="address" 
                              placeholder="Address" rows="3" required><?php echo htmlspecialchars($customer['address']); ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-select" id="gender" name="gender" required>
                        <option value="Male" <?php echo ($customer['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($customer['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" 
                           id="phone" name="phone" placeholder="Phone Number (07XXXXXXXX)" 
                           value="<?php echo htmlspecialchars($customer['phone']); ?>" required>
                    <?php if (isset($errors['phone'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['phone']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                           id="email" name="email" placeholder="Email (must be @gmail.com)" 
                           value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>" 
                           id="username" name="username" placeholder="Username" 
                           value="<?php echo htmlspecialchars($customer['username']); ?>" required>
                    <?php if (isset($errors['username'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['username']; ?></div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-update">Update Customer</button>
                <a href="customers.php" class="btn btn-back">Back to Customers</a>
            </form>
        </div>
    </div>

    <!-- Footer Section -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Location</h5>
                    <ul class="footer-links">
                        <li>
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Faculty of Applied Science,<br>
                            Sammanthurai
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Contact</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-phone me-2"></i> +94 74 017 1319</li>
                        <li><i class="fas fa-envelope me-2"></i> thanis@gmail.com</li>
                        <li>
                            <i class="fas fa-globe me-2"></i>
                            www.fasmedical.com
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Opening Hours</h5>
                    <ul class="footer-links">
                        <li>Monday - Friday: 8:00 AM - 6:00 PM</li>
                        <li>Saturday: 9:00 AM - 4:00 PM</li>
                        <li>Sunday: Closed</li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Follow Us</h5>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="copyright">
                        <p>&copy; <?php echo date("Y"); ?> Testing.com. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <script>
        // Mobile Sidebar Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const closeSidebar = document.getElementById('closeSidebar');
            const mobileSidebar = document.getElementById('mobileSidebar');
            const overlay = document.getElementById('overlay');
            
            // Toggle sidebar when menu button is clicked
            mobileMenuBtn.addEventListener('click', function() {
                mobileSidebar.classList.add('active');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
            
            // Close sidebar when close button is clicked
            closeSidebar.addEventListener('click', function() {
                mobileSidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            });
            
            // Close sidebar when overlay is clicked
            overlay.addEventListener('click', function() {
                mobileSidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            });
            
            // Add active class to current nav link
            const navLinks = document.querySelectorAll('.nav-link, .sidebar-nav a');
            const currentPage = window.location.pathname.split('/').pop() || 'index.php';
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
                
                link.addEventListener('click', function(e) {
                    if (this.classList.contains('sidebar-nav')) return;
                    
                    navLinks.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Close sidebar if mobile
                    if (window.innerWidth <= 768) {
                        mobileSidebar.classList.remove('active');
                        overlay.classList.remove('active');
                        document.body.style.overflow = 'auto';
                    }
                });
            });
            
            // Close sidebar when window is resized above 768px
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    mobileSidebar.classList.remove('active');
                    overlay.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });

            // Phone number validation
            const phoneInput = document.getElementById('phone');
            phoneInput.addEventListener('input', function(e) {
                // Remove any non-digit characters
                this.value = this.value.replace(/\D/g, '');
                
                // Ensure it starts with 07
                if (this.value.length > 0 && !this.value.startsWith('07')) {
                    this.value = '07' + this.value.substring(2);
                }
                
                // Limit to 10 characters
                if (this.value.length > 10) {
                    this.value = this.value.substring(0, 10);
                }
            });
        });
    </script>
</body>
</html>