<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    category: Object
})
</script>

<template>
    <AppLayout :title="`Detalle de ${category.category_name}`">

        <!-- ENCABEZADO -->
        <template #header>
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold">
                    Detalles de: {{ category.category_name }}
                </h1>

                <Link
                    :href="route('categories.index')"
                    class="bg-gray-700 text-white px-4 py-2 rounded"
                >
                    Volver
                </Link>
            </div>
        </template>

        <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- DATOS PRINCIPALES -->
            <div class="bg-white p-6 shadow rounded mb-6">
                <h2 class="text-xl font-semibold mb-4">Información de la categoría</h2>

                <p><strong>ID:</strong> {{ category.id_category }}</p>
                <p><strong>Nombre:</strong> {{ category.category_name }}</p>
                <p>
                    <strong>Estado:</strong>
                    <span :class="category.category_status ? 'text-green-600' : 'text-red-600'">
                        {{ category.category_status ? 'Activo' : 'Inactivo' }}
                    </span>
                </p>
                <p><strong>Orden:</strong> {{ category.category_order }}</p>
                <p><strong>Descripción:</strong> {{ category.category_description }}</p>
            </div>

            <!-- LISTADO DE TELÉFONOS -->
            <div class="bg-white p-6 shadow rounded">
                <h2 class="text-xl font-semibold mb-4">Teléfonos asociados</h2>

                <template v-if="category.phones.length > 0">
                    <table class="min-w-full border">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="px-4 py-2 border text-left">ID</th>
                                <th class="px-4 py-2 border text-left">Marca</th>
                                <th class="px-4 py-2 border text-left">Modelo</th>
                                <th class="px-4 py-2 border text-left">Precio</th>
                                <th class="px-4 py-2 border text-left">Pantalla</th>
                                <th class="px-4 py-2 border text-left">Smartphone</th>
                                <th class="px-4 py-2 border text-left">Código barras</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="phone in category.phones"
                                :key="phone.id_phone"
                                class="border-b"
                            >
                                <td class="px-4 py-2 border">{{ phone.id_phone }}</td>
                                <td class="px-4 py-2 border">{{ phone.phone_brand }}</td>
                                <td class="px-4 py-2 border">{{ phone.phone_model }}</td>
                                <td class="px-4 py-2 border">${{ phone.phone_price }}</td>
                                <td class="px-4 py-2 border">{{ phone.phone_display_size }}"</td>
                                <td class="px-4 py-2 border">
                                    <span :class="phone.phone_is_smartphone ? 'text-green-600' : 'text-red-600'">
    {{ phone.phone_is_smartphone ? 'Sí' : 'No' }}
</span>

                                </td>
                                <td class="px-4 py-2 border">{{ phone.barcode }}</td>
                            </tr>
                        </tbody>
                    </table>
                </template>

                <p v-else class="text-gray-500">
                    Esta categoría aún no tiene teléfonos registrados.
                </p>
            </div>

        </div>
    </AppLayout>
</template>
