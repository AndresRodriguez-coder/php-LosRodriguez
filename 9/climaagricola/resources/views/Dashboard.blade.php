<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard Climático</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <h1>Dashboard Climático - {{ $ciudad ?? 'Mosquera, Colombia' }}</h1>
    @if(isset($clima))
    <div class="row mt-3">
      <div class="col-md-6">
        <div class="card p-3">
          <h5>{{ $clima['name'] ?? $ciudad }}</h5>
          <p style="font-size:2rem">{{ $clima['main']['temp'] ?? '—' }} °C</p>
          <p>{{ ucfirst($clima['weather'][0]['description'] ?? '') }}</p>
          <ul>
            <li>Humedad: {{ $clima['main']['humidity'] ?? '—' }}%</li>
            <li>Viento: {{ $clima['wind']['speed'] ?? '—' }} m/s</li>
          </ul>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card p-3">
          <h6>Recomendación</h6>
          <p>
            {{ \App\Helpers\ClimaHelper::interpretarCondicion($clima['weather'][0]['icon'] ?? ($clima['weather'][0]['description'] ?? '')) }}
          </p>
        </div>
      </div>
    </div>
    @else
      <p>No hay datos disponibles.</p>
    @endif
  </div>
</body>
</html>
