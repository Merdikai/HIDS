<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Help</title>

    <link rel="icon" type="image/jpg" href="images/logof.jpg" />

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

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
            margin-bottom: 20px;
        }

        .card-modern {
            border: none;
            border-radius: 16px;
            padding: 35px;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: .3s ease;
        }

        .card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        footer {
            background: #003B73;
            color: white;
            padding: 17px 0;
            margin-top: 60px;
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
<li class="nav-item"><a class="nav-link active" href="help.php">Help</a></li>
<li class="nav-item"><a class="nav-link" href="indexnews.php">News</a></li>
<li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
<ul >
<li class="nav-item"><a class="nav-link" href="MLFuture.php">Future</a></li>

</ul>

</ul>
            </div>
        </div>
    </nav>

    <!---------------------- HERO SECTION ---------------------------->
    <section class="hero">
        <div class="container">
            <img src="helpp.png" alt="Help Icon" />
            <h1 class="fw-bold">Help & Instructions</h1>
            <p class="mt-2">Follow these steps to use the system correctly</p>
        </div>
    </section>

    <!---------------------- MAIN CONTENT ---------------------------->
    <div class="container mt-5">

        <div class="card-modern">
            <h3 class="fw-semibold text-center mb-4">How to Access the System</h3>

            <ol class="fs-5 lh-lg">
                <li>Press the <strong>Register</strong> button.</li>
                <li>Fill the required fields in the registration form.</li>
                <li>Click the <strong>Submit</strong> button.</li>
                <li>Wait for your account to be approved.</li>
                <li>After approval, click the <strong>Login</strong> button.</li>
                <li>Enter your login information in the form.</li>
                <li>Press the <strong>Login</strong> button.</li>
                <li>You now have access to the system.</li>
                <li>Always remember to <strong>Log out</strong> for security reasons.</li>
            </ol>
        </div>

    </div>

    <!---------------------- FOOTER ---------------------------->
    <footer class="text-center">
        © 2025 Reserved
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
