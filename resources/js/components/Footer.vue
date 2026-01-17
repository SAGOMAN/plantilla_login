<template>
    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex flex-col sm:flex-row justify-between items-center">
                <div class="text-sm text-gray-500">
                    © {{ currentYear }} {{ appName }}. Todos los derechos reservados.
                </div>
                <div class="mt-2 sm:mt-0 flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-gray-500">
                        <span class="sr-only">Soporte</span>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-2 0c0 .993-.241 1.929-.668 2.754l-1.524-1.525a3.997 3.997 0 00.092-2.229l1.562-1.562A7.996 7.996 0 0116 10zm-5.165 3.913l1.58 1.58A5.99 5.99 0 0110 16a5.964 5.964 0 01-1.516-.198l1.58-1.58a4.002 4.002 0 001.58.091zM4.755 4.979a7.996 7.996 0 011.562-1.562A7.996 7.996 0 0110 2c.993 0 1.929.241 2.754.668l-1.525 1.525a3.997 3.997 0 00-2.229.092L4.755 4.98zM2 10a7.995 7.995 0 01.668-2.754l1.525 1.525a3.997 3.997 0 00-.092 2.229l-1.562 1.562A7.996 7.996 0 012 10zm7.165 3.913a4.002 4.002 0 01-1.58-.091l-1.58 1.58A5.99 5.99 0 0010 16a5.964 5.964 0 001.516-.198l1.58-1.58z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-gray-500">
                        <span class="sr-only">Documentación</span>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { computed } from 'vue';

defineProps({
    appName: {
        type: String,
        default: 'Sistema QR'
    }
});

const currentYear = computed(() => new Date().getFullYear());
</script>
