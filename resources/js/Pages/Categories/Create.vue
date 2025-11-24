<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';

// Campos del formulario (frontend)
const form = ref({
    category_name: '',
    category_status: true,
    category_order: '',
    category_description: '',
});

// Errores devueltos por backend (422)
const errors = ref({});

// Mensaje de éxito
const success = ref(null);

/*
    🔵 VALIDACIÓN EN FRONTEND (REQUERIDA POR EL PARCIAL)
    - Mínimo 3 caracteres
    - Campo requerido
*/
function validateFrontend() {
    errors.value = {};

    if (!form.value.category_name || form.value.category_name.length < 3) {
        errors.value.category_name = 'El nombre debe tener mínimo 3 caracteres.';
    }

    if (!form.value.category_order) {
        errors.value.category_order = 'El orden es obligatorio.';
    }

    return Object.keys(errors.value).length === 0;
}

// 🔵 FUNCIÓN PARA ENVIAR FORMULARIO AL BACKEND
function submit() {
    // 1. Validamos frontend
    if (!validateFrontend()) return;

    // 2. Enviamos datos al backend usando Inertia
    router.post(route('categories.store'), form.value, {
        onSuccess: () => {
            success.value = "Categoría creada correctamente";

            // Limpiar formulario
            form.value = {
                category_name: '',
                category_status: true,
                category_order: '',
                category_description: '',
            };
        },
        onError: (backendErrors) => {
            // Errores devueltos por StoreCategoryRequest
            errors.value = backendErrors;
        }
    });
}
</script>

<template>
    <AppLayout title="Crear Categoría">
        <template #header>
            <div class="flex justify-between">
                <h2 class="font-semibold text-xl text-gray-800">Crear Categoría</h2>
                <Link :href="route('categories.index')" class="text-blue-600">Volver</Link>
            </div>
        </template>

        <div class="max-w-3xl mx-auto bg-white shadow p-6 rounded">

            <!-- MENSAJE DE ÉXITO -->
            <div v-if="success"
                class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ success }}
            </div>

            <!-- FORMULARIO -->
            <div class="space-y-4">

                <!-- Nombre -->
                <div>
                    <label class="block text-sm">Nombre *</label>
                    <input
                        v-model="form.category_name"
                        type="text"
                        class="w-full border rounded px-3 py-2"
                    >
                    <p v-if="errors.category_name" class="text-red-600 text-sm">
                        {{ errors.category_name }}
                    </p>
                </div>

                <!-- Estado -->
                <div>
                    <label class="block text-sm">Estado *</label>
                    <select
                        v-model="form.category_status"
                        class="w-full border rounded px-3 py-2"
                    >
                        <option :value="true">Activo</option>
                        <option :value="false">Inactivo</option>
                    </select>
                </div>

                <!-- Orden -->
                <div>
                    <label class="block text-sm">Orden *</label>
                    <input
                        type="number"
                        v-model="form.category_order"
                        class="w-full border rounded px-3 py-2"
                    >
                    <p v-if="errors.category_order" class="text-red-600 text-sm">
                        {{ errors.category_order }}
                    </p>
                </div>

                <!-- Descripción -->
                <div>
                    <label class="block text-sm">Descripción</label>
                    <textarea
                        v-model="form.category_description"
                        class="w-full border rounded px-3 py-2"
                    ></textarea>
                </div>

                <!-- Botón -->
                <div class="mt-4">
                    <button
                        @click="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded"
                    >
                        Guardar Categoría
                    </button>
                </div>

            </div>

        </div>
    </AppLayout>
</template>
