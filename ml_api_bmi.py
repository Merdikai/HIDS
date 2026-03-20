from fastapi import FastAPI
import joblib
import numpy as np
from fastapi.middleware.cors import CORSMiddleware

app = FastAPI(title="Real BMI Risk Predictor")

# Allow PHP localhost
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

# Load the trained model
model = joblib.load("bmi_model.pkl")

@app.post("/predict_bmi")
def predict_bmi(data: dict):
    age = int(data["age"])
    bmi = float(data["bmi"])
    hypertension = int(data["hypertension"])
    diabetes = int(data["diabetes"])

    features = np.array([[age, bmi, hypertension, diabetes]])
    probability = model.predict_proba(features)[0][1]

    # Convert probability to risk level
    if probability >= 0.6:
        risk_level = "High"
    elif probability >= 0.3:
        risk_level = "Moderate"
    else:
        risk_level = "Low"

    return {
        "bmi_risk_probability": round(float(probability), 2),
        "risk_level": risk_level
    }
