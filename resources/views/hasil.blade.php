@extends('layouts.app')

@section('content')

<h3 class="mb-4">📊 Hasil Pertandingan</h3>

<div class="card shadow">
<div class="card-body">

<table class="table table-striped table-hover">

<thead class="table-dark">
<tr>
<th>Atlet Merah</th>
<th class="text-center">Skor</th>
<th>Atlet Biru</th>
<th>Tanggal</th>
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

@forelse($pertandingans as $p)

<tr>

<td class="text-danger fw-bold">
{{ $p->merah->nama ?? '-' }} <br>
<small class="text-muted">
{{ $p->merah->asal ?? '' }}
</small>
</td>

<td class="text-center fw-bold fs-5">
{{ $p->skor_merah }} - {{ $p->skor_biru }}
</td>

<td class="text-primary fw-bold">
{{ $p->biru->nama ?? '-' }} <br>
<small class="text-muted">
{{ $p->biru->asal ?? '' }}
</small>
</td>

<td>
{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y H:i') }}
</td>

<td>

@if($p->status_merah == 'menang')
<span class="badge bg-danger">
Merah Menang
</span>

@elseif($p->status_biru == 'menang')
<span class="badge bg-primary">
Biru Menang
</span>

@else
<span class="badge bg-secondary">
Belum Selesai
</span>

@endif

</td>

</tr>

@empty

<tr>
<td colspan="5" class="text-center text-muted">
Belum ada hasil pertandingan
</td>
</tr>

@endforelse

</tbody>

</table>

</div>
</div>

@endsection