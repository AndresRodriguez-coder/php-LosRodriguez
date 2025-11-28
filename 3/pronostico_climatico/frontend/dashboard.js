if(!localStorage.getItem('usuario')) location.href='login.html';

async function logout(){
  await fetch('../backend/auth/logout.php');
  localStorage.removeItem('usuario');
  location.href='login.html';
}

async function fetchLiveAndSave(){
  // ejemplo: fetch live Bogotá
  const res = await fetch('../backend/api/weather.php?fetch_live=1&lat=4.6097&lon=-74.0817');
  const json = await res.json();
  alert(JSON.stringify(json));
  loadRecentTemps();
}

async function loadRecentTemps(){
  const res = await fetch('../backend/api/weather.php?limit=30');
  const data = await res.json();
  const labels = data.map(d => d.recorded_at).reverse();
  const temps = data.map(d => parseFloat(d.temperature)).reverse();

  const ctx = document.getElementById('chartTemps').getContext('2d');
  if(window.chartInstance) window.chartInstance.destroy();
  window.chartInstance = new Chart(ctx, {
    type: 'line',
    data: { labels, datasets:[{label:'Temperatura (°C)', data: temps, fill:false}] },
    options:{responsive:true}
  });

  document.getElementById('contenedor').innerHTML = data.slice(0,10).map(d => `<div>${d.recorded_at} — ${d.temperature}°C — ${d.weather_condition}</div>`).join('');
}

window.onload = loadRecentTemps;
