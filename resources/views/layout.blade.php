<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sistem Turnamen Silat</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: url("/images/bg.jpg") no-repeat center center fixed;
    background-size: cover;
    min-height:100vh;
}

/* Navbar */
.navbar-brand{
    font-weight:bold;
    letter-spacing:1px;
}

/* tombol navbar */
.navbar .btn{
    margin-left:5px;
    transition:0.2s;
}

.navbar .btn:hover{
    transform:scale(1.05);
}

/* card global */
.card{
    border-radius:12px;
}

/* efek juara */
.juara1{
    background: linear-gradient(45deg,#FFD700,#FFA500);
    font-weight:bold;
    transform:scale(1.15); /* diperbesar */
    box-shadow:
        0 0 20px rgba(255,215,0,0.9),
        0 0 50px rgba(255,215,0,0.6),
        0 15px 25px rgba(0,0,0,0.3);
    padding:25px; /* tambah ruang */
    font-size:1.2rem;
}

.juara2{
    background: linear-gradient(45deg,#d9d9d9,#a8a8a8);
    font-weight:bold;
    transform:scale(1.1);
    box-shadow:
        0 0 15px rgba(192,192,192,0.9),
        0 0 40px rgba(192,192,192,0.6),
        0 15px 22px rgba(0,0,0,0.3);
    padding:22px;
    font-size:1.1rem;
}

.juara3{
    background: linear-gradient(45deg,#cd7f32,#a65a1f);
    color:white;
    font-weight:bold;
    transform:scale(1.08);
    box-shadow:
        0 0 15px rgba(205,127,50,0.9),
        0 0 35px rgba(205,127,50,0.6),
        0 15px 22px rgba(0,0,0,0.3);
    padding:20px;
    font-size:1.05rem;
}
/* tabel */
.table{
    border-radius:10px;
    overflow:hidden;
}

/* container */
.main-container{
    background:transparent;
    padding:25px;
}

/* footer */
.footer{
    margin-top:40px;
    text-align:center;
    color:#777;
    font-size:14px;
}

.juara1, .juara2, .juara3{
    transition:0.3s;
}

.juara1:hover{
    transform:scale(1.2);
}

.juara2:hover{
    transform:scale(1.15);
}

.juara3:hover{
    transform:scale(1.12);
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

<div class="container">

<a class="navbar-brand" href="/">
🥋 Tournament Silat
</a>

<div>

<a href="/" class="btn btn-outline-light btn-sm">
🏆 Klasemen
</a>

<a href="/jadwal" class="btn btn-outline-light btn-sm">
📅 Jadwal
</a>

<a href="/hasil" class="btn btn-outline-light btn-sm">
📊 Hasil
</a>


<a href="/admin" class="btn btn-success btn-sm">
⚙ Admin
</a>

</div>

</div>

</nav>

<!-- CONTENT -->
<div class="container mt-4">

<div class="main-container">

@yield('content')

</div>

</div>

<!-- FOOTER -->
<div class="footer">
© {{ date('Y') }} Sistem Turnamen Silat
</div>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>