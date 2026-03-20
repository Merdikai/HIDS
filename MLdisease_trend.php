<?php
include("connection.php");

function callML($data) {
    $url = "http://127.0.0.1:5000/predict_trend";

    $options = [
        "http" => [
            "method" => "POST",
            "header" => "Content-Type: application/json",
            "timeout" => 2,
            "content" => json_encode($data)
        ]
    ];

    $context = stream_context_create($options);
    $result = @file_get_contents($url, false, $context);

    // Fallback if ML is offline
    if ($result === FALSE) {
        return ($data["posts_7_days"] * 5)
             + ($data["posts_30_days"] * 3)
             + ($data["total_posts"]);
    }

    $json = json_decode($result, true);
    return $json["trend_score"] ?? 0;
}

$diseases = [];

$query = mysqli_query($conn, "
    SELECT 
        title AS disease_name,
        COUNT(*) AS total_posts,
        SUM(date >= DATE_SUB(NOW(), INTERVAL 7 DAY)) AS posts_7_days,
        SUM(date >= DATE_SUB(NOW(), INTERVAL 30 DAY)) AS posts_30_days
    FROM news
    WHERE status='active'
      AND block='no'
    GROUP BY title
");

while ($row = mysqli_fetch_assoc($query)) {

    $row["trend_score"] = callML([
        "posts_7_days" => (int)$row["posts_7_days"],
        "posts_30_days" => (int)$row["posts_30_days"],
        "total_posts" => (int)$row["total_posts"]
    ]);

    $diseases[] = $row;
}

usort($diseases, fn($a, $b) => $b["trend_score"] <=> $a["trend_score"]);
?>
<!DOCTYPE html>
<html>
<head>
<title>Trending Diseases</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2 class="fw-bold text-center mb-4">🔥 Trending Diseases</h2>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Rank</th>
<th>Disease</th>
<th>Trend Score</th>
<th>Last 7 Days</th>
<th>Last 30 Days</th>
</tr>
</thead>

<tbody>
<?php $rank=1; foreach($diseases as $d): ?>
<tr>
<td><?= $rank++ ?></td>
<td><?= htmlspecialchars($d["disease_name"]) ?></td>
<td><?= $d["trend_score"] ?></td>
<td><?= $d["posts_7_days"] ?></td>
<td><?= $d["posts_30_days"] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</body>
</html>
