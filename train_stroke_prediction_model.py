# train_stroke_prediction_model.py
import pandas as pd
import numpy as np
import joblib
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier

# Seed for reproducibility
np.random.seed(42)

# Generate realistic dataset (1000 samples)
size = 1000
age = np.random.randint(18, 81, size)             # 18-80 years
height = np.random.randint(150, 200, size)       # cm
weight = np.random.randint(45, 120, size)        # kg
bmi = np.round(weight / ((height/100)**2), 1)
hypertension = np.random.randint(0, 2, size)
diabetes = np.random.randint(0, 2, size)
smoking = np.random.randint(0, 2, size)
cholesterol = np.random.randint(150, 300, size)  # mg/dL

# Risk calculation logic
# Higher BMI, hypertension, diabetes, smoking, cholesterol => higher chance
risk = []
for i in range(size):
    score = 0
    score += 1 if bmi[i] >= 25 else 0
    score += 1 if bmi[i] >= 30 else 0
    score += hypertension[i]
    score += diabetes[i]
    score += smoking[i]
    score += 1 if cholesterol[i] > 240 else 0
    risk.append(1 if score >= 3 else 0)

df = pd.DataFrame({
    "age": age,
    "bmi": bmi,
    "hypertension": hypertension,
    "diabetes": diabetes,
    "smoking": smoking,
    "cholesterol": cholesterol,
    "stroke_risk": risk
})

# Features and target
X = df.drop("stroke_risk", axis=1)
y = df["stroke_risk"]

# Train/Test split
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42
)

# Train Random Forest
model = RandomForestClassifier(n_estimators=300, random_state=42)
model.fit(X_train, y_train)

# Save model
joblib.dump(model, "stroke_model.pkl")
print("✅ Stroke ML model trained and saved")
