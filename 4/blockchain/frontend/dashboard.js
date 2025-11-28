// frontend/dashboard.js
if(!localStorage.getItem('usuario')) location.href = 'login.html';

async function logout(){
  await fetch('../backend/auth/logout.php');
  localStorage.removeItem('usuario');
  localStorage.removeItem('rol');
  location.href = 'login.html';
}

async function loadProductos(){
  const res = await fetch('../backend/api/productos.php');
  const data = await res.json();
  const cont = document.getElementById('productos');
  cont.innerHTML = data.map(p => `<div style="background:#fff;padding:8px;border-radius:6px;margin-bottom:6px;"><b>ID ${p.id}</b> - ${p.nombre} <br><small>Productor: ${p.productor || p.productor_id}</small></div>`).join('');
}

async function registrarProducto(){
  const nombre = document.getElementById('p_nombre').value;
  const desc = document.getElementById('p_desc').value;
  const productor_id = document.getElementById('p_productor').value;
  const res = await fetch('../backend/api/productos.php', {
    method:'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({nombre, descripcion: desc, productor_id})
  });
  const data = await res.json();
  alert(data.mensaje || JSON.stringify(data));
  loadProductos();
}

async function loadTransacciones(){
  const res = await fetch('../backend/api/transacciones.php');
  const data = await res.json();
  document.getElementById('transacciones').innerHTML = data.map((t, i) => `<div style="background:#fff;padding:8px;border-radius:6px;margin-bottom:6px;"><b>Bloque ${t.id || i}</b><br>Producto ${t.producto_id}<br>Hash: ${t.hash_actual}</div>`).join('');

  // Gráfico: número de bloques por producto (conteo)
  const counts = {};
  data.forEach(b => counts[b.producto_id] = (counts[b.producto_id] || 0) + 1);
  const labels = Object.keys(counts);
  const values = Object.values(counts);

  const ctx = document.getElementById('chartBlocks').getContext('2d');
  if (window.chartBlocks) window.chartBlocks.destroy();
  window.chartBlocks = new Chart(ctx, {
    type: 'bar',
    data: {labels, datasets:[{label:'Bloques por producto', data: values}]},
    options: {responsive:true}
  });
}

async function emitirCertificado(){
  const productoId = prompt('ID del producto a certificar:');
  if(!productoId) return;
  const res = await fetch('../backend/api/certificados.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({producto_id: productoId})
  });
  const data = await res.json();
  alert(data.mensaje + (data.codigo ? ' — Código: ' + data.codigo : ''));
  loadProductos();
}
window.onload = () => { loadProductos(); loadTransacciones(); };
