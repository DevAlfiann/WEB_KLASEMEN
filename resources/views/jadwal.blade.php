@extends('layouts.app')

@section('content')

<h3 class="mb-3">📅 Jadwal Pertandingan</h3>

<table class="table table-bordered">
<thead>
<tr>
<th>Tanggal</th>
<th>Merah</th>
<th>Biru</th>
<th>Status</th>
</tr>
</thead>
<style> 
body{
    background: url("/images/bg.jpg") no-repeat center center fixed;
    background-size: cover;
    min-height:100vh;
}
</style>
<tbody>

@foreach($jadwal as $j)

<tr>
<td>{{ $j->tanggal }}</td>
<td>{{ $j->merah->nama ?? '-' }}</td>
<td>{{ $j->biru->nama ?? '-' }}</td>
<td>{{ $j->status }}</td>
</tr>

@endforeach

</tbody>
</table>

@endsection