<h3>Canchas más alquiladas</h3>
<table border="1" cellspacing="0" cellpadding="4" width="100%">
  <thead><tr><th>Cancha</th><th>Reservas</th></tr></thead>
  <tbody>
  @foreach($rows as $r)
    <tr><td>{{ $r->name }}</td><td>{{ $r->reservas }}</td></tr>
  @endforeach
  </tbody>
</table>