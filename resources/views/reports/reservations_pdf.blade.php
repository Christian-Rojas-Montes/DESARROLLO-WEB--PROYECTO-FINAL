<h3>Reservas</h3>
<div>Rango: {{ $start }} a {{ $end }}</div>
<table border="1" cellspacing="0" cellpadding="4" width="100%">
  <thead><tr><th>Fecha</th><th>Hora</th><th>Cancha</th><th>Cliente</th><th>Estado</th></tr></thead>
  <tbody>
  @foreach($items as $r)
    <tr>
      <td>{{ $r->start_at->toDateString() }}</td>
      <td>{{ $r->start_at->format('H:i') }} - {{ $r->end_at->format('H:i') }}</td>
      <td>{{ optional($r->resource)->name }}</td>
      <td>{{ $r->customer_name }}</td>
      <td>{{ $r->status }}</td>
    </tr>
  @endforeach
  </tbody>
</table>