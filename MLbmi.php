<?php
session_start();

$bmi = null;
$risk = null;
$prob = null;

if (!isset($_SESSION['bmi_history'])) {
    $_SESSION['bmi_history'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';

    if ($action === 'predict') {
        $age = intval($_POST['age']);
        $height = floatval($_POST['height']); // cm
        $weight = floatval($_POST['weight']); // kg
        $hypertension = ($_POST['hypertension'] === "yes") ? 1 : 0;
        $diabetes = ($_POST['diabetes'] === "yes") ? 1 : 0;

        // Calculate BMI
        $height_m = $height / 100;
        $bmi = round($weight / ($height_m * $height_m), 1);

        // Prepare payload
        $payload = json_encode([
            "age" => $age,
            "bmi" => $bmi,
            "hypertension" => $hypertension,
            "diabetes" => $diabetes
        ]);

        // Call FastAPI
        $ch = curl_init("http://127.0.0.1:8000/predict_bmi");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);
        $risk = $result['risk_level'] ?? 'Unknown';
        $prob = $result['bmi_risk_probability'] ?? 0;

        // Save history
        $_SESSION['bmi_history'][] = [
            'age'=>$age,
            'height'=>$height,
            'weight'=>$weight,
            'bmi'=>$bmi,
            'hypertension'=>$_POST['hypertension'],
            'diabetes'=>$_POST['diabetes'],
            'risk'=>$risk,
            'prob'=>$prob,
            'time'=>date('Y-m-d H:i:s')
        ];
    }

    if ($action === 'clear') {
        $_SESSION['bmi_history'] = [];
        $bmi = null; $risk = null; $prob = null;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Real ML BMI Risk Predictor</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {font-family:'Poppins',sans-serif;background:#f4f7f8;color:#333;padding:20px;}
.container{max-width:600px;margin:auto;background:#fff;border-radius:12px;padding:30px;box-shadow:0 8px 16px rgba(0,0,0,0.15);}
h2{text-align:center;color:#2c3e50;}
form{display:flex;flex-direction:column;gap:15px;}
input,select,button{padding:10px;border-radius:8px;border:1px solid #ccc;font-size:16px;}
button{background-color:#2c3e50;color:white;cursor:pointer;transition:0.3s;}
button:hover{background-color:#34495e;}
.result{background:#ecf0f1;padding:15px;border-radius:10px;margin-top:20px;}
.history{margin-top:30px;}
.history table{width:100%;border-collapse:collapse;}
.history th,.history td{padding:10px;border-bottom:1px solid #ccc;text-align:center;}
.clear-btn{margin-top:10px;background-color:#c0392b;}
.clear-btn:hover{background-color:#e74c3c;}
small{color:#e74c3c;}
</style>
</head>
<body>
<div class="container">
<h2>Real ML BMI Risk Predictor</h2>

<form method="POST">
<input type="hidden" name="action" value="predict">
<input type="number" name="age" placeholder="Age" min="0" max="120" required>
<input type="number" name="height" placeholder="Height (cm)" min="100" max="220" required>
<input type="number" name="weight" placeholder="Weight (kg)" min="30" max="150" required>
<select name="hypertension">
<option value="no">Hypertension: No</option>
<option value="yes">Hypertension: Yes</option>
</select>
<select name="diabetes">
<option value="no">Diabetes: No</option>
<option value="yes">Yes</option>
</select>
<button type="submit">Predict</button>
</form>

<form method="POST">
<input type="hidden" name="action" value="clear">
<button type="submit" class="clear-btn">Clear History & Reset</button>
</form>

<?php if($risk!==null): ?>
<div class="result">
<p><strong>BMI:</strong> <?= $bmi ?></p>
<p><strong>Risk Level:</strong> <?= htmlspecialchars($risk) ?></p>
<p><strong>Probability:</strong> <?= htmlspecialchars($prob) ?></p>
<p><small>⚠ Not a medical diagnosis</small></p>
</div>
<?php endif; ?>

<?php if(!empty($_SESSION['bmi_history'])): ?>
<div class="history">
<h3>Prediction History</h3>
<table>
<tr><th>#</th><th>Age</th><th>Height</th><th>Weight</th><th>BMI</th><th>Hypertension</th><th>Diabetes</th><th>Risk</th><th>Probability</th><th>Time</th></tr>
<?php foreach(array_reverse($_SESSION['bmi_history']) as $index=>$entry): ?>
<tr>
<td><?= $index+1 ?></td>
<td><?= $entry['age'] ?></td>
<td><?= $entry['height'] ?></td>
<td><?= $entry['weight'] ?></td>
<td><?= $entry['bmi'] ?></td>
<td><?= ucfirst($entry['hypertension']) ?></td>
<td><?= ucfirst($entry['diabetes']) ?></td>
<td><?= htmlspecialchars($entry['risk']) ?></td>
<td><?= htmlspecialchars($entry['prob']) ?></td>
<td><?= $entry['time'] ?></td>
</tr>
<?php endforeach; ?>
</table>
</div>
<?php endif; ?>
</div>
</body>
</html>
