<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>HIDS | Future Health Intelligence</title>

    <link rel="icon" type="image/jpg" href="images/logof.jpg" />

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7fb;
        }

        .navbar { background: #003B73; }
        .navbar-brand { font-weight: 600; }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #003B73, #0074D9);
            color: white;
            min-height: 95vh;
            display: flex;
            align-items: center;
            text-align: center;
        }

        .hero img {
            width: 820px;
            max-width: 90%;
            margin-bottom: 25px;
        }

        /* CARDS */
        .card-modern {
            border-radius: 16px;
            padding: 32px;
            background: #fff;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: .3s;
            height: 100%;
        }

        .card-modern:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        }

        .section-space { margin-top: 150px; }
        .section-divider { height: 110px; }

        footer {
            background: #003B73;
            color: white;
            padding: 35px 0;
            margin-top: 180px;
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

<li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
<li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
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
        <img src="header.PNG" alt="HIDS" />
        <h1 class="fw-bold">Future Health Intelligence</h1>
        <p class="fs-5 mt-3">
            AI-powered tools for prediction, prevention, and better decision-making
        </p>
        <p class="opacity-75">
            Transforming healthcare through data-driven intelligence
        </p>
    </div>
</section>

<div class="container">

<!-- ===================== SERVICES ===================== -->
<div class="section-space"></div>

<h2 class="fw-bold text-center mb-5">Our Intelligent Health Services</h2>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card-modern text-center">
            <h3>📈</h3>
            <h5>Disease Trend Prediction</h5>
            <p>Forecast disease outbreaks using historical data and AI models.</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern text-center">
            <h3>🧠</h3>
            <h5>Stroke Risk Prediction</h5>
            <p>Identify high-risk patients using predictive medical indicators.</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern text-center">
            <h3>⚖️</h3>
            <h5>BMI Calculator</h5>
            <p>Evaluate weight-related health risks instantly.</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern text-center">
            <h3>🩺</h3>
            <h5>AI Symptom Checker</h5>
            <p>Receive AI-assisted insights based on reported symptoms.</p>
        </div>
    </div>
</div>

<!-- ===================== NEWS ===================== -->
<div class="section-divider"></div>

<h2 class="fw-bold text-center mb-2">Latest News & Updates</h2>
<p class="text-center text-muted mb-5">
    Stay informed with system updates, announcements, and improvements
</p>

<div class="row g-4">
    <div class="col-md-4"><div class="card-modern"><h5>AI Model Enhancement</h5><p>Stroke prediction accuracy improved using new datasets.</p></div></div>
    <div class="col-md-4"><div class="card-modern"><h5>System Expansion</h5><p>New doctor and admin dashboard features released.</p></div></div>
    <div class="col-md-4"><div class="card-modern"><h5>Security Update</h5><p>Enhanced data protection and access control implemented.</p></div></div>
</div>

<!-- ===================== SYSTEM PANELS ===================== -->
<div class="section-divider"></div>

<h2 class="fw-bold text-center mb-3">System Panels Overview</h2>
<p class="text-center text-muted mb-5">
    Role-based system architecture designed for efficiency, security, and scalability
</p>

<div class="row g-4">

    <!-- ADMIN -->
    <div class="col-md-6">
        <div class="card-modern">
            <h4 class="fw-bold">HIDS Administrator Panel</h4>
            <p class="text-muted">System governance & strategic control</p>

            <p>
                The Administrator Panel provides complete control over the HIDS platform,
                ensuring system reliability, data security, and operational transparency.
            </p>

            <ul>
                <li>Manage users, doctors, and staff accounts</li>
                <li>Monitor system performance and audit logs</li>
                <li>Publish announcements and notifications</li>
                <li>Generate analytical and compliance reports</li>
                <li>Enforce security and access policies</li>
            </ul>

            <p class="text-muted"><strong>Access Level:</strong> Full system authority</p>
        </div>
    </div>

    <!-- MEDICAL MANAGER -->
    <div class="col-md-6">
        <div class="card-modern">
            <h4 class="fw-bold">Medical Management Panel</h4>
            <p class="text-muted">Operational healthcare coordination</p>

            <p>
                Designed for medical managers to oversee daily healthcare operations,
                optimize scheduling, and ensure smooth patient flow.
            </p>

            <ul>
                <li>Assign and manage doctor schedules</li>
                <li>Review and approve patient requests</li>
                <li>Coordinate internal communications</li>
                <li>Monitor clinical activity reports</li>
            </ul>

            <p class="text-muted"><strong>Typical User:</strong> M.D Manager</p>
        </div>
    </div>

    <!-- DOCTOR -->
    <div class="col-md-6">
        <div class="card-modern">
            <h4 class="fw-bold">Doctor Panel</h4>
            <p class="text-muted">Clinical workflow & patient interaction</p>

            <p>
                Enables doctors to manage appointments, communicate securely with patients,
                and receive system alerts efficiently.
            </p>

            <ul>
                <li>View assigned schedules</li>
                <li>Respond to patient requests</li>
                <li>Receive notifications and alerts</li>
                <li>Access patient-related information</li>
            </ul>

            <p class="text-muted"><strong>Typical User:</strong> Licensed Medical Doctor</p>
        </div>
    </div>

    <!-- USER -->
    <div class="col-md-6">
        <div class="card-modern">
            <h4 class="fw-bold">HIDS User Panel</h4>
            <p class="text-muted">Patient access & service requests</p>

            <p>
                The User Panel provides patients with an intuitive interface to request
                healthcare services, track schedules, and receive updates.
            </p>

            <ul>
                <li>Request appointments or treatments</li>
                <li>Track approval status and schedules</li>
                <li>Send and receive secure messages</li>
                <li>Access health news and notifications</li>
            </ul>

            <p class="text-muted"><strong>Focus:</strong> Accessibility & transparency</p>
        </div>
    </div>

</div>

</div>

<!-- ===================== FOOTER ===================== -->
<footer class="text-center">
    © 2026 HIDS | <strong>Future Health Intelligence</strong><br>
    Empowering healthcare through AI-driven insights
</footer>

</body>
</html>
