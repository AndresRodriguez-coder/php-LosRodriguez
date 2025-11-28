import pandas as pd
from sklearn.ensemble import RandomForestRegressor
import joblib
import os

class AgroPredictor:
    def __init__(self):
        self.model_path = os.path.join(os.path.dirname(__file__), "models", "agro_model.pkl")
        self.model = None

    def entrenar(self, data_path):
        df = pd.read_csv(data_path)
        X = df.drop(columns=["rendimiento"])
        y = df["rendimiento"]

        model = RandomForestRegressor(n_estimators=100, random_state=42)
        model.fit(X, y)

        os.makedirs(os.path.dirname(self.model_path), exist_ok=True)
        joblib.dump(model, self.model_path)
        print("✅ Modelo entrenado y guardado correctamente")

    def predecir(self, datos):
        if self.model is None:
            self.model = joblib.load(self.model_path)
        df = pd.DataFrame([datos])
        resultado = self.model.predict(df)[0]
        return float(resultado)
