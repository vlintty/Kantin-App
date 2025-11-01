<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KantinApp</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --brown:#C6A98A;
    --dark:#7A5C46;
    --pink:#F6D1D1;
    --yellow:#FFF3B2;
    --green:#CDE6C7;
    --cream:#FAF7F2;
}

body{
    background: linear-gradient(180deg, var(--cream), var(--pink));
    font-family:"Poppins",sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    animation:fade .8s ease-in-out;
}

.card-welcome{
    background:rgba(255,255,255,0.6);
    padding:50px;
    border-radius:22px;
    text-align:center;
    box-shadow:0 18px 48px rgba(0,0,0,.15);
    animation:pop .9s ease;
}

.logo{
    width:140px;
    animation:float 3s ease-in-out infinite;
}

.btn-start{
    margin-top:20px;
    background:linear-gradient(90deg,var(--brown),var(--green));
    color:#fff;
    font-weight:600;
    padding:12px 28px;
    border-radius:12px;
    border:none;
    transition:.3s;
}
.btn-start:hover{
    transform:translateY(-4px);
    box-shadow:0 12px 25px rgba(0,0,0,.2);
}

@keyframes pop{0%{transform:scale(.8);opacity:.2;}100%{transform:scale(1);opacity:1;}}
@keyframes float{0%,100%{transform:translateY(-6px);}50%{transform:translateY(6px);}}
@keyframes fade{from{opacity:0;}to{opacity:1;}}
</style>
</head>
<body>

<div class="card-welcome">
    <img src="/assets/img/logo.png" class="logo mb-3">

    <h2 class="fw-bold" style="color:var(--dark)">Selamat Datang di KantinApp</h2>
    <p style="color:var(--dark)">Sistem pemesanan kantin untuk kasir<br>Mulai kelola menu dan pesanan</p>

    <a href="{{ route('menu.index') }}" class="btn btn-start">Masuk ke Menu</a>
</div>

</body>
</html>
