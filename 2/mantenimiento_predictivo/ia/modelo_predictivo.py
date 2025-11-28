import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestClassifier
import joblib

# Datos simulados
datos = pd.DataFrame({
    'temperatura': np.random.randint(20, 80, 300),
    'vibracion': np.random.randint(0, 100, 300),
    'presion': np.random.uniform(1, 10, 300),
    'horas_operacion': np.random.randint(100, 5000, 300),
    'fallo': np.random.choice([0, 1], 300)
})

X = datos[['temperatura', 'vibracion', 'presion', 'horas_operacion']]
y = datos['fallo']

modelo = RandomForestClassifier(n_estimators=100, random_state=42)
modelo.fit(X, y)
joblib.dump(modelo, 'modelo_mantenimiento.pkl')

print("Modelo entrenado y guardado correctamente ✅")
