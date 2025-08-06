<template lang="pug">
Layout
    q-card
        q-card-section
            .row.q-col-gutter-md
                .col-12.col-md-4
                    SelectApi(
                        option-label="nama",
                        :label="__('Pilih Kegiatan')",
                        v-model="filter.kegiatan",
                        :url="$route('pesantren_asrama.kegiatan.datatable')",
                        :rules="[$rules.required()]"
                    )

                .col-12.col-md-4
                    q-datetime-picker(
                        :label="__('Pilih Rentang Taggal')",
                        v-model="filter.dates",
                        :rules="[$rules.required()]",
                        :dateOptions="optionDatePicker",
                        range
                    )
                .col-12.col-md-4
                    SelectAsrama(
                        :label="__('Pilih Asrama')",
                        v-model="filter.asrama",
                        :rules="[$rules.required()]",
                        :filter="generateFilterAsrama",
                        clearable
                    )

                .col-12.text-right
                    q-btn(
                        push,
                        color="primary",
                        icon="mdi-magnify",
                        :label="__('Lihat data')",
                        @click="getData",
                        :loading="loading.data"
                    )
</template>
<script setup>
import Layout from '../../layouts/panel-teacher.vue';
import { ref, watch, computed } from 'vue';
import { api, toast, moment } from '@/scripts';
import SelectAsrama from '../../components/select-asrama.vue';
const filter = ref({
    kegiatan: null,
    dates: null,
});

const loading = ref({
    data: false,
});

function optionDatePicker(date) {
    if (!filter.value.kegiatan) {
        return (date = null);
    }
    let tanggalMulai = moment(filter.value.kegiatan.tanggal_mulai).format('YYYY/MM/DD');
    let tanggalSelesai = moment(filter.value.kegiatan.tanggal_selesai).format('YYYY/MM/DD');
    return date >= tanggalMulai && date <= tanggalSelesai;
}

function getData() {}

watch(
    () => filter.value.kegiatan,
    (kegiatan) => {
        filter.value.dates = {
            from: kegiatan.tanggal_mulai,
            to: kegiatan.tanggal_selesai,
        };
    },
);

const generateFilterAsrama = computed(() => {
    if (filter.value.kegiatan) {
        return {
            id: filter.value.kegiatan.asrama.map((x) => x.id),
        };
    }
});
</script>
