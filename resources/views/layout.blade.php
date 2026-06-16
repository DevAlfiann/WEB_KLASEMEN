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
    background:url("/images/bg.jpg") no-repeat center center fixed;
    background-size:cover;
    min-height:100vh;
}

/* Navbar */
.navbar-brand{
    font-weight:bold;
    letter-spacing:1px;
}

/* tombol navbar */
.navbar .btn{
    margin:3px;
    transition:0.2s;
}

.navbar .btn:hover{
    transform:scale(1.05);
}

/* card */
.card{
    border-radius:12px;
}

/* JUARA */
.juara1{
    background: linear-gradient(45deg,#FFD700,#FFA500);
    font-weight:bold;
    transform:scale(1.1);
    box-shadow:
        0 0 20px rgba(255,215,0,0.9),
        0 0 50px rgba(255,215,0,0.6),
        0 15px 25px rgba(0,0,0,0.3);
}

.juara2{
    background: linear-gradient(45deg,#d9d9d9,#a8a8a8);
    font-weight:bold;
    transform:scale(1.05);
    box-shadow:
        0 0 15px rgba(192,192,192,0.9),
        0 0 40px rgba(192,192,192,0.6),
        0 15px 22px rgba(0,0,0,0.3);
}

.juara3{
    background: linear-gradient(45deg,#cd7f32,#a65a1f);
    color:white;
    font-weight:bold;
    transform:scale(1.03);
    box-shadow:
        0 0 15px rgba(205,127,50,0.9),
        0 0 35px rgba(205,127,50,0.6),
        0 15px 22px rgba(0,0,0,0.3);
}

/* hover */
.juara1:hover{ transform:scale(1.12); }
.juara2:hover{ transform:scale(1.08); }
.juara3:hover{ transform:scale(1.06); }

/* tabel */
.table{
    border-radius:10px;
    overflow:hidden;
}

/* container */
.main-container{
    background:transparent;
    padding:20px;
}

/* footer */
.footer{
    margin-top:40px;
    text-align:center;
    color:#777;
    font-size:14px;
}

/* MOBILE FIX */
@media (max-width:768px){

.main-container{
    padding:10px;
}

.juara1,
.juara2,
.juara3{
    transform:scale(1);
    padding:15px;
    font-size:14px;
}

.navbar .btn{
    width:100%;
    margin:3px 0;
}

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

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse justify-content-end" id="navbarMenu">

<div class="d-lg-flex">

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