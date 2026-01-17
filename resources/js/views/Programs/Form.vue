<template>
    <AppLayout>
        <div>
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">
                    {{ isEdit ? 'Editar Programa' : 'Nuevo Programa' }}
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    {{ isEdit ? 'Modifica la información del programa' : 'Completa los datos para crear un nuevo programa' }}
                </p>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <form @submit.prevent="handleSubmit" class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">
                                Nombre <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                v-model="form.name"
                                required
                                :disabled="isEdit && program?.is_static"
                                class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md disabled:bg-gray-100"
                            />
                            <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">
                                Descripción
                            </label>
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="3"
                                class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            ></textarea>
                            <p v-if="errors.description" class="mt-1 text-sm text-red-600">{{ errors.description }}</p>
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label for="icon" class="block text-sm font-medium text-gray-700">
                                    Icono
                                </label>
                                <input
                                    type="text"
                                    id="icon"
                                    v-model="form.icon"
                                    class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                />
                                <p v-if="errors.icon" class="mt-1 text-sm text-red-600">{{ errors.icon }}</p>
                            </div>

                            <div>
                                <label for="route" class="block text-sm font-medium text-gray-700">
                                    Ruta
                                </label>
                                <input
                                    type="text"
                                    id="route"
                                    v-model="form.route"
                                    class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                />
                                <p v-if="errors.route" class="mt-1 text-sm text-red-600">{{ errors.route }}</p>
                            </div>
                        </div>

                        <div>
                            <label for="order" class="block text-sm font-medium text-gray-700">
                                Orden
                            </label>
                            <input
                                type="number"
                                id="order"
                                v-model.number="form.order"
                                min="0"
                                class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            />
                            <p v-if="errors.order" class="mt-1 text-sm text-red-600">{{ errors.order }}</p>
                        </div>

                        <div class="flex items-center space-x-4">
                            <label class="flex items-center">
                                <input
                                    type="checkbox"
                                    v-model="form.is_active"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                />
                                <span class="ml-2 text-sm text-gray-700">Activo</span>
                            </label>
                            <label v-if="!isEdit" class="flex items-center">
                                <input
                                    type="checkbox"
                                    v-model="form.is_static"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                />
                                <span class="ml-2 text-sm text-gray-700">Estático</span>
                            </label>
                        </div>
                    </div>

                    <div v-if="error" class="mt-4 p-3 bg-red-50 border border-red-200 rounded-md">
                        <p class="text-sm text-red-600">{{ error }}</p>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <router-link
                            :to="{ name: 'ProgramsIndex' }"
                            class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            Cancelar
                        </router-link>
                        <button
                            type="submit"
                            :disabled="saving"
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
                        >
                            <span v-if="saving">Guardando...</span>
                            <span v-else>{{ isEdit ? 'Actualizar' : 'Crear' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import AppLayout from '../../layouts/AppLayout.vue';
import { programsService } from '../../api/programs';

const router = useRouter();
const route = useRoute();

const isEdit = computed(() => !!route.params.id);

const form = ref({
    name: '',
    description: '',
    icon: '',
    route: '',
    order: 0,
    is_active: true,
    is_static: false
});

const program = ref(null);
const errors = ref({});
const error = ref(null);
const saving = ref(false);

const loadProgram = async () => {
    if (!isEdit.value) return;
    
    try {
        const response = await programsService.getById(route.params.id);
        if (response.success && response.data) {
            program.value = response.data;
            form.value = {
                name: response.data.name || '',
                description: response.data.description || '',
                icon: response.data.icon || '',
                route: response.data.route || '',
                order: response.data.order || 0,
                is_active: response.data.is_active !== undefined ? response.data.is_active : true,
                is_static: response.data.is_static || false
            };
        }
    } catch (err) {
        error.value = err.response?.data?.message || 'Error al cargar programa';
    }
};

const handleSubmit = async () => {
    errors.value = {};
    error.value = null;
    saving.value = true;

    try {
        // Preparar datos sin slug (el backend lo generará automáticamente)
        const data = {
            name: form.value.name,
            description: form.value.description,
            icon: form.value.icon,
            route: form.value.route,
            order: form.value.order,
            is_active: form.value.is_active,
            is_static: form.value.is_static
        };

        if (isEdit.value) {
            await programsService.update(route.params.id, data);
        } else {
            await programsService.create(data);
        }

        router.push({ name: 'ProgramsIndex' });
    } catch (err) {
        if (err.response?.data?.errors) {
            errors.value = err.response.data.errors;
        } else {
            error.value = err.response?.data?.message || 'Error al guardar programa';
        }
    } finally {
        saving.value = false;
    }
};

onMounted(() => {
    if (isEdit.value) {
        loadProgram();
    }
});
</script>
