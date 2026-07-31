<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Florencia.com</title>

    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

<header>

    <div class="logo">

        <div class="logo-cuadro"></div>

        <h1>FLORENCIA.COM</h1>

    </div>

    <div class="icons">

        <img src="{{ asset('img/carrito.png') }}" alt="">

        <img src="{{ asset('img/menu.png') }}" alt="">

    </div>

</header>


<section class="banner">

<a href="{{ route('login') }}" class="login">
    Log In
</a>

    <div class="contenido">



    </div>

</section>

</body>
</html>