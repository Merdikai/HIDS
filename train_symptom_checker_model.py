import pandas as pd
import numpy as np
import joblib
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier

# ------------------------
# Synthetic symptom dataset
# ------------------------
# Columns: age, fever, cough, fatigue, headache, nausea, risk_disease
data = {
    "age": np.random.randint(10, 80, 200),
    "fever": np.random.randint(0, 2, 200),
    "cough": np.random.randint(0, 2, 200),
    "fatigue": np.random.randint(0, 2, 200),
    "headache": np.random.randint(0, 2, 200),
    "nausea": np.random.randint(0, 2, 200),
    # target risk: 0 = low, 1 = high
    "risk_disease": np.random.randint(0, 2, 200)
}

df = pd.DataFrame(data)

# Features and target
X = df.drop("risk_disease", axis=1)
y = df["risk_disease"]

# Train/test split
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# Train Random Forest
model = RandomForestClassifier(n_estimators=200, random_state=42)
model.fit(X_train, y_train)

# Save the model
joblib.dump(model, "symptom_checker_model.pkl")

print("✅ Symptom checker ML model trained and saved.")
