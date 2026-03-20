from fastapi import FastAPI
import joblib
import numpy as np
import os
import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier

app = FastAPI(title="Symptom Checker Risk API")

MODEL_FILE = "symptom_checker_model.pkl"

# -----------------------------
# Auto-train model if missing
# -----------------------------
if not os.path.exists(MODEL_FILE):
    print("⚠️  Model file not found. Training a new model...")

    # Synthetic dataset
    data = {
        "age": np.random.randint(10, 80, 200),
        "fever": np.random.randint(0, 2, 200),
        "cough": np.random.randint(0, 2, 200),
        "fatigue": np.random.randint(0, 2, 200),
        "headache": np.random.randint(0, 2, 200),
        "nausea": np.random.randint(0, 2, 200),
        "risk_disease": np.random.randint(0, 2, 200)
    }
    df = pd.DataFrame(data)

    X = df.drop("risk_disease", axis=1)
    y = df["risk_disease"]

    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

    model = RandomForestClassifier(n_estimators=200, random_state=42)
    model.fit(X_train, y_train)

    joblib.dump(model, MODEL_FILE)
    print("✅ New model trained and saved.")

# -----------------------------
# Load the model
# -----------------------------
model = joblib.load(MODEL_FILE)
print("✅ Model loaded successfully.")

# -----------------------------
# API Endpoint
# -----------------------------
@app.post("/predict_symptom")
def predict_symptom(data: dict):
    try:
        age = int(data.get("age", 30))
        fever = int(data.get("fever", 0))
        cough = int(data.get("cough", 0))
        fatigue = int(data.get("fatigue", 0))
        headache = int(data.get("headache", 0))
        nausea = int(data.get("nausea", 0))

        features = np.array([[age, fever, cough, fatigue, headache, nausea]])
        probability = model.predict_proba(features)[0][1]

        # Risk level assignment
        if probability >= 0.6:
            risk_level = "High"
        elif probability >= 0.3:
            risk_level = "Moderate"
        else:
            risk_level = "Low"

        return {
            "disease_risk_probability": round(float(probability), 2),
            "risk_level": risk_level
        }

    except Exception as e:
        return {"error": str(e)}
