<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    categories: Object,
    filters: Object,
});

// Buscador
const search = ref(props.filters.search ?? '');

// Enviar búsqueda al backend
function applySearch() {
    router.get(route('categories.index'), { search: search.value }, {
        preserveState: true,
        replace: true,
    });
}

// Eliminar categoría
function destroyCategory(id) {
    if (!confirm("¿Seguro que deseas eliminar esta categoría?")) return;

    router.delete(route('categories.destroy', id), {
        onSuccess: () => alert("Categoría eliminada correctamente")
    });
}
</script>

<template>
    <AppLayout title="Listado de Categorías">

        <!-- ENCABEZADO -->
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800">Listado de Categorías</h2>

                <Link
                    :href="route('categories.create')"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                >
                    Crear Categoría
                </Link>
            </div>
        </template>

        <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- BUSCADOR -->
            <div class="mb-4 flex gap-2">
                <input
                    v-model="search"
                    type="text"
                    placeholder="Buscar categoría..."
                    class="border rounded px-3 py-2 w-1/3"
                >

                <button
                    @click="applySearch"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
                >
                    Buscar
                </button>
            </div>

            <!-- TABLA -->
            <div class="bg-white shadow rounded p-4 overflow-auto">
                <table class="min-w-full text-left">
                    <thead>
                        <tr class="border-b bg-gray-100 text-gray-700">
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Nombre</th>
                            <th class="px-4 py-2">Estado</th>
                            <th class="px-4 py-2">Orden</th>
                            <th class="px-4 py-2">Descripción</th>
                            <th class="px-4 py-2"># Teléfonos</th>
                            <th class="px-4 py-2">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="cat in categories.data" :key="cat.id_category" class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ cat.id_category }}</td>
                            <td class="px-4 py-2">{{ cat.category_name }}</td>

                            <td class="px-4 py-2">
                                <span :class="cat.category_status ? 'text-green-600' : 'text-red-600'">
                                    {{ cat.category_status ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>

                            <td class="px-4 py-2">{{ cat.category_order }}</td>
                            <td class="px-4 py-2">{{ cat.category_description }}</td>

                            <td class="px-4 py-2 font-bold text-blue-700">
                                {{ cat.phones_count }}
                            </td>

                            <!-- ACCIONES -->
                            <td class="px-4 py-2 flex gap-3">

    <!-- VER -->
    <Link
        :href="route('categories.show', cat.id_category)"
        class="text-blue-600 hover:underline"
    >
        Ver
    </Link>

    <!-- EDITAR -->
    <Link
        :href="route('categories.edit', cat.id_category)"
        class="text-yellow-600 hover:underline"
    >
        Editar
    </Link>

    <!-- ELIMINAR -->
    <button
        @click="destroyCategory(cat.id_category)"
        class="text-red-600 hover:underline"
    >
        Eliminar
    </button>

</td>

                        </tr>
                    </tbody>
                </table>

                <!-- PAGINACIÓN -->
                <div class="mt-4 flex gap-1">
                    <Link
    v-for="link in categories.links"
    :key="link.label"
    :href="link.url ?? ''"
    :class="{
        'px-3 py-2 border rounded mr-1': true,
        'text-gray-400': link.url === null,
        'bg-blue-600 text-white': link.active
    }"
    v-html="link.label"
/>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
