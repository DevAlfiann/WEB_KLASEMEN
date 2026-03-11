<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin Silat</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<style> 
    body{
    background: url("/images/bg.jpg") no-repeat center center fixed;
    background-size: cover;
    min-height:100vh;
}

</style>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto py-10">

<!-- HEADER -->
<div class="flex justify-between items-center mb-8">

<h1 class="text-3xl font-bold text-gray-800">
🥋 Dashboard Admin Pertandingan Silat
</h1>

<a href="/" class="bg-gray-500 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-600">
Lihat Klasemen
</a>

</div>

<!-- TOAST -->
@if(session('success') || session('error'))

<div id="toast"
class="fixed top-5 right-5 px-5 py-3 rounded-lg shadow-lg text-white
@if(session('success')) bg-green-500
@else bg-red-500
@endif
flex items-center gap-3 transform translate-x-20 opacity-0 transition-all duration-500">

<span>
@if(session('success'))
✔ {{ session('success') }}
@else
⚠ {{ session('error') }}
@endif
</span>

</div>

@endif


<!-- FORM TAMBAH ATLET -->
<div class="bg-white p-6 rounded-2xl shadow-lg mb-10">

<h2 class="text-xl font-semibold mb-4 text-gray-700">
Tambah Atlet
</h2>

<form action="{{ route('admin.tambah.atlet') }}" method="POST"
class="grid grid-cols-1 md:grid-cols-4 gap-6">

@csrf

<div>
<label class="block mb-2 font-medium">Nama Atlet</label>
<input type="text" name="nama" class="w-full border p-3 rounded-lg" required>
</div>

<div>
<label class="block mb-2 font-medium">Asal Sekolah / Club</label>
<input type="text" name="asal" class="w-full border p-3 rounded-lg" required>
</div>

<div>
<label class="block mb-2 font-medium">Berat Badan</label>
<input type="number" name="berat_badan" class="w-full border p-3 rounded-lg" required>
</div>

<div>
<label class="block mb-2 font-medium">Kategori</label>
<select name="kategori" class="w-full border p-3 rounded-lg" required>
<option value="">-- Pilih Kategori --</option>
<option value="Merah">Merah</option>
<option value="Biru">Biru</option>
</select>
</div>

<div class="md:col-span-4">
<button class="w-full bg-green-500 text-white py-3 rounded-xl shadow hover:bg-green-600">
Tambah Atlet
</button>
</div>

</form>

</div>


<!-- DAFTAR ATLET -->
<div class="bg-white p-6 rounded-2xl shadow-lg mb-10">

<h2 class="text-xl font-semibold mb-4 text-gray-700">
Daftar Atlet
</h2>

<table class="w-full border-collapse">

<thead>
<tr class="bg-gray-200 text-left">
<th class="p-3">Nama</th>
<th class="p-3">Asal</th>
<th class="p-3">Berat</th>
<th class="p-3">Kategori</th>
<th class="p-3 text-center">Tanding</th>
<th class="p-3 text-center">Poin</th>
<th class="p-3 text-center">Aksi</th>
</tr>
</thead>

<tbody>

@foreach($atlets as $a)

<tr class="border-b hover:bg-gray-50">

<td class="p-3 font-semibold">
{{ $a->nama }}
</td>

<td class="p-3">
{{ $a->asal }}
</td>

<td class="p-3">
{{ $a->berat_badan }} kg
</td>

<td class="p-3">

@if($a->kategori == 'Merah')
<span class="text-red-600 font-bold">Merah</span>
@else
<span class="text-blue-600 font-bold">Biru</span>
@endif

</td>

<td class="p-3 text-center">
{{ $a->tanding }}
</td>

<td class="p-3 text-center font-bold">
{{ $a->poin }}
</td>

<td class="p-3 text-center flex justify-center gap-2">

<!-- EDIT -->
<button 
onclick="editAtlet(
'{{ $a->id }}',
'{{ $a->nama }}',
'{{ $a->asal }}',
'{{ $a->berat_badan }}',
'{{ $a->kategori }}'
)"
class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
Edit
</button>

<!-- HAPUS -->
<form action="{{ route('admin.hapus.atlet',$a->id) }}"
method="POST"
onsubmit="return confirm('Yakin ingin menghapus atlet ini?')">

@csrf
@method('DELETE')

<button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
Hapus
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>


<!-- FORM INPUT HASIL -->
<div class="bg-white p-6 rounded-2xl shadow-lg mb-10">

<h2 class="text-xl font-semibold mb-4 text-gray-700">
Input Hasil Pertandingan
</h2>

<form action="/admin/simpan" method="POST"
class="grid grid-cols-1 md:grid-cols-2 gap-6">

@csrf

<div>
<label class="block mb-2 font-medium">Atlet Merah</label>
<select name="merah_id" class="w-full border p-3 rounded-lg">
<option disabled selected>-- Pilih Atlet --</option>

@foreach($atletMerah as $atlet)
<option value="{{ $atlet->id }}">
{{ $atlet->nama }}
</option>
@endforeach

</select>
</div>

<div>
<label class="block mb-2 font-medium">Atlet Biru</label>
<select name="biru_id" class="w-full border p-3 rounded-lg">
<option disabled selected>-- Pilih Atlet --</option>

@foreach($atletBiru as $atlet)
<option value="{{ $atlet->id }}">
{{ $atlet->nama }}
</option>
@endforeach

</select>
</div>

<div>
<label class="block mb-2 font-medium">Skor Merah</label>
<input type="number" name="skor_merah" class="w-full border p-3 rounded-lg">
</div>

<div>
<label class="block mb-2 font-medium">Skor Biru</label>
<input type="number" name="skor_biru" class="w-full border p-3 rounded-lg">
</div>

<div class="md:col-span-2">
<button class="w-full bg-red-500 text-white py-3 rounded-xl shadow hover:bg-red-600">
Simpan Hasil
</button>
</div>

</form>

</div>


<!-- RIWAYAT PERTANDINGAN --> 
 <div class="bg-white p-6 rounded-2xl shadow-lg"> 
    <h2 class="text-xl font-semibold mb-4 text-gray-700"> Riwayat Pertandingan </h2>
     <table class="w-full border-collapse"> 
        <thead> <tr class="bg-gray-200 text-left"> 
            <th class="p-3">Merah</th> 
            <th class="p-3 text-center">Skor</th> 
            <th class="p-3">Biru</th> <th class="p-3">Tanggal</th> 
            <th class="p-3 text-center">Aksi</th> </tr> </thead> 
            <tbody> 
                
@foreach($pertandingans as $p) 
<tr class="border-b hover:bg-gray-50"> 
    <td class="p-3 text-red-600 font-semibold"> {{ $p->merah->nama }} <br> 
    <small>{{ $p->merah->asal }}</small><br> <small>Status: {{ ucfirst($p->status_merah) }}</small> 
</td> <td class="p-3 font-bold text-center text-xl tracking-widest"> {{ number_format($p->skor_merah,0) }} - {{ number_format($p->skor_biru,0) }} </td>
 <td class="p-3 text-blue-600 font-semibold"> {{ $p->biru->nama }} <br> 
 <small>{{ $p->biru->asal }}</small><br> <small>Status: {{ ucfirst($p->status_biru) }}</small> 
</td> <td class="p-3"> {{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y H:i') }} </td> 
<td class="p-3 text-center"> <form action="{{ route('admin.hapus.pertandingan',$p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pertandingan ini?')">

@csrf
@method('DELETE')

<button class="bg-red-500 text-white px-3 py-1 rounded">
Hapus
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>


<!-- MODAL EDIT -->
<div id="modalEdit"
class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">

<div class="bg-white p-6 rounded-xl w-full max-w-lg">

<h2 class="text-xl font-semibold mb-4">
Edit Atlet
</h2>

<form id="formEdit" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" id="editNama"
class="w-full border p-2 rounded">
</div>

<div class="mb-3">
<label>Asal</label>
<input type="text" name="asal" id="editAsal"
class="w-full border p-2 rounded">
</div>

<div class="mb-3">
<label>Berat</label>
<input type="number" name="berat_badan" id="editBerat"
class="w-full border p-2 rounded">
</div>

<div class="mb-3">
<label>Kategori</label>
<select name="kategori" id="editKategori"
class="w-full border p-2 rounded">

<option value="Merah">Merah</option>
<option value="Biru">Biru</option>

</select>
</div>

<div class="flex justify-end gap-2">

<button type="button"
onclick="tutupModal()"
class="bg-gray-400 text-white px-4 py-2 rounded">
Batal
</button>

<button class="bg-green-500 text-white px-4 py-2 rounded">
Update
</button>

</div>

</form>

</div>

</div>


<script>

function editAtlet(id,nama,asal,berat,kategori){

document.getElementById("editNama").value = nama
document.getElementById("editAsal").value = asal
document.getElementById("editBerat").value = berat
document.getElementById("editKategori").value = kategori

document.getElementById("formEdit").action =
"/admin/update-atlet/" + id

document.getElementById("modalEdit").classList.remove("hidden")
document.getElementById("modalEdit").classList.add("flex")

}

function tutupModal(){

document.getElementById("modalEdit").classList.add("hidden")
document.getElementById("modalEdit").classList.remove("flex")

}


// TOAST
document.addEventListener("DOMContentLoaded", function(){

let toast = document.getElementById("toast");

if(toast){

setTimeout(()=>{
toast.classList.remove("translate-x-20","opacity-0");
},100);

setTimeout(()=>{
toast.classList.add("translate-x-20","opacity-0");
},3000);

setTimeout(()=>{
toast.remove();
},3500);

}

});

</script>

</body>
</html>