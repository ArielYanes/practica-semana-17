<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    categorias: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    nombre: '',
    autor: '',
    editorial: '',
    edicion: '',
    fecha_lanzamiento: '',
    categoria_id: '',
    imagen_portada: null,
});

const imagePreview = ref(null);

const handleImageUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.imagen_portada = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const submitForm = () => {
    form.post(route('libros.store'), {
        preserveScroll: true,
        onSuccess: () => {
            // Se maneja el éxito desde el controlador con la redirección
        },
    });
};
</script>

<template>
    <Head title="Registrar Libro" />

    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-8 border-t-4 border-indigo-500">
                
                <div class="flex justify-between items-center mb-8 pb-4 border-b border-gray-200 dark:border-gray-700">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Registrar Nuevo Libro</h1>
                    <Link
                        :href="route('libros.index')"
                        class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 font-semibold"
                    >
                        &larr; Volver al catálogo
                    </Link>
                </div>

                <form @submit.prevent="submitForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nombre del libro -->
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre del Libro</label>
                            <input type="text" id="nombre" v-model="form.nombre" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm"
                                placeholder="Ej: Cien años de soledad"
                            >
                            <div v-if="form.errors.nombre" class="text-red-500 text-xs mt-1">{{ form.errors.nombre }}</div>
                        </div>

                        <!-- Autor -->
                        <div>
                            <label for="autor" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Autor</label>
                            <input type="text" id="autor" v-model="form.autor" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm"
                                placeholder="Ej: Gabriel García Márquez"
                            >
                            <div v-if="form.errors.autor" class="text-red-500 text-xs mt-1">{{ form.errors.autor }}</div>
                        </div>

                        <!-- Editorial -->
                        <div>
                            <label for="editorial" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Editorial</label>
                            <input type="text" id="editorial" v-model="form.editorial" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm"
                                placeholder="Ej: Editorial Sudamericana"
                            >
                            <div v-if="form.errors.editorial" class="text-red-500 text-xs mt-1">{{ form.errors.editorial }}</div>
                        </div>

                        <!-- Edición -->
                        <div>
                            <label for="edicion" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Edición</label>
                            <input type="text" id="edicion" v-model="form.edicion" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm"
                                placeholder="Ej: 1ra Edición"
                            >
                            <div v-if="form.errors.edicion" class="text-red-500 text-xs mt-1">{{ form.errors.edicion }}</div>
                        </div>

                        <!-- Fecha Lanzamiento -->
                        <div>
                            <label for="fecha_lanzamiento" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha de Lanzamiento</label>
                            <input type="date" id="fecha_lanzamiento" v-model="form.fecha_lanzamiento" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm"
                            >
                            <div v-if="form.errors.fecha_lanzamiento" class="text-red-500 text-xs mt-1">{{ form.errors.fecha_lanzamiento }}</div>
                        </div>

                        <!-- Categoría (Select) -->
                        <div>
                            <label for="categoria_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Categoría</label>
                            <select id="categoria_id" v-model="form.categoria_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm"
                            >
                                <option value="" disabled>Seleccione una categoría</option>
                                <option v-for="categoria in categorias" :key="categoria.id" :value="categoria.id">
                                    {{ categoria.nombre }}
                                </option>
                            </select>
                            <div v-if="form.errors.categoria_id" class="text-red-500 text-xs mt-1">{{ form.errors.categoria_id }}</div>
                        </div>
                    </div>

                    <!-- Imagen de Portada -->
                    <div class="mt-6 border-t pt-6 border-gray-200 dark:border-gray-700">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Imagen de Portada</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-md bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                            <div class="space-y-1 text-center">
                                <div v-if="imagePreview" class="mb-4">
                                    <img :src="imagePreview" alt="Vista previa" class="mx-auto h-48 w-auto object-cover rounded shadow-sm">
                                </div>
                                <svg v-else class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 dark:text-gray-300 justify-center">
                                    <label for="imagen_portada" class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500 p-1">
                                        <span>Seleccionar un archivo</span>
                                        <input id="imagen_portada" name="imagen_portada" type="file" class="sr-only" @change="handleImageUpload" accept="image/*" required>
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF hasta 2MB</p>
                            </div>
                        </div>
                        <div v-if="form.errors.imagen_portada" class="text-red-500 text-xs mt-1">{{ form.errors.imagen_portada }}</div>
                    </div>

                    <div class="mt-8 pt-5 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                        <button type="submit" :disabled="form.processing"
                            class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 transition ease-in-out duration-150"
                        >
                            {{ form.processing ? 'Registrando...' : 'Guardar Libro' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
