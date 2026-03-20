<?php
// Enable full error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Initialize prediction history
if (!isset($_SESSION['stroke_history'])) {
    $_SESSION['stroke_history'] = [];
}

$result = null;
$error = null;
$bmi = null;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['clear'])) {
        $_SESSION['stroke_history'] = [];
    } else {
        $age = intval($_POST['age'] ?? 0);
        $height = floatval($_POST['height'] ?? 0);
        $weight = floatval($_POST['weight'] ?? 0);
        $hypertension = ($_POST['hypertension'] ?? "no") == "yes" ? 1 : 0;
        $diabetes = ($_POST['diabetes'] ?? "no") == "yes" ? 1 : 0;
        $smoking = ($_POST['smoking'] ?? "no") == "yes" ? 1 : 0;
        $cholesterol = floatval($_POST['cholesterol'] ?? 0);

        if ($height <= 0 || $weight <= 0) {
            $error = "Height and Weight must be greater than zero.";
        } else {
            $bmi = round($weight / (($height / 100) ** 2), 1);

            $payload = json_encode([
                "age" => $age,
                "bmi" => $bmi,
                "hypertension" => $hypertension,
                "diabetes" => $diabetes,
                "smoking" => $smoking,
                "cholesterol" => $cholesterol
            ]);

            // Call FastAPI
            $ch = curl_init("http://127.0.0.1:8000/predict_stroke");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            $response = curl_exec($ch);
            $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curl_error = curl_error($ch);
            curl_close($ch);

            // Debug output if something fails
            if ($response === false) {
                $error = "Curl error: $curl_error";
            } elseif ($http_status != 200) {
                $error = "Failed to contact ML API. HTTP status: $http_status. Response: $response";
            } else {
                $result = json_decode($response, true);
                if (!isset($result['risk_level'], $result['stroke_risk_probability'])) {
                    $error = "Unexpected API response: " . htmlspecialchars($response);
                } else {
                    $_SESSION['stroke_history'][] = [
                        "date" => date("Y-m-d H:i:s"),
                        "age" => $age,
                        "bmi" => $bmi,
                        "risk_level" => $result['risk_level'],
                        "probability" => $result['stroke_risk_probability']
                    ];
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stroke Risk Predictor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2 class="fw-bold text-center mb-4">🩺 Stroke Risk Predictor</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="mb-4">
    <div class="row mb-2">
        <div class="col">
            <input type="number" name="age" class="form-control" placeholder="Age" required>
        </div>
        <div class="col">
            <input type="number" step="0.1" name="height" class="form-control" placeholder="Height (cm)" required>
        </div>
        <div class="col">
            <input type="number" step="0.1" name="weight" class="form-control" placeholder="Weight (kg)" required>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col">
            <select name="hypertension" class="form-select">
                <option value="no">No Hypertension</option>
                <option value="yes">Hypertension</option>
            </select>
        </div>
        <div class="col">
            <select name="diabetes" class="form-select">
                <option value="no">No Diabetes</option>
                <option value="yes">Diabetes</option>
            </select>
        </div>
        <div class="col">
            <select name="smoking" class="form-select">
                <option value="no">Non-Smoker</option>
                <option value="yes">Smoker</option>
            </select>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col">
            <input type="number" step="0.1" name="cholesterol" class="form-control" placeholder="Cholesterol (mg/dL)" required>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Predict Risk</button>
    <button type="submit" name="clear" class="btn btn-secondary">Clear History</button>
</form>

<?php if (!empty($_SESSION['stroke_history'])): ?>
    <h4>Prediction History</h4>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Date</th>
                <th>Age</th>
                <th>BMI</th>
                <th>Risk Level</th>
                <th>Probability</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['stroke_history'] as $h): ?>
            <tr>
                <td><?= htmlspecialchars($h['date']) ?></td>
                <td><?= htmlspecialchars($h['age']) ?></td>
                <td><?= htmlspecialchars($h['bmi']) ?></td>
                <td><?= htmlspecialchars($h['risk_level']) ?></td>
                <td><?= htmlspecialchars($h['probability']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>
