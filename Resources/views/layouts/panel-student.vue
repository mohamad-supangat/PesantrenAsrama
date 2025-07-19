<template lang="pug">
Layout(:menu="menuItems")
    slot
</template>
<script setup>
import Layout from '@/views/layouts/panel.vue';
import { ref } from 'vue';
const menuItems = ref([]);
</script>
