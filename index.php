<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Smart Parking System</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            background: #f5f7f6;
        }

        /* NAVIGATION */
        header {
            background: #0b3d2e;
            padding: 18px 7%;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 25px;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .nav-links a:hover {
            color: #4ade80;
        }

        .login-btn {
            background: white;
            color: #0b3d2e !important;
            padding: 10px 20px;
            border-radius: 5px;
        }

        /* HERO */
        .hero {
            min-height: 600px;

            background:
                linear-gradient(
                    rgba(0, 0, 0, 0.65),
                    rgba(0, 0, 0, 0.65)
                ),
                url("https://images.unsplash.com/photo-1506521781263-d8422e82f27a?auto=format&fit=crop&w=1600&q=80");

            background-size: cover;
            background-position: center;

            display: flex;
            align-items: center;
            justify-content: center;

            text-align: center;
        }

        .hero-content {
            max-width: 850px;
            color: white;
            padding: 30px;
        }

        .hero h1 {
            font-size: 55px;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #4ade80;
        }

        .hero p {
            font-size: 20px;
            margin-bottom: 30px;
        }

        /* BUTTONS */
        .btn {
            display: inline-block;
            padding: 14px 28px;
            margin: 5px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .primary-btn {
            background: #16a34a;
            color: white;
        }

        .secondary-btn {
            background: white;
            color: #0b3d2e;
        }

        .btn:hover {
            opacity: 0.85;
        }

        /* ABOUT */
        .section {
            padding: 70px 10%;
            text-align: center;
            background: white;
        }

        .section h2 {
            font-size: 35px;
            color: #0b3d2e;
            margin-bottom: 20px;
        }

        .section p {
            max-width: 800px;
            margin: auto;
            font-size: 18px;
        }

        /* FEATURES */
        .features-section {
            padding: 70px 7%;
            text-align: center;
            background: #f4f7f5;
        }

        .features-section h2 {
            font-size: 35px;
            color: #0b3d2e;
            margin-bottom: 40px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .feature-card {
            background: white;
            padding: 35px 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.10);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            transition: 0.3s;
        }

        .icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: #0b3d2e;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #555;
        }

        /* CONTACT */
        .contact {
            background: white;
        }

        /* FOOTER */
        footer {
            background: #0b3d2e;
            color: white;
            text-align: center;
            padding: 25px;
        }

        /* MOBILE */
        @media (max-width: 800px) {

            .navbar {
                flex-direction: column;
                gap: 20px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero h1 {
                font-size: 40px;
            }

            .features {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 500px) {

            .features {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 32px;
            }

        }

    </style>
</head>


<body>

    <!-- NAVIGATION -->
    <header>

        <nav class="navbar">

            <div class="logo">
                🚗 Smart Parking
            </div>

            <ul class="nav-links">

                <li>
                    <a href="index.php">Home</a>
                </li>

                <li>
                    <a href="#about">About</a>
                </li>

                <li>
                    <a href="#features">Features</a>
                </li>

                <li>
                    <a href="#contact">Contact</a>
                </li>

                <li>
                    <a href="login.php" class="login-btn">Login</a>
                </li>

            </ul>

        </nav>

    </header>


    <!-- HERO SECTION -->
    <section class="hero">

        <div class="hero-content">

            <h1>
                Find Your Perfect
                <span>Parking Space</span>
            </h1>

            <p>
                Find, reserve and manage your parking space
                quickly and conveniently with our Smart Parking System.
            </p>

            <div>

                <a href="register.php" class="btn primary-btn">
                    Get Started
                </a>

                <a href="#features" class="btn secondary-btn">
                    Learn More
                </a>

            </div>

        </div>

    </section>


    <!-- ABOUT -->
    <section id="about" class="section">

        <h2>About Smart Parking</h2>

        <p>
            Our Smart Parking System helps drivers find available
            parking spaces, reserve spaces in advance and manage
            their parking conveniently through an online platform.
        </p>

    </section>


    <!-- FEATURES -->
    <section id="features" class="features-section">

        <h2>Our Features</h2>

        <div class="features">

            <div class="feature-card">

                <div class="icon">📍</div>

                <h3>Find Parking</h3>

                <p>
                    Easily find available parking spaces.
                </p>

            </div>


            <div class="feature-card">

                <div class="icon">📅</div>

                <h3>Easy Booking</h3>

                <p>
                    Reserve your parking space before arriving.
                </p>

            </div>


            <div class="feature-card">

                <div class="icon">💳</div>

                <h3>Easy Payment</h3>

                <p>
                    Make your parking payments conveniently.
                </p>

            </div>


            <div class="feature-card">

                <div class="icon">🔒</div>

                <h3>Secure System</h3>

                <p>
                    Your account and booking information is protected.
                </p>

            </div>

        </div>

    </section>


    <!-- CONTACT -->
    <section id="contact" class="section contact">

        <h2>Contact Us</h2>

        <p>
            Need help with your parking reservation?
        </p>

        <br>

        <p>
            Email: marywanjira004@gmail.com
        </p>
        <p>
            Phone: 0702016416
        </p>

    </section>


    <!-- FOOTER -->
    <footer>

        <p>
            © 2026 Smart Parking System. All Rights Reserved.
        </p>

    </footer>


</body>

</html>