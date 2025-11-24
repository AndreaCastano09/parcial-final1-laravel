<script setup>
import { reactive, ref } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  categories: Array
});

const page = usePage();
const backendErrors = ref({});

const form = reactive({
  phone_brand: '',
  phone_model: '',
  phone_price: '',
  phone_display_size: '',
  phone_is_smartphone: true,
  category_id: null,
  barcode: ''
});

function validateFrontend() {
  backendErrors.value = {};
  if (!form.phone_brand || form.phone_brand.length < 2) backendErrors.value.phone_brand = 'Marca requerida (mín 2 caracteres).';
  if (!form.phone_model || form.phone_model.length < 1) backendErrors.value.phone_model = 'Modelo requerido.';
  if (!form.phone_price || isNaN(parseFloat(form.phone_price))) backendErrors.value.phone_price = 'Precio válido requerido.';
  if (!form.phone_display_size || isNaN(parseInt(form.phone_display_size))) backendErrors.value.phone_display_size = 'Tamaño de pantalla válido requerido.';
  return Object.keys(backendErrors.value).length === 0;
}

function submit() {
  if (!validateFrontend()) return;

  router.post(route('phones.store'), form, {
    onSuccess: () => {
      // opcional: limpiar o redirigir
    },
    onError: (errors) => {
      backendErrors.value = errors;
    }
  });
}
</script>

<template>
  <AppLayout title="Crear Teléfono">
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800">Crear Teléfono</h2>
        <Link :href="route('phones.index')" class="text-blue-600">Volver</Link>
      </div>
    </template>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white p-6 rounded shadow">
        <div class="space-y-4">
          <div>
            <label class="block text-sm">Marca *</label>
            <input v-model="form.phone_brand" type="text" class="w-full border rounded px-3 py-2" />
            <div v-if="backendErrors.phone_brand" class="text-red-600 text-sm">{{ backendErrors.phone_brand }}</div>
          </div>

          <div>
            <label class="block text-sm">Modelo *</label>
            <input v-model="form.phone_model" type="text" class="w-full border rounded px-3 py-2" />
            <div v-if="backendErrors.phone_model" class="text-red-600 text-sm">{{ backendErrors.phone_model }}</div>
          </div>

          <div>
            <label class="block text-sm">Precio *</label>
            <input v-model="form.phone_price" type="number" step="0.01" class="w-full border rounded px-3 py-2" />
            <div v-if="backendErrors.phone_price" class="text-red-600 text-sm">{{ backendErrors.phone_price }}</div>
          </div>

          <div>
            <label class="block text-sm">Tamaño de pantalla (pulgadas) *</label>
            <input v-model="form.phone_display_size" type="number" class="w-full border rounded px-3 py-2" />
            <div v-if="backendErrors.phone_display_size" class="text-red-600 text-sm">{{ backendErrors.phone_display_size }}</div>
          </div>

          <div class="flex items-center gap-3">
            <input id="isSmart" type="checkbox" v-model="form.phone_is_smartphone" />
            <label for="isSmart">Es smartphone</label>
          </div>

          <div>
            <label class="block text-sm">Categoría</label>
            <select v-model="form.category_id" class="w-full border rounded px-3 py-2">
              <option :value="null">-- Sin categoría --</option>
              <option v-for="c in props.categories" :key="c.id_category" :value="c.id_category">{{ c.category_name }}</option>
            </select>
            <div v-if="backendErrors.category_id" class="text-red-600 text-sm">{{ backendErrors.category_id }}</div>
          </div>

          <div>
            <label class="block text-sm">Código de barras</label>
            <input v-model="form.barcode" type="text" class="w-full border rounded px-3 py-2" />
            <div v-if="backendErrors.barcode" class="text-red-600 text-sm">{{ backendErrors.barcode }}</div>
          </div>

          <div>
            <button @click="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
