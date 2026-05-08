<?php
// Database connection
$servername = "localhost";
$username = "root"; // Change to your MySQL username
$password = "12345"; // Change to your MySQL password
$dbname = "fas_medical_lab";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get booking ID from URL
$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch booking details
$booking = [];
$tests = [];

if ($booking_id > 0) {
    // Get booking info
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    $stmt->close();
    
    // Get booked tests
    $stmt = $conn->prepare("SELECT * FROM booked_tests WHERE booking_id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tests = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

$conn->close();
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
            margin-left:200px;
        }
        
        .sign-in-btn:hover {
            color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .sign-in-btn i {
            margin-right: 8px;
            font-size: 18px;
        }
        
        /* View Section */
        .view-section {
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
        
        .booking-details {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin: 30px auto;
            max-width: 800px;
        }
        
        .details-title {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        .details-row {
            display: flex;
            margin-bottom: 15px;
        }
        
        .details-label {
            font-weight: 600;
            color: var(--secondary-color);
            min-width: 150px;
        }
        
        .details-value {
            flex-grow: 1;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .status-received {
            background-color: #d4edda;
            color: #155724;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .table-responsive {
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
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
        
        .btn-back {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 30px;
        }
        
        .btn-back:hover {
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
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-6 col-md-3">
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

    <!-- View Section -->
    <section class="view-section">
        <div class="container">
            <h2 class="section-title">Booking Details</h2>
            
            <?php if (!empty($booking)): ?>
            <div class="booking-details">
                <h4 class="details-title">Booking Information</h4>
                
                <div class="details-row">
                    <div class="details-label">Booking ID:</div>
                    <div class="details-value"><?php echo htmlspecialchars($booking['id']); ?></div>
                </div>
                
                <div class="details-row">
                    <div class="details-label">Full Name:</div>
                    <div class="details-value"><?php echo htmlspecialchars($booking['full_name']); ?></div>
                </div>
                
                <div class="details-row">
                    <div class="details-label">Age:</div>
                    <div class="details-value"><?php echo htmlspecialchars($booking['age']); ?></div>
                </div>
                
                <div class="details-row">
                    <div class="details-label">Phone:</div>
                    <div class="details-value"><?php echo htmlspecialchars($booking['phone']); ?></div>
                </div>
                
                <div class="details-row">
                    <div class="details-label">Email:</div>
                    <div class="details-value"><?php echo htmlspecialchars($booking['email']); ?></div>
                </div>
                
                <div class="details-row">
                    <div class="details-label">Booking Date:</div>
                    <div class="details-value"><?php echo date('F j, Y', strtotime($booking['created_at'])); ?></div>
                </div>
                
                <div class="details-row">
                    <div class="details-label">Payment Status:</div>
                    <div class="details-value">
                        <?php if ($booking['payment_status'] == 'Pending'): ?>
                            <span class="status-pending">Pending</span>
                        <?php else: ?>
                            <span class="status-received">Received</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <h5 class="details-title" style="margin-top: 30px;">Booked Tests</h5>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Test Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tests as $test): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($test['test_name']); ?></td>
                                <td>Rs. <?php echo number_format($test['price'], 2); ?></td>
                                <td><?php echo htmlspecialchars($test['quantity']); ?></td>
                                <td>Rs. <?php echo number_format($test['price'] * $test['quantity'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="details-row">
                    <div class="details-label">Subtotal:</div>
                    <div class="details-value">Rs. <?php echo number_format($booking['subtotal'], 2); ?></div>
                </div>
                
                <div class="details-row">
                    <div class="details-label">Discount (10%):</div>
                    <div class="details-value">Rs. <?php echo number_format($booking['discount'], 2); ?></div>
                </div>
                
                <div class="details-row">
                    <div class="details-label">Tax (5%):</div>
                    <div class="details-value">Rs. <?php echo number_format($booking['tax'], 2); ?></div>
                </div>
                
                <div class="details-row" style="margin-top: 15px;">
                    <div class="details-label" style="font-size: 18px;">Total:</div>
                    <div class="details-value" style="font-size: 18px; font-weight: 600;">Rs. <?php echo number_format($booking['total'], 2); ?></div>
                </div>
            </div>
            <?php else: ?>
            <div class="alert alert-danger">
                Booking not found.
            </div>
            <?php endif; ?>
            
            <a href="admin_bookings.php" class="btn btn-back">Back to Bookings</a>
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
</body>
</html>