# ia/api_ia.py
from fastapi import FastAPI
from pydantic import BaseModel
import joblib, numpy as np
import os

app = FastAPI()
MODEL_PATH = 'models/modelo_temp_nextday.pkl'
if os.path.exists(MODEL_PATH):
    model = joblib.load(MODEL_PATH)
else:
    model = None

class SensorInput(BaseModel):
    temperature: float
    humidity: float
    wind_speed: float
    precipitation: float

@app.post("/predict_temp")
def predict(data: SensorInput):
    global model
    if model is None:
        return {"error":"Modelo no disponible. Entrena primero."}
    X = np.array([[data.temperature, data.humidity, data.wind_speed, data.precipitation]])
    pred = model.predict(X)[0]
    return {"predicted_temp_next_day": round(float(pred), 2)}
# ia/api_ia.py
from fastapi import FastAPI
from pydantic import BaseModel
import joblib, numpy as np
import os

app = FastAPI()
MODEL_PATH = 'models/modelo_temp_nextday.pkl'
if os.path.exists(MODEL_PATH):
    model = joblib.load(MODEL_PATH)
else:
    model = None

class SensorInput(BaseModel):
    temperature: float
    humidity: float
    wind_speed: float
    precipitation: float

@app.post("/predict_temp")
def predict(data: SensorInput):
    global model
    if model is None:
        return {"error":"Modelo no disponible. Entrena primero."}
    X = np.array([[data.temperature, data.humidity, data.wind_speed, data.precipitation]])
    pred = model.predict(X)[0]
    return {"predicted_temp_next_day": round(float(pred), 2)}
