<x-guest-layout>
    <style>
        body {
            background-image: url('/images/fondo_lozcam.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            font-family: 'Poppins', sans-serif;
        }

        .verify-container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 40px;
            max-width: 420px;
            margin: 80px auto;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .verify-logo {
            width: 100px;
            margin-bottom: 15px;
        }

        .verify-container h4 {
            font-weight: 600;
            margin-bottom: 15px;
            color: #000;
        }

        .verify-container p {
            font-size: 15px;
            color: #333;
            margin-bottom: 25px;
        }

        .verify-btn {
            background-color: #222;
            color: white;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 0;
            width: 100%;
            transition: 0.3s;
            border: none;
        }

        .verify-btn:hover {
            background-color: #000;
            color: #f1c40f;
        }

        .link-logout, .link-resend {
            display: block;
            margin-top: 15px;
            color: #007bff;
            font-size: 14px;
            text-decoration: none;
        }

        .link-logout:hover, .link-resend:hover {
            text-decoration: underline;
        }

        .verify-input {
            border-radius: 10px;
            border: 1px solid #ccc;
            padding: 10px;
            width: 100%;
            margin-bottom: 20px;
        }
    </style>

    <div class="verify-container">
        <img src="{{ asset('imagenes/lozcam.jpg') }}" alt="Logo Lozcam" 
        <h4>Verifica que es tu cuenta</h4>

        <p>Hemos enviado un código de verificación a tu correo electrónico.  
        Ingresa el código o revisa tu bandeja para confirmar tu cuenta.</p>

        <!-- Formulario para reenviar el correo -->
        @if (session('status') == 'verification-link-sent')
            <p class="text-success fw-bold">
                ✅ Se ha enviado un nuevo enlace de verificación a tu correo.
            </p>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="verify-btn">
                Reenviar correo de verificación
            </button>
        </form>

        <a href="{{ route('logout') }}" class="link-logout"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Finalizar sesión
        </a>

        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
            @csrf
        </form>

        <a href="{{ route('verification.notice') }}" class="link-resend">¿Reenviar código?</a>
    </div>
</x-guest-layout>

