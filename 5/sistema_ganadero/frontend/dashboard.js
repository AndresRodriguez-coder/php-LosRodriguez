// frontend/dashboard.js
if(!localStorage.getItem('usuario')) location.href = 'login.html';

async function logout(){
  await fetch('../backend/auth/logout.php');
  localStorage.removeItem('usuario');
  localStorage.removeItem('rol');
  location.href = 'login.html';
}

async function loadAnimales(){
  const res = await fetch('../backend/api/animales.php');
  if(!res.ok){ alert('Error al cargar animales'); return; }
  const data = await res.json();
  const cont = document.getElementById('lista');
  cont.innerHTML = data.map(a => `
    <div class="card">
      <b>${a.arete}</b> — ${a.especie} / ${a.raza} — ${a.sexo === 'H' ? 'Hembra' : 'Macho'}
      <div>Edad: ${calcularEdad(a.fecha_nacimiento)} años — Peso: ${a.peso_actual ?? '-'} kg</div>
      <div><small>ID: ${a.id}</small></div>
    </div>
  `).join('');

  // gráfico por especie
  const counts = {};
  data.forEach(a => counts[a.especie] = (counts[a.especie]||0) + 1);
  const labels = Object.keys(counts);
  const values = Object.values(counts);
  const ctx = document.getElementById('chartEspecies').getContext('2d');
  if(window.chartEspecies) window.chartEspecies.destroy();
  window.chartEspecies = new Chart(ctx, {
    type: 'pie',
    data: { labels, datasets: [{ data: values }] }
  });
}

function calcularEdad(fechaNacimiento){
  if(!fechaNacimiento) return '-';
  const diff = Date.now() - new Date(fechaNacimiento).getTime();
  const years = Math.floor(diff / (1000*60*60*24*365));
  return years;
}

async function registrarAnimal(){
  const payload = {
    arete: document.getElementById('arete').value,
    especie: document.getElementById('especie').value,
    raza: document.getElementById('raza').value,
    sexo: document.getElementById('sexo').value,
    fecha_nacimiento: document.getElementById('fecha_nacimiento').value,
    peso_actual: document.getElementById('peso_actual').value || null,
    padre_id: document.getElementById('padre_id').value || null,
    madre_id: document.getElementById('madre_id').value || null,
  };
  const res = await fetch('../backend/api/animales.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(payload)
  });
  const data = await res.json();
  if(res.ok) {
    alert(data.mensaje);
    loadAnimales();
  } else {
    alert(data.error || 'Error al registrar');
  }
}

window.onload = () => {
  loadAnimales();
};
