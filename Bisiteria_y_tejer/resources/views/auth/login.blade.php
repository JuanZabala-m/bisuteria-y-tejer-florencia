<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

<header>

    <div class="logo">

        <div class="logo-cuadro"></div>

        <h1>FLORENCIA.COM</h1>

    </div>

</header>

<section class="banner">

    <div class="contenido">

        <div class="izquierda">

            <h2>
                Regala un abrazo <br>
                en forma de <br>
                crochet.
            </h2>

            <img src="{{ asset('img/crochet.png') }}" alt="Crochet">

        </div>


        <div class="login-box">

            <h2>Iniciar Sesión</h2>

            <x-auth-session-status class="mb-3" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <div class="campo">

                    <label>Correo Electrónico</label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus>

                    <x-input-error :messages="$errors->get('email')" />

                </div>

                <div class="campo">

                    <label>Contraseña</label>

                    <input
                        type="password"
                        name="password"
                        required>

                    <x-input-error :messages="$errors->get('password')" />

                </div>

                <div class="remember">

                    <label>

                        <input type="checkbox" name="remember">

                        Recordarme

                    </label>

                </div>

                @if(Route::has('password.request'))

                    <div class="forgot">

                        <a href="{{ route('password.request') }}">
                            ¿Olvidaste tu contraseña?
                        </a>

                    </div>

                @endif

                <button type="submit" class="btn-login">

                    Iniciar Sesión

                </button>

            </form>

            <div class="register">

                ¿No tienes cuenta?

                <a href="{{ route('register') }}">

                    Crear una cuenta

                </a>

            </div>

        </div>

    </div>

</section>

</body>
</html>