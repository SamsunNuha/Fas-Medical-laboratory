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
        
        .table-responsive {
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
        
        .quantity-control {
            display: flex;
            align-items: center;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #f0f0f0;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .quantity-btn:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        .quantity-input {
            width: 40px;
            text-align: center;
            border: none;
            font-weight: 500;
            margin: 0 5px;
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
        
        .empty-cart {
            text-align: center;
            padding: 50px 0;
        }
        
        .empty-cart-icon {
            font-size: 80px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .empty-cart-text {
            font-size: 18px;
            color: #777;
            margin-bottom: 30px;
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
            .quantity-control {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .quantity-input {
                margin: 5px 0;
            }
            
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
            <li><a href="#">Contact Us</a></li>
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

    <!-- Booking Section -->
    <section class="booking-section">
        <div class="container">
            <button class="back-btn" onclick="window.history.back()">
                <i class="fas fa-arrow-left me-2"></i>Back to Tests
            </button>
            
            <h2 class="section-title">Your Booked Tests</h2>
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="booking-card" id="bookingCard">
                        <!-- Tests will be loaded here dynamically -->
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="summary-card">
                        <h5 class="summary-title">Order Summary</h5>
                        
                        <div class="summary-item">
                            <span>Subtotal:</span>
                            <span id="subtotal">Rs. 0</span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Discount:</span>
                            <span>Rs. 0</span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Tax:</span>
                            <span>Rs. 0</span>
                        </div>
                        
                        <div class="summary-item summary-total">
                            <span>Total:</span>
                            <span id="total">Rs. 0</span>
                        </div>
                        
                        <a href="bookedform.php"><button class="btn btn-checkout" id="checkoutBtn">Proceed to Checkout</button></a>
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
            // Previous mobile sidebar code remains the same

            // Load cart items
            loadCartItems();
        });
        
        // Cart functionality
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        function loadCartItems() {
            const bookingCard = document.getElementById('bookingCard');
            
            if (cart.length === 0) {
                bookingCard.innerHTML = `
                    <div class="empty-cart">
                        <div class="empty-cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h4>Your cart is empty</h4>
                        <p class="empty-cart-text">You haven't added any tests to your cart yet.</p>
                        <a href="ourtests.php" class="btn btn-primary">Browse Tests</a>
                    </div>
                `;
                document.getElementById('checkoutBtn').style.display = 'none';
                updateSummary();
                return;
            }
            
            let html = `
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Test Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            cart.forEach((item, index) => {
                html += `
                    <tr>
                        <td>${item.name}</td>
                        <td>Rs. ${item.price}</td>
                        <td>
                            <div class="quantity-control">
                                <button class="quantity-btn" onclick="updateQuantity(${index}, -1)">-</button>
                                <input type="text" class="quantity-input" value="${item.quantity}" readonly>
                                <button class="quantity-btn" onclick="updateQuantity(${index}, 1)">+</button>
                            </div>
                        </td>
                        <td>Rs. ${item.price * item.quantity}</td>
                        <td>
                            <button class="remove-btn" onclick="removeItem(${index})">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            
            bookingCard.innerHTML = html;
            updateSummary();
        }
        
        function updateQuantity(index, change) {
            const newQuantity = cart[index].quantity + change;
            
            if (newQuantity < 1) {
                removeItem(index);
                return;
            }
            
            cart[index].quantity = newQuantity;
            localStorage.setItem('cart', JSON.stringify(cart));
            loadCartItems();
        }
        
        function removeItem(index) {
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            loadCartItems();
            
            // Update cart count in other pages
            if (typeof updateCartCount === 'function') {
                updateCartCount();
            }
        }
        
        function updateSummary() {
            const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            const tax = 0; // You can add tax calculation here if needed
            const total = subtotal + tax;
            
            document.getElementById('subtotal').textContent = `Rs. ${subtotal}`;
            document.getElementById('total').textContent = `Rs. ${total}`;
        }
        
        // Updated checkout function to pass cart data
        document.getElementById('checkoutBtn').addEventListener('click', function() {
            // Create a form element
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'bookedform.php';
            
            // Add cart data as hidden input
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'cart_data';
            input.value = JSON.stringify(cart);
            form.appendChild(input);
            
            // Add the form to the body and submit it
            document.body.appendChild(form);
            form.submit();
        });
    </script>

</body>
</html>