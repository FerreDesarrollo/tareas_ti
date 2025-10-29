<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}
include 'conexion.php';

try {
    $stmt_sucursales = $pdo->query("
        SELECT id, nombre 
        FROM sucursales 
        ORDER BY 
            CASE 
                WHEN nombre = 'Corporativo' THEN 1 
                ELSE 2 
            END, 
            nombre
    ");
    $sucursales = $stmt_sucursales->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Error al obtener las sucursales: " . $e->getMessage());
}

$stmt_usuarios = $pdo->query("SELECT id, nombre_completo FROM usuarios ORDER BY nombre_completo");
$usuarios = $stmt_usuarios->fetchAll(PDO::FETCH_ASSOC);

$filtro_sucursal_id = $_GET['sucursal_id'] ?? '';
$registros_por_pagina = 15;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_actual < 1) {
    $pagina_actual = 1;
}
$offset = ($pagina_actual - 1) * $registros_por_pagina;

$where_clause = '';
$params = [];
if (!empty($filtro_sucursal_id)) {
    $where_clause = ' WHERE i.sucursal_id = :sucursal_id';
    $params[':sucursal_id'] = $filtro_sucursal_id;
}

try {
    $sql_total = "SELECT COUNT(*) FROM inventario i" . $where_clause;
    $stmt_total = $pdo->prepare($sql_total);
    $stmt_total->execute($params);
    $total_registros = $stmt_total->fetchColumn();
    $total_paginas = ceil($total_registros / $registros_por_pagina);
} catch (PDOException $e) { die("Error al contar el inventario: " . $e->getMessage()); }

try {
    $sql_inventario = "
        SELECT 
            i.*,
            s.nombre AS nombre_sucursal,
            a_current.id AS asignacion_id,
            a_current.usuario_id AS usuario_asignado_id,
            a_current.fecha_inicio AS asignacion_fecha_inicio,
            a_current.fecha_fin AS asignacion_fecha_fin,
            COALESCE(u_current.nombre_completo, a_current.nombre_asignado_texto, 'Sin Asignar') AS nombre_asignado
        FROM inventario i
        LEFT JOIN sucursales s ON i.sucursal_id = s.id
        LEFT JOIN inventario_asignaciones a_current ON a_current.equipo_id = i.id AND a_current.fecha_fin IS NULL
        LEFT JOIN usuarios u_current ON a_current.usuario_id = u_current.id
        $where_clause
        ORDER BY i.id DESC
        LIMIT :limit OFFSET :offset
    ";
    $stmt_inventario = $pdo->prepare($sql_inventario);

    if (!empty($filtro_sucursal_id)) {
        $stmt_inventario->bindValue(':sucursal_id', $filtro_sucursal_id, PDO::PARAM_INT);
    }
    $stmt_inventario->bindValue(':limit', $registros_por_pagina, PDO::PARAM_INT);
    $stmt_inventario->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    $stmt_inventario->execute();
    $equipos = $stmt_inventario->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) { die("Error al consultar el inventario: " . $e->getMessage()); }

$export_url = 'exportar_inventario.php';
if (!empty($filtro_sucursal_id)) { $export_url .= '?sucursal_id=' . urlencode($filtro_sucursal_id); }
$export_pdf_url = 'exportar_pdf.php';
if (!empty($filtro_sucursal_id)) { $export_pdf_url .= '?sucursal_id=' . urlencode($filtro_sucursal_id); }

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
    <title>Inventario de Equipo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .autocomplete-container { position: relative; }
        .autocomplete-suggestions {
            position: absolute; border: 1px solid #d1d5db; border-top: none;
            z-index: 99; top: 100%; left: 0; right: 0;
            background-color: white; max-height: 150px; overflow-y: auto;
            border-radius: 0 0 0.375rem 0.375rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .autocomplete-suggestion { padding: 0.5rem; cursor: pointer; }
        .autocomplete-suggestion:hover { background-color: #f3f4f6; }
        
        .form-input {
            @apply mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400
                   focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500;
        }
    </style>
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
                    <a href="actividades.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg><span class="sidebar-text">Actividades Diarias</span></a>
                    <a href="inventario.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 bg-slate-700 text-white"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" /></svg><span class="sidebar-text">Inventario</span></a>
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
                    <button id="openSidebar" class="md-hidden p-2 rounded-md text-slate-600 hover:bg-slate-100 mr-2"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" /></svg></button>
                    <h1 class="text-xl font-semibold text-slate-800">Inventario de Equipo de Cómputo</h1>
                </div>
                <button onclick="abrirModalEquipo()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">+ Agregar Equipo</button>
            </header>
            
            <main class="flex-1 p-6 overflow-y-auto">
                <div class="bg-white p-4 rounded-lg shadow-md mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center space-x-4">
                        <label for="filtro_sucursal" class="font-semibold text-slate-700">Filtrar por Sucursal:</label>
                        <select id="filtro_sucursal" class="px-4 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Todas las Sucursales</option>
                            <?php foreach ($sucursales as $sucursal): ?>
                                <option value="<?= $sucursal->id ?>" <?= ($filtro_sucursal_id == $sucursal->id) ? 'selected' : '' ?>><?= htmlspecialchars($sucursal->nombre) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="flex items-center space-x-2">
                        <a href="<?= $export_url ?>" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">Exportar a Excel</a>
                        <a href="<?= $export_pdf_url ?>" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">Exportar a PDF</a>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md overflow-x-auto">
                    <table class="min-w-full whitespace-nowrap">
                        <thead class="bg-slate-200 text-slate-700 text-sm">
                            <tr>
                                <th class="p-3 text-left">Tipo</th>
                                <th class="p-3 text-left">Marca / Modelo</th>
                                <th class="p-3 text-left">N/S</th>
                                <th class="p-3 text-left">Sucursal</th>
                                <th class="p-3 text-left">Departamento</th>
                                <th class="p-3 text-left">Procesador</th>
                                <th class="p-3 text-left">Memoria RAM</th>
                                <th class="p-3 text-left">Disco Duro</th>
                                <th class="p-3 text-left">Asignado a</th>
                                <th class="p-3 text-left">Fecha Compra</th>
                                <th class="p-3 text-left">Estado</th>
                                <th class="p-3 text-left">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($equipos)): ?>
                                <<tr><td colspan="12" class="p-4 text-center text-slate-500">No hay equipos que coincidan con el filtro.</td></tr>
                            <?php else: ?>
                                <?php foreach ($equipos as $equipo): ?>
                                    <tr class="border-b hover:bg-slate-50 text-sm">
                                        <td class="p-3 font-semibold text-slate-800"><?= htmlspecialchars($equipo->tipo_equipo) ?></td>
                                        <td class="p-3"><?= htmlspecialchars($equipo->marca) ?> - <?= htmlspecialchars($equipo->modelo) ?></td>
                                        <td class="p-3 text-slate-600"><?= htmlspecialchars($equipo->numero_serie) ?></td>
                                        <td class="p-3"><?= htmlspecialchars($equipo->nombre_sucursal) ?></td>
                                        <td class="p-3"><?= htmlspecialchars($equipo->departamento ?? 'N/A') ?></td>
                                        <td class="p-3 text-slate-600"><?= htmlspecialchars($equipo->procesador ?? 'N/A') ?></td>
                                        <td class="p-3 text-slate-600"><?= htmlspecialchars($equipo->memoria_ram ?? 'N/A') ?></td>
                                        <td class="p-3 text-slate-600"><?= htmlspecialchars($equipo->disco_duro ?? 'N/A') ?></td>
                                        <td class="p-3"><?= htmlspecialchars($equipo->nombre_asignado) ?></td>
                                        <td class="p-3 text-slate-600"><?= !empty($equipo->fecha_compra) ? htmlspecialchars(date("d/m/Y", strtotime($equipo->fecha_compra))) : 'N/A' ?></td>
                                        <td class="p-3">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                <?= $equipo->estado == 'Activo' ? 'bg-green-100 text-green-800' : '' ?>
                                                <?= $equipo->estado == 'En Almacén' ? 'bg-blue-100 text-blue-800' : '' ?>
                                                <?= $equipo->estado == 'En Reparación' ? 'bg-yellow-100 text-yellow-800' : '' ?>
                                                <?= $equipo->estado == 'De Baja' ? 'bg-red-100 text-red-800' : '' ?>
                                            "><?= htmlspecialchars($equipo->estado) ?></span>
                                        </td>
                                        <td class="p-3">
                                            <div class="flex items-center space-x-3">
                                                <?php if (!empty($equipo->asignacion_id)): ?>
                                                    <a href="generar_responsiva.php?asignacion_id=<?= $equipo->asignacion_id ?>" target="_blank" class="text-slate-400 hover:text-green-600" title="Imprimir Responsiva Actual">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" /></svg>
                                                    </a>
                                                <?php endif; ?>
                                                <button class="btn-historial text-slate-400 hover:text-purple-600" title="Ver Historial" data-id="<?= $equipo->id ?>" data-nombre-equipo="<?= htmlspecialchars($equipo->tipo_equipo . ' - ' . $equipo->marca) ?>">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 pointer-events-none" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" /></svg>
                                                </button>
                                                <button class="btn-editar-equipo text-slate-400 hover:text-blue-600" title="Editar Equipo"
                                                    data-id="<?= $equipo->id ?>" data-tipo_equipo="<?= htmlspecialchars($equipo->tipo_equipo) ?>"
                                                    data-marca="<?= htmlspecialchars($equipo->marca) ?>" data-modelo="<?= htmlspecialchars($equipo->modelo) ?>"
                                                    data-numero_serie="<?= htmlspecialchars($equipo->numero_serie) ?>"
                                                    data-departamento="<?= htmlspecialchars($equipo->departamento ?? '') ?>"
                                                    data-procesador="<?= htmlspecialchars($equipo->procesador ?? '') ?>"
                                                    data-memoria_ram="<?= htmlspecialchars($equipo->memoria_ram ?? '') ?>"
                                                    data-disco_duro="<?= htmlspecialchars($equipo->disco_duro ?? '') ?>"
                                                    data-sucursal_id="<?= $equipo->sucursal_id ?>"
                                                    data-estado="<?= htmlspecialchars($equipo->estado) ?>" data-fecha_compra="<?= htmlspecialchars($equipo->fecha_compra) ?>"
                                                    data-notas="<?= htmlspecialchars($equipo->notas) ?>">
                                                    <svg class="h-5 w-5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2 5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                                </button>
                                                <a href="acciones.php?accion=eliminar_equipo&id=<?= $equipo->id ?>" onclick="return confirm('¿Estás seguro? Esto eliminará el equipo y todo su historial de asignaciones.')" class="text-slate-400 hover:text-red-600" title="Eliminar Equipo">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <span class="text-sm text-slate-600">Página <?= $pagina_actual ?> de <?= $total_paginas ?> (Mostrando <?= count($equipos) ?> de <?= $total_registros ?> registros)</span>
                    <?php if ($total_paginas > 1): ?>
                        <div class="flex items-center space-x-1">
                            <?php if ($pagina_actual > 1): ?><a href="?pagina=<?= $pagina_actual - 1 ?>&sucursal_id=<?= $filtro_sucursal_id ?>" class="px-3 py-1 rounded-md bg-white hover:bg-slate-200 border text-slate-600">&laquo; Anterior</a><?php else: ?><span class="px-3 py-1 rounded-md bg-slate-100 border text-slate-400 cursor-not-allowed">&laquo; Anterior</span><?php endif; ?>
                            <?php for ($i = 1; $i <= $total_paginas; $i++): ?><a href="?pagina=<?= $i ?>&sucursal_id=<?= $filtro_sucursal_id ?>" class="px-3 py-1 rounded-md border <?= $i == $pagina_actual ? 'bg-blue-600 text-white border-blue-600' : 'bg-white hover:bg-slate-200 text-slate-600' ?>"><?= $i ?></a><?php endfor; ?>
                            <?php if ($pagina_actual < $total_paginas): ?><a href="?pagina=<?= $pagina_actual + 1 ?>&sucursal_id=<?= $filtro_sucursal_id ?>" class="px-3 py-1 rounded-md bg-white hover:bg-slate-200 border text-slate-600">Siguiente &raquo;</a><?php else: ?><span class="px-3 py-1 rounded-md bg-slate-100 border text-slate-400 cursor-not-allowed">Siguiente &raquo;</span><?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <div id="modalAgregarEquipo" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-3xl">
            <h2 class="text-2xl font-bold mb-6">Agregar Nuevo Equipo</h2>
            <form id="formNuevoEquipo" action="acciones.php" method="POST" class="space-y-4">
                <input type="hidden" name="accion" value="crear_equipo">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 border-b pb-4">
                    <h3 class="md:col-span-2 lg:col-span-3 text-lg font-semibold text-gray-800">Datos del Equipo</h3>
                    <div><label for="tipo_equipo" class="block text-sm font-medium text-gray-700">Tipo de Equipo</label><select name="tipo_equipo" id="tipo_equipo" required class="form-input"><option>Laptop</option><option>Desktop</option><option>Impresora</option><option>Servidor</option><option>Switch</option><option>Router</option><option>Otro</option></select></div>
                    <div><label for="marca" class="block text-sm font-medium text-gray-700">Marca</label><input type="text" name="marca" id="marca" class="form-input"></div>
                    <div><label for="modelo" class="block text-sm font-medium text-gray-700">Modelo</label><input type="text" name="modelo" id="modelo" class="form-input"></div>
                    <div><label for="numero_serie" class="block text-sm font-medium text-gray-700">Número de Serie</label><input type="text" name="numero_serie" id="numero_serie" class="form-input"></div>
                    
                    <div><label for="departamento" class="block text-sm font-medium text-gray-700">Departamento o Área</label><input type="text" name="departamento" id="departamento" class="form-input"></div>
                    <div><label for="procesador" class="block text-sm font-medium text-gray-700">Procesador</label><input type="text" name="procesador" id="procesador" class="form-input" placeholder="Ej: Core i5 10th Gen"></div>
                    <div><label for="memoria_ram" class="block text-sm font-medium text-gray-700">Memoria RAM</label><input type="text" name="memoria_ram" id="memoria_ram" class="form-input" placeholder="Ej: 16GB DDR4"></div>
                    <div><label for="disco_duro" class="block text-sm font-medium text-gray-700">Disco Duro</label><input type="text" name="disco_duro" id="disco_duro" class="form-input" placeholder="Ej: 512GB SSD"></div>
                    
                    <div><label for="sucursal_id" class="block text-sm font-medium text-gray-700">Sucursal</label><select name="sucursal_id" id="sucursal_id" required class="form-input"><?php foreach($sucursales as $sucursal): ?><option value="<?= $sucursal->id ?>"><?= htmlspecialchars($sucursal->nombre) ?></option><?php endforeach; ?></select></div>
                    <div><label for="fecha_compra" class="block text-sm font-medium text-gray-700">Fecha de Compra</label><input type="date" name="fecha_compra" id="fecha_compra" class="form-input"></div>
                    <div><label for="estado" class="block text-sm font-medium text-gray-700">Estado Actual</label><select name="estado" id="estado" required class="form-input"><option>Activo</option><option selected>En Almacén</option><option>En Reparación</option><option>De Baja</option></select></div>
                    <div class="md:col-span-2 lg:col-span-3"><label for="notas" class="block text-sm font-medium text-gray-700">Notas Generales del Equipo</label><textarea name="notas" id="notas" rows="2" class="form-input"></textarea></div>
                </div>
                <div class="pt-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Asignación de Equipo (Opcional)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="autocomplete-container">
                            <label for="nombre_usuario_asignado" class="block text-sm font-medium text-gray-700">Asignar a</label>
                            <input type="text" name="nombre_usuario_asignado" id="nombre_usuario_asignado" placeholder="Escribe para buscar..." autocomplete="off" class="form-input">
                            <input type="hidden" name="usuario_asignado_id" id="usuario_asignado_id">
                            <div id="suggestions-container" class="autocomplete-suggestions hidden"></div>
                        </div>
                        <div><label for="fecha_inicio" class="block text-sm font-medium text-gray-700">Fecha de Inicio</label><input type="date" name="fecha_inicio" id="fecha_inicio" class="form-input"></div>
                        <div><label for="fecha_fin" class="block text-sm font-medium text-gray-700">Fecha de Fin (si aplica)</label><input type="date" name="fecha_fin" id="fecha_fin" class="form-input"></div>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="cerrarModalEquipo()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">Guardar Equipo</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="modalEditarEquipo" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-3xl">
            <h2 class="text-2xl font-bold mb-6">Editar Equipo</h2>
            <form id="formEditarEquipo" action="acciones.php" method="POST" class="space-y-4">
                 <input type="hidden" name="accion" value="editar_equipo"><input type="hidden" name="id_equipo" id="edit_id_equipo">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 border-b pb-4">
                    <h3 class="md:col-span-2 lg:col-span-3 text-lg font-semibold text-gray-800">Datos del Equipo</h3>
                    <div><label for="edit_tipo_equipo" class="block text-sm font-medium text-gray-700">Tipo de Equipo</label><select name="tipo_equipo" id="edit_tipo_equipo" required class="form-input"><option>Laptop</option><option>Desktop</option><option>Impresora</option><option>Servidor</option><option>Switch</option><option>Router</option><option>Otro</option></select></div>
                    <div><label for="edit_marca" class="block text-sm font-medium text-gray-700">Marca</label><input type="text" name="marca" id="edit_marca" class="form-input"></div>
                    <div><label for="edit_modelo" class="block text-sm font-medium text-gray-700">Modelo</label><input type="text" name="modelo" id="edit_modelo" class="form-input"></div>
                    <div><label for="edit_numero_serie" class="block text-sm font-medium text-gray-700">Número de Serie</label><input type="text" name="numero_serie" id="edit_numero_serie" class="form-input"></div>

                    <div><label for="edit_departamento" class="block text-sm font-medium text-gray-700">Departamento o Área</label><input type="text" name="departamento" id="edit_departamento" class="form-input"></div>
                    <div><label for="edit_procesador" class="block text-sm font-medium text-gray-700">Procesador</label><input type="text" name="procesador" id="edit_procesador" class="form-input"></div>
                    <div><label for="edit_memoria_ram" class="block text-sm font-medium text-gray-700">Memoria RAM</label><input type="text" name="memoria_ram" id="edit_memoria_ram" class="form-input"></div>
                    <div><label for="edit_disco_duro" class="block text-sm font-medium text-gray-700">Disco Duro</label><input type="text" name="disco_duro" id="edit_disco_duro" class="form-input"></div>

                    <div><label for="edit_sucursal_id" class="block text-sm font-medium text-gray-700">Sucursal</label><select name="sucursal_id" id="edit_sucursal_id" required class="form-input"><?php foreach($sucursales as $sucursal): ?><option value="<?= $sucursal->id ?>"><?= htmlspecialchars($sucursal->nombre) ?></option><?php endforeach; ?></select></div>
                    <div><label for="edit_fecha_compra" class="block text-sm font-medium text-gray-700">Fecha de Compra</label><input type="date" name="fecha_compra" id="edit_fecha_compra" class="form-input"></div>
                    <div><label for="edit_estado" class="block text-sm font-medium text-gray-700">Estado Actual</label><select name="estado" id="edit_estado" required class="form-input"><option>Activo</option><option>En Almacén</option><option>En Reparación</option><option>De Baja</option></select></div>
                    <div class="md:col-span-2 lg:col-span-3"><label for="edit_notas" class="block text-sm font-medium text-gray-700">Notas Generales del Equipo</label><textarea name="notas" id="edit_notas" rows="2" class="form-input"></textarea></div>
                </div>
                <div class="pt-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Reasignar o Desasignar Equipo</h3>
                    <p class="text-sm text-gray-500 mb-2">Para asignar a alguien nuevo, llena los campos. Para desasignar el equipo (dejarlo sin usuario), deja el campo "Asignar a" en blanco.</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="autocomplete-container">
                            <label for="edit_nombre_usuario_asignado" class="block text-sm font-medium text-gray-700">Asignar a</label>
                            <input type="text" name="nombre_usuario_asignado" id="edit_nombre_usuario_asignado" placeholder="Dejar en blanco para desasignar" autocomplete="off" class="form-input">
                            <input type="hidden" name="usuario_asignado_id" id="edit_usuario_asignado_id">
                            <div id="edit_suggestions-container" class="autocomplete-suggestions hidden"></div>
                        </div>
                        <div><label for="edit_fecha_inicio" class="block text-sm font-medium text-gray-700">Fecha de Inicio</label><input type="date" name="fecha_inicio" id="edit_fecha_inicio" class="form-input"></div>
                        <div><label for="edit_fecha_fin" class="block text-sm font-medium text-gray-700">Fecha de Fin (si aplica)</label><input type="date" name="fecha_fin" id="edit_fecha_fin" class="form-input"></div>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="cerrarModalEditarEquipo()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="modalHistorial" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-lg">
            <div class="flex justify-between items-center mb-4">
                <h2 id="historialTitulo" class="text-2xl font-bold text-slate-800">Historial de Asignación</h2>
                <button onclick="cerrarModalHistorial()" class="text-gray-400 hover:text-gray-700 text-3xl">&times;</button>
            </div>
            <div id="historialContenido" class="max-h-96 overflow-y-auto"></div>
        </div>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const usuarios = <?= json_encode($usuarios) ?>;
        
        function inicializarAutocompletado(inputId, suggestionsId, hiddenId) {
            const inputField = document.getElementById(inputId);
            const suggestionsContainer = document.getElementById(suggestionsId);
            const hiddenInput = document.getElementById(hiddenId);
            if (!inputField) return;
            inputField.addEventListener('input', function() {
                const query = this.value.toLowerCase();
                suggestionsContainer.innerHTML = '';
                suggestionsContainer.classList.add('hidden');
                hiddenInput.value = '';
                if (this.value.trim() === '') return;
                const filteredUsuarios = usuarios.filter(user => user.nombre_completo.toLowerCase().includes(query));
                if (filteredUsuarios.length > 0) {
                    suggestionsContainer.classList.remove('hidden');
                    filteredUsuarios.forEach(user => {
                        const suggestionDiv = document.createElement('div');
                        suggestionDiv.textContent = user.nombre_completo;
                        suggestionDiv.className = 'autocomplete-suggestion';
                        suggestionDiv.addEventListener('click', function() {
                            inputField.value = user.nombre_completo;
                            hiddenInput.value = user.id;
                            suggestionsContainer.classList.add('hidden');
                        });
                        suggestionsContainer.appendChild(suggestionDiv);
                    });
                }
            });
            document.addEventListener('click', e => { if (!e.target.closest('.autocomplete-container')) { suggestionsContainer.classList.add('hidden'); } });
        }
        
        inicializarAutocompletado('nombre_usuario_asignado', 'suggestions-container', 'usuario_asignado_id');
        inicializarAutocompletado('edit_nombre_usuario_asignado', 'edit_suggestions-container', 'edit_usuario_asignado_id');

        const modalEquipo = document.getElementById('modalAgregarEquipo');
        const modalEditarEquipo = document.getElementById('modalEditarEquipo');
        const modalHistorial = document.getElementById('modalHistorial');
        const historialTitulo = document.getElementById('historialTitulo');
        const historialContenido = document.getElementById('historialContenido');

        window.abrirModalEquipo = function() {
            document.getElementById('formNuevoEquipo').reset();
            document.getElementById('usuario_asignado_id').value = '';
            document.getElementById('fecha_inicio').valueAsDate = new Date();
            modalEquipo.classList.remove('hidden'); modalEquipo.classList.add('flex');
        }
        window.cerrarModalEquipo = function() { modalEquipo.classList.add('hidden'); modalEquipo.classList.remove('flex'); }
        window.abrirModalEditarEquipo = function() { modalEditarEquipo.classList.remove('hidden'); modalEditarEquipo.classList.add('flex'); }
        window.cerrarModalEditarEquipo = function() { modalEditarEquipo.classList.add('hidden'); modalEditarEquipo.classList.remove('flex'); }
        window.cerrarModalHistorial = function() { modalHistorial.classList.add('hidden'); modalHistorial.classList.remove('flex');}

        document.getElementById('filtro_sucursal').addEventListener('change', function() {
            const sucursalId = this.value;
            let url = new URL(window.location.href.split('?')[0]);
            if (sucursalId) { url.searchParams.set('sucursal_id', sucursalId); }
            window.location.href = url.toString();
        });

        document.body.addEventListener('click', async function(e) {
            const editButton = e.target.closest('.btn-editar-equipo');
            const historialButton = e.target.closest('.btn-historial');

            if (editButton) {
                const data = editButton.dataset;
                document.getElementById('edit_id_equipo').value = data.id;
                document.getElementById('edit_tipo_equipo').value = data.tipo_equipo;
                document.getElementById('edit_marca').value = data.marca;
                document.getElementById('edit_modelo').value = data.modelo;
                document.getElementById('edit_numero_serie').value = data.numero_serie;
                document.getElementById('edit_sucursal_id').value = data.sucursal_id;
                document.getElementById('edit_estado').value = data.estado;
                document.getElementById('edit_fecha_compra').value = data.fecha_compra;
                document.getElementById('edit_notas').value = data.notas;

                document.getElementById('edit_departamento').value = data.departamento;
                document.getElementById('edit_procesador').value = data.procesador;
                document.getElementById('edit_memoria_ram').value = data.memoria_ram;
                document.getElementById('edit_disco_duro').value = data.disco_duro;
                
                document.getElementById('edit_nombre_usuario_asignado').value = '';
                document.getElementById('edit_usuario_asignado_id').value = '';
                document.getElementById('edit_fecha_inicio').valueAsDate = new Date();
                document.getElementById('edit_fecha_fin').value = '';

                abrirModalEditarEquipo();
            }

            if (historialButton) {
                const equipoId = historialButton.dataset.id;
                const equipoNombre = historialButton.dataset.nombreEquipo;
                
                historialTitulo.textContent = `Historial de: ${equipoNombre}`;
                historialContenido.innerHTML = '<p class="text-center text-gray-500">Cargando...</p>';
                modalHistorial.classList.remove('hidden');
                modalHistorial.classList.add('flex');
                
                try {
                    const response = await fetch(`historial_api.php?equipo_id=${equipoId}`);
                    const result = await response.json();

                    if (result.status === 'success' && result.data.length > 0) {
                        historialContenido.innerHTML = '';
                        const list = document.createElement('ul');
                        list.className = 'divide-y divide-gray-200';
                        result.data.forEach(item => {
                            const fechaInicio = new Date(item.fecha_inicio + 'T00:00:00').toLocaleDateString('es-MX', { year: 'numeric', month: '2-digit', day: '2-digit' });
                            const fechaFin = item.fecha_fin ? new Date(item.fecha_fin + 'T00:00:00').toLocaleDateString('es-MX', { year: 'numeric', month: '2-digit', day: '2-digit' }) : 'Actualmente';
                            const listItem = document.createElement('li');
                            listItem.className = 'py-3 flex justify-between items-center';
                            listItem.innerHTML = `
                                <div>
                                    <p class="font-semibold text-gray-800">${item.nombre_asignado}</p>
                                    <p class="text-sm text-gray-500">Desde: ${fechaInicio} - Hasta: ${fechaFin}</p>
                                </div>
                                <a href="generar_responsiva.php?asignacion_id=${item.id}" target="_blank" class="text-blue-500 hover:text-blue-700" title="Imprimir Responsiva">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" /></svg>
                                </a>`;
                            list.appendChild(listItem);
                        });
                        historialContenido.appendChild(list);
                    } else {
                        historialContenido.innerHTML = '<p class="text-center text-gray-500">No hay historial de asignaciones para este equipo.</p>';
                    }
                } catch (error) {
                    historialContenido.innerHTML = '<p class="text-center text-red-500">No se pudo cargar el historial.</p>';
                }
            }
        });
        
        const sidebar = document.getElementById('sidebar'); 
        const openSidebarButton = document.getElementById('openSidebar');
        const toggleSidebarButton = document.getElementById('toggleSidebar');
        if (openSidebarButton && sidebar) { openSidebarButton.addEventListener('click', (e) => { e.stopPropagation(); sidebar.classList.remove('-translate-x-full'); }); }
        if (toggleSidebarButton && sidebar) { toggleSidebarButton.addEventListener('click', () => { sidebar.classList.add('-translate-x-full'); }); }
        document.addEventListener('click', (e) => { 
            if (sidebar && openSidebarButton && !sidebar.contains(e.target) && !openSidebarButton.contains(e.target)) { 
                if (!sidebar.classList.contains('-translate-x-full') && window.innerWidth < 768) { sidebar.classList.add('-translate-x-full'); } 
            } 
        });
    });
    </script>
</body>
</html>