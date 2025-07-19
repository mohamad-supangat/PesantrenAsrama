<template>
    <q-card>
        <q-card-section>
            <div class="text-h6">Informasi</div>
        </q-card-section>
        <q-list>
            <q-item>
                <q-item-section avatar>
                    <q-chip color="blue-grey" textColor="white" label="Pending" />
                </q-item-section>
                <q-item-section>
                    Absen dengan background berwarna blue grey berarti masih menunggu konfirmasi dari guru dan tidak
                    akan ditampilkan di hasil
                    <strong>Print</strong>
                </q-item-section>
            </q-item>

            <q-item>
                <q-item-section avatar>
                    <q-chip color="green-7" textColor="white" label="Berangkat" />
                </q-item-section>
                <q-item-section> Absensi berangkat </q-item-section>
            </q-item>
            <q-item>
                <q-item-section avatar>
                    <q-chip color="blue" textColor="white" label="Sakit" />
                </q-item-section>
                <q-item-section> Absensi Sakit </q-item-section>
            </q-item>
            <slot />
        </q-list>
    </q-card>
</template>

<script>
export default {
    // name: 'ComponentName',
    setup() {
        return {};
    },
};
</script>
