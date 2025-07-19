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
                route: 'students.teacher.dashboard',
                permissions: ['show student', 'manage school major', 'manage school class'],
            },

            {
                name: 'Data Admin / Guru',
                icon: 'mdi-account-tie-outline',
                route: 'teachers.index',
                permissions: ['show teacher'],
            },

            {
                name: 'Daftar Asrama',
                icon: 'mdi-account-tie-outline',
                route: 'pesantren_asrama.teacher.asrama.list',
                permissions: ['manage pesantren asrama'],
            },
        ],
    },
]);
</script>
