@extends('layouts.app')

@section('content')

<h3 class="mb-4">🥋 Bracket Turnamen</h3>

<h5>8 Besar</h5>
<ul class="list-group mb-4">
@foreach($delapanBesar as $m)
<li class="list-group-item">
{{ $m->merah->nama ?? '-' }} vs {{ $m->biru->nama ?? '-' }}
</li>
@endforeach
</ul>

<h5>Semifinal</h5>
<ul class="list-group mb-4">
@foreach($semiFinal as $m)
<li class="list-group-item">
{{ $m->merah->nama ?? '-' }} vs {{ $m->biru->nama ?? '-' }}
</li>
@endforeach
</ul>

<h5>Final</h5>
<ul class="list-group">
@foreach($final as $m)
<li class="list-group-item">
{{ $m->merah->nama ?? '-' }} vs {{ $m->biru->nama ?? '-' }}
</li>
@endforeach
</ul>

@endsection