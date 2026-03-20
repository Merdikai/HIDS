# ml_api_stroke.py
from fastapi import FastAPI
import joblib
import numpy as np

app = FastAPI(title="Advanced Stroke Risk Predictor")

# Load model
model = joblib.load("stroke_model.pkl")

@app.post("/predict_stroke")
def predict_stroke(data: dict):
    try:
        age = int(data["age"])
        bmi = float(data["bmi"])
        hypertension = int(data["hypertension"])
        diabetes = int(data["diabetes"])
        smoking = int(data["smoking"])
        cholesterol = float(data["cholesterol"])

        features = np.array([[age, bmi, hypertension, diabetes, smoking, cholesterol]])
        probability = model.predict_proba(features)[0][1]

        # Risk level assignment
        if probability >= 0.6:
            risk_level = "High"
        elif probability >= 0.3:
            risk_level = "Moderate"
        else:
            risk_level = "Low"

        return {
            "stroke_risk_probability": round(float(probability), 2),
            "risk_level": risk_level
        }

    except Exception as e:
        return {"error": str(e)}
