<template>
    <div class="min-h-screen flex flex-col bg-gray-50">
        <!-- Header -->
        <Header :app-name="appName" @toggle-sidebar="toggleSidebar" />

        <div class="flex flex-1 overflow-hidden">
            <!-- Sidebar -->
            <Sidebar :is-open="sidebarOpen" @close="closeSidebar" />

            <!-- Contenido principal -->
            <main class="flex-1 overflow-y-auto focus:outline-none">
                <div class="py-6">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <slot></slot>
                    </div>
                </div>
            </main>
        </div>

        <!-- Footer -->
        <Footer :app-name="appName" />
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import Header from '../components/Header.vue';
import Footer from '../components/Footer.vue';
import Sidebar from '../components/Sidebar.vue';
import { authService } from '../api/auth';

defineProps({
    appName: {
        type: String,
        default: 'Sistema QR'
    }
});

const sidebarOpen = ref(false);

const toggleSidebar = () => {
    sidebarOpen.value = !sidebarOpen.value;
};

const closeSidebar = () => {
    sidebarOpen.value = false;
};

// Cargar programas al montar el layout si el usuario está autenticado
onMounted(async () => {
    if (authService.isAuthenticated()) {
        const programs = authService.getPrograms();
        // Si no hay programas en localStorage, cargarlos del servidor
        if (!programs || programs.length === 0) {
            try {
                await authService.getPrograms();
            } catch (error) {
                console.error('Error al cargar programas:', error);
            }
        }
    }
});
</script>
