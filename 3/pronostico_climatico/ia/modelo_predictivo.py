# ia/modelo_predictivo.py
import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestRegressor, RandomForestClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import mean_absolute_error, accuracy_score
import joblib
import os

# Para empezar, puedes crear datos sintéticos o usar un CSV histórico exportado
# Aquí ejemplo sintético usando tendencias:
np.random.seed(42)
n = 1000
df = pd.DataFrame({
    'latitude': np.random.uniform( -5, 10, n),
    'longitude': np.random.uniform(-80, -70, n),
    'temperature': np.random.uniform(10, 35, n),
    'humidity': np.random.randint(20, 100, n),
    'wind_speed': np.random.uniform(0, 15, n),
    'precipitation': np.random.randint(0, 100, n),
    'target_temp_next_day': lambda x: np.random.uniform(10, 35, n)
})
# Para ejemplo, target aleatorio. Reemplaza con datos reales para mejorar.
df['target_temp_next_day'] = df['temperature'] + np.random.normal(0, 2, n)

features = ['temperature','humidity','wind_speed','precipitation']
X = df[features]
y = df['target_temp_next_day']

X_train, X_test, y_train, y_test = train_test_split(X,y, test_size=0.2, random_state=42)

model = RandomForestRegressor(n_estimators=100, random_state=42)
model.fit(X_train, y_train)
pred = model.predict(X_test)
mae = mean_absolute_error(y_test, pred)
print("MAE:", mae)

os.makedirs('models', exist_ok=True)
joblib.dump(model, 'models/modelo_temp_nextday.pkl')
print("Modelo guardado en models/modelo_temp_nextday.pkl")
