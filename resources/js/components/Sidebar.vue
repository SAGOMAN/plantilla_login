<template>
    <!-- Overlay para móvil -->
    <div
        v-if="isOpen"
        @click="$emit('close')"
        class="fixed inset-0 bg-gray-600 bg-opacity-75 z-40 lg:hidden"
    ></div>

    <aside
        :class="[
            'fixed inset-y-0 left-0 z-50 bg-gray-900 transform transition-all duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0',
            isOpen ? 'translate-x-0' : '-translate-x-full',
            isCollapsed ? 'w-16 lg:w-16' : 'w-64 lg:w-64'
        ]"
    >
        <!-- Contenido del sidebar -->
        <div class="flex flex-col h-full">
            <!-- Logo/Header del sidebar -->
            <div class="flex items-center justify-between h-16 px-4 border-b border-gray-800">
                <h2 v-if="!isCollapsed" class="text-white text-lg font-semibold whitespace-nowrap">Menú</h2>
                <div class="flex items-center space-x-2">
                    <button
                        @click="toggleCollapse"
                        class="hidden lg:flex text-gray-400 hover:text-white transition-colors"
                        title="Contraer/Expandir menú"
                    >
                        <svg v-if="!isCollapsed" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                        </svg>
                        <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                        </svg>
                    </button>
                    <button
                        @click="$emit('close')"
                        class="lg:hidden text-gray-400 hover:text-white"
                    >
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Navegación -->
            <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto">
                <router-link
                    v-for="program in userPrograms"
                    :key="program.id"
                    :to="`/${program.slug}`"
                    @click="$emit('close')"
                    class="flex items-center px-3 py-3 text-sm font-medium rounded-lg transition-colors group relative"
                    :class="[
                        $route.path === `/${program.slug}` || $route.path.startsWith(`/${program.slug}/`)
                            ? 'bg-indigo-600 text-white'
                            : 'text-gray-300 hover:bg-gray-800 hover:text-white'
                    ]"
                    :title="isCollapsed ? program.name : ''"
                >
                    <svg class="h-5 w-5 flex-shrink-0" :class="isCollapsed ? '' : 'mr-3'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span v-if="!isCollapsed" class="whitespace-nowrap">{{ program.name }}</span>
                    
                    <!-- Tooltip cuando está colapsado -->
                    <div
                        v-if="isCollapsed"
                        class="absolute left-full ml-2 px-2 py-1 bg-gray-800 text-white text-xs rounded opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity whitespace-nowrap z-50"
                    >
                        {{ program.name }}
                    </div>
                </router-link>
            </nav>

            <!-- Información del usuario en el sidebar (móvil) -->
            <div class="lg:hidden px-4 py-4 border-t border-gray-800">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-medium text-sm">
                            {{ userInitials }}
                        </span>
                    </div>
                    <div v-if="!isCollapsed" class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ user?.name }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ user?.email }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Información del usuario en desktop (colapsado) -->
            <div v-if="isCollapsed" class="hidden lg:flex items-center justify-center px-2 py-4 border-t border-gray-800">
                <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center" :title="user?.name">
                    <span class="text-white font-medium text-sm">
                        {{ userInitials }}
                    </span>
                </div>
            </div>
            
            <!-- Información del usuario en desktop (expandido) -->
            <div v-else class="hidden lg:block px-4 py-4 border-t border-gray-800">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-medium text-sm">
                            {{ userInitials }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ user?.name }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ user?.email }}</p>
                    </div>
                </div>
            </div>
        </div>
    </aside>
</template>

<script setup>
import { computed, ref, onMounted, watch } from 'vue';
import { authService } from '../api/auth';

defineProps({
    isOpen: {
        type: Boolean,
        default: false
    }
});

defineEmits(['close']);

// Estado del sidebar (colapsado/expandido)
const isCollapsed = ref(false);

// Programas del usuario
const userPrograms = ref([]);

// Cargar estado del localStorage y programas
onMounted(() => {
    const savedState = localStorage.getItem('sidebarCollapsed');
    if (savedState !== null) {
        isCollapsed.value = savedState === 'true';
    }
    
    // Cargar programas del localStorage
    loadPrograms();
    
    // Intentar cargar programas del servidor si no hay en localStorage
    if (userPrograms.value.length === 0) {
        loadProgramsFromServer();
    }
});

// Cargar programas del localStorage
const loadPrograms = () => {
    const programs = authService.getPrograms();
    userPrograms.value = programs || [];
};

// Cargar programas del servidor
const loadProgramsFromServer = async () => {
    try {
        const programs = await authService.getPrograms();
        userPrograms.value = programs || [];
    } catch (error) {
        console.error('Error al cargar programas:', error);
    }
};

// Observar cambios en el localStorage (por si se actualiza desde otra pestaña)
watch(() => authService.getPrograms(), (newPrograms) => {
    userPrograms.value = newPrograms || [];
}, { deep: true });

// Toggle del estado colapsado
const toggleCollapse = () => {
    isCollapsed.value = !isCollapsed.value;
    localStorage.setItem('sidebarCollapsed', isCollapsed.value.toString());
};

const user = computed(() => authService.getUser());

const userInitials = computed(() => {
    if (!user.value?.name) return 'U';
    const names = user.value.name.split(' ');
    if (names.length >= 2) {
        return (names[0][0] + names[1][0]).toUpperCase();
    }
    return user.value.name.substring(0, 2).toUpperCase();
});
</script>
