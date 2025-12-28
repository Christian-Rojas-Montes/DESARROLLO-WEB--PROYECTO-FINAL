<h3>Ingresos por mes</h3>
<table border="1" cellspacing="0" cellpadding="4" width="100%">
  <thead><tr><th>Mes</th><th>Total</th></tr></thead>
  <tbody>
  @foreach($rows as $r)
    <tr><td>{{ $r->mes }}</td><td>${{ number_format($r->total,2) }}</td></tr>
  @endforeach
  </tbody>
</table>