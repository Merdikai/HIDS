<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Contact | HIDS</title>

    <link rel="icon" type="image/jpg" href="images/logof.jpg" />

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Modern UI -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7fb;
        }

        .navbar {
            background: #003B73;
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: .5px;
        }

        .hero {
            background: linear-gradient(135deg, #003B73, #0074D9);
            color: white;
            padding: 70px 0;
            text-align: center;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.2);
        }

        .hero img {
            width: 150px;
            margin-bottom: 15px;
        }

        .card-modern {
            border: none;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            background: white;
            transition: 0.3s;
        }

        .card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        footer {
            background: #003B73;
            color: white;
            padding: 20px 0;
            margin-top: 80px;
        }

        .contact-section {
            margin-top: 50px;
        }

        .contact-section h2 {
            margin-bottom: 30px;
        }

        .contact-info p, .contact-info a {
            font-size: 1.05rem;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-primary {
            border-radius: 10px;
        }

        .map-placeholder {
            width: 100%;
            height: 300px;
            background: #d9d9d9;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #555;
            font-weight: 500;
        }
    </style>
</head>

<body>

<!-- ===================== NAVBAR ===================== -->
<nav class="navbar navbar-expand-lg navbar-dark py-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">HIDS</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">

<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
<li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
<li class="nav-item"><a class="nav-link" href="help.php">Help</a></li>
<li class="nav-item"><a class="nav-link" href="indexnews.php">News</a></li>
<li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
<ul >
<li class="nav-item"><a class="nav-link " href="MLFuture.php">Future</a></li>

</ul>

</ul>
        </div>
    </div>
</nav>

<!-- ===================== HERO ===================== -->
<section class="hero">
    <div class="container">
        <img src="cc.png" alt="Contact Icon" />
        <h1 class="fw-bold">Contact Us</h1>
        <p class="mt-2 fs-5">We’re here to assist you anytime with professional support</p>
    </div>
</section>

<!-- ===================== MAIN CONTENT ===================== -->
<div class="container contact-section">

    <!-- INTRO -->
    <div class="card-modern text-center mb-5">
        <h3 class="fw-semibold">Get In Touch</h3>
        <p class="text-muted mb-4">
            Reach out for inquiries, feedback, or support. Our team is committed to responding promptly.
        </p>

        <div class="contact-info mb-3">
            <p><strong>Phone:</strong> 0936765553</p>
            <p><strong>Email:</strong> <a href="mailto:HIDS2025@gmail.com">HIDS2025@gmail.com</a></p>
            <p><strong>Facebook:</strong> <a href="https://www.facebook.com/fishfekadu" target="_blank">Click Here</a></p>
            <p><strong>Address:</strong> 123 Health Ave, Addis Ababa, Ethiopia</p>
            <p><strong>Working Hours:</strong> Mon-Fri, 8:00 AM - 5:00 PM</p>
        </div>
    </div>

    <!-- CONTACT FORM -->
    <div class="card-modern mb-5">
        <h4 class="fw-bold mb-3">Send Us a Message</h4>
        <form action="contact_process.php" method="POST">
            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
            </div>
            <div class="mb-3">
                <input type="text" name="subject" class="form-control" placeholder="Subject" required>
            </div>
            <div class="mb-3">
                <textarea name="message" class="form-control" rows="5" placeholder="Your Message" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary px-4">Send Message</button>
        </form>
    </div>

    <!-- MAP / LOCATION -->
    <div class="card-modern mb-5">
        <h4 class="fw-bold mb-3">Our Location</h4>
        <div class="map-placeholder">
            Google Maps Placeholder
        </div>
        <p class="mt-3 text-muted text-center">Easily find us and plan your visit to our facility</p>
    </div>

    <!-- SUPPORT LINKS -->
    <div class="card-modern mb-5 text-center">
        <h4 class="fw-bold mb-3">Additional Support</h4>
        <p>Need help? Visit our <a href="help.php">Help Center</a> or browse <a href="indexnews.php">Latest News & Updates</a> for more information.</p>
    </div>

</div>

<!-- ===================== FOOTER ===================== -->
<footer class="text-center">
    <div class="container">
        © 2026 HIDS | Hospital Information Dissemination System<br>
        Empowering healthcare through intelligent solutions
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
