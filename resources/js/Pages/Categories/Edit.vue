<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { reactive } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

const props = defineProps({
    category: Object,
});

const errors = usePage().props.errors;

// Formulario poblado con los datos actuales
const form = reactive({
    category_name: props.category.category_name,
    category_description: props.category.category_description,
    category_status: props.category.category_status,
    category_order: props.category.category_order,
});

// ACTUALIZAR
function update() {
    router.put(route("categories.update", props.category.id_category), form, {
        onSuccess: () => alert("Categoría actualizada correctamente."),
    });
}
</script>

<template>
    <AppLayout title="Editar Categoría">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">Editar Categoría</h2>
        </template>

        <div class="py-6 max-w-3xl mx-auto bg-white p-6 rounded shadow">

            <form @submit.prevent="update">

                <label>Nombre</label>
                <input v-model="form.category_name" class="border p-2 w-full" />
                <div v-if="errors.category_name" class="text-red-600 text-sm">
                    {{ errors.category_name[0] }}
                </div>

                <label class="mt-4 block">Descripción</label>
                <textarea v-model="form.category_description" class="border p-2 w-full"></textarea>

                <label class="mt-4 block">Estado</label>
                <input type="checkbox" v-model="form.category_status" /> Activa

                <label class="mt-4 block">Orden</label>
                <input v-model="form.category_order" type="number" class="border p-2 w-full" />

                <button
                    type="submit"
                    class="mt-4 bg-blue-600 text-white px-4 py-2 rounded"
                >
                    Guardar Cambios
                </button>

            </form>

        </div>

    </AppLayout>
</template>
