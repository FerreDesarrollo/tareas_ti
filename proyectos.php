<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}
include 'conexion.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planificación de Proyectos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        #toast-container {
            position: fixed; bottom: 2rem; left: 50%; transform: translateX(-50%); z-index: 100; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;
        }
        .toast {
            padding: 1rem 1.5rem; color: white; border-radius: 0.5rem; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); opacity: 0; transform: translateY(20px); transition: opacity 0.3s ease, transform 0.3s ease;
        }
        .toast.show { opacity: 1; transform: translateY(0); }
        .toast-success { background-color: #28a745; }
        .toast-error { background-color: #dc3545; }
        .card-disabled { opacity: 0.6; background-color: #f8fafc; } /* Estilo para proyectos no autorizados */
    </style>
</head>

<body class="bg-slate-100 font-sans">
    <div class="relative min-h-screen md:flex">
        <aside id="sidebar" class="bg-slate-800 text-white w-64 flex flex-col justify-between p-4 transition-transform duration-300 ease-in-out z-30 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0">
             <div>
                <div class="flex items-center justify-between px-4 py-3">
                    <a href="index.php" class="text-white text-2xl font-extrabold whitespace-nowrap sidebar-text">Mi Tablero</a>
                    <button id="toggleSidebar" class="md:hidden p-2 rounded-md hover:bg-slate-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <nav class="mt-6">
                    <a href="index.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                        <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                        <span class="sidebar-text">Tablero</span>
                    </a>
                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                        <a href="dashboard.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                           <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                            <span class="sidebar-text">Dashboard</span>
                        </a>
                    <?php endif; ?>
                    <a href="actividades.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                       <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        <span class="sidebar-text">Actividades Diarias</span>
                    </a>
                    <a href="inventario.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                        <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" /></svg>
                        <span class="sidebar-text">Inventario</span>
                    </a>
                    <a href="proyectos.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 bg-slate-700 text-white">
                        <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" /></svg>
                        <span class="sidebar-text">Proyectos</span>
                    </a>
                </nav>
            </div>
            <div>
                <a href="logout.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-red-500">
                    <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    <span class="sidebar-text">Cerrar Sesión</span>
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-md p-4 flex justify-between items-center">
                <div class="flex items-center">
                    <button id="openSidebar" class="md:hidden p-2 rounded-md text-slate-600 hover:bg-slate-100 mr-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" /></svg>
                    </button>
                    <h1 class="text-xl font-semibold text-slate-800">Planificación de Proyectos</h1>
                </div>
                 <button onclick="abrirModalCrear()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-colors duration-300 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                    <span>Agregar Proyecto</span>
                </button>
            </header>

            <main class="flex-1 p-4 md:p-6 overflow-y-auto space-y-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 mb-4">Proyectos Activos</h2>
                    <div id="projects-container" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        </div>
                </div>
                
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 mb-4">Proyectos Completados</h2>
                    <div class="bg-white rounded-lg shadow-md">
                        <ul id="completed-projects-list" class="divide-y divide-gray-200">
                           </ul>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div id="modalCrearProyecto" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-lg">
            <h2 class="text-2xl font-bold mb-6">Añadir Nuevo Proyecto</h2>
            <form id="formNuevoProyecto" class="space-y-4">
                <div>
                    <label for="nombre_proyecto" class="block text-gray-700 font-bold mb-2">Nombre del Proyecto:</label>
                    <input type="text" name="name" id="nombre_proyecto" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                </div>
                <div>
                    <label for="descripcion_proyecto" class="block text-gray-700 font-bold mb-2">Descripción:</label>
                    <textarea name="description" id="descripcion_proyecto" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="fecha_inicio" class="block text-gray-700 font-bold mb-2">Fecha de Inicio:</label>
                        <input type="date" name="start" id="fecha_inicio" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div>
                        <label for="fecha_fin" class="block text-gray-700 font-bold mb-2">Fecha de Fin:</label>
                        <input type="date" name="end" id="fecha_fin" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="progreso" class="block text-gray-700 font-bold mb-2">Progreso (%):</label>
                        <input type="number" name="progress" id="progreso" min="0" max="100" value="0" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div>
                        <label for="status_proyecto" class="block text-gray-700 font-bold mb-2">Estatus:</label>
                        <select name="status" id="status_proyecto" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option>Pendiente</option>
                            <option>En Analisis</option>
                            <option>Autorizado</option>
                            <option>No Autorizado</option>
                            <option>En Progreso</option>
                            <option>Completado</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center justify-end space-x-3 pt-4">
                    <button type="button" onclick="cerrarModalCrear()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">Guardar Proyecto</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEditarProyecto" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-lg">
            <h2 class="text-2xl font-bold mb-6">Editar Proyecto</h2>
            <form id="formEditarProyecto" class="space-y-4">
                <input type="hidden" name="id" id="edit_id">
                <div>
                    <label for="edit_nombre_proyecto" class="block text-gray-700 font-bold mb-2">Nombre del Proyecto:</label>
                    <input type="text" name="name" id="edit_nombre_proyecto" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                </div>
                <div>
                    <label for="edit_descripcion_proyecto" class="block text-gray-700 font-bold mb-2">Descripción:</label>
                    <textarea name="description" id="edit_descripcion_proyecto" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit_fecha_inicio" class="block text-gray-700 font-bold mb-2">Fecha de Inicio:</label>
                        <input type="date" name="start" id="edit_fecha_inicio" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div>
                        <label for="edit_fecha_fin" class="block text-gray-700 font-bold mb-2">Fecha de Fin:</label>
                        <input type="date" name="end" id="edit_fecha_fin" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                </div>
                 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit_progreso" class="block text-gray-700 font-bold mb-2">Progreso (%):</label>
                        <input type="number" name="progress" id="edit_progreso" min="0" max="100" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div>
                        <label for="edit_status_proyecto" class="block text-gray-700 font-bold mb-2">Estatus:</label>
                        <select name="status" id="edit_status_proyecto" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="Pendiente">Pendiente</option>
                            <option value="En Analisis">En Analisis</option>
                            <option value="Autorizado">Autorizado</option>
                            <option value="No Autorizado">No Autorizado</option>
                            <option value="En Progreso">En Progreso</option>
                            <option value="Completado">Completado</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center justify-end space-x-3 pt-4">
                    <button type="button" onclick="cerrarModalEditar()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">Cancelar</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">Actualizar Cambios</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="toast-container"></div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let proyectos = []; 

            const projectsContainer = document.getElementById('projects-container');
            const completedContainer = document.getElementById('completed-projects-list');
            const modalCrear = document.getElementById('modalCrearProyecto');
            const modalEditar = document.getElementById('modalEditarProyecto');
            const formCrear = document.getElementById('formNuevoProyecto');
            const formEditar = document.getElementById('formEditarProyecto');
            
            function showToast(message, type = 'success') {
                const toastContainer = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.textContent = message;
                toast.className = `toast toast-${type}`;
                toastContainer.appendChild(toast);
                setTimeout(() => toast.classList.add('show'), 10);
                setTimeout(() => {
                    toast.classList.remove('show');
                    toast.addEventListener('transitionend', () => toast.remove());
                }, 3000);
            }
            
            // ***** FUNCIÓN DE COLORES ACTUALIZADA *****
            function getColorForStatus(status) {
                switch (status) {
                    case 'Completado': return { border: 'border-l-green-500', bg: 'bg-green-600' };
                    case 'En Progreso': return { border: 'border-l-blue-500', bg: 'bg-blue-600' };
                    case 'Autorizado': return { border: 'border-l-teal-500', bg: 'bg-teal-500' };
                    case 'En Analisis': return { border: 'border-l-purple-500', bg: 'bg-purple-500' };
                    case 'No Autorizado': return { border: 'border-l-red-500', bg: 'bg-red-500' };
                    case 'Pendiente':  
                    default: return { border: 'border-l-yellow-500', bg: 'bg-yellow-500' };
                }
            }

            // ***** FUNCIÓN DE RENDERIZADO ACTUALIZADA *****
            function renderizarProyectos() {
                projectsContainer.innerHTML = '';
                completedContainer.innerHTML = '';

                const activos = proyectos.filter(p => p.status !== 'Completado');
                const completados = proyectos.filter(p => p.status === 'Completado');

                if (activos.length === 0) {
                     projectsContainer.innerHTML = `<p class="text-center text-gray-500 col-span-full">No hay proyectos activos.</p>`;
                } else {
                    activos.forEach(proyecto => {
                        const colors = getColorForStatus(proyecto.status);
                        const isNotAuthorized = proyecto.status === 'No Autorizado';
                        const extraCardClass = isNotAuthorized ? 'card-disabled' : '';
                        const cardHTML = `
                            <div class="bg-white p-5 rounded-lg shadow-md flex flex-col justify-between border-l-4 ${colors.border} ${extraCardClass}">
                                <div>
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex-1">
                                            <h3 class="font-bold text-lg text-slate-800">${proyecto.name}</h3>
                                            <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full ${colors.bg} text-white">${proyecto.status}</span>
                                        </div>
                                        <div class="flex space-x-2 flex-shrink-0">
                                            <button data-id="${proyecto.id}" class="btn-edit text-slate-400 hover:text-blue-600" title="Editar"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 pointer-events-none" viewBox="0 0 20 20" fill="currentColor"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" /><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" /></svg></button>
                                            <button data-id="${proyecto.id}" class="btn-delete text-slate-400 hover:text-red-600" title="Eliminar"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 pointer-events-none" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg></button>
                                        </div>
                                    </div>
                                    <p class="text-slate-600 text-sm my-4">${proyecto.description || 'Sin descripción.'}</p>
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs text-slate-500 mb-2">
                                        <span>Inicia: ${proyecto.start}</span>
                                        <span>Termina: ${proyecto.end}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        <div class="${colors.bg} h-2.5 rounded-full" style="width: ${proyecto.progress}%"></div>
                                    </div>
                                    <div class="text-right text-sm font-semibold text-slate-700 mt-1">${proyecto.progress}%</div>
                                </div>
                            </div>
                        `;
                        projectsContainer.insertAdjacentHTML('beforeend', cardHTML);
                    });
                }
                
                if (completados.length === 0) {
                    completedContainer.innerHTML = `<li class="p-4 text-center text-gray-500">Aún no hay proyectos completados.</li>`;
                } else {
                    completados.forEach(proyecto => {
                        const itemHTML = `
                            <li class="p-4 flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-slate-800">${proyecto.name}</p>
                                    <p class="text-sm text-slate-500">Finalizó el: ${proyecto.end}</p>
                                </div>
                                <span class="text-green-500"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg></span>
                            </li>
                        `;
                        completedContainer.insertAdjacentHTML('beforeend', itemHTML);
                    });
                }
            }

            async function cargarProyectos() {
                try {
                    const response = await fetch('proyectos_api.php');
                    if (!response.ok) throw new Error('Error en la respuesta del servidor.');
                    const result = await response.json();
                    if (result.status === 'success') {
                        proyectos = result.data.map(p => ({...p, progress: parseInt(p.progress), id: parseInt(p.id)}));
                        renderizarProyectos();
                    } else {
                        showToast(result.message, 'error');
                    }
                } catch (error) {
                    console.error("Error al cargar:", error);
                    showToast('Error de conexión al cargar proyectos.', 'error');
                }
            }

            window.abrirModalCrear = () => { modalCrear.classList.remove('hidden'); modalCrear.classList.add('flex'); }
            window.cerrarModalCrear = () => { modalCrear.classList.add('hidden'); modalCrear.classList.remove('flex'); formCrear.reset(); }
            window.abrirModalEditar = (proyecto) => {
                document.getElementById('edit_id').value = proyecto.id;
                document.getElementById('edit_nombre_proyecto').value = proyecto.name;
                document.getElementById('edit_descripcion_proyecto').value = proyecto.description;
                document.getElementById('edit_fecha_inicio').value = proyecto.start;
                document.getElementById('edit_fecha_fin').value = proyecto.end;
                document.getElementById('edit_progreso').value = proyecto.progress;
                document.getElementById('edit_status_proyecto').value = proyecto.status;
                modalEditar.classList.remove('hidden');
                modalEditar.classList.add('flex');
            }
            window.cerrarModalEditar = () => { modalEditar.classList.add('hidden'); modalEditar.classList.remove('flex'); formEditar.reset(); }

            formCrear.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(formCrear);
                const nuevoProyecto = {
                    name: formData.get('name'), description: formData.get('description'),
                    start: formData.get('start'), end: formData.get('end'),
                    progress: parseInt(formData.get('progress'), 10), status: formData.get('status')
                };

                try {
                    const response = await fetch('proyectos_api.php?accion=crear', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(nuevoProyecto)
                    });
                    const result = await response.json();
                    if (result.status === 'success') {
                        await cargarProyectos(); // Recargamos todo desde la BD para asegurar consistencia
                        showToast('✅ ¡Proyecto creado con éxito!');
                        cerrarModalCrear();
                    } else { showToast(result.message, 'error'); }
                } catch (error) { showToast('Error de conexión al crear.', 'error'); }
            });

            formEditar.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(formEditar);
                const proyectoActualizado = {
                    id: parseInt(formData.get('id')), name: formData.get('name'),
                    description: formData.get('description'), start: formData.get('start'),
                    end: formData.get('end'), progress: parseInt(formData.get('progress'), 10),
                    status: formData.get('status')
                };

                try {
                    const response = await fetch(`proyectos_api.php`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(proyectoActualizado)
                    });
                    const result = await response.json();
                    if(result.status === 'success') {
                        await cargarProyectos(); // Recargamos todo desde la BD
                        showToast('👍 Cambios guardados correctamente');
                        cerrarModalEditar();
                    } else { showToast(result.message, 'error'); }
                } catch (error) { showToast('Error de conexión al actualizar.', 'error'); }
            });
            
            document.body.addEventListener('click', async (e) => {
                const targetElement = e.target;
                const editButton = targetElement.closest('.btn-edit');
                const deleteButton = targetElement.closest('.btn-delete');
                
                if (editButton) {
                    const proyectoId = parseInt(editButton.dataset.id);
                    const proyectoAEditar = proyectos.find(p => p.id === proyectoId);
                    if (proyectoAEditar) abrirModalEditar(proyectoAEditar);
                }
                
                if (deleteButton) {
                    const proyectoId = parseInt(deleteButton.dataset.id);
                    if (confirm('¿Estás seguro de que quieres eliminar este proyecto?')) {
                         try {
                            const response = await fetch(`proyectos_api.php?id=${proyectoId}`, { method: 'DELETE' });
                            const result = await response.json();
                            if(result.status === 'success') {
                                await cargarProyectos(); // Recargamos todo desde la BD
                                showToast('🗑️ Proyecto eliminado.', 'error');
                            } else { showToast(result.message, 'error'); }
                        } catch (error) { showToast('Error de conexión al eliminar.', 'error'); }
                    }
                }
            });

            // Lógica del Sidebar (sin cambios)
            const sidebar = document.getElementById('sidebar');
            const openSidebarButton = document.getElementById('openSidebar');
            const toggleSidebarButton = document.getElementById('toggleSidebar');
            if (openSidebarButton && sidebar) {
                openSidebarButton.addEventListener('click', (e) => { e.stopPropagation(); sidebar.classList.remove('-translate-x-full'); });
            }
            if (toggleSidebarButton && sidebar) {
                toggleSidebarButton.addEventListener('click', () => { sidebar.classList.add('-translate-x-full'); });
            }

            // Carga inicial de datos desde la BD
            cargarProyectos();
        });
    </script>
</body>
</html>