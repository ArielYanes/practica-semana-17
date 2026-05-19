<script setup>
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';

defineProps({
    libros: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <Head title="Catálogo de Libros" />

    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Inventario de Librería</h1>
                    <Link
                        :href="route('libros.create')"
                        class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    >
                        Registrar Nuevo Libro
                    </Link>
                </div>

                <div v-if="libros.length === 0" class="text-center py-12 text-gray-500 dark:text-gray-400">
                    No hay libros registrados aún en el inventario.
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="libro in libros" :key="libro.id" class="bg-gray-50 dark:bg-gray-700 rounded-lg overflow-hidden shadow-md transition-transform duration-300 hover:scale-105">
                        <div class="h-64 overflow-hidden relative">
                            <img v-if="libro.imagen_portada" :src="'/storage/' + libro.imagen_portada" :alt="libro.nombre" class="w-full h-full object-cover">
                            <div v-else class="w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-600 text-gray-400">
                                Sin portada
                            </div>
                            <div class="absolute top-0 right-0 bg-indigo-600 text-white px-3 py-1 m-2 rounded-full text-xs font-bold">
                                {{ libro.categoria.nombre }}
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ libro.nombre }}</h3>
                            <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">Por <span class="font-semibold">{{ libro.autor }}</span></p>
                            
                            <div class="border-t border-gray-200 dark:border-gray-600 pt-4 mt-4 grid grid-cols-2 gap-2 text-sm text-gray-500 dark:text-gray-400">
                                <div>
                                    <span class="block font-semibold text-gray-700 dark:text-gray-300">Editorial:</span>
                                    {{ libro.editorial }}
                                </div>
                                <div>
                                    <span class="block font-semibold text-gray-700 dark:text-gray-300">Edición:</span>
                                    {{ libro.edicion }}
                                </div>
                                <div class="col-span-2 mt-2">
                                    <span class="block font-semibold text-gray-700 dark:text-gray-300">Fecha Lanzamiento:</span>
                                    {{ new Date(libro.fecha_lanzamiento).toLocaleDateString() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
