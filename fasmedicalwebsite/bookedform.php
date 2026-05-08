<?php
// Database connection
$servername = "localhost";
$username = "root"; 
$password = "12345"; 
$dbname = "fas_medical_lab";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$full_name = $age = $phone = $email = '';
$cart_data = [];
$subtotal = $discount = $tax = $total = 0;

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['full_name'])) {
    // Validate and sanitize input
    $full_name = validate_input($_POST["full_name"]);
    $age = validate_input($_POST["age"]);
    $phone = validate_input($_POST["phone"]);
    $email = validate_input($_POST["email"]);
    
    // Get cart data
    if (isset($_POST['cart_data'])) {
        $cart_data = json_decode($_POST['cart_data'], true);
    }
    
    // Calculate totals only if cart has items
    if (!empty($cart_data)) {
        $subtotal = 0;
        foreach ($cart_data as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $discount = $subtotal * 0.10;
        $tax = $subtotal * 0.05;
        $total = $subtotal - $discount + $tax;
        
        // Insert booking into database
        $stmt = $conn->prepare("INSERT INTO bookings (full_name, age, phone, email, subtotal, discount, tax, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssddd", $full_name, $age, $phone, $email, $subtotal, $discount, $tax, $total);
        
        if ($stmt->execute()) {
            $booking_id = $stmt->insert_id;
            
            // Insert booked tests
            $test_stmt = $conn->prepare("INSERT INTO booked_tests (booking_id, test_name, price, quantity) VALUES (?, ?, ?, ?)");
            
            foreach ($cart_data as $item) {
                $test_stmt->bind_param("isdi", $booking_id, $item['name'], $item['price'], $item['quantity']);
                $test_stmt->execute();
            }
            
            $test_stmt->close();
            
            // Clear the cart
            echo '<script>localStorage.removeItem("cart");</script>';
        } else {
            $error = "Error: " . $stmt->error;
        }
        
        // Redirect to success page
    $stmt->close(); // ✅ now reachable
header("Location: payment_success.php?booking_id=".$booking_id);
exit();

    }
}

function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAS Medical Laboratory</title>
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
        }
        
        /* Header Styles */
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
            margin-left:180px;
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
        
        /* Booking Section */
        .booking-section {
            padding: 60px 0;
            background-color: #f9f9f9;
            min-height: calc(100vh - 150px);
        }
        
        .section-title {
            color: var(--secondary-color);
            font-weight: 700;
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }
        
        .back-btn {
            background-color: var(--secondary-color);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
            margin-bottom: 20px;
        }
        
        .back-btn:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }
        
        .booking-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--secondary-color);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(3, 152, 158, 0.25);
        }
        
        .is-invalid {
            border-color: #dc3545;
        }
        
        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875em;
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
            margin-top: 30px;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
        }
        
        .table th {
            font-weight: 600;
            padding: 15px;
        }
        
        .table td {
            padding: 15px;
            vertical-align: middle;
        }
        
        .remove-btn {
            color: #ff4757;
            background: none;
            border: none;
            font-size: 18px;
            transition: all 0.3s;
        }
        
        .remove-btn:hover {
            transform: scale(1.2);
        }
        
        .summary-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 25px;
        }
        
        .summary-title {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .summary-total {
            font-weight: 700;
            font-size: 18px;
            color: var(--secondary-color);
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .btn-checkout {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            margin-top: 20px;
        }
        
        .btn-checkout:hover {
            background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        /* Footer Styles */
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
            .mobile-menu-btn {
                display: block;
            }
            
            .desktop-nav {
                display: none;
            }
            
            .table td, .table th {
                padding: 10px 5px;
            }
        }
        
        @media (max-width: 576px) {
            .footer {
                text-align: center;
            }
            
            .social-icons {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Sidebar -->
    <div class="mobile-sidebar" id="mobileSidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="Images/faslogo.jpeg" alt="Testing.com Logo">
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
                        <img src="Images/faslogo.jpeg" alt="FAS Medical Laboratory Logo">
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

    <!-- Booking Section -->
    <section class="booking-section">
        <div class="container">
            <button class="back-btn" onclick="window.history.back()">
                <i class="fas fa-arrow-left me-2"></i>Back to Tests
            </button>
            
            <h2 class="section-title">Checkout</h2>
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="booking-card">
                        <form id="bookingForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                            <input type="hidden" name="cart_data" id="cartData" value="<?php echo isset($_POST['cart_data']) ? htmlspecialchars($_POST['cart_data']) : ''; ?>">
                            
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <label for="full_name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" required>
                                    <div class="invalid-feedback">Please enter a valid name (no numbers or special characters)</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="age" class="form-label">Age</label>
                                    <input type="number" class="form-control" id="age" name="age" min="1" max="120" required>
                                    <div class="invalid-feedback">Please enter a valid age (1-120)</div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                    <div class="invalid-feedback">Please enter a valid phone number (07xxxxxxxx)</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                    <div class="invalid-feedback">Please enter a valid email address</div>
                                </div>
                            </div>
                            
                            <h5 class="summary-title">Selected Tests</h5>
                            <div class="table-responsive">
                                <table class="table" id="testsTable">
                                    <thead>
                                        <tr>
                                            <th>Test Name</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="testsTableBody">
                                        <?php
                                        $cart_data = isset($_POST['cart_data']) ? json_decode($_POST['cart_data'], true) : [];
                                        
                                        if (empty($cart_data)) {
                                            echo '<tr><td colspan="5" class="text-center">No tests selected</td></tr>';
                                        } else {
                                            foreach ($cart_data as $item) {
                                                echo '<tr>
                                                    <td>'.htmlspecialchars($item['name']).'</td>
                                                    <td>Rs. '.htmlspecialchars($item['price']).'</td>
                                                    <td>'.htmlspecialchars($item['quantity']).'</td>
                                                    <td>Rs. '.($item['price'] * $item['quantity']).'</td>
                                                    <td>
                                                        <button type="button" class="remove-btn" onclick="removeItem(this)">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </td>
                                                </tr>';
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="summary-card">
                        <h5 class="summary-title">Order Summary</h5>
                        
                        <div class="summary-item">
                            <span>Subtotal:</span>
                            <span id="subtotal">Rs. 
                                <?php 
                                $subtotal = 0;
                                if (!empty($cart_data)) {
                                    foreach ($cart_data as $item) {
                                        $subtotal += $item['price'] * $item['quantity'];
                                    }
                                }
                                echo $subtotal;
                                ?>
                            </span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Discount (10%):</span>
                            <span id="discount">Rs. <?php echo $subtotal * 0.10; ?></span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Tax (5%):</span>
                            <span id="tax">Rs. <?php echo $subtotal * 0.05; ?></span>
                        </div>
                        
                        <div class="summary-item summary-total">
                            <span>Total:</span>
                            <span id="total">Rs. <?php echo $subtotal - ($subtotal * 0.10) + ($subtotal * 0.05); ?></span>
                        </div>
                        
                        <a href="payment_success.php"><button type="submit" form="bookingForm" class="btn btn-checkout">Pay Now</button></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                        <p>&copy; <?php echo date("Y"); ?>  FAS Medical Laboratary. All rights reserved.</p>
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
            
            // Form validation
            setupFormValidation();
        });
        
        function removeItem(button) {
            const row = button.closest('tr');
            row.remove();
            
            // Update the cart data in the hidden input
            updateCartData();
            
            // Update the summary
            updateSummary();
        }
        
        function updateCartData() {
            const tableBody = document.getElementById('testsTableBody');
            const rows = tableBody.querySelectorAll('tr');
            const cartData = [];
            
            rows.forEach(row => {
                if (row.cells.length > 1) { // Skip the "No tests selected" row
                    const name = row.cells[0].textContent;
                    const price = parseFloat(row.cells[1].textContent.replace('Rs. ', ''));
                    const quantity = parseInt(row.cells[2].textContent);
                    
                    cartData.push({
                        name: name,
                        price: price,
                        quantity: quantity
                    });
                }
            });
            
            document.getElementById('cartData').value = JSON.stringify(cartData);
            
            // If no items left, show the empty message
            if (cartData.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center">No tests selected</td></tr>';
            }
            
            return cartData;
        }
        
        function updateSummary() {
            const cartData = updateCartData();
            let subtotal = 0;
            
            cartData.forEach(item => {
                subtotal += item.price * item.quantity;
            });
            
            const discount = subtotal * 0.10;
            const tax = subtotal * 0.05;
            const total = subtotal - discount + tax;
            
            document.getElementById('subtotal').textContent = 'Rs. ' + subtotal.toFixed(2);
            document.getElementById('discount').textContent = 'Rs. ' + discount.toFixed(2);
            document.getElementById('tax').textContent = 'Rs. ' + tax.toFixed(2);
            document.getElementById('total').textContent = 'Rs. ' + total.toFixed(2);
        }
        
        function setupFormValidation() {
            const form = document.getElementById('bookingForm');
            const fullName = document.getElementById('full_name');
            const age = document.getElementById('age');
            const phone = document.getElementById('phone');
            const email = document.getElementById('email');
            
            // Name validation (no numbers or special characters)
            fullName.addEventListener('input', function() {
                const regex = /^[a-zA-Z\s]*$/;
                if (!regex.test(this.value)) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
            
            // Age validation (1-120)
            age.addEventListener('input', function() {
                if (this.value < 1 || this.value > 120) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
            
            // Phone validation (07xxxxxxxx)
            phone.addEventListener('input', function() {
                const regex = /^07\d{8}$/;
                if (!regex.test(this.value)) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
            
            // Email validation (basic check)
            email.addEventListener('input', function() {
                const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!regex.test(this.value)) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
            
            // Form submission validation
            form.addEventListener('submit', function(event) {
                let isValid = true;
                
                // Check name
                const nameRegex = /^[a-zA-Z\s]*$/;
                if (!nameRegex.test(fullName.value)) {
                    fullName.classList.add('is-invalid');
                    isValid = false;
                }
                
                // Check age
                if (age.value < 1 || age.value > 120) {
                    age.classList.add('is-invalid');
                    isValid = false;
                }
                
                // Check phone
                const phoneRegex = /^07\d{8}$/;
                if (!phoneRegex.test(phone.value)) {
                    phone.classList.add('is-invalid');
                    isValid = false;
                }
                
                // Check email
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email.value)) {
                    email.classList.add('is-invalid');
                    isValid = false;
                }
                
                // Check cart
                const cartData = JSON.parse(document.getElementById('cartData').value || '[]');
                if (cartData.length === 0) {
                    alert('Please select at least one test');
                    isValid = false;
                }
                
                if (!isValid) {
                    event.preventDefault();
                    event.stopPropagation();
                }
            });
        }
    </script>
</body>
</html>