import pandas as pd
import numpy as np
import joblib
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier

# Create a realistic dataset
# Age: 18-80, BMI: 15-40, Hypertension: 0/1, Diabetes: 0/1
np.random.seed(42)
size = 500

age = np.random.randint(18, 81, size)
bmi = np.round(np.random.uniform(15, 40, size), 1)
hypertension = np.random.randint(0, 2, size)
diabetes = np.random.randint(0, 2, size)

# Define risk (target) based on rules
# This is synthetic but realistic: higher BMI, hypertension, diabetes => higher risk
risk = []
for i in range(size):
    score = 0
    if bmi[i] >= 30: score += 1
    if bmi[i] >= 35: score += 1
    if hypertension[i] == 1: score += 1
    if diabetes[i] == 1: score += 1
    risk.append(1 if score >= 2 else 0)

df = pd.DataFrame({
    "age": age,
    "bmi": bmi,
    "hypertension": hypertension,
    "diabetes": diabetes,
    "bmi_risk": risk
})

# Features & target
X = df.drop("bmi_risk", axis=1)
y = df["bmi_risk"]

# Train/test split
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# Train Random Forest
model = RandomForestClassifier(n_estimators=200, random_state=42)
model.fit(X_train, y_train)

# Save model
joblib.dump(model, "bmi_model.pkl")

print("✅ BMI ML model trained and saved with realistic data")
