<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Reporte Climático Mensual</title>
  <style>
    body{font-family: DejaVu Sans, sans-serif; font-size:12px}
    table{width:100%; border-collapse: collapse}
    th,td{border:1px solid #ddd; padding:6px; text-align:left}
    th{background:#f4f4f4}
  </style>
</head>
<body>
  <h2>Reporte Climático - Últimos 30 días</h2>
  <table>
    <thead>
      <tr><th>Fecha</th><th>Ciudad</th><th>Temp (°C)</th><th>Humedad (%)</th><th>Condición</th></tr>
    </thead>
    <tbody>
      @foreach($datos as $d)
      <tr>
        <td>{{ $d->fecha }}</td>
        <td>{{ $d->ciudad }}</td>
        <td>{{ $d->temperatura }}</td>
        <td>{{ $d->humedad }}</td>
        <td>{{ $d->condicion }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
