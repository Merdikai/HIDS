<?php
// docscheduleapproved.php - Shows approved schedules for logged-in doctor
include("connection.php");
if (!isset($_SESSION)) session_start();

// Get logged-in doctor info
$doctorId = $_SESSION['id'] ?? 0;

// Ensure doctor is logged in
if (!$doctorId) {
    echo "<script>alert('You must be logged in to view this page.'); window.location='login.php';</script>";
    exit;
}

// Fetch approved requests assigned to this doctor using doctor ID
$doctorIdEscaped = mysqli_real_escape_string($conn, $doctorId);
$requests = mysqli_query($conn, "
    SELECT ur.id, ur.hospital, ur.service, ur.schedule_date, ur.start_time, ur.end_time, a.username
    FROM user_requests ur
    JOIN account a ON ur.user_id = a.ID
    WHERE ur.status='approved' AND ur.assigned_doctor_id='$doctorIdEscaped'
    ORDER BY ur.schedule_date ASC, ur.start_time ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Approved Schedule</title>
    <link rel="stylesheet" href="beauty.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { display: flex; font-family: Arial, sans-serif; margin: 0; }

        /* Sidebar */
        .sidebar { width: 220px; background: #006666; color: white; height: 100vh; position: fixed; padding-top: 20px; }
        .sidebar h2 { text-align: center; }
        .sidebar a { color: white; display: block; padding: 10px 20px; text-decoration: none; }
        .sidebar a:hover { background: teal; }
        .dropdown-container { display: none; flex-direction: column; padding-left: 15px; }
        .dropdown-btn.active .bi-caret-down-fill { transform: rotate(180deg); }

        /* Main content */
        .container { margin-left: 240px; padding: 20px; flex: 1; }
        h2 { color: teal; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid teal; padding: 8px; text-align: center; }
        th { background: teal; color: white; }
        td { background: #f4f4f4; }
        .no-data { text-align: center; padding: 20px; color: #555; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Doctor Panel</h2>
    <a href="doctor.php"><i class="bi bi-house-door"></i> Dashboard</a>

    <a class="dropdown-btn"><i class="bi bi-calendar-check"></i> Schedule <i class="bi bi-caret-down-fill"></i></a>
    <div class="dropdown-container">
        <a href="docscheduleapproved.php">My Approved Schedule</a>
        <a href="pendingschedulelist.php">Pending Requests</a>
    </div>

    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="container">
    <h2>My Approved Schedule</h2>

    <?php if(mysqli_num_rows($requests) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Hospital</th>
                    <th>Service</th>
                    <th>Scheduled Date</th>
                    <th>Entry Time</th>
                    <th>Exit Time</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $i = 1;
                while($row = mysqli_fetch_assoc($requests)): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['hospital']); ?></td>
                        <td><?php echo htmlspecialchars($row['service']); ?></td>
                        <td><?php echo htmlspecialchars($row['schedule_date']); ?></td>
                        <td><?php echo !empty($row['start_time']) ? htmlspecialchars($row['start_time']) : 'N/A'; ?></td>
                        <td><?php echo !empty($row['end_time']) ? htmlspecialchars($row['end_time']) : 'N/A'; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="no-data">No approved schedules assigned to you yet.</div>
    <?php endif; ?>
</div>

<script>
// Sidebar dropdowns
var dropdowns = document.getElementsByClassName("dropdown-btn");
for(var i=0;i<dropdowns.length;i++){
    dropdowns[i].addEventListener("click", function(){
        this.classList.toggle("active");
        var container = this.nextElementSibling;
        container.style.display = (container.style.display === "flex") ? "none" : "flex";
    });
}
</script>

</body>
</html>
