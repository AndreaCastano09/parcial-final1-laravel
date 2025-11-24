<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  phone: Object
});
</script>

<template>
  <AppLayout :title="`Teléfono ${phone.phone_brand} ${phone.phone_model}`">
    <template #header>
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Detalle Teléfono</h1>
        <Link :href="route('phones.index')" class="bg-gray-700 text-white px-3 py-1 rounded">Volver</Link>
      </div>
    </template>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white p-6 rounded shadow mb-6">
        <p><strong>ID:</strong> {{ phone.id_phone }}</p>
        <p><strong>Marca:</strong> {{ phone.phone_brand }}</p>
        <p><strong>Modelo:</strong> {{ phone.phone_model }}</p>
        <p><strong>Precio:</strong> ${{ phone.phone_price }}</p>
        <p><strong>Pantalla:</strong> {{ phone.phone_display_size }}"</p>
        <p><strong>Smartphone:</strong> {{ phone.phone_is_smartphone ? 'Sí' : 'No' }}</p>
        <p><strong>Código de barras:</strong> {{ phone.barcode }}</p>
        <p><strong>Categoría:</strong> {{ phone.category ? phone.category.category_name : '—' }}</p>
        <p><strong>Creado:</strong> {{ phone.created_at }}</p>
      </div>
    </div>
  </AppLayout>
</template>
