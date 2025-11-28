const contenedor = document.getElementById('contenido');

async function listarEquipos() {
  const res = await fetch('../backend/api/equipos.php');
  const data = await res.json();
  contenedor.innerHTML = data.map(eq => `
    <div class="tarjeta">
      <h3>${eq.nombre}</h3>
      <p><b>Tipo:</b> ${eq.tipo}</p>
      <p><b>Ubicación:</b> ${eq.ubicacion}</p>
      <p><b>Estado:</b> ${eq.estado}</p>
    </div>
  `).join('');
}

async function listarSensores() {
  const res = await fetch('../backend/api/sensores.php');
  const data = await res.json();
  contenedor.innerHTML = data.map(s => `
    <div class="tarjeta">
      <h3>Sensor: ${s.tipo}</h3>
      <p><b>Equipo:</b> ${s.equipo_nombre}</p>
      <p><b>Límite:</b> ${s.limite_alerta}</p>
    </div>
  `).join('');
}

async function listarAlertas() {
  const res = await fetch('../backend/api/alertas.php');
  const data = await res.json();
  contenedor.innerHTML = data.map(a => `
    <div class="tarjeta alerta">
      <h3>${a.tipo.toUpperCase()}</h3>
      <p><b>Equipo:</b> ${a.equipo_nombre}</p>
      <p><b>Nivel:</b> ${a.nivel}</p>
      <p>${a.mensaje}</p>
      <small>${a.created_at}</small>
    </div>
  `).join('');
}

async function mostrarGrafico() {
  const res = await fetch('../backend/api/alertas.php');
  const alertas = await res.json();

  const niveles = { bajo: 0, moderado: 0, alto: 0, crítico: 0 };
  alertas.forEach(a => {
    if (niveles[a.nivel] !== undefined) niveles[a.nivel]++;
  });

  const ctx = document.getElementById('graficoAlertas');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: Object.keys(niveles),
      datasets: [{
        label: 'Cantidad de Alertas por Nivel',
        data: Object.values(niveles)
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: true },
        title: { display: true, text: 'Distribución de Riesgos' }
      }
    }
  });
}
