// frontend/tienda.js
async function cargarProductos(){
  // nota: la API requiere sesión, pero vamos a permitir listar públicos sin sesión
  const res = await fetch('../backend/api/productos.php', { method: 'GET' });
  const prods = await res.json();
  const cont = document.getElementById('productos');
  cont.innerHTML = prods.map(p => `
    <div class="prod">
      ${p.foto ? `<img src="${p.foto}" style="width:100%;height:140px;object-fit:cover;">` : ''}
      <h4>${p.nombre}</h4>
      <p>${(p.descripcion || '').substring(0,80)}</p>
      <b>$ ${p.precio}</b><br>
      <button onclick="agregarCarrito(${p.id})">Agregar al carrito</button>
    </div>
  `).join('');
}

async function agregarCarrito(productoId){
  // intenta enviar; si no hay sesión obtendrá error 403; muéstralo
  const res = await fetch('../backend/api/carrito.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({producto_id: productoId, cantidad: 1})
  });
  const data = await res.json();
  if(res.ok) alert(data.mensaje);
  else if(res.status === 403) alert('Debes iniciar sesión para agregar al carrito');
  else alert(data.error || 'Error');
}

function verCarrito(){
  window.location.href = 'carrito.html';
}

window.onload = cargarProductos;
