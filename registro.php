<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center h-screen">

    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg">
        <h1 class="text-3xl font-bold text-center text-slate-800 mb-2">Crear una Cuenta</h1>
        <p class="text-center text-slate-500 mb-8">Únete a nuestro equipo de trabajo.</p>

        <form action="acciones.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="accion" value="registrar">
            
            <div class="mb-4">
                <label for="nombre" class="block text-slate-700 font-bold mb-2">Nombre Completo</label>
                <input type="text" id="nombre" name="nombre_completo" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            
            <div class="mb-4">
                <label for="correo" class="block text-slate-700 font-bold mb-2">Correo Electrónico</label>
                <input type="email" id="correo" name="correo" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-6">
                <label for="contrasena" class="block text-slate-700 font-bold mb-2">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            
            <div class="mb-6">
                 <label for="foto" class="block text-slate-700 font-bold mb-2">Foto de Perfil (Opcional)</label>
                 <input type="file" id="foto" name="foto_perfil" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-colors duration-300">
                    Registrarse
                </button>
            </div>
        </form>
        <p class="text-center text-sm text-slate-500 mt-6">
            ¿Ya tienes una cuenta? <a href="login.php" class="text-blue-600 hover:underline">Inicia Sesión</a>
        </p>
    </div>

</body>
</html>