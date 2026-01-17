<template>
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo y título -->
                <div class="flex items-center">
                    <button
                        @click="$emit('toggle-sidebar')"
                        class="p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 lg:hidden"
                    >
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="ml-2 lg:ml-0 text-xl font-semibold text-gray-900">
                        {{ appName }}
                    </h1>
                </div>

                <!-- Menú de usuario -->
                <div class="flex items-center space-x-4">
                    <!-- Información del usuario -->
                    <div class="hidden sm:flex items-center space-x-3">
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">{{ user?.name }}</p>
                            <p class="text-xs text-gray-500">{{ user?.email }}</p>
                        </div>
                        <!-- Avatar -->
                        <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center">
                            <span class="text-white font-medium text-sm">
                                {{ userInitials }}
                            </span>
                        </div>
                    </div>

                    <!-- Botón de logout -->
                    <button
                        @click="handleLogout"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                    >
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Cerrar Sesión
                    </button>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { computed } from 'vue';
import { useRouter } from 'vue-router';
import { authService } from '../api/auth';

defineProps({
    appName: {
        type: String,
        default: 'Sistema QR'
    }
});

const emit = defineEmits(['toggle-sidebar']);

const router = useRouter();
const user = computed(() => authService.getUser());

const userInitials = computed(() => {
    if (!user.value?.name) return 'U';
    const names = user.value.name.split(' ');
    if (names.length >= 2) {
        return (names[0][0] + names[1][0]).toUpperCase();
    }
    return user.value.name.substring(0, 2).toUpperCase();
});

const handleLogout = async () => {
    try {
        await authService.logout();
        router.push({ name: 'Login' });
    } catch (error) {
        console.error('Error al cerrar sesión:', error);
        router.push({ name: 'Login' });
    }
};
</script>
