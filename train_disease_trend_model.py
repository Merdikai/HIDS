import numpy as np
from sklearn.linear_model import LinearRegression
import joblib

# Training data (synthetic but realistic)
# [posts_7_days, posts_30_days, total_posts]
X = np.array([
    [0, 0, 1],
    [1, 1, 2],
    [2, 3, 5],
    [5, 8, 10],
    [10, 15, 20],
    [20, 30, 40]
])

# Trend formula
y = (
    X[:,0] * 5 +   # last 7 days = VERY important
    X[:,1] * 3 +   # last 30 days = medium
    X[:,2] * 1     # total history = low
)

model = LinearRegression()
model.fit(X, y)

joblib.dump(model, "disease_trend_model.pkl")
print("✅ Disease Trend Model Trained & Saved")
