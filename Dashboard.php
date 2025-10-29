<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}
// Solo los admins pueden ver el dashboard
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location: index.php'); // Redirigir a los no-admins al tablero
    exit();
}

include 'conexion.php';

// 1. Consulta para obtener el recuento de tareas por estado
try {
    $stmt_counts = $pdo->query("SELECT estado, COUNT(*) as total FROM tareas GROUP BY estado");
    $task_counts = $stmt_counts->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    die("Error al obtener recuentos: " . $e->getMessage());
}

$pendiente_count = $task_counts['pendiente'] ?? 0;
$en_curso_count = $task_counts['en_curso'] ?? 0;
$completada_count = $task_counts['completada'] ?? 0;

// 2. Consulta para obtener las 5 tareas más recientes (Restaurada)
try {
    $stmt_recent_tasks = $pdo->query("SELECT titulo, fecha_creacion FROM tareas ORDER BY fecha_creacion DESC LIMIT 5");
    $recent_tasks = $stmt_recent_tasks->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Error al obtener tareas recientes: " . $e->getMessage());
}

// 3. Consulta para obtener las 5 asignaciones más recientes (Nueva)
try {
    $stmt_recent_assignments = $pdo->query("
        SELECT
            ia.fecha_inicio,
            i.tipo_equipo,
            i.marca,
            COALESCE(u.nombre_completo, ia.nombre_asignado_texto, 'N/A') AS nombre_asignado
        FROM inventario_asignaciones AS ia
        JOIN inventario AS i ON ia.equipo_id = i.id
        LEFT JOIN usuarios AS u ON ia.usuario_id = u.id
        ORDER BY ia.id DESC
        LIMIT 5
    ");
    $recent_assignments = $stmt_recent_assignments->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Error al obtener asignaciones recientes: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-100 font-sans">
    <div class="relative min-h-screen md:flex">
        <aside id="sidebar" class="bg-slate-800 text-white w-64 flex flex-col justify-between p-4 transition-transform duration-300 ease-in-out z-30 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0">
            <div>
                <div class="flex items-center justify-between px-4 py-3">
                    <a href="index.php" class="text-white text-2xl font-extrabold">Mi Tablero</a>
                    <button id="toggleSidebar" class="md:hidden p-2 rounded-md hover:bg-slate-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <nav class="mt-6">
                    <a href="index.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg><span>Tablero</span></a>
                    <a href="dashboard.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 bg-slate-700 text-white"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg><span>Dashboard</span></a>
                    <a href="actividades.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg><span>Actividades Diarias</span></a>
                    <a href="inventario.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" /></svg><span>Inventario</span></a>
                     <a href="proyectos.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" /></svg><span>Proyectos</span></a>
                </nav>
            </div>
            <div>
                 <a href="logout.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-red-500"><svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg><span>Cerrar Sesión</span></a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-sm p-4 flex items-center">
                <button id="openSidebar" class="md:hidden p-2 rounded-md text-slate-600 hover:bg-slate-100 mr-2"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" /></svg></button>
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Dashboard de Productividad</h1>
                    <p class="text-sm text-slate-500 mt-1">Resumen general para <?= htmlspecialchars($_SESSION['nombre_completo']) ?></p>
                </div>
            </header>
            
            <main class="flex-1 p-6 overflow-y-auto">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-xl shadow-lg flex items-center justify-between transform hover:-translate-y-1 transition-transform duration-300">
                        <div><p class="text-sm font-medium text-slate-500">Tareas Pendientes</p><p class="text-3xl font-bold text-slate-800 mt-1"><?= $pendiente_count ?></p></div>
                        <div class="bg-yellow-100 text-yellow-600 rounded-full h-12 w-12 flex items-center justify-center"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg flex items-center justify-between transform hover:-translate-y-1 transition-transform duration-300">
                        <div><p class="text-sm font-medium text-slate-500">En Curso</p><p class="text-3xl font-bold text-slate-800 mt-1"><?= $en_curso_count ?></p></div>
                        <div class="bg-blue-100 text-blue-600 rounded-full h-12 w-12 flex items-center justify-center"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h5M7 7l1.586-1.586a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0L7 13m10-6v5h-5m3-3l-1.586 1.586a1 1 0 000 1.414l4 4a1 1 0 001.414 0l4-4a1 1 0 000-1.414L17 7z" /></svg></div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg flex items-center justify-between transform hover:-translate-y-1 transition-transform duration-300">
                        <div><p class="text-sm font-medium text-slate-500">Completadas</p><p class="text-3xl font-bold text-slate-800 mt-1"><?= $completada_count ?></p></div>
                         <div class="bg-green-100 text-green-600 rounded-full h-12 w-12 flex items-center justify-center"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-6 gap-6">
                    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                        <h3 class="font-semibold text-slate-800 mb-4">Distribución de Tareas</h3>
                        <div class="h-80 flex items-center justify-center">
                            <canvas id="tasksChart"></canvas>
                        </div>
                    </div>

                    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                         <h3 class="font-semibold text-slate-800 mb-4">Tareas Creadas Recientemente</h3>
                         <div class="space-y-4">
                            <?php foreach($recent_tasks as $task): ?>
                                <div class="flex items-start space-x-3">
                                    <div class="bg-slate-100 rounded-full p-2 mt-1"><svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg></div>
                                    <div>
                                        <p class="font-medium text-slate-800"><?= htmlspecialchars($task->titulo) ?></p>
                                        <p class="text-xs text-slate-500">Creada el: <?= date('d/m/Y', strtotime($task->fecha_creacion)) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                         </div>
                    </div>

                    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                         <h3 class="font-semibold text-slate-800 mb-4">Últimas Asignaciones de Equipo</h3>
                         <div id="recent-assignments-list" class="space-y-4">
                            <?php foreach($recent_assignments as $assignment): ?>
                                <div class="flex items-start space-x-3">
                                    <div class="bg-slate-100 rounded-full p-2 mt-1"><svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-7a2 2 0 012-2h2m3-4H9a2 2 0 00-2 2v7a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-1m-1 4l-3 3m0 0l-3-3m3 3V3"></path></svg></div>
                                    <div>
                                        <p class="font-medium text-slate-800 text-sm"><span class="font-bold"><?= htmlspecialchars($assignment->tipo_equipo) ?> <?= htmlspecialchars($assignment->marca) ?></span> fue asignado a <span class="font-bold"><?= htmlspecialchars($assignment->nombre_asignado) ?></span></p>
                                        <p class="text-xs text-slate-500">El <?= date('d/m/Y', strtotime($assignment->fecha_inicio)) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                         </div>
                    </div>
                </div>
                </main>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('tasksChart').getContext('2d');
        const tasksChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pendiente', 'En Curso', 'Completada'],
                datasets: [{
                    data: [<?= $pendiente_count ?>, <?= $en_curso_count ?>, <?= $completada_count ?>],
                    backgroundColor: ['#FBBF24', '#3B82F6', '#16A34A'],
                    hoverOffset: 4
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom' } } }
        });
        
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar'); 
            const openSidebarButton = document.getElementById('openSidebar'); 
            const toggleSidebarButton = document.getElementById('toggleSidebar');
            if (openSidebarButton && sidebar) { openSidebarButton.addEventListener('click', (e) => { e.stopPropagation(); sidebar.classList.remove('-translate-x-full'); }); }
            if (toggleSidebarButton && sidebar) { toggleSidebarButton.addEventListener('click', () => { sidebar.classList.add('-translate-x-full'); }); }
            
            // Lógica para actualizar la tarjeta de asignaciones
            const assignmentsListContainer = document.getElementById('recent-assignments-list');
            function formatDate(dateString) {
                const date = new Date(dateString + 'T00:00:00');
                return new Intl.DateTimeFormat('es-MX').format(date);
            }

            async function actualizarAsignaciones() {
                try {
                    const response = await fetch('dashboard_api.php');
                    if (!response.ok) return;
                    const result = await response.json();
                    
                    if (result.status === 'success' && assignmentsListContainer) {
                        assignmentsListContainer.innerHTML = '';
                        result.data.forEach(assignment => {
                            const assignmentEl = document.createElement('div');
                            assignmentEl.className = 'flex items-start space-x-3';
                            assignmentEl.innerHTML = `
                                <div class="bg-slate-100 rounded-full p-2 mt-1">
                                    <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-7a2 2 0 012-2h2m3-4H9a2 2 0 00-2 2v7a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-1m-1 4l-3 3m0 0l-3-3m3 3V3"></path></svg>
                                </div>
                                <div>
                                    <p class="font-medium text-slate-800 text-sm">
                                        <span class="font-bold">${assignment.tipo_equipo} ${assignment.marca}</span>
                                        fue asignado a 
                                        <span class="font-bold">${assignment.nombre_asignado}</span>
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        El ${formatDate(assignment.fecha_inicio)}
                                    </p>
                                </div>
                            `;
                            assignmentsListContainer.appendChild(assignmentEl);
                        });
                    }
                } catch (error) {
                    console.error('Error al actualizar asignaciones:', error);
                }
            }
            setInterval(actualizarAsignaciones, 15000); // Actualiza cada 15 segundos
        });
    </script>
</body>
</html>