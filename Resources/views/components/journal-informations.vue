<template lang="pug">
q-card
    q-card-section
        .text-h6 Informasi
    q-list
        q-item
            q-item-section(avatar)
                q-chip(color="blue-grey", textColor="white", label="Pending")
            q-item-section Absen dengan background berwarna blue grey berarti masih menunggu konfirmasi dari guru dan tidak akan ditampilkan di hasil
                strong Print
        q-item
            q-item-section(avatar)
                q-chip(color="green-7", textColor="white", label="Berangkat")
            q-item-section Absensi berangkat
        q-item
            q-item-section(avatar)
                q-chip(color="blue", textColor="white", label="Sakit")
            q-item-section Absensi Sakit
        slot
</template>

<script>
export default {
    // name: 'ComponentName',
    setup() {
        return {};
    },
};
</script>
