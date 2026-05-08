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
        
        /* Tests Section */
        .tests-section {
            padding: 80px 0;
            background-color: #f9f9f9;
        }
        
        .section-title {
            color: var(--secondary-color);
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }
        
        .test-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .test-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .test-img {
            height: 200px;
            overflow: hidden;
        }
        
        .test-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .test-card:hover .test-img img {
            transform: scale(1.05);
        }
        
        .test-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .test-title {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .test-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            flex-grow: 1;
        }
        
        .test-price {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 15px;
        }
        
        .btn-book {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-book:hover {
            background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
            color: white;
            transform: translateY(-2px);
        }
        
        /* Booking Cart Button */
        .booking-cart {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
        
        .cart-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            position: relative;
        }
        
        .cart-btn:hover {
            transform: scale(1.1) translateY(-5px);
        }
        
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ff4757;
            color: white;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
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
        @media (max-width: 992px) {
            .test-img {
                height: 180px;
            }
        }
        
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
            
            .desktop-nav {
                display: none;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
        }
        
        @media (max-width: 576px) {
            .test-img {
                height: 150px;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
            
            .footer {
                text-align: center;
            }
            
            .social-icons {
                justify-content: center;
            }
            
            .booking-cart {
                bottom: 20px;
                right: 20px;
            }
            
            .cart-btn {
                width: 50px;
                height: 50px;
                font-size: 18px;
            }
            
            .cart-count {
                width: 20px;
                height: 20px;
                font-size: 10px;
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
            <li><a href="ourtests.php" class="active">Our Tests</a></li>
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
                                <a class="nav-link active" href="ourtests.php">Our Tests</a>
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

    <!-- Tests Section -->
    <section class="tests-section">
        <div class="container">
            <h2 class="section-title">Our Laboratory Tests</h2>
            <div class="row">
                <!-- Test 1 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l1.jpeg" alt="Basic Health Check">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Basic Health Check</h5>
                            <p class="test-description">Complete blood count, cholesterol, glucose, and basic metabolic panel to assess your overall health.</p>
                            <div class="test-price">Rs. 700</div>
                            <button class="btn btn-book" onclick="addToCart('Basic Health Check', 700)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 2 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l2.jpeg" alt="Diabetes Care">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Diabetes Care</h5>
                            <p class="test-description">Comprehensive diabetes screening including fasting glucose, HbA1c, and insulin levels.</p>
                            <div class="test-price">Rs. 1300</div>
                            <button class="btn btn-book" onclick="addToCart('Diabetes Care', 1300)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 3 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l3.jpeg" alt="Cardiac Screening">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Cardiac Screening</h5>
                            <p class="test-description">Tests for heart health including lipid profile, CRP, and other cardiac markers.</p>
                            <div class="test-price">Rs. 1400</div>
                            <button class="btn btn-book" onclick="addToCart('Cardiac Screening', 1400)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 4 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l4.jpeg" alt="Women Wellness">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Women Wellness</h5>
                            <p class="test-description">Comprehensive panel for women including hormonal tests, vitamin D, and bone health.</p>
                            <div class="test-price">Rs. 1500</div>
                            <button class="btn btn-book" onclick="addToCart('Women Wellness', 1500)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 5 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l5.jpeg" alt="Senior Citizen">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Senior Citizen</h5>
                            <p class="test-description">Specialized tests for elderly including kidney function, liver function, and diabetes screening.</p>
                            <div class="test-price">Rs. 1700</div>
                            <button class="btn btn-book" onclick="addToCart('Senior Citizen', 1700)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 6 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l6.jpeg" alt="Child Care">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Child Care</h5>
                            <p class="test-description">Essential tests for children including complete blood count, iron levels, and vitamin tests.</p>
                            <div class="test-price">Rs. 1000</div>
                            <button class="btn btn-book" onclick="addToCart('Child Care', 1000)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 7 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l7.jpeg" alt="Fever Package">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Fever Package</h5>
                            <p class="test-description">Tests to diagnose fever causes including CBC, malaria, dengue, and typhoid tests.</p>
                            <div class="test-price">Rs. 650</div>
                            <button class="btn btn-book" onclick="addToCart('Fever Package', 650)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 8 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="https://images.unsplash.com/photo-1584483766114-2cea6facdf57?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Post COVID Care">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Post COVID Care</h5>
                            <p class="test-description">Tests to assess recovery after COVID including D-dimer, CRP, and complete blood count.</p>
                            <div class="test-price">Rs. 1100</div>
                            <button class="btn btn-book" onclick="addToCart('Post COVID Care', 1100)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 9 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l9.jpeg" alt="Dental Care">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Dental Care</h5>
                            <p class="test-description">Tests related to dental health including calcium, vitamin D, and infection markers.</p>
                            <div class="test-price">Rs. 950</div>
                            <button class="btn btn-book" onclick="addToCart('Dental Care', 950)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 10 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l10.jpeg" alt="Eye Checkup">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Eye Checkup</h5>
                            <p class="test-description">Tests for eye health including vitamin A, blood sugar, and other related markers.</p>
                            <div class="test-price">Rs. 1200</div>
                            <button class="btn btn-book" onclick="addToCart('Eye Checkup', 1200)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 11 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l11.jpeg" alt="Complete Fitness">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Complete Fitness</h5>
                            <p class="test-description">Comprehensive fitness assessment including muscle enzymes, lipid profile, and metabolic panel.</p>
                            <div class="test-price">Rs. 1300</div>
                            <button class="btn btn-book" onclick="addToCart('Complete Fitness', 1300)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 12 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l12.jpeg" alt="Thyroid Checkup">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Thyroid Checkup</h5>
                            <p class="test-description">Complete thyroid profile including T3, T4, TSH, and thyroid antibodies.</p>
                            <div class="test-price">Rs. 1400</div>
                            <button class="btn btn-book" onclick="addToCart('Thyroid Checkup', 1400)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 13 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l13.jpeg" alt="Allergy Testing">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Allergy Testing</h5>
                            <p class="test-description">Tests for common allergies including food, dust, pollen, and other environmental allergens.</p>
                            <div class="test-price">Rs. 600</div>
                            <button class="btn btn-book" onclick="addToCart('Allergy Testing', 600)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 14 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l14.jpeg" alt="Cancer Testing">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Cancer Testing</h5>
                            <p class="test-description">Screening tests for various cancers including tumor markers and genetic predisposition.</p>
                            <div class="test-price">Rs. 2000</div>
                            <button class="btn btn-book" onclick="addToCart('Cancer Testing', 2000)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 15 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l15.jpeg" alt="Hormone Testing">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Hormone Testing</h5>
                            <p class="test-description">Comprehensive hormone panel including testosterone, estrogen, progesterone, and cortisol.</p>
                            <div class="test-price">Rs. 1200</div>
                            <button class="btn btn-book" onclick="addToCart('Hormone Testing', 1200)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 16 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l16.jpeg" alt="Drug Testing">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Drug Testing</h5>
                            <p class="test-description">Screening for common drugs of abuse including opioids, amphetamines, and cannabinoids.</p>
                            <div class="test-price">Rs. 1000</div>
                            <button class="btn btn-book" onclick="addToCart('Drug Testing', 1000)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 17 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l17.jpeg" alt="Genetic Testing">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Genetic Testing</h5>
                            <p class="test-description">Tests for genetic predispositions to various diseases and conditions.</p>
                            <div class="test-price">Rs. 1500</div>
                            <button class="btn btn-book" onclick="addToCart('Genetic Testing', 1500)">Book Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Test 18 -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="test-card">
                        <div class="test-img">
                            <img src="Images/l18.jpeg" alt="Immunity Testing">
                        </div>
                        <div class="test-content">
                            <h5 class="test-title">Immunity Testing</h5>
                            <p class="test-description">Tests to assess immune system function including antibody levels and white blood cell count.</p>
                            <div class="test-price">Rs. 1200</div>
                            <button class="btn btn-book" onclick="addToCart('Immunity Testing', 1200)">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Cart Button -->
    <div class="booking-cart">
        <button class="cart-btn" id="cartBtn" onclick="viewCart()">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-count" id="cartCount">0</span>
        </button>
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
            
            // Initialize cart from localStorage
            updateCartCount();
        });
        
        // Cart functionality
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        function addToCart(testName, price) {
            // Check if test already in cart
            const existingItem = cart.find(item => item.name === testName);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    name: testName,
                    price: price,
                    quantity: 1
                });
            }
            
            // Save to localStorage
            localStorage.setItem('cart', JSON.stringify(cart));
            
            // Update cart count
            updateCartCount();
            
            // Show notification
            showNotification(`${testName} added to cart`);
        }
        
        function updateCartCount() {
            const countElement = document.getElementById('cartCount');
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            countElement.textContent = totalItems;
            
            // Show/hide cart count
            if (totalItems > 0) {
                countElement.style.display = 'flex';
            } else {
                countElement.style.display = 'none';
            }
        }
        
        function viewCart() {
            if (cart.length === 0) {
                showNotification('Your cart is empty');
            } else {
                // Pass the cart data to bookedform.php
                const form = document.createElement('form');
                form.method = 'post';
                form.action = 'bookedform.php';
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'cart_data';
                input.value = JSON.stringify(cart);
                form.appendChild(input);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function showNotification(message) {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = 'position-fixed bottom-0 end-0 p-3';
            notification.style.zIndex = '1100';
            
            const toast = document.createElement('div');
            toast.className = 'toast show';
            toast.role = 'alert';
            toast.setAttribute('aria-live', 'assertive');
            toast.setAttribute('aria-atomic', 'true');
            
            const toastHeader = document.createElement('div');
            toastHeader.className = 'toast-header bg-primary text-white';
            
            const strong = document.createElement('strong');
            strong.className = 'me-auto';
            strong.textContent = 'Notification';
            
            const small = document.createElement('small');
            small.className = 'text-white';
            small.textContent = 'Just now';
            
            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'btn-close btn-close-white';
            closeBtn.setAttribute('data-bs-dismiss', 'toast');
            closeBtn.setAttribute('aria-label', 'Close');
            
            const toastBody = document.createElement('div');
            toastBody.className = 'toast-body';
            toastBody.textContent = message;
            
            // Build the structure
            toastHeader.appendChild(strong);
            toastHeader.appendChild(small);
            toastHeader.appendChild(closeBtn);
            
            toast.appendChild(toastHeader);
            toast.appendChild(toastBody);
            
            notification.appendChild(toast);
            document.body.appendChild(notification);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
    </script>
</body>
</html>