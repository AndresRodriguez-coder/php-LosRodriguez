from flask import Flask, request, jsonify
from predictor import AgroPredictor
import os

app = Flask(__name__)
model = AgroPredictor()

@app.route('/')
def home():
    return jsonify({"message": "API IA funcionando correctamente"})

@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.get_json()
        resultado = model.predecir(data)
        return jsonify({"resultado": resultado})
    except Exception as e:
        return jsonify({"error": str(e)}), 500

if __name__ == '__main__':
    os.makedirs('models', exist_ok=True)
    app.run(host='0.0.0.0', port=5000, debug=True)
