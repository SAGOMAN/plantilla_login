<template>
    <Teleport to="body">
        <Transition name="modal">
            <div
                v-if="show"
                class="fixed inset-0 z-50 overflow-y-auto"
                aria-labelledby="modal-title"
                role="dialog"
                aria-modal="true"
            >
                <!-- Overlay -->
                <div
                    class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                    @click="$emit('close')"
                ></div>

                <!-- Modal Container -->
                <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:p-0">
                    <!-- Modal Content -->
                    <div class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                                        Asignar Programas a {{ role?.name }}
                                    </h3>

                                    <div v-if="loadingPrograms" class="text-center py-4">
                                        <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-indigo-600"></div>
                                        <p class="mt-2 text-sm text-gray-500">Cargando programas...</p>
                                    </div>

                                    <div v-else class="space-y-3 max-h-96 overflow-y-auto">
                                        <div
                                            v-for="program in availablePrograms"
                                            :key="program.id"
                                            class="flex items-center"
                                        >
                                            <input
                                                :id="`program-${program.id}`"
                                                v-model="selectedPrograms"
                                                :value="program.id"
                                                type="checkbox"
                                                :disabled="program.is_static"
                                                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded disabled:opacity-50"
                                            />
                                            <label
                                                :for="`program-${program.id}`"
                                                :class="[
                                                    'ml-3 text-sm cursor-pointer',
                                                    program.is_static ? 'text-gray-400' : 'text-gray-700'
                                                ]"
                                            >
                                                {{ program.name }}
                                                <span v-if="program.is_static" class="text-xs text-gray-400">(Estático)</span>
                                                <span v-if="program.description" class="text-gray-500 text-xs block">
                                                    {{ program.description }}
                                                </span>
                                            </label>
                                        </div>

                                        <p v-if="availablePrograms.length === 0" class="text-sm text-gray-500">
                                            No hay programas disponibles
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button
                                type="button"
                                @click="savePrograms"
                                :disabled="saving"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
                            >
                                <span v-if="saving">Guardando...</span>
                                <span v-else>Guardar</span>
                            </button>
                            <button
                                type="button"
                                @click="$emit('close')"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                            >
                                Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { ref, watch } from 'vue';
import { rolesService } from '../../api/roles';
import { programsService } from '../../api/programs';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    role: {
        type: Object,
        default: null
    }
});

const emit = defineEmits(['close', 'saved']);

const availablePrograms = ref([]);
const selectedPrograms = ref([]);
const loadingPrograms = ref(false);
const saving = ref(false);

const loadPrograms = async () => {
    loadingPrograms.value = true;
    try {
        const response = await programsService.getList();
        if (response.success && response.data) {
            availablePrograms.value = response.data;
        }
    } catch (err) {
        console.error('Error loading programs:', err);
        alert('Error al cargar los programas');
    } finally {
        loadingPrograms.value = false;
    }
};

const loadRolePrograms = async () => {
    if (!props.role) return;
    
    try {
        const response = await programsService.getByRole(props.role.id);
        if (response.success && response.data) {
            selectedPrograms.value = response.data.map(p => p.id);
        }
    } catch (err) {
        console.error('Error loading role programs:', err);
    }
};

const savePrograms = async () => {
    if (!props.role) return;
    
    saving.value = true;
    try {
        // Obtener todos los programas actuales con este rol
        const allPrograms = await programsService.getList();
        if (!allPrograms.success || !allPrograms.data) {
            throw new Error('Error al obtener programas');
        }

        // Para cada programa, verificar si debe tener el rol
        for (const program of allPrograms.data) {
            const shouldHaveRole = selectedPrograms.value.includes(program.id);
            
            // Obtener roles del programa
            const programRolesResponse = await programsService.getRoles(program.id);
            const hasRole = programRolesResponse.success && programRolesResponse.data
                ? programRolesResponse.data.some(r => r.slug === props.role.slug)
                : false;
            
            // Asignar o remover según corresponda
            if (shouldHaveRole && !hasRole) {
                await programsService.assignRole(program.id, props.role.slug);
            } else if (!shouldHaveRole && hasRole) {
                await programsService.removeRole(program.id, props.role.slug);
            }
        }
        
        emit('saved');
    } catch (err) {
        console.error('Error saving programs:', err);
        alert(err.response?.data?.message || err.message || 'Error al guardar programas');
    } finally {
        saving.value = false;
    }
};

watch(() => props.show, (newVal) => {
    if (newVal) {
        loadPrograms();
        loadRolePrograms();
    } else {
        selectedPrograms.value = [];
    }
});
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}
</style>
