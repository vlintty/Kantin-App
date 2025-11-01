<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>KantinApp</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root{
    --brown:#C6A98A;
    --dark:#7A5C46;
    --pink:#F8DDE2;
    --yellow:#FFF8C9;
    --green:#D9F2D3;
    --cream:#FAF7F2;
}

/* Base Style */
body{
    background: radial-gradient(circle at top, var(--cream), var(--pink), var(--yellow) 120%);
    color: var(--dark);
    min-height:100vh;
    font-family: "Poppins", sans-serif;
    padding-bottom: 30px;
    animation: fadeIn .5s ease-in-out;
}

/* Soft Glow Layer */
body::before{
    content:"";
    position:fixed;
    inset:0;
    background: radial-gradient(circle at 20% 20%, rgba(255,255,255,.45), transparent 55%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,.35), transparent 55%);
    pointer-events:none;
    z-index:-1;
}

/* Navbar */
.navbar{
    background: rgba(255,255,255,0.55);
    backdrop-filter: blur(18px);
    box-shadow: 0 8px 28px rgba(0,0,0,0.10);
    border-bottom: 1px solid rgba(255,255,255,0.4);
}

.navbar-brand{
    font-weight:700;
    background: linear-gradient(90deg,var(--dark), var(--green));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Card aesthetic */
.card-app{
    background: rgba(255,255,255,0.55);
    backdrop-filter: blur(16px);
    border-radius: 22px;
    border: 1px solid rgba(255,255,255,0.4);
    transition: .25s ease;
    box-shadow:
        0 6px 10px rgba(0,0,0,0.05),
        0 18px 40px rgba(0,0,0,0.06);
}

.card-app:hover{
    transform: translateY(-8px) scale(1.02);
    box-shadow:
        0 8px 14px rgba(0,0,0,0.07),
        0 26px 55px rgba(0,0,0,0.09);
    background: rgba(255,255,255,0.7);
}

/* Card Image */
.card-img-top{
    height: 180px;
    object-fit: cover;
    border-radius: 18px;
}

/* Buttons */
.btn-custom{
    background: linear-gradient(90deg,var(--brown),var(--pink));
    color: var(--dark);
    font-weight:600;
    border:none;
    border-radius:16px;
    padding:9px 18px;
    transition: .22s;
    box-shadow:
        4px 4px 10px rgba(0,0,0,0.08),
        -4px -4px 10px rgba(255,255,255,0.6);
}
.btn-custom:hover{
    transform: translateY(-3px);
    box-shadow:
        6px 6px 14px rgba(0,0,0,0.10),
        -4px -4px 12px rgba(255,255,255,0.7);
}

/* Tables */
.table thead th{
    background: var(--brown);
    color: #fff;
    font-weight:600;
}

/* Inputs */
input, select{
    background: rgba(255,255,255,0.65);
    border: 1px solid rgba(0,0,0,0.05);
    padding:10px;
    border-radius:12px;
    transition:.2s;
    backdrop-filter: blur(12px);
}
input:focus, select:focus{
    border: 1px solid var(--brown);
    box-shadow: 0 0 8px rgba(198,169,138,0.4);
}

/* Container */
.container-compact{
    max-width:1100px;
    margin:2.2rem auto;
}

/* Animations */
@keyframes fadeIn{
    from{opacity:0; transform: translateY(8px);}
    to{opacity:1; transform:none;}
}

</style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light">
  <div class="container container-compact">
    <a class="navbar-brand fw-bold" href="{{ route('menu.index') }}">KantinApp</a>

    <div class="d-flex ms-auto gap-2">
      <a href="{{ route('menu.index') }}" class="btn btn-sm btn-custom">Menu</a>
      <a href="{{ route('orders.index') }}" class="btn btn-sm btn-custom">Pesanan</a>
    </div>
  </div>
</nav>

<main class="container container-compact">
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function(){
                Swal.fire({
                    icon:'success',
                    title:'Sukses',
                    text:@json(session('success')),
                    timer:1800,
                    showConfirmButton:false
                });
            });
        </script>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
