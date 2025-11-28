from fastapi import FastAPI
from pydantic import BaseModel
import joblib, numpy as np

app = FastAPI()
modelo = joblib.load('modelo_mantenimiento.pkl')

class Datos(BaseModel):
    temperatura: float
    vibracion: float
    presion: float
    horas_operacion: float

@app.post("/predecir")
def predecir(datos: Datos):
    entrada = np.array([[datos.temperatura, datos.vibracion, datos.presion, datos.horas_operacion]])
    prob = modelo.predict_proba(entrada)[0][1]
    nivel = "bajo"
    if prob > 0.8: nivel = "crítico"
    elif prob > 0.6: nivel = "alto"
    elif prob > 0.4: nivel = "moderado"

    return {
        "probabilidad_fallo": round(prob * 100, 2),
        "nivel_riesgo": nivel
    }
