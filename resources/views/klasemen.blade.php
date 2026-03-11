@extends('layout')

@section('content')

<div class="container">

<h2 class="text-center mb-5 fw-bold">
🏆 Klasemen Pertandingan Silat
</h2>

@php
$top1 = $atlets->get(0);
$top2 = $atlets->get(1);
$top3 = $atlets->get(2);

$maxPoint = max($atlets->max('poin'),1);
@endphp


{{-- ================= PODIUM ================= --}}

@if($atlets->count() >= 1)

<div class="podium-container">

@if($top2)
<div class="podium podium2">

<div class="medal">🥈</div>


<div class="podium-name">{{ $top2->nama }}</div>

<span class="kategori-badge {{ $top2->kategori == 'Merah' ? 'merah' : 'biru' }}">
🥊 {{ $top2->kategori }}
</span>

<div class="podium-score">{{ $top2->poin }} poin</div>

</div>
@endif



@if($top1)
<div class="podium podium1">

<div class="crown">👑</div>

<div class="medal">🥇</div>


<div class="podium-name">{{ $top1->nama }}</div>

<span class="kategori-badge {{ $top1->kategori == 'Merah' ? 'merah' : 'biru' }}">
🥊 {{ $top1->kategori }}
</span>

<div class="podium-score">{{ $top1->poin }} poin</div>

</div>
@endif



@if($top3)
<div class="podium podium3">

<div class="medal">🥉</div>


<div class="podium-name">{{ $top3->nama }}</div>

<span class="kategori-badge {{ $top3->kategori == 'Merah' ? 'merah' : 'biru' }}">
🥊 {{ $top3->kategori }}
</span>

<div class="podium-score">{{ $top3->poin }} poin</div>

</div>
@endif

</div>

@endif



{{-- ================= TABEL ================= --}}

<div class="card shadow-lg border-0 mb-5">

<div class="card-body">

<table class="table table-hover text-center align-middle klasemen-table">

<thead class="table-dark">

<tr>
<th>Rank</th>
<th>Atlet</th>
<th>Kategori</th>
<th>Tanding</th>
<th>Poin</th>
</tr>

</thead>

<tbody>

@if($atlets->count() > 3)

@foreach($atlets->slice(3)->values() as $index => $atlet)

@php
$percent = min(($atlet->poin / $maxPoint) * 100,100);
@endphp

<tr>

<td class="fw-bold">
{{ $index + 4 }}
</td>

<td class="fw-bold">
{{ $atlet->nama }}
</td>

<td>

<span class="kategori-badge {{ $atlet->kategori == 'Merah' ? 'merah' : 'biru' }}">
🥊 {{ $atlet->kategori }}
</span>

</td>

<td>

<span class="badge bg-info">
{{ $atlet->tanding }}
</span>

</td>

<td style="width:250px">

<div class="progress-modern">

<div class="progress-bar progress-animate"
data-width="{{ $percent }}%">

{{ $atlet->poin }}

</div>

</div>

</td>

</tr>

@endforeach

@else

<tr>
<td colspan="5" class="text-muted">
Belum ada data klasemen
</td>
</tr>

@endif

</tbody>

</table>

</div>

</div>



{{-- ================= STATISTIK ================= --}}

<div class="row justify-content-center mb-4 g-3">

<div class="col-md-3">
<div class="card shadow-sm border-0">
<div class="card-body d-flex justify-content-between align-items-center">

<div>
<small class="text-muted">Total Atlet</small>
<h5 class="fw-bold mb-0">{{ $atlets->count() }}</h5>
</div>

<div style="font-size:28px">🥋</div>

</div>
</div>
</div>


<div class="col-md-3">
<div class="card shadow-sm border-0">
<div class="card-body d-flex justify-content-between align-items-center">

<div>
<small class="text-muted">Total Tanding</small>
<h5 class="fw-bold mb-0">{{ $atlets->sum('tanding') }}</h5>
</div>

<div style="font-size:28px">⚔️</div>

</div>
</div>
</div>


<div class="col-md-3">
<div class="card shadow-sm border-0">
<div class="card-body d-flex justify-content-between align-items-center">

<div>
<small class="text-muted">Poin Tertinggi</small>
<h5 class="fw-bold mb-0">{{ $atlets->max('poin') }}</h5>
</div>

<div style="font-size:28px">🏆</div>

</div>
</div>
</div>

</div>

</div>


<style>

/* ================= PODIUM ================= */

.podium-container{
display:flex;
justify-content:center;
align-items:flex-end;
gap:40px;
margin-bottom:60px;
flex-wrap:wrap;
}

.podium{
width:170px;
border-radius:18px;
padding:18px;
color:white;
text-align:center;
display:flex;
flex-direction:column;
align-items:center;
gap:6px;
transition:0.3s;
}

.podium:hover{
transform:translateY(-6px) scale(1.05);
}

.podium1{
min-height:300px;
background:linear-gradient(45deg,#FFD700,#FFA500);
box-shadow:0 0 25px gold;
order:2;
}

.podium2{
min-height:250px;
background:linear-gradient(45deg,#d9d9d9,#a6a6a6);
order:1;
}

.podium3{
min-height:230px;
background:linear-gradient(45deg,#cd7f32,#8c5a2b);
order:3;
}

.crown{
font-size:26px;
animation:float 2s infinite ease-in-out;
}

@keyframes float{
0%{transform:translateY(0)}
50%{transform:translateY(-6px)}
100%{transform:translateY(0)}
}

.medal{
font-size:30px;
}

.podium-photo{
width:75px;
height:75px;
border-radius:50%;
object-fit:cover;
border:4px solid white;
margin-top:5px;
}

.champion{
border:4px solid gold;
box-shadow:0 0 10px gold;
}

.podium-name{
font-weight:bold;
font-size:15px;
}

.podium-score{
font-size:13px;
}

/* BADGE */

.kategori-badge{
padding:5px 12px;
border-radius:20px;
font-size:12px;
color:white;
}

.merah{
background:#e53935;
}

.biru{
background:#1e88e5;
}


/* PROGRESS */

.progress-modern{
height:20px;
background:#eee;
border-radius:12px;
overflow:hidden;
}

.progress-bar{
width:0;
background:linear-gradient(90deg,#00c853,#69f0ae);
transition:width 1.5s ease;
font-weight:bold;
}

/* TABLE */

.klasemen-table tbody tr:hover{
background:#f4f6ff;
transform:scale(1.01);
transition:0.2s;
}

</style>



<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<script>

document.querySelectorAll(".progress-animate").forEach(bar => {

let width = bar.dataset.width

setTimeout(()=>{
bar.style.width = width
},200)

})


window.onload = function(){

confetti({
particleCount:120,
spread:80,
origin:{y:0.6}
})

}

</script>

@endsection