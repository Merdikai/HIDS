<?php
session_start();

$result = null;
$error = null;

// Initialize history
if (!isset($_SESSION['symptom_history'])) {
    $_SESSION['symptom_history'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['clear'])) {
        $_SESSION['symptom_history'] = [];
    } else {
        $age = intval($_POST['age'] ?? 30);
        $fever = ($_POST['fever'] ?? "no") == "yes" ? 1 : 0;
        $cough = ($_POST['cough'] ?? "no") == "yes" ? 1 : 0;
        $fatigue = ($_POST['fatigue'] ?? "no") == "yes" ? 1 : 0;
        $headache = ($_POST['headache'] ?? "no") == "yes" ? 1 : 0;
        $nausea = ($_POST['nausea'] ?? "no") == "yes" ? 1 : 0;

        $payload = json_encode([
            "age" => $age,
            "fever" => $fever,
            "cough" => $cough,
            "fatigue" => $fatigue,
            "headache" => $headache,
            "nausea" => $nausea
        ]);

        // Use localhost instead of 127.0.0.1 for XAMPP
        $api_url = "http://localhost:8000/predict_symptom";

        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        $response = curl_exec($ch);
        $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);

        // Debug info
        if ($response === false) {
            $error = "Curl error: $curl_error";
        } elseif ($http_status != 200) {
            $error = "Failed to contact ML API. HTTP status: $http_status\nResponse: $response";
        } else {
            $result = json_decode($response, true);
            if (!isset($result['risk_level']) || !isset($result['disease_risk_probability'])) {
                $error = "Unexpected API response: $response";
            } else {
                $_SESSION['symptom_history'][] = [
                    "date" => date("Y-m-d H:i:s"),
                    "age" => $age,
                    "risk_level" => $result['risk_level'],
                    "probability" => $result['disease_risk_probability']
                ];
            }
        }
    }
}
?>
