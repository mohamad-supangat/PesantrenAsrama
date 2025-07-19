<template lang="pug">
Layout
    LicenseCard
    NoItems(:text="__('Dalam tahap pengembangan Silahkan Akses menu lanya')")
</template>
<script setup>
import { router } from '@inertiajs/vue3';
import Layout from '../../layouts/panel-teacher.vue';
</script>
