<?php
// Future.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Future | HIDS</title>

    <link rel="icon" type="image/jpg" href="images/logof.jpg" />

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom UI -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7fb;
        }

        /* Navbar */
        .navbar {
            background: #003B73;
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: .5px;
        }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, #003B73, #0074D9);
            color: white;
            padding: 90px 0;
            text-align: center;
            box-shadow: 0 5px 30px rgba(0,0,0,0.2);
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
        }

        .hero h1 {
            font-weight: 600;
            margin-bottom: 15px;
        }

        .hero p {
            opacity: .9;
            font-size: 1.1rem;
        }

        /* Cards */
        .card-modern {
            border: none;
            border-radius: 18px;
            padding: 30px;
            background: #ffffff;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            height: 100%;
            cursor: pointer;
        }

        .card-modern:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.18);
        }

        .card-modern h5 {
            font-weight: 600;
            margin-bottom: 12px;
            color: #003B73;
        }

        .card-modern p {
            font-size: .95rem;
            color: #555;
        }

        .card-icon {
            font-size: 45px;
            color: #0074D9;
            margin-bottom: 18px;
        }

        /* Footer */
        footer {
            background: #003B73;
            color: white;
            padding: 18px 0;
            margin-top: 70px;
            text-align: center;
        }
    </style>
</head>

<body>

<!---------------------- NAVBAR ---------------------------->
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
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="help.php">Help</a></li>
                <li class="nav-item"><a class="nav-link" href="indexnews.php">News</a></li>
                <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <ul >
                <li class="nav-item"><a class="nav-link active" href="MLFuture.php">Future</a></li>

            </ul>

            </ul>
        </div>
    </div>
</nav>

<!---------------------- HERO ---------------------------->
<section class="hero">
    <div class="container">
        <h1>Future Health Intelligence</h1>
        <p>AI-powered tools for prediction, prevention, and better decision-making</p>
    </div>
</section>

<!---------------------- FEATURES ---------------------------->
<div class="container my-5">
    <div class="row g-4">

        <!-- Disease Trend Prediction -->
        <div class="col-lg-3 col-md-6">
            <a href="MLdisease_trend.php" class="text-decoration-none">
                <div class="card-modern text-center">
                    <div class="card-icon">📈</div>
                    <h5>Disease Trend Prediction</h5>
                    <p>
                        Analyze disease growth patterns and forecast future outbreaks
                        using historical health data.
                    </p>
                </div>
            </a>
        </div>

        <!-- Stroke Prediction -->
        <div class="col-lg-3 col-md-6">
            <a href="MLstroke_prediction.php" class="text-decoration-none">
                <div class="card-modern text-center">
                    <div class="card-icon">🧠</div>
                    <h5>Stroke Prediction</h5>
                    <p>
                        Predict stroke risk based on patient health indicators and
                        lifestyle factors.
                    </p>
                </div>
            </a>
        </div>

        <!-- BMI Calculator -->
        <div class="col-lg-3 col-md-6">
            <a href="MLbmi.php" class="text-decoration-none">
                <div class="card-modern text-center">
                    <div class="card-icon">⚖️</div>
                    <h5>BMI Calculator</h5>
                    <p>
                        Calculate Body Mass Index and understand weight-related
                        health risks instantly.
                    </p>
                </div>
            </a>
        </div>

        <!-- Symptom Checker -->
        <div class="col-lg-3 col-md-6">
            <a href="MLsymptom_checker.php" class="text-decoration-none">
                <div class="card-modern text-center">
                    <div class="card-icon">🩺</div>
                    <h5>Symptom Checker</h5>
                    <p>
                        Identify possible conditions based on symptoms and receive
                        medical guidance.
                    </p>
                </div>
            </a>
        </div>

    </div>
</div>

<!---------------------- FOOTER ---------------------------->
<footer>
    <div class="container">
        <small>© <?php echo date("Y"); ?> HIDS | Future Health Intelligence</small>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
