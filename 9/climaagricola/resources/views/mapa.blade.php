<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Mapa Climático</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <style>#map{height:80vh}</style>
</head>
<body>
  <div id="map"></div>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script>
    const datos = @json($datos);
    const map = L.map('map').setView([4.7110, -74.0721], 8);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);
    datos.forEach(d=>{
      const marker = L.marker([d.lat,d.lng]).addTo(map);
      marker.bindPopup(`<b>${d.nombre}</b><br>Temp: ${d.temp} °C`);
    });
  </script>
</body>
</html>
