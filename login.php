<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center h-screen">

    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg">
        <h1 class="text-3xl font-bold text-center text-slate-800 mb-2">Bienvenido de Nuevo</h1>
        <p class="text-center text-slate-500 mb-8">Ingresa a tu cuenta para continuar.</p>

        <?php if(isset($_GET['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Error:</strong>
                <span class="block sm:inline">Correo o contraseña incorrectos.</span>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
             <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">¡Éxito!</strong>
                <span class="block sm:inline">Tu cuenta ha sido creada. Ya puedes iniciar sesión.</span>
            </div>
        <?php endif; ?>

        <form action="acciones.php" method="POST">
            <input type="hidden" name="accion" value="login">
            
            <div class="mb-4">
                <label for="correo" class="block text-slate-700 font-bold mb-2">Correo Electrónico</label>
                <input type="email" id="correo" name="correo" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-6">
                <label for="contrasena" class="block text-slate-700 font-bold mb-2">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-colors duration-300">
                    Iniciar Sesión
                </button>
            </div>
        </form>
        <p class="text-center text-sm text-slate-500 mt-6">
            ¿No tienes una cuenta? <a href="registro.php" class="text-blue-600 hover:underline">Regístrate</a>
        </p>
    </div>

</body>
</html>