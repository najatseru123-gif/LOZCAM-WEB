<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - LOZCAM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a2e0e6d05d.js" crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen w-full bg-cover bg-center bg-no-repeat flex items-center justify-center" style="background-image: url('/imagenes/fondo_construccion.jpg');">
    <div class="text-4xl font-black tracking-tighter text-white mb-8 text-center drop-shadow-2xl z-10">LOZCAM</div>
    
    <div class="max-w-md w-full bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl p-8 z-10 border border-white/50">
        <h2 class="text-2xl font-semibold text-gray-800 mb-8 text-center">Regístrate</h2>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <!-- Tipo de documento -->
            <div class="mb-6">
                <label for="tipo_doc" class="block text-sm font-medium text-gray-700 mb-2">Tipo de documento</label>
                <select id="tipo_doc" name="tipo_doc" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" required>
                    <option value="dni" {{ old('tipo_doc') == 'dni' ? 'selected' : '' }}>DNI</option>
                    <option value="ruc" {{ old('tipo_doc') == 'ruc' ? 'selected' : '' }}>RUC</option>
                </select>
                @error('tipo_doc')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Número con botón búsqueda -->
            <div class="mb-6">
                <label for="numero" class="block text-sm font-medium text-gray-700 mb-2">Número</label>
                <div class="flex">
                    <input id="numero" name="numero" type="text" maxlength="11" class="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" placeholder="Ingrese número" value="{{ old('numero') }}" required>
                    <button type="button" id="btnBuscar" class="ml-2 px-4 py-3 bg-gray-800 text-white rounded-xl hover:bg-black transition-all flex items-center shadow-lg">
                        <i class="fas fa-search mr-2"></i>Buscar
                    </button>
                </div>
                @error('numero')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Resultado API -->
            <div id="apiResult" class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-left text-sm hidden mb-6">
                <!-- Contenido dinámico aquí -->
            </div>

            <!-- Nombre completo -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nombre completo</label>
                <input id="name" name="name" type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" value="{{ old('name') }}" required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Correo electrónico</label>
                <input id="email" name="email" type="email" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" value="{{ old('email') }}" required>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Contraseña -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Contraseña</label>
                <input id="password" name="password" type="password" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" required>
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirmar contraseña -->
            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirmar contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" required>
            </div>

            <!-- Tipo de cuenta -->
            <div class="mb-8">
                <label for="tipo_usuario" class="block text-sm font-medium text-gray-700 mb-2">Tipo de cuenta</label>
                <select name="tipo_usuario" id="tipo_usuario" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" required>
                    <option value="" disabled {{ old('tipo_usuario') ? '' : 'selected' }}>¿Usted es?</option>
                    <option value="cliente" {{ old('tipo_usuario') == 'cliente' ? 'selected' : '' }}>Cliente</option>
                </select>
                @error('tipo_usuario')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-gray-800 text-white py-4 rounded-xl font-semibold hover:bg-black hover:text-yellow-400 transition-all shadow-xl text-lg transform hover:scale-[1.02]">
                Continuar
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">¿Ya tienes cuenta? Inicia sesión</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnBuscar = document.getElementById('btnBuscar');
            const apiResult = document.getElementById('apiResult');
            const tipoDoc = document.getElementById('tipo_doc');
            const numeroInput = document.getElementById('numero');
            const nameInput = document.getElementById('name');

            btnBuscar.addEventListener('click', async function() {
                const tipo = tipoDoc.value;
                const numero = numeroInput.value.trim();
                
                if (!numero) {
                    alert('Ingrese un número válido');
                    return;
                }

                btnBuscar.disabled = true;
                btnBuscar.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Buscando...';

                try {
                    const response = await fetch(`/api/apisperu/${tipo}/${numero}`);
                    const data = await response.json();
                    
                    apiResult.classList.remove('hidden');
                    
                    if (data.error) {
                        apiResult.innerHTML = '<span class="text-red-500 font-medium">No encontrado</span>';
                        apiResult.className = 'bg-red-50 border border-red-200 rounded-xl p-4 text-left text-sm mb-6 text-red-800';
                    } else {
                        const nombre = tipo === 'dni' ? `${data.nombres || ''} ${data.apellidoPaterno || ''}`.trim() : (data.razonSocial || '');
                        apiResult.innerHTML = `<strong class="text-gray-900">Encontrado:</strong> <span class="font-medium">${nombre}</span>`;
                        apiResult.className = 'bg-green-50 border border-green-200 rounded-xl p-4 text-left text-sm mb-6 text-green-800';
                        if (nombre) nameInput.value = nombre;
                    }
                } catch (e) {
                    apiResult.classList.remove('hidden');
                    apiResult.innerHTML = '<span class="text-orange-600 font-medium">Error de conexión</span>';
                    apiResult.className = 'bg-orange-50 border border-orange-200 rounded-xl p-4 text-left text-sm mb-6';
                }

                btnBuscar.disabled = false;
                btnBuscar.innerHTML = '<i class="fas fa-search mr-2"></i>Buscar';
            });
        });
    </script>
</body>
</html>
