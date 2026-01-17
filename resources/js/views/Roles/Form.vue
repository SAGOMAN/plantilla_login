<template>
    <AppLayout>
        <div>
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">
                    {{ isEdit ? 'Editar Rol' : 'Nuevo Rol' }}
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    {{ isEdit ? 'Modifica la información del rol' : 'Completa los datos para crear un nuevo rol' }}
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
                                class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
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

                        <div>
                            <label class="flex items-center">
                                <input
                                    type="checkbox"
                                    v-model="form.is_active"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                />
                                <span class="ml-2 text-sm text-gray-700">Activo</span>
                            </label>
                        </div>
                    </div>

                    <div v-if="error" class="mt-4 p-3 bg-red-50 border border-red-200 rounded-md">
                        <p class="text-sm text-red-600">{{ error }}</p>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <router-link
                            :to="{ name: 'RolesIndex' }"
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
import { rolesService } from '../../api/roles';

const router = useRouter();
const route = useRoute();

const isEdit = computed(() => !!route.params.id);

const form = ref({
    name: '',
    description: '',
    is_active: true
});

const errors = ref({});
const error = ref(null);
const saving = ref(false);

const loadRole = async () => {
    if (!isEdit.value) return;
    
    try {
        const response = await rolesService.getById(route.params.id);
        if (response.success && response.data) {
            form.value = {
                name: response.data.name || '',
                description: response.data.description || '',
                is_active: response.data.is_active !== undefined ? response.data.is_active : true
            };
        }
    } catch (err) {
        error.value = err.response?.data?.message || 'Error al cargar rol';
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
            is_active: form.value.is_active
        };

        if (isEdit.value) {
            await rolesService.update(route.params.id, data);
        } else {
            await rolesService.create(data);
        }

        router.push({ name: 'RolesIndex' });
    } catch (err) {
        if (err.response?.data?.errors) {
            errors.value = err.response.data.errors;
        } else {
            error.value = err.response?.data?.message || 'Error al guardar rol';
        }
    } finally {
        saving.value = false;
    }
};

onMounted(() => {
    if (isEdit.value) {
        loadRole();
    }
});
</script>
