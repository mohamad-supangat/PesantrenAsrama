<template>
    <q-banner class="bg-negative text-white shadow-5 rounded">
        <template v-slot:avatar>
            <q-icon name="mdi-information-outline" color="white" />
        </template>
        <!-- <div>Silahkan isikan jurnal secara runtin setiap hari !!</div> -->
        <div>
            Jurnal kegiatan harian kamu sebelumnya belum di konfirmasi, silahkan menunggu guru mengkonfirmasi /
            menghubungi pembimbing / guru bersangkutan jika tidak kunjung ada tanggapan
        </div>
    </q-banner>
</template>

<script>
export default {
    // name: 'ComponentName',
    setup() {
        return {};
    },
};
</script>
