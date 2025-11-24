<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  phones: Object,
  filters: Object
});

const search = ref(props.filters.search ?? '');

// Buscar (envía al backend, mantiene estado)
function applySearch() {
  router.get(route('phones.index'), { search: search.value }, { preserveState: true, replace: true });
}

function destroyPhone(id) {
  if (!confirm('¿Seguro que deseas eliminar este teléfono?')) return;

  router.delete(route('phones.destroy', id), {
    onSuccess: () => {
      alert('Teléfono eliminado correctamente');
    }
  });
}
</script>

<template>
  <AppLayout title="Listado de Teléfonos">
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800">Teléfonos</h2>
        <Link :href="route('phones.create')" class="bg-green-600 text-white px-4 py-2 rounded">Crear Teléfono</Link>
      </div>
    </template>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="mb-4 flex gap-2">
        <input v-model="search" type="text" placeholder="Buscar por marca o modelo..." class="border rounded px-3 py-2 w-1/3" />
        <button @click="applySearch" class="bg-blue-600 text-white px-4 py-2 rounded">Buscar</button>
      </div>

      <div class="bg-white shadow rounded p-4">
        <table class="min-w-full">
          <thead>
            <tr class="border-b">
              <th class="px-4 py-2 text-left">ID</th>
              <th class="px-4 py-2 text-left">Marca</th>
              <th class="px-4 py-2 text-left">Modelo</th>
              <th class="px-4 py-2 text-left">Precio</th>
              <th class="px-4 py-2 text-left">Pantalla</th>
              <th class="px-4 py-2 text-left">Categoría</th>
              <th class="px-4 py-2 text-left">Acciones</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="phone in phones.data" :key="phone.id_phone" class="border-b">
              <td class="px-4 py-2">{{ phone.id_phone }}</td>
              <td class="px-4 py-2">{{ phone.phone_brand }}</td>
              <td class="px-4 py-2">{{ phone.phone_model }}</td>
              <td class="px-4 py-2">${{ phone.phone_price }}</td>
              <td class="px-4 py-2">{{ phone.phone_display_size }}"</td>
              <td class="px-4 py-2">{{ phone.category ? phone.category.category_name : '—' }}</td>
              <td class="px-4 py-2 flex gap-2">
                <Link :href="route('phones.show', phone.id_phone)" class="text-blue-600">Ver</Link>
                <Link :href="route('phones.edit', phone.id_phone)" class="text-yellow-500">Editar</Link>
                <button @click="destroyPhone(phone.id_phone)" class="text-red-600">Eliminar</button>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- paginación simple -->
        <div class="mt-4">
          <div class="mt-4 flex gap-1">
  <template v-for="link in phones.links" :key="link.label">
    <span 
      v-if="!link.url" 
      v-html="link.label"
      class="px-3 py-2 border rounded text-gray-400"
    />
    
    <Link
      v-else
      :href="link.url"
      v-html="link.label"
      class="px-3 py-2 border rounded"
      :class="{ 'bg-blue-600 text-white': link.active }"
    />
  </template>
</div>

        </div>
      </div>
    </div>
  </AppLayout>
</template>
