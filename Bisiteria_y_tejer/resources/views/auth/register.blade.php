<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Crear Cuenta</title>

    <link rel="stylesheet" href="{{ asset('css/register.css') }}">

</head>
<!-- Modal de términos -->

<div id="modalTerminos" class="modal">

    <div class="modal-contenido">

        <h2>Términos y Condiciones</h2>

        <div class="texto">

            <p>

                Bienvenido a FLORENCIA.COM.

            </p>

            <p>

                Al registrarte aceptas proporcionar información verdadera.

            </p>

            <p>

                No está permitido crear cuentas falsas.

            </p>

            <p>

                Tus datos personales serán tratados conforme a la legislación colombiana.

            </p>

            <p>

                Nos reservamos el derecho de suspender cuentas con información falsa.

            </p>

            <p>

                El uso de esta plataforma implica la aceptación de nuestras políticas de privacidad.

            </p>

        </div>

        <button id="aceptarTerminos">

            He leído los términos

        </button>

    </div>

</div>
<body>

<header>

    <div class="logo">

        <div class="logo-cuadro"></div>

        <h1>FLORENCIA.COM</h1>

    </div>

</header>

<section class="contenedor">

    <div class="lado-izquierdo">

        <h2>
            Regala un abrazo <br>
            en forma de <br>
            crochet.
        </h2>

        <img src="{{ asset('img/crochet.png') }}" alt="crochet">

    </div>

    <div class="register-box">

        <h2>Crear Cuenta</h2>

        <form method="POST" action="{{ route('register') }}">

            @csrf

            <div class="fila">

                <div class="campo">

                    <label>Nombre Completo</label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        required>

                    @error('name')

                        <small>{{ $message }}</small>

                    @enderror

                </div>

            </div>

            <div class="fila">

                <div class="campo">

                    <label>Correo Electrónico</label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required>

                    @error('email')

                        <small>{{ $message }}</small>

                    @enderror

                </div>

            </div>

            <div class="fila">

                <div class="campo">

                    <label>Teléfono</label>

                    <input
                        type="text"
                        maxlength="10"
                        name="phone"
                        id="phone"
                        value="{{ old('phone') }}"
                        required>

                    @error('phone')

                        <small>{{ $message }}</small>

                    @enderror

                </div>

            </div>

            <div class="fila">

                <div class="campo">

                    <label for="department">Departamento</label>
                        <select name="department" id="department" required>
                            <option value="">Seleccione</option>
                            <option value="Amazonas">Amazonas</option>
                            <option value="Antioquia">Antioquia</option>
                            <option value="Arauca">Arauca</option>
                            <option value="Atlántico">Atlántico</option>
                            <option value="Bogotá D.C.">Bogotá D.C.</option>
                            <option value="Bolívar">Bolívar</option>
                            <option value="Boyacá">Boyacá</option>
                            <option value="Caldas">Caldas</option>
                            <option value="Caquetá">Caquetá</option>
                            <option value="Casanare">Casanare</option>
                            <option value="Cauca">Cauca</option>
                            <option value="Cesar">Cesar</option>
                            <option value="Chocó">Chocó</option>
                            <option value="Córdoba">Córdoba</option>
                            <option value="Cundinamarca">Cundinamarca</option>
                            <option value="Guainía">Guainía</option>
                            <option value="Guaviare">Guaviare</option>
                            <option value="Huila">Huila</option>
                            <option value="La Guajira">La Guajira</option>
                            <option value="Magdalena">Magdalena</option>
                            <option value="Meta">Meta</option>
                            <option value="Nariño">Nariño</option>
                            <option value="Norte de Santander">Norte de Santander</option>
                            <option value="Putumayo">Putumayo</option>
                            <option value="Quindío">Quindío</option>
                            <option value="Risaralda">Risaralda</option>
                            <option value="San Andrés y Providencia">San Andrés y Providencia</option>
                            <option value="Santander">Santander</option>
                            <option value="Sucre">Sucre</option>
                            <option value="Tolima">Tolima</option>
                            <option value="Valle del Cauca">Valle del Cauca</option>
                            <option value="Vaupés">Vaupés</option>
                            <option value="Vichada">Vichada</option>

                    </select>

                </div>

            </div>

            <div class="fila">

                <div class="campo">

                    <label>Ciudad</label>

                    <select name="city" id="city" required>

                        <option value="">Seleccione una ciudad</option>

                    </select>

                </div>

            </div>

            <div class="fila">

                <div class="campo">

                    <label>Dirección</label>

                    <input
                        type="text"
                        name="address"
                        id="address"
                        value="{{ old('address') }}"
                        required>

                </div>

            </div>

            <div class="fila">

                <div class="campo">

                    <label>Contraseña</label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        required>

                </div>

            </div>

            <div class="fila">

                <div class="campo">

                    <label>Confirmar Contraseña</label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        required>

                </div>

            </div>

            <div class="terminos">

                <button type="button" id="leerTerminos" class="btn-terminos">

                    Leer términos y condiciones

                </button>

                <label>

                    <input
                        type="checkbox"
                        id="acepto"
                        disabled
                        required>

                    He leído y acepto los términos y condiciones.

                </label>

            </div>

            <button class="btn-register">

                Crear Cuenta

            </button>

        </form>

        <div class="login-link">

            ¿Ya tienes una cuenta?

            <a href="{{ route('login') }}">

                Iniciar Sesión

            </a>

        </div>

    </div>

</section>

<script src="{{ asset('js/register.js') }}"></script>

</body>

</html>