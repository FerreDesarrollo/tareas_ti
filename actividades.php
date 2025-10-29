<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include 'conexion.php';

// Obtener la lista de usuarios para el filtro
try {
    $stmt_usuarios = $pdo->query("SELECT id, nombre_completo FROM usuarios ORDER BY nombre_completo");
    $usuarios_filtro = $stmt_usuarios->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Error al obtener usuarios para el filtro: " . $e->getMessage());
}

// LÓGICA DE FILTRADO Y PAGINACIÓN
$filtro_colaborador_id = $_GET['colaborador_id'] ?? '';
$registros_por_pagina = 10;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_actual < 1) $pagina_actual = 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

$where_clause = '';
$params = [];

if (!empty($filtro_colaborador_id)) {
    $where_clause = ' WHERE a.usuario_id = ?';
    $params[] = $filtro_colaborador_id;
}

// Contar el total de actividades para la paginación
try {
    $sql_total = "SELECT COUNT(*) FROM actividades_diarias a" . $where_clause;
    $stmt_total = $pdo->prepare($sql_total);
    $stmt_total->execute($params);
    $total_registros = $stmt_total->fetchColumn();
    $total_paginas = ceil($total_registros / $registros_por_pagina);
} catch (PDOException $e) { die("Error al contar actividades: " . $e->getMessage()); }

// Consulta para obtener las actividades de la página actual
try {
    $sql_actividades = "
        SELECT 
            a.*,
            u.nombre_completo AS nombre_colaborador,
            u.foto_perfil AS foto_colaborador,
            (SELECT GROUP_CONCAT(af.nombre_archivo) FROM actividad_fotos af WHERE af.actividad_id = a.id) AS fotos
        FROM actividades_diarias a
        JOIN usuarios u ON a.usuario_id = u.id
        " . $where_clause . "
        ORDER BY a.fecha_actividad DESC, a.id DESC
        LIMIT " . $registros_por_pagina . " OFFSET " . $offset . "
    ";
    $stmt_actividades = $pdo->prepare($sql_actividades);
    $stmt_actividades->execute($params);
    $actividades = $stmt_actividades->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Error al consultar las actividades diarias: " . $e->getMessage());
}

if (!function_exists('getInitial')) {
    function getInitial($name) {
        if (empty($name)) return '';
        $parts = explode(' ', $name);
        return strtoupper(substr($parts[0], 0, 1));
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividades Diarias</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans">
    <div class="flex h-screen">
        <aside id="sidebar" class="bg-slate-800 text-white w-64 flex flex-col justify-between p-4 transition-transform duration-300 ease-in-out z-30 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0">
            <div>
                <div class="flex items-center justify-between px-4 py-3">
                    <a href="index.php" class="text-white text-2xl font-extrabold whitespace-nowrap sidebar-text">Mi Tablero</a>
                    <button id="toggleSidebar" class="md:hidden p-2 rounded-md hover:bg-slate-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <nav class="mt-6">
                    <a href="index.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg><span class="sidebar-text">Tablero</span></a>
                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                        <a href="dashboard.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg><span class="sidebar-text">Dashboard</span></a>
                    <?php endif; ?>
                    <a href="actividades.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 bg-slate-700 text-white"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg><span class="sidebar-text">Actividades Diarias</span></a>
                    <a href="inventario.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" /></svg><span class="sidebar-text">Inventario</span></a>
                    <a href="proyectos.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" /></svg><span class="sidebar-text">Proyectos</span></a>
                </nav>
            </div>
            <div>
                 <a href="logout.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-red-500"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg><span class="sidebar-text">Cerrar Sesión</span></a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow-md p-4 flex justify-between items-center">
                <div class="flex items-center">
                    <button id="openSidebar" class="md:hidden p-2 rounded-md text-slate-600 hover:bg-slate-100 mr-2"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" /></svg></button>
                    <div>
                        <h1 class="text-xl font-semibold text-slate-800">Actividades Diarias</h1>
                        <p class="text-sm text-slate-500 mt-1">Registros de todos los colaboradores</p>
                    </div>
                </div>
                <button onclick="abrirModalActividad()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-colors duration-300">+ Nueva Actividad</button>
            </header>
            
            <main class="flex-1 p-6 overflow-y-auto">
                <div class="bg-white p-4 rounded-lg shadow-md mb-6 flex items-center space-x-4">
                    <label for="filtro_colaborador" class="font-semibold text-slate-700">Filtrar por Colaborador:</label>
                    <select id="filtro_colaborador" class="px-4 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Todos</option>
                        <?php foreach ($usuarios_filtro as $usuario): ?>
                            <option value="<?= $usuario->id ?>" <?= ($filtro_colaborador_id == $usuario->id) ? 'selected' : '' ?>><?= htmlspecialchars($usuario->nombre_completo) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="activity-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-6">
                    <?php if (empty($actividades)): ?>
                        <p class="col-span-full text-center text-slate-600 text-lg">No hay actividades para mostrar.</p>
                    <?php else: ?>
                        <?php foreach ($actividades as $actividad): ?>
                            <div class="activity-card bg-white p-4 rounded-lg shadow-md flex flex-col" 
                                 data-id="<?= $actividad->id ?>" data-titulo="<?= htmlspecialchars($actividad->titulo) ?>" 
                                 data-descripcion="<?= htmlspecialchars($actividad->descripcion) ?>" 
                                 data-fecha="<?= date('Y-m-d', strtotime($actividad->fecha_actividad)) ?>" 
                                 data-categoria="<?= htmlspecialchars($actividad->categoria) ?>"
                                 data-photos="<?= htmlspecialchars($actividad->fotos) ?>">
                                
                                <h3 class="font-bold text-lg text-slate-800"><?= htmlspecialchars($actividad->titulo) ?></h3>
                                <p class="text-slate-600 text-sm mt-1 mb-3 flex-grow"><?= nl2br(htmlspecialchars($actividad->descripcion)) ?></p>
                                
                                <?php if (!empty($actividad->fotos)): 
                                    $fotos = explode(',', $actividad->fotos);
                                ?>
                                    <div class="grid grid-cols-2 gap-2 mb-3">
                                        <?php foreach ($fotos as $index => $foto): ?>
                                            <div class="w-full h-24 bg-gray-200 rounded-md overflow-hidden">
                                                <img src="uploads/<?= htmlspecialchars(trim($foto)) ?>" alt="Evidencia" 
                                                     class="thumbnail-img w-full h-full object-cover cursor-pointer hover:scale-110 transition-transform duration-300" 
                                                     data-index="<?= $index ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="flex items-center justify-between mt-auto pt-2 border-t border-slate-200">
                                    <div class="flex items-center space-x-2 text-sm text-slate-600"><svg class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg><span><?= date('d/m/Y', strtotime($actividad->fecha_actividad)) ?></span></div>
                                    <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-semibold"><?= htmlspecialchars($actividad->categoria) ?></span>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <div class="flex items-center space-x-2">
                                        <div class="h-6 w-6 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold text-xs border-2 border-white" title="Registrado por: <?= htmlspecialchars($actividad->nombre_colaborador) ?>">
                                            <?php if (!empty($actividad->foto_colaborador)): ?><img src="uploads/<?= htmlspecialchars($actividad->foto_colaborador) ?>" alt="<?= htmlspecialchars($actividad->nombre_colaborador) ?>" class="h-full w-full rounded-full object-cover"><?php else: ?><span><?= getInitial($actividad->nombre_colaborador) ?></span><?php endif; ?>
                                        </div>
                                        <span class="text-sm text-slate-700"><?= htmlspecialchars($actividad->nombre_colaborador) ?></span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <?php if ((isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin') || (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $actividad->usuario_id)): ?>
                                            <button class="btn-editar-actividad text-slate-400 hover:text-blue-600 transition-colors" title="Editar Actividad"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg></button>
                                        <?php endif; ?>
                                        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                                            <button class="btn-eliminar-actividad text-slate-400 hover:text-red-600 transition-colors" title="Eliminar Actividad"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="mt-8 flex justify-center items-center">
                    <?php if ($total_paginas > 1): ?>
                        <div class="flex items-center space-x-1">
                            <?php if ($pagina_actual > 1): ?><a href="?pagina=<?= $pagina_actual - 1 ?>&colaborador_id=<?= $filtro_colaborador_id ?>" class="px-3 py-1 rounded-md bg-white hover:bg-slate-200 border text-slate-600">&laquo;</a><?php endif; ?>
                            <?php for ($i = 1; $i <= $total_paginas; $i++): ?><a href="?pagina=<?= $i ?>&colaborador_id=<?= $filtro_colaborador_id ?>" class="px-3 py-1 rounded-md border <?= $i == $pagina_actual ? 'bg-blue-600 text-white border-blue-600' : 'bg-white hover:bg-slate-200 text-slate-600' ?>"><?= $i ?></a><?php endfor; ?>
                            <?php if ($pagina_actual < $total_paginas): ?><a href="?pagina=<?= $pagina_actual + 1 ?>&colaborador_id=<?= $filtro_colaborador_id ?>" class="px-3 py-1 rounded-md bg-white hover:bg-slate-200 border text-slate-600">&raquo;</a><?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    
    <div id="modalNuevaActividad" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-md">
            <h2 class="text-2xl font-bold mb-4 text-slate-800">Registrar Nueva Actividad</h2>
            <form id="formNuevaActividad" action="acciones.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="accion" value="crear_actividad">
                <div class="mb-4"><label for="actividad_titulo" class="block text-gray-700 font-bold mb-2">Título:</label><input type="text" name="titulo" id="actividad_titulo" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required></div>
                <div class="mb-4"><label for="actividad_descripcion" class="block text-gray-700 font-bold mb-2">Descripción:</label><textarea name="descripcion" id="actividad_descripcion" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"></textarea></div>
                <div class="mb-4"><label for="fecha_actividad" class="block text-gray-700 font-bold mb-2">Fecha:</label><input type="date" name="fecha_actividad" id="fecha_actividad" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required value="<?= date('Y-m-d') ?>"></div>
                <div class="mb-4"><label for="categoria" class="block text-gray-700 font-bold mb-2">Categoría:</label><select name="categoria" id="categoria" class="w-full px-4 py-2 border rounded-lg bg-white" required><option value="">Selecciona una categoría</option><option>Soporte Técnico</option><option>Infraestructura</option><option>Reunión</option><option>Llamada</option><option>Otro</option></select></div>
                <div class="mb-2"><label for="evidencia_fotos" class="block text-gray-700 font-bold mb-2">Evidencias (Ctrl+Click para varias):</label><input type="file" name="evidencia_fotos[]" id="evidencia_fotos" accept="image/*" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"></div>
                <div id="file-list-preview" class="text-sm text-gray-500 mb-4"></div>
                <div class="flex items-center justify-end space-x-3 mt-4"><button type="button" onclick="cerrarModalActividad()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg">Cancelar</button><button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">Guardar Actividad</button></div>
            </form>
        </div>
    </div>
    <div id="modalEditarActividad" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-md">
            <h2 class="text-2xl font-bold mb-4 text-slate-800">Editar Actividad</h2>
            <form id="formEditarActividad" action="acciones.php" method="POST">
                <input type="hidden" name="accion" value="editar_actividad"><input type="hidden" name="id_actividad" id="edit_id_actividad">
                <div class="mb-4"><label for="edit_titulo" class="block text-gray-700 font-bold mb-2">Título:</label><input type="text" name="titulo" id="edit_titulo" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required></div>
                <div class="mb-4"><label for="edit_descripcion" class="block text-gray-700 font-bold mb-2">Descripción:</label><textarea name="descripcion" id="edit_descripcion" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"></textarea></div>
                <div class="mb-4"><label for="edit_fecha_actividad" class="block text-gray-700 font-bold mb-2">Fecha de la Actividad:</label><input type="date" name="fecha_actividad" id="edit_fecha_actividad" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required></div>
                <div class="mb-6"><label for="edit_categoria" class="block text-gray-700 font-bold mb-2">Categoría:</label><select name="categoria" id="edit_categoria" class="w-full px-4 py-2 border rounded-lg bg-white" required><option>Soporte Técnico</option><option>Infraestructura</option><option>Reunión</option><option>Llamada</option><option>Otro</option></select></div>
                <div class="flex items-center justify-end space-x-3"><button type="button" onclick="cerrarModalEditar()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg">Cancelar</button><button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">Guardar Cambios</button></div>
            </form>
        </div>
    </div>
    <div id="modalConfirmarEliminar" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-sm">
            <h2 class="text-xl font-bold mb-2 text-slate-800">Confirmar Eliminación</h2>
            <p class="text-slate-600 mb-4">Ingresa tu contraseña de administrador para eliminar esta actividad.</p>
            <div id="delete-error-message" class="hidden bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-sm font-medium border border-red-200"></div>
            <div><label for="admin_password" class="block text-sm font-medium text-slate-700 mb-2">Contraseña:</label><input type="password" id="admin_password" class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-md shadow-sm"></div>
            <div class="flex items-center justify-end mt-6 space-x-3"><button type="button" onclick="cerrarModalConfirmar()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg">Cancelar</button><button type="button" id="btnConfirmarEliminacion" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg">Eliminar</button></div>
        </div>
    </div>
    
    <div id="modalImageViewer" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-50 p-4" onclick="cerrarModalImagen()">
        <button class="absolute top-4 right-4 text-white text-5xl font-bold hover:opacity-75 transition-opacity z-20">&times;</button>
        <img id="modalImage" src="" alt="Vista previa de evidencia" class="max-w-[90vw] max-h-[90vh] object-contain" onclick="event.stopPropagation()">
        <button id="prevImageBtn" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black bg-opacity-40 text-white p-3 rounded-full hover:bg-opacity-60 transition-opacity z-20"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg></button>
        <button id="nextImageBtn" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black bg-opacity-40 text-white p-3 rounded-full hover:bg-opacity-60 transition-opacity z-20"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></button>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Selectores de elementos
        const modalNuevaActividad = document.getElementById('modalNuevaActividad');
        const modalEditar = document.getElementById('modalEditarActividad');
        const modalConfirmar = document.getElementById('modalConfirmarEliminar');
        const modalImageViewer = document.getElementById('modalImageViewer');
        const modalImage = document.getElementById('modalImage');
        const fileInput = document.getElementById('evidencia_fotos');
        const fileListPreview = document.getElementById('file-list-preview');
        const prevImageBtn = document.getElementById('prevImageBtn');
        const nextImageBtn = document.getElementById('nextImageBtn');
        const activityGrid = document.getElementById('activity-grid');
        
        let actividadAEliminarId = null;
        let currentGallery = [];
        let currentIndex = 0;

        // --- Lógica de la Galería de Imágenes ---
        function showImageAtIndex(index) {
            if (currentGallery.length === 0 || index < 0 || index >= currentGallery.length) return;
            modalImage.src = 'uploads/' + currentGallery[index];
            currentIndex = index;
            prevImageBtn.style.display = index > 0 ? 'block' : 'none';
            nextImageBtn.style.display = index < currentGallery.length - 1 ? 'block' : 'none';
        }

        prevImageBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (currentIndex > 0) showImageAtIndex(currentIndex - 1);
        });

        nextImageBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (currentIndex < currentGallery.length - 1) showImageAtIndex(currentIndex + 1);
        });
        
        // --- Funciones para abrir y cerrar modales ---
        window.abrirModalActividad = function() {
            if (modalNuevaActividad) {
                document.getElementById('formNuevaActividad').reset();
                fileListPreview.innerHTML = '';
                modalNuevaActividad.classList.remove('hidden');
                modalNuevaActividad.classList.add('flex');
            }
        }
        window.cerrarModalActividad = function() { if(modalNuevaActividad) { modalNuevaActividad.classList.add('hidden'); modalNuevaActividad.classList.remove('flex'); } }
        
        window.abrirModalEditar = function() { if(modalEditar) { modalEditar.classList.remove('hidden'); modalEditar.classList.add('flex'); } }
        window.cerrarModalEditar = function() { if(modalEditar) { modalEditar.classList.add('hidden'); modalEditar.classList.remove('flex'); } }

        window.abrirModalConfirmar = function() { if(modalConfirmar) { modalConfirmar.classList.remove('hidden'); modalConfirmar.classList.add('flex'); } }
        window.cerrarModalConfirmar = function() {
            if(modalConfirmar) {
                modalConfirmar.classList.add('hidden'); modalConfirmar.classList.remove('flex');
                document.getElementById('admin_password').value = '';
                const errorDiv = document.getElementById('delete-error-message');
                if(errorDiv) errorDiv.classList.add('hidden');
            }
        }

        window.abrirModalImagen = function(clickedElement) {
            const card = clickedElement.closest('.activity-card');
            const photosString = card.dataset.photos;
            if (!photosString) return;
            currentGallery = photosString.split(',').map(item => item.trim());
            const clickedIndex = parseInt(clickedElement.dataset.index, 10);
            showImageAtIndex(clickedIndex);
            modalImageViewer.classList.remove('hidden');
            modalImageViewer.classList.add('flex');
        }
        window.cerrarModalImagen = function() {
            if (modalImageViewer) {
                modalImageViewer.classList.add('hidden');
                modalImageViewer.classList.remove('flex');
                currentGallery = [];
            }
        }

        // --- Event Listeners ---

        // Previsualización de archivos
        if(fileInput) {
            fileInput.addEventListener('change', () => {
                fileListPreview.innerHTML = '';
                if (fileInput.files.length > 0) {
                    const list = document.createElement('ul');
                    list.className = 'list-disc pl-5 mt-2';
                    for (const file of fileInput.files) {
                        const listItem = document.createElement('li');
                        listItem.textContent = file.name;
                        list.appendChild(listItem);
                    }
                    fileListPreview.appendChild(list);
                }
            });
        }

        // Delegación de eventos para tarjetas
        if (activityGrid) {
            activityGrid.addEventListener('click', (e) => {
                const target = e.target;
                
                // Abrir visor de imágenes
                const thumbnail = target.closest('.thumbnail-img');
                if (thumbnail) {
                    abrirModalImagen(thumbnail);
                    return;
                }

                // Botón Editar
                const btnEdit = target.closest('.btn-editar-actividad');
                if (btnEdit) {
                    const card = btnEdit.closest('.activity-card');
                    document.getElementById('edit_id_actividad').value = card.dataset.id;
                    document.getElementById('edit_titulo').value = card.dataset.titulo;
                    document.getElementById('edit_descripcion').value = card.dataset.descripcion;
                    document.getElementById('edit_fecha_actividad').value = card.dataset.fecha;
                    document.getElementById('edit_categoria').value = card.dataset.categoria;
                    abrirModalEditar();
                    return;
                }

                // Botón Eliminar
                const btnDelete = target.closest('.btn-eliminar-actividad');
                if (btnDelete) {
                    const card = btnDelete.closest('.activity-card');
                    actividadAEliminarId = card.dataset.id;
                    abrirModalConfirmar();
                }
            });
        }
        
        // Confirmación de borrado
        const btnConfirmarEliminacion = document.getElementById('btnConfirmarEliminacion');
        if (btnConfirmarEliminacion) {
            btnConfirmarEliminacion.addEventListener('click', async () => {
                const password = document.getElementById('admin_password').value;
                const errorMessageDiv = document.getElementById('delete-error-message');
                if (!password) {
                    errorMessageDiv.textContent = 'Por favor, ingresa la contraseña.';
                    errorMessageDiv.classList.remove('hidden');
                    return;
                }
                const formData = new FormData();
                formData.append('accion', 'eliminar_actividad');
                formData.append('id_actividad', actividadAEliminarId);
                formData.append('password', password);
                try {
                    const response = await fetch('acciones.php', { method: 'POST', body: formData });
                    const result = await response.json();
                    if (result.status === 'success') {
                        window.location.reload();
                    } else {
                        errorMessageDiv.textContent = result.message || 'Ocurrió un error.';
                        errorMessageDiv.classList.remove('hidden');
                    }
                } catch (error) {
                    errorMessageDiv.textContent = 'Error de conexión.';
                    errorMessageDiv.classList.remove('hidden');
                }
            });
        }

        // Filtro de colaborador
        const filtroColaborador = document.getElementById('filtro_colaborador');
        if(filtroColaborador) {
            filtroColaborador.addEventListener('change', function() {
                const colaboradorId = this.value;
                const url = new URL(window.location.href.split('?')[0]);
                if (colaboradorId) { url.searchParams.set('colaborador_id', colaboradorId); }
                window.location.href = url.toString();
            });
        }

        // Lógica del Sidebar
        const sidebar = document.getElementById('sidebar'); 
        const openSidebarButton = document.getElementById('openSidebar'); 
        const toggleSidebarButton = document.getElementById('toggleSidebar');
        if (openSidebarButton && sidebar) { openSidebarButton.addEventListener('click', (e) => { e.stopPropagation(); sidebar.classList.remove('-translate-x-full'); }); }
        if (toggleSidebarButton && sidebar) { toggleSidebarButton.addEventListener('click', () => { sidebar.classList.add('-translate-x-full'); }); }
        document.addEventListener('click', (e) => { 
            if (sidebar && openSidebarButton && !sidebar.contains(e.target) && !openSidebarButton.contains(e.target)) { 
                if (!sidebar.classList.contains('-translate-x-full') && window.innerWidth < 768) { 
                    sidebar.classList.add('-translate-x-full'); 
                } 
            } 
        });
    });
    </script>
</body>
</html>