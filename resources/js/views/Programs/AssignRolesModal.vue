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
                                        Asignar Roles a {{ program?.name }}
                                    </h3>

                                    <div v-if="loadingRoles" class="text-center py-4">
                                        <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-indigo-600"></div>
                                        <p class="mt-2 text-sm text-gray-500">Cargando roles...</p>
                                    </div>

                                    <div v-else class="space-y-3 max-h-96 overflow-y-auto">
                                        <div
                                            v-for="role in availableRoles"
                                            :key="role.id"
                                            class="flex items-center"
                                        >
                                            <input
                                                :id="`role-${role.id}`"
                                                v-model="selectedRoles"
                                                :value="role.slug"
                                                type="checkbox"
                                                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                            />
                                            <label
                                                :for="`role-${role.id}`"
                                                class="ml-3 text-sm text-gray-700 cursor-pointer"
                                            >
                                                {{ role.name }}
                                                <span v-if="role.description" class="text-gray-500 text-xs block">
                                                    {{ role.description }}
                                                </span>
                                            </label>
                                        </div>

                                        <p v-if="availableRoles.length === 0" class="text-sm text-gray-500">
                                            No hay roles disponibles
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button
                                type="button"
                                @click="saveRoles"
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
import { programsService } from '../../api/programs';
import { rolesService } from '../../api/roles';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    program: {
        type: Object,
        default: null
    }
});

const emit = defineEmits(['close', 'saved']);

const availableRoles = ref([]);
const selectedRoles = ref([]);
const loadingRoles = ref(false);
const saving = ref(false);

const loadRoles = async () => {
    loadingRoles.value = true;
    try {
        const response = await rolesService.getList();
        if (response.success && response.data) {
            availableRoles.value = response.data;
        }
    } catch (err) {
        console.error('Error loading roles:', err);
        alert('Error al cargar los roles');
    } finally {
        loadingRoles.value = false;
    }
};

const loadProgramRoles = async () => {
    if (!props.program) return;
    
    try {
        const response = await programsService.getRoles(props.program.id);
        if (response.success && response.data) {
            selectedRoles.value = response.data.map(r => r.slug);
        }
    } catch (err) {
        console.error('Error loading program roles:', err);
    }
};

const saveRoles = async () => {
    if (!props.program) return;
    
    saving.value = true;
    try {
        await programsService.syncRoles(props.program.id, selectedRoles.value);
        emit('saved');
    } catch (err) {
        alert(err.response?.data?.message || 'Error al guardar roles');
    } finally {
        saving.value = false;
    }
};

watch(() => props.show, (newVal) => {
    if (newVal) {
        loadRoles();
        loadProgramRoles();
    } else {
        selectedRoles.value = [];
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
