<template>
    <AppLayout>
        <div>
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">
                    {{ isEdit ? 'Editar Usuario' : 'Nuevo Usuario' }}
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    {{ isEdit ? 'Modifica la información del usuario' : 'Completa los datos para crear un nuevo usuario' }}
                </p>
            </div>

            <!-- Formulario -->
            <div class="bg-white shadow sm:rounded-lg">
                <form @submit.prevent="handleSubmit" class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Nombre -->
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

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                v-model="form.email"
                                required
                                class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            />
                            <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</p>
                        </div>

                        <!-- Contraseña -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                Contraseña 
                            </label>
                            <span v-if="!isEdit" class="text-red-500">*</span>
                            <input
                                type="password"
                                id="password"
                                v-model="form.password"
                                :required="!isEdit"
                                class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            />
                            <p v-if="isEdit" class="mt-1 text-xs text-gray-500">Dejar en blanco para mantener la contraseña actual</p>
                            <p v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password }}</p>
                        </div>

                        <!-- Confirmar Contraseña -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                                Confirmar Contraseña 
                            </label>
                            <span v-if="!isEdit" class="text-red-500">*</span>
                            <input
                                type="password"
                                id="password_confirmation"
                                v-model="form.password_confirmation"
                                :required="!isEdit"
                                class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            />
                            <p v-if="errors.password_confirmation" class="mt-1 text-sm text-red-600">{{ errors.password_confirmation }}</p>
                        </div>
                    </div>

                    <!-- Errores generales -->
                    <div v-if="error" class="mt-4 p-3 bg-red-50 border border-red-200 rounded-md">
                        <p class="text-sm text-red-600">{{ error }}</p>
                    </div>

                    <!-- Botones -->
                    <div class="mt-6 flex justify-end space-x-3">
                        <router-link
                            :to="{ name: 'UsersIndex' }"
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
import { usersService } from '../../api/users';

const router = useRouter();
const route = useRoute();

const isEdit = computed(() => !!route.params.id);

const form = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
});

const errors = ref({});
const error = ref(null);
const saving = ref(false);

const loadUser = async () => {
    if (!isEdit.value) return;
    
    try {
        const response = await usersService.getById(route.params.id);
        if (response.success && response.data) {
            form.value = {
                name: response.data.name || '',
                email: response.data.email || '',
                password: '',
                password_confirmation: ''
            };
        }
    } catch (err) {
        error.value = err.response?.data?.message || 'Error al cargar usuario';
    }
};

const handleSubmit = async () => {
    errors.value = {};
    error.value = null;
    saving.value = true;

    try {
        const data = {
            name: form.value.name,
            email: form.value.email
        };

        if (form.value.password) {
            data.password = form.value.password;
            data.password_confirmation = form.value.password_confirmation;
        }

        if (isEdit.value) {
            await usersService.update(route.params.id, data);
        } else {
            await usersService.create(data);
        }

        router.push({ name: 'UsersIndex' });
    } catch (err) {
        if (err.response?.data?.errors) {
            errors.value = err.response.data.errors;
        } else {
            error.value = err.response?.data?.message || 'Error al guardar usuario';
        }
    } finally {
        saving.value = false;
    }
};

onMounted(() => {
    if (isEdit.value) {
        loadUser();
    }
});
</script>
