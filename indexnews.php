<?php
include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>News</title>

    <link rel="icon" type="image/jpg" href="images/logof.jpg"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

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
            letter-spacing: 0.5px;
        }
        .navbar .nav-link {
            color: #ffffff;
            font-weight: 500;
            transition: 0.2s;
        }
        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: #00bfff;
            text-decoration: underline;
        }

        /* Hero/Header Section */
        .hero {
            background: linear-gradient(135deg, #003B73, #0074D9);
            color: white;
            padding: 60px 0;
            text-align: center;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.2);
            margin-bottom: 40px;
        }
        .hero img {
            width: 820px;
            max-width: 90%;
            height: auto;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        /* News Cards */
        .news-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: 0.3s ease;
        }
        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .news-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        h3.section-title {
            font-weight: 700;
            color: #003B73;
            margin-bottom: 30px;
        }

        /* Footer */
        footer {
            background: #003B73;
            color: white;
            padding: 18px 0;
            text-align: center;
            margin-top: 60px;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<!-- NAVIGATION -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">HIDS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="navbarNav" class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">

<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
<li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
<li class="nav-item"><a class="nav-link" href="help.php">Help</a></li>
<li class="nav-item"><a class="nav-link active" href="indexnews.php">News</a></li>
<li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
<ul >
<li class="nav-item"><a class="nav-link" href="MLFuture.php">Future</a></li>

</ul>

</ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <img src="header.PNG" alt="Header" />
        <h1 class="fw-bold">Latest News & Updates</h1>
        <p class="mt-2">Stay updated with all recent activities and announcements</p>
    </div>
</section>

<!-- NEWS CONTENT -->
<div class="container">
    <h3 class="section-title text-center">Latest News</h3>
    <div class="row g-4">

        <?php
        $result = mysqli_query($conn,"SELECT * FROM news WHERE status='active' AND block='no' ORDER BY date DESC");
        if(mysqli_num_rows($result) == 0){
            echo "<div class='col-12 text-center'><div class='alert alert-danger fw-bold'>No News found!</div></div>";
        }
        while($row = mysqli_fetch_assoc($result)):
            $title = $row['title'];
            $desc = $row['description'];
            $date = $row['date'];
            $pic = $row['pic'];
            $from = $row['fromm'];
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card news-card">
                <img src="../HIDS/pictures/images<?php echo $pic; ?>" class="news-img" />
                <div class="card-body">
                    <h5 class="fw-bold"><?php echo $title; ?></h5>
                    <p><?php echo $desc; ?></p>
                    <small class="text-muted d-block">
                        Posted by <b><?php echo $from; ?></b><br>
                        <?php echo $date; ?>
                    </small>
                </div>
            </div>
        </div>
        <?php endwhile; ?>

    </div>
</div>

<!-- FOOTER -->
<footer>
    © 2025 Reserved
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
