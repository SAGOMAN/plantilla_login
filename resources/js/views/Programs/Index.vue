<template>
    <AppLayout>
        <div>
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Programas</h1>
                    <p class="mt-1 text-sm text-gray-500">Gestiona los programas del sistema</p>
                </div>
                <router-link
                    :to="{ name: 'ProgramsCreate' }"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Nuevo Programa
                </router-link>
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <div v-if="loading" class="p-8 text-center">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
                    <p class="mt-2 text-sm text-gray-500">Cargando programas...</p>
                </div>

                <div v-else-if="error" class="p-8 text-center">
                    <p class="text-red-600">{{ error }}</p>
                    <button @click="loadPrograms" class="mt-4 text-indigo-600 hover:text-indigo-700">
                        Reintentar
                    </button>
                </div>

                <table v-else class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nombre
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Ruta
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Roles
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Estado
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="program in programs.data" :key="program.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="text-sm font-medium text-gray-900">{{ program.name }}</div>
                                    <span v-if="program.is_static" class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                        Estático
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ program.route || '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    <span
                                        v-for="role in program.roles"
                                        :key="role.id"
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800"
                                    >
                                        {{ role.name }}
                                    </span>
                                    <span v-if="!program.roles || program.roles.length === 0" class="text-xs text-gray-400">
                                        Sin roles
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    :class="[
                                        'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                        program.is_active
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-red-100 text-red-800'
                                    ]"
                                >
                                    {{ program.is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end space-x-2">
                                    <button
                                        @click="openAssignRolesModal(program)"
                                        class="text-indigo-600 hover:text-indigo-900"
                                        title="Asignar roles"
                                    >
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    </button>
                                    <button
                                        @click="toggleStatus(program)"
                                        :class="[
                                            'hover:text-indigo-900',
                                            program.is_active ? 'text-yellow-600' : 'text-green-600'
                                        ]"
                                        :title="program.is_active ? 'Desactivar' : 'Activar'"
                                    >
                                        <svg v-if="program.is_active" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </button>
                                    <router-link
                                        :to="{ name: 'ProgramsEdit', params: { id: program.id } }"
                                        :class="[
                                            'hover:text-indigo-900',
                                            program.is_static ? 'text-gray-400 cursor-not-allowed' : 'text-indigo-600'
                                        ]"
                                        :title="program.is_static ? 'No editable' : 'Editar'"
                                        @click.prevent="program.is_static ? null : null"
                                    >
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </router-link>
                                    <button
                                        @click="confirmDelete(program)"
                                        :disabled="program.is_static"
                                        :class="[
                                            'hover:text-red-900',
                                            program.is_static ? 'text-gray-400 cursor-not-allowed' : 'text-red-600'
                                        ]"
                                        :title="program.is_static ? 'No se puede eliminar' : 'Eliminar'"
                                    >
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="programs.data.length === 0">
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                                No hay programas registrados
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Paginación -->
                <div v-if="programs.data && programs.data.length > 0" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    <div class="flex-1 flex justify-between sm:hidden">
                        <button
                            @click="changePage(programs.current_page - 1)"
                            :disabled="programs.current_page === 1"
                            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
                        >
                            Anterior
                        </button>
                        <button
                            @click="changePage(programs.current_page + 1)"
                            :disabled="programs.current_page === programs.last_page"
                            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
                        >
                            Siguiente
                        </button>
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Mostrando
                                <span class="font-medium">{{ programs.from }}</span>
                                a
                                <span class="font-medium">{{ programs.to }}</span>
                                de
                                <span class="font-medium">{{ programs.total }}</span>
                                resultados
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                <button
                                    @click="changePage(programs.current_page - 1)"
                                    :disabled="programs.current_page === 1"
                                    class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
                                >
                                    Anterior
                                </button>
                                <button
                                    v-for="page in getPageNumbers()"
                                    :key="page"
                                    @click="changePage(page)"
                                    :class="[
                                        'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
                                        page === programs.current_page
                                            ? 'z-10 bg-indigo-50 border-indigo-500 text-indigo-600'
                                            : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
                                    ]"
                                >
                                    {{ page }}
                                </button>
                                <button
                                    @click="changePage(programs.current_page + 1)"
                                    :disabled="programs.current_page === programs.last_page"
                                    class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
                                >
                                    Siguiente
                                </button>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para asignar roles -->
        <AssignRolesModal
            :program="selectedProgram"
            :show="showAssignRolesModal"
            @close="closeAssignRolesModal"
            @saved="handleRolesAssigned"
        />
    </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import AppLayout from '../../layouts/AppLayout.vue';
import { programsService } from '../../api/programs';
import AssignRolesModal from './AssignRolesModal.vue';

const programs = ref({ data: [], current_page: 1, last_page: 1, from: 0, to: 0, total: 0 });
const loading = ref(false);
const error = ref(null);
const showAssignRolesModal = ref(false);
const selectedProgram = ref(null);

const loadPrograms = async (page = 1) => {
    loading.value = true;
    error.value = null;
    try {
        const response = await programsService.getAll({ page });
        if (response.success && response.data) {
            programs.value = response.data;
        }
    } catch (err) {
        error.value = err.response?.data?.message || 'Error al cargar programas';
        console.error('Error loading programs:', err);
    } finally {
        loading.value = false;
    }
};

const changePage = (page) => {
    if (page >= 1 && page <= programs.value.last_page) {
        loadPrograms(page);
    }
};

const getPageNumbers = () => {
    const pages = [];
    const total = programs.value.last_page;
    const current = programs.value.current_page;
    
    if (total <= 7) {
        for (let i = 1; i <= total; i++) {
            pages.push(i);
        }
    } else {
        if (current <= 3) {
            for (let i = 1; i <= 5; i++) pages.push(i);
            pages.push('...');
            pages.push(total);
        } else if (current >= total - 2) {
            pages.push(1);
            pages.push('...');
            for (let i = total - 4; i <= total; i++) pages.push(i);
        } else {
            pages.push(1);
            pages.push('...');
            for (let i = current - 1; i <= current + 1; i++) pages.push(i);
            pages.push('...');
            pages.push(total);
        }
    }
    
    return pages.filter(p => p !== '...' || pages.indexOf(p) !== pages.lastIndexOf(p));
};

const openAssignRolesModal = (program) => {
    selectedProgram.value = program;
    showAssignRolesModal.value = true;
};

const closeAssignRolesModal = () => {
    showAssignRolesModal.value = false;
    selectedProgram.value = null;
};

const handleRolesAssigned = () => {
    loadPrograms(programs.value.current_page);
    closeAssignRolesModal();
};

const toggleStatus = async (program) => {
    try {
        if (program.is_active) {
            await programsService.deactivate(program.id);
        } else {
            await programsService.activate(program.id);
        }
        loadPrograms(programs.value.current_page);
    } catch (err) {
        alert(err.response?.data?.message || 'Error al cambiar estado');
    }
};

const confirmDelete = async (program) => {
    if (program.is_static) {
        alert('No se puede eliminar un programa estático');
        return;
    }
    
    if (confirm(`¿Estás seguro de eliminar el programa ${program.name}?`)) {
        try {
            await programsService.delete(program.id);
            loadPrograms(programs.value.current_page);
        } catch (err) {
            alert(err.response?.data?.message || 'Error al eliminar programa');
        }
    }
};

onMounted(() => {
    loadPrograms();
});
</script>
