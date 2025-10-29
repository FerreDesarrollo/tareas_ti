<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 3600)) {
    session_unset();
    session_destroy();
    header('Location: login.php?status=inactive');
    exit();
}
$_SESSION['last_activity'] = time();

include 'conexion.php';

// CAMBIO: Se añade la consulta para obtener las sucursales
try {
    $stmt_sucursales = $pdo->query("SELECT id, nombre FROM sucursales ORDER BY nombre");
    $sucursales = $stmt_sucursales->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Error al consultar las sucursales: " . $e->getMessage());
}

// CAMBIO: Se modifica la consulta de tareas para aplicar el filtro por sucursal
$sucursal_seleccionada_id = $_GET['sucursal_id'] ?? '';
$where_clauses = [];
$params = [];

if (!empty($sucursal_seleccionada_id)) {
    $where_clauses[] = "tareas.sucursal_id = :sucursal_id";
    $params[':sucursal_id'] = $sucursal_seleccionada_id;
}

$sql_tareas = "
    SELECT
        tareas.*,
        usuarios.nombre_completo AS nombre_asignado,
        usuarios.foto_perfil AS foto_asignado
    FROM tareas
    LEFT JOIN usuarios ON tareas.usuario_asignado_id = usuarios.id
";

if (!empty($where_clauses)) {
    $sql_tareas .= " WHERE " . implode(' AND ', $where_clauses);
}

$sql_tareas .= " ORDER BY tareas.id DESC";

try {
    $stmt_tareas = $pdo->prepare($sql_tareas);
    $stmt_tareas->execute($params);
    $tareas = $stmt_tareas->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Error al consultar las tareas: " . $e->getMessage());
}


// Consulta para obtener todos los usuarios para el modal de asignación
try {
    $stmt_usuarios = $pdo->query("SELECT id, nombre_completo FROM usuarios ORDER BY nombre_completo");
    $usuarios = $stmt_usuarios->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Error al consultar los usuarios: " . $e->getMessage());
}

// Función para obtener la inicial del nombre
function getInitial($name)
{
    if (empty($name)) return '';
    $parts = explode(' ', $name);
    return strtoupper(substr($parts[0], 0, 1));
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tablero de Tareas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sortable-ghost {
            background: #d1e2ff;
            opacity: 0.7;
        }

        .sortable-chosen {
            cursor: grabbing;
        }

        .overflow-y-auto::-webkit-scrollbar {
            width: 8px;
        }

        .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>

<body class="bg-slate-100 font-sans">

    <div class="relative min-h-screen md:flex">
        <aside id="sidebar" class="bg-slate-800 text-white w-64 flex flex-col justify-between p-4 transition-transform duration-300 ease-in-out z-30 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0">
            <div>
                <div class="flex items-center justify-between px-4 py-3">
                    <a href="index.php" class="text-white text-2xl font-extrabold whitespace-nowrap sidebar-text">Mi Tablero</a>
                    <button id="toggleSidebar" class="md:hidden p-2 rounded-md hover:bg-slate-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="mt-6">
                    <a href="index.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 bg-slate-700 text-white">
                        <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span class="sidebar-text">Tablero</span>
                    </a>
                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                        <a href="dashboard.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                            <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span class="sidebar-text">Dashboard</span>
                        </a>
                    <?php endif; ?>
                    <a href="actividades.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                        <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="sidebar-text">Actividades Diarias</span>
                    </a>
                    <a href="inventario.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                        <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                        </svg>
                        <span class="sidebar-text">Inventario</span>
                    </a>

                    <a href="proyectos.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                        <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                        <span class="sidebar-text">Proyectos</span>
                    </a>

                </nav>
            </div>
            <div>
                <a href="logout.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-red-500">
                    <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span class="sidebar-text">Cerrar Sesión</span>
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-md p-4 flex justify-between items-center">
                <div class="flex items-center">
                    <button id="openSidebar" class="md:hidden p-2 rounded-md text-slate-600 hover:bg-slate-100 mr-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-xl font-semibold text-slate-800">Tablero</h1>
                        <p class="text-sm text-slate-500 mt-1">Bienvenido, <?= htmlspecialchars($_SESSION['nombre_completo']) ?>!</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <form action="index.php" method="GET" class="flex items-center">
                        <select name="sucursal_id" onchange="this.form.submit()" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            <option value="">Todas las sucursales</option>
                            <?php foreach ($sucursales as $sucursal): ?>
                                <option value="<?= $sucursal->id ?>" <?= ($sucursal_seleccionada_id == $sucursal->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($sucursal->nombre) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>

                    <div class="relative">
                        <button id="btnNotificaciones" class="relative text-slate-500 hover:text-blue-600 transition-colors duration-200">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span id="notificacion-badge" class="absolute -top-1 -right-1 h-3 w-3 bg-red-500 rounded-full border-2 border-white hidden"></span>
                        </button>
                        <div id="notificacion-panel" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl overflow-hidden z-20 hidden">
                            <div class="py-2 px-4 text-sm font-semibold text-slate-700 border-b">Notificaciones</div>
                            <div id="notificacion-lista" class="divide-y max-h-96 overflow-y-auto">
                            </div>
                        </div>
                    </div>

                    <div class="h-12 w-12 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold text-lg border-2 border-white" title="<?= htmlspecialchars($_SESSION['nombre_completo']) ?>">
                        <?php if (!empty($_SESSION['foto_perfil'])): ?>
                            <img src="uploads/<?= htmlspecialchars($_SESSION['foto_perfil']) ?>" alt="Foto de perfil" class="h-full w-full rounded-full object-cover">
                        <?php else: ?>
                            <span><?= getInitial($_SESSION['nombre_completo']) ?></span>
                        <?php endif; ?>
                    </div>
                    <button onclick="abrirModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-colors duration-300">
                        + Nueva Tarea
                    </button>
                </div>
            </header>

            <main class="flex-1 p-4 md:p-6 overflow-y-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <?php foreach (['pendiente', 'en_curso', 'completada'] as $estado): ?>
                        <div class="bg-slate-200 rounded-lg p-4 flex flex-col">
                            <h2 class="text-xl font-semibold text-center text-slate-700 mb-4"><?= ucfirst(str_replace('_', ' ', $estado)) ?></h2>
                            <div id="columna-<?= $estado ?>" class="flex-grow space-y-4 min-h-[200px]">
                                <?php foreach ($tareas as $tarea): if ($tarea->estado == $estado): ?>
                                        <div id="tarea-<?= $tarea->id ?>" class="task-card bg-white p-4 rounded-lg shadow-md cursor-grab border-l-4 flex flex-col justify-between min-h-[120px] 
                                        <?php
                                        if ($tarea->estado == 'pendiente') echo 'border-l-yellow-500';
                                        if ($tarea->estado == 'en_curso') echo 'border-l-blue-500';
                                        if ($tarea->estado == 'completada') echo 'border-l-green-600 opacity-80';
                                        ?>"
                                            data-id="<?= $tarea->id ?>"
                                            data-titulo="<?= htmlspecialchars($tarea->titulo) ?>"
                                            data-descripcion="<?= htmlspecialchars($tarea->descripcion) ?>"
                                            data-sucursal_id="<?= $tarea->sucursal_id ?>">

                                            <div>
                                                <h3 class="font-bold text-lg text-slate-800 <?= $tarea->estado == 'completada' ? 'line-through' : '' ?>"><?= htmlspecialchars($tarea->titulo) ?></h3>
                                                <p class="text-slate-600 text-sm mt-1"><?= htmlspecialchars($tarea->descripcion) ?></p>
                                            </div>

                                            <div class="flex items-center justify-between mt-4">
                                                <div>
                                                    <?php if ($tarea->usuario_asignado_id): ?>
                                                        <div class="h-8 w-8 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold text-xs border-2 border-white" title="Asignado a: <?= htmlspecialchars($tarea->nombre_asignado) ?>">
                                                            <?php if (!empty($tarea->foto_asignado)): ?>
                                                                <img src="uploads/<?= htmlspecialchars($tarea->foto_asignado) ?>" alt="<?= htmlspecialchars($tarea->nombre_asignado) ?>" class="h-full w-full rounded-full object-cover">
                                                            <?php else: ?>
                                                                <span><?= getInitial($tarea->nombre_asignado) ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <button class="btn-editar text-slate-400 hover:text-blue-600 transition-colors" title="Editar Tarea">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                        </svg>
                                                    </button>
                                                    <a href="acciones.php?accion=eliminar&id=<?= $tarea->id ?>" onclick="return confirm('¿Estás seguro de que quieres eliminar esta tarea?')" class="text-slate-400 hover:text-red-600 transition-colors" title="Eliminar Tarea">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                <?php endif;
                                endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </main>
        </div>
    </div>

    <div id="modalNuevaTarea" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-md">
            <h2 class="text-2xl font-bold mb-4">Añadir Nueva Tarea</h2>
            <form action="acciones.php" method="POST">
                <input type="hidden" name="accion" value="crear">
                <input type="hidden" name="sucursal_id_filtro" value="<?= htmlspecialchars($sucursal_seleccionada_id) ?>">
                <div class="mb-4">
                    <label for="titulo" class="block text-gray-700 font-bold mb-2">Título:</label>
                    <input type="text" name="titulo" id="titulo" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                </div>
                <div class="mb-4">
                    <label for="descripcion" class="block text-gray-700 font-bold mb-2">Descripción:</label>
                    <textarea name="descripcion" id="descripcion" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"></textarea>
                </div>
                <div class="mb-4">
                    <label for="sucursal_id" class="block text-gray-700 font-bold mb-2">Sucursal:</label>
                    <select name="sucursal_id" id="sucursal_id" class="w-full px-4 py-2 border rounded-lg bg-white" required>
                        <option value="">Seleccione una sucursal</option>
                        <?php foreach ($sucursales as $sucursal): ?>
                            <option value="<?= $sucursal->id ?>"><?= htmlspecialchars($sucursal->nombre) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="usuario_asignado_id" class="block text-gray-700 font-bold mb-2">Asignar a:</label>
                    <select name="usuario_asignado_id" id="usuario_asignado_id" class="w-full px-4 py-2 border rounded-lg bg-white">
                        <option value="">Nadie</option>
                        <?php foreach ($usuarios as $usuario): ?>
                            <option value="<?= $usuario->id ?>"><?= htmlspecialchars($usuario->nombre_completo) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex items-center justify-end space-x-3 pt-4">
                    <button type="button" onclick="cerrarModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">Guardar Tarea</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEditarTarea" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-md">
            <h2 class="text-2xl font-bold mb-4">Editar Tarea</h2>
            <form action="acciones.php" method="POST">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_tarea" id="edit_id_tarea">
                 <input type="hidden" name="sucursal_id_filtro" value="<?= htmlspecialchars($sucursal_seleccionada_id) ?>">
                <div class="mb-4">
                    <label for="edit_titulo" class="block text-gray-700 font-bold mb-2">Título:</label>
                    <input type="text" name="titulo" id="edit_titulo" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                </div>
                <div class="mb-4">
                    <label for="edit_descripcion" class="block text-gray-700 font-bold mb-2">Descripción:</label>
                    <textarea name="descripcion" id="edit_descripcion" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"></textarea>
                </div>
                <div class="mb-6">
                    <label for="edit_sucursal_id" class="block text-gray-700 font-bold mb-2">Sucursal:</label>
                    <select name="sucursal_id" id="edit_sucursal_id" class="w-full px-4 py-2 border rounded-lg bg-white" required>
                        <option value="">Seleccione una sucursal</option>
                        <?php foreach ($sucursales as $sucursal): ?>
                            <option value="<?= $sucursal->id ?>"><?= htmlspecialchars($sucursal->nombre) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex items-center justify-end space-x-3 pt-4">
                    <button type="button" onclick="cerrarModalEditar()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        const modalNueva = document.getElementById('modalNuevaTarea');

        function abrirModal() {
            if (modalNueva) {
                modalNueva.classList.remove('hidden');
                modalNueva.classList.add('flex');
            }
        }

        function cerrarModal() {
            if (modalNueva) {
                modalNueva.classList.add('hidden');
                modalNueva.classList.remove('flex');
            }
        }

        const modalEditar = document.getElementById('modalEditarTarea');

        function abrirModalEditar() {
            if (modalEditar) {
                modalEditar.classList.remove('hidden');
                modalEditar.classList.add('flex');
            }
        }

        function cerrarModalEditar() {
            if (modalEditar) {
                modalEditar.classList.add('hidden');
                modalEditar.classList.remove('flex');
            }
        }

        function getInitialJs(name) {
            if (!name) return '';
            const parts = name.split(' ');
            return parts[0].substring(0, 1).toUpperCase();
        }

        document.addEventListener('DOMContentLoaded', () => {
            // CAMBIO: Se actualiza la función para cargar la sucursal en el modal de edición
            function addEditListener(boton) {
                boton.addEventListener('click', (e) => {
                    const tarjeta = e.currentTarget.closest('.task-card');
                    if (tarjeta) {
                        document.getElementById('edit_id_tarea').value = tarjeta.dataset.id;
                        document.getElementById('edit_titulo').value = tarjeta.dataset.titulo;
                        document.getElementById('edit_descripcion').value = tarjeta.dataset.descripcion;
                        document.getElementById('edit_sucursal_id').value = tarjeta.dataset.sucursal_id; // Cargar sucursal
                        abrirModalEditar();
                    }
                });
            }
            document.querySelectorAll('.btn-editar').forEach(addEditListener);

            const guardarCambioEstado = (tareaId, nuevoEstado) => {
                fetch('acciones.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: `accion=mover_drag&id=${tareaId}&estado=${nuevoEstado}`
                    })
                    .then(response => response.json()).then(data => {
                        if (data.status !== 'success') {
                            console.error('Error al guardar el estado.');
                        }
                    })
                    .catch(error => console.error('Error de conexión:', error));
            };

            const onEndDrag = function(evt) {
                const tareaElement = evt.item;
                const id = tareaElement.dataset.id;
                const nuevoEstado = evt.to.id.split('-')[1];

                const tituloElement = tareaElement.querySelector('h3');

                if (nuevoEstado === 'completada') {
                    tituloElement.classList.add('line-through');
                } else {
                    tituloElement.classList.remove('line-through');
                }

                tareaElement.classList.remove('border-l-yellow-500', 'border-l-blue-500', 'border-l-green-600');
                if (nuevoEstado === 'pendiente') {
                    tareaElement.classList.add('border-l-yellow-500');
                } else if (nuevoEstado === 'en_curso') {
                    tareaElement.classList.add('border-l-blue-500');
                } else if (nuevoEstado === 'completada') {
                    tareaElement.classList.add('border-l-green-600');
                }

                if (nuevoEstado === 'completada') {
                    tareaElement.classList.add('opacity-80');
                } else {
                    tareaElement.classList.remove('opacity-80');
                }
                
                guardarCambioEstado(id, nuevoEstado);
            };

            [document.getElementById('columna-pendiente'), document.getElementById('columna-en_curso'), document.getElementById('columna-completada')].forEach(columna => {
                if (columna) {
                    new Sortable(columna, {
                        group: 'tareas',
                        animation: 150,
                        ghostClass: 'sortable-ghost',
                        chosenClass: 'sortable-chosen',
                        onEnd: onEndDrag
                    });
                }
            });

            const sidebar = document.getElementById('sidebar');
            const openSidebarButton = document.getElementById('openSidebar');
            const toggleSidebarButton = document.getElementById('toggleSidebar');
            if (openSidebarButton && sidebar) {
                openSidebarButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    sidebar.classList.remove('-translate-x-full');
                });
            }
            if (toggleSidebarButton && sidebar) {
                toggleSidebarButton.addEventListener('click', () => {
                    sidebar.classList.add('-translate-x-full');
                });
            }
            document.addEventListener('click', (e) => {
                if (sidebar && openSidebarButton && !sidebar.contains(e.target) && !openSidebarButton.contains(e.target)) {
                    if (!sidebar.classList.contains('-translate-x-full') && window.innerWidth < 768) {
                        sidebar.classList.add('-translate-x-full');
                    }
                }
            });

            let idleTimer;

            function resetIdleTimer() {
                clearTimeout(idleTimer);
                idleTimer = setTimeout(() => {
                    alert("Tu sesión ha expirado por inactividad.");
                    window.location.href = 'logout.php';
                }, 3600 * 1000);
            }
            window.onload = resetIdleTimer;
            document.onmousemove = resetIdleTimer;
            document.onkeypress = resetIdleTimer;
            document.onclick = resetIdleTimer;

            const btnNotificaciones = document.getElementById('btnNotificaciones');
            const panel = document.getElementById('notificacion-panel');
            const badge = document.getElementById('notificacion-badge');
            const lista = document.getElementById('notificacion-lista');

            async function fetchNotificaciones() {
                try {
                    const response = await fetch('notificaciones_ajax.php?accion=fetch');
                    const data = await response.json();
                    if (data.unread_count > 0) {
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                    lista.innerHTML = '';
                    if (data.notificaciones && data.notificaciones.length > 0) {
                        data.notificaciones.forEach(notif => {
                            const item = document.createElement('a');
                            item.href = notif.enlace;
                            item.className = 'block p-4 text-sm text-slate-700 hover:bg-slate-50';
                            item.innerHTML = `<p class="font-medium">${notif.mensaje}</p><p class="text-xs text-slate-400 mt-1">${new Date(notif.fecha_creacion).toLocaleString()}</p>`;
                            lista.appendChild(item);
                        });
                    } else {
                        lista.innerHTML = '<p class="p-4 text-sm text-slate-500">No tienes notificaciones nuevas.</p>';
                    }
                } catch (error) {
                    console.error('Error al obtener notificaciones:', error);
                }
            }

            btnNotificaciones.addEventListener('click', () => {
                panel.classList.toggle('hidden');
                if (!panel.classList.contains('hidden') && !badge.classList.contains('hidden')) {
                    fetch('notificaciones_ajax.php?accion=mark_read')
                        .then(() => {
                            setTimeout(() => {
                                badge.classList.add('hidden');
                            }, 3000);
                        });
                }
            });
            fetchNotificaciones();
            setInterval(fetchNotificaciones, 10000);
            
            async function actualizarTablero() {
                try {
                    const urlParams = new URLSearchParams(window.location.search);
                    const sucursalId = urlParams.get('sucursal_id') || '';
                    const fetchUrl = `tareas_ajax.php?sucursal_id=${sucursalId}`;

                    const response = await fetch(fetchUrl);
                    if (!response.ok) return;
                    const tareasDelServidor = await response.json();

                    const idsEnPagina = new Set(Array.from(document.querySelectorAll('.task-card')).map(card => card.dataset.id));
                    const idsDelServidor = new Set(tareasDelServidor.map(t => t.id.toString()));

                    tareasDelServidor.forEach(tarea => {
                        const tarjetaExistente = document.getElementById(`tarea-${tarea.id}`);
                        if (!tarjetaExistente) {
                            const nuevaTarjetaHTML = crearTarjetaHTML(tarea);
                            const columna = document.getElementById(`columna-${tarea.estado}`);
                            if (columna) {
                                columna.insertAdjacentHTML('beforeend', nuevaTarjetaHTML);
                                const nuevaTarjetaElement = document.getElementById(`tarea-${tarea.id}`);
                                addEditListener(nuevaTarjetaElement.querySelector('.btn-editar'));
                                const onEndDragLocal = function(evt) {
                                    const tareaElement = evt.item;
                                    const id = tareaElement.dataset.id;
                                    const nuevoEstado = evt.to.id.split('-')[1];

                                    const tituloElement = tareaElement.querySelector('h3');
                                    if (nuevoEstado === 'completada') {
                                        tituloElement.classList.add('line-through');
                                    } else {
                                        tituloElement.classList.remove('line-through');
                                    }

                                    tareaElement.classList.remove('border-l-yellow-500', 'border-l-blue-500', 'border-l-green-600');
                                    if (nuevoEstado === 'pendiente') {
                                        tareaElement.classList.add('border-l-yellow-500');
                                    } else if (nuevoEstado === 'en_curso') {
                                        tareaElement.classList.add('border-l-blue-500');
                                    } else if (nuevoEstado === 'completada') {
                                        tareaElement.classList.add('border-l-green-600');
                                    }

                                    if (nuevoEstado === 'completada') {
                                        tareaElement.classList.add('opacity-80');
                                    } else {
                                        tareaElement.classList.remove('opacity-80');
                                    }

                                    guardarCambioEstado(id, nuevoEstado);
                                };
                                new Sortable(columna, {
                                    group: 'tareas',
                                    animation: 150,
                                    onEnd: onEndDragLocal
                                });
                            }
                        } else {
                            const columnaActualId = tarjetaExistente.parentElement.id;
                            if (columnaActualId !== `columna-${tarea.estado}`) {
                                document.getElementById(`columna-${tarea.estado}`).appendChild(tarjetaExistente);
                            }

                            const tituloElement = tarjetaExistente.querySelector('h3');
                            if (tarea.estado === 'completada') {
                                tituloElement.classList.add('line-through');
                            } else {
                                tituloElement.classList.remove('line-through');
                            }
                            tarjetaExistente.classList.remove('border-l-yellow-500', 'border-l-blue-500', 'border-l-green-600');
                            if (tarea.estado === 'pendiente') {
                                tarjetaExistente.classList.add('border-l-yellow-500');
                            } else if (tarea.estado === 'en_curso') {
                                tarjetaExistente.classList.add('border-l-blue-500');
                            } else if (tarea.estado === 'completada') {
                                tarjetaExistente.classList.add('border-l-green-600');
                            }
                            if (tarea.estado === 'completada') {
                                tarjetaExistente.classList.add('opacity-80');
                            } else {
                                tarjetaExistente.classList.remove('opacity-80');
                            }
                            tarjetaExistente.dataset.titulo = tarea.titulo;
                            tarjetaExistente.dataset.descripcion = tarea.descripcion;
                            tarjetaExistente.querySelector('h3').textContent = tarea.titulo;
                            tarjetaExistente.querySelector('p').textContent = tarea.descripcion;
                        }
                    });

                    document.querySelectorAll('.task-card').forEach(card => {
                        if (!idsDelServidor.has(card.dataset.id)) {
                            card.remove();
                        }
                    });
                } catch (error) {
                    console.error("Error al actualizar el tablero:", error);
                }
            }

            function crearTarjetaHTML(tarea) {
                let borderColorClass = '';
                if (tarea.estado === 'pendiente') borderColorClass = 'border-l-yellow-500';
                if (tarea.estado === 'en_curso') borderColorClass = 'border-l-blue-500';
                if (tarea.estado === 'completada') borderColorClass = 'border-l-green-600';

                let opacityClass = tarea.estado === 'completada' ? 'opacity-80' : '';
                let lineThroughClass = tarea.estado === 'completada' ? 'line-through' : '';

                let avatarHTML = '';
                if (tarea.usuario_asignado_id) {
                    let innerAvatar = tarea.foto_asignado ?
                        `<img src="uploads/${tarea.foto_asignado}" alt="${tarea.nombre_asignado}" class="h-full w-full rounded-full object-cover">` :
                        `<span>${getInitialJs(tarea.nombre_asignado)}</span>`;
                    avatarHTML = `<div class="h-8 w-8 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold text-xs border-2 border-white" title="Asignado a: ${tarea.nombre_asignado}">${innerAvatar}</div>`;
                }

                return `
                    <div id="tarea-${tarea.id}" class="task-card bg-white p-4 rounded-lg shadow-md cursor-grab border-l-4 flex flex-col justify-between min-h-[120px] ${borderColorClass} ${opacityClass}" 
                        data-id="${tarea.id}" data-titulo="${tarea.titulo}" data-descripcion="${tarea.descripcion}" data-sucursal_id="${tarea.sucursal_id}">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800 ${lineThroughClass}">${tarea.titulo}</h3>
                            <p class="text-slate-600 text-sm mt-1">${tarea.descripcion}</p>
                        </div>
                        <div class="flex items-center justify-between mt-4">
                            <div>${avatarHTML}</div>
                            <div class="flex items-center space-x-2">
                                <button class="btn-editar text-slate-400 hover:text-blue-600 transition-colors" title="Editar Tarea">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </button>
                                <a href="acciones.php?accion=eliminar&id=${tarea.id}" onclick="return confirm('¿Estás seguro?')" class="text-slate-400 hover:text-red-600 transition-colors" title="Eliminar Tarea">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            }
            setInterval(actualizarTablero, 5000);
        });
    </script>
</body>

</html>