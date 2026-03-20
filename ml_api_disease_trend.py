from flask import Flask, request, jsonify
import joblib
import numpy as np

app = Flask(__name__)

model = joblib.load("disease_trend_model.pkl")

@app.route("/predict_trend", methods=["POST"])
def predict_trend():
    data = request.json

    posts_7 = int(data["posts_7_days"])
    posts_30 = int(data["posts_30_days"])
    total = int(data["total_posts"])

    X = np.array([[posts_7, posts_30, total]])
    score = model.predict(X)[0]

    return jsonify({
        "trend_score": round(float(score), 2)
    })

if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=False)
