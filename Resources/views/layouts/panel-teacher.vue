<template lang="pug">
Layout(:menu="menuItems")
    slot
</template>
<script setup>
import Layout from '@/views/layouts/panel.vue';
import { ref } from 'vue';
const menuItems = ref([
    {
        name: 'Dashboard / Informasi',
        icon: 'mdi-home',
        route: 'pesantren.teacher.dashboard',
    },
    {
        name: 'Data Siswa',
        icon: 'mdi-school-outline',
        route: 'pesantren_asrama.teacher.student.list',
        permissions: ['show student asrama', 'show student asrama only accommodated'],
    },

    {
        name: 'Daftar Asrama',
        icon: 'mdi-mosque-outline',
        route: 'pesantren_asrama.teacher.asrama.list',
        permissions: ['manage pesantren asrama'],
    },

    {
        name: 'Daftar Kegiatan',
        icon: 'mdi-calendar-text-outline',
        route: 'pesantren_asrama.teacher.kegiatan.list',
        permissions: ['melihat kegiatan pesantren'],
    },
]);
</script>
