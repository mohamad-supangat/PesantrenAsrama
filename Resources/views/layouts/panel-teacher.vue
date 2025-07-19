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
        name: 'Master Data',
        icon: 'mdi-database',
        child: [
            {
                name: 'Data Siswa',
                icon: 'mdi-school-outline',
                route: 'pesantren_asrama.teacher.student.list',
                permissions: ['manage student asrama'],
            },

            {
                name: 'Daftar Asrama',
                icon: 'mdi-mosque-outline',
                route: 'pesantren_asrama.teacher.asrama.list',
                permissions: ['manage pesantren asrama'],
            },
        ],
    },
]);
</script>
