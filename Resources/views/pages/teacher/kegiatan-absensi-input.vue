<template lang="pug">
Layout
    q-card
        q-card-section
            q-form(@submit="getData")
                .row.q-col-gutter-md
                    .col-12.col-md-4 {{ filter.date }}
                        SelectApi(
                            option-label="nama",
                            :label="__('Pilih Kegiatan')",
                            v-model="filter.kegiatan",
                            :url="$route('pesantren_asrama.kegiatan.datatable')",
                            :rules="[$rules.required()]"
                        )

                    .col-12.col-md-4
                        q-datetime-picker(
                            :label="__('Pilih Taggal')",
                            v-model="filter.date",
                            :rules="[$rules.required()]",
                            :dateOptions="optionDatePicker"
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
                            :label="__('Lihat dan input absensi santri')",
                            type="submit",
                            :loading="loading.data"
                        )

    q-markup-table.q-mt-md
        thead
            tr
                th(width="10px") {{ __('No.') }}
                th {{ __('NIS') }}
                th {{ __('Siswa') }}
                template(v-for="date in dates")
                    th
                        q-checkbox(:modelValue="checkHadirSemua(date)", @update:modelValue="hadirSemua(date)")
                        | {{ __('Absensi') }}
                    th {{ __('Keterangan') }}
        tbody
            tr(v-for="(student, index) in rows")
                td(align="center") {{ index + 1 }}
                td {{ student.id_number }}
                td {{ student.name }}
                template(v-for="absensi in student.absensi")
                    td(align="center")
                        .flex.justify-center
                            q-checkbox(true-value="hadir", v-model="absensi.absensi", :falseValue="null")
                            q-select(
                                style="width: 100px",
                                dense,
                                :options="['sakit', 'izin', 'lain-lain']",
                                v-model="absensi.absensi",
                                v-if="absensi.absensi !== 'hadir'",
                                :label="__('Pilih Kehadiran')"
                            )

                    td
                        q-input(v-model="absensi.keterangan", :placeholder="__('Isi Keterangan Kehadiran')")

        tfoot
            tr(style="border-top: 1px solid #333")
                td(colspan="3")
                    br
                    q-btn(
                        icon="mdi-content-save",
                        color="positive",
                        :label="__('Simpan Absensi Kegiatan')",
                        :loading="loading.submit",
                        @click="submit"
                    )
</template>
<script setup>
import Layout from '../../layouts/panel-teacher.vue';
import { ref, watch, computed } from 'vue';
import { api, toast, moment } from '@/scripts';
import SelectAsrama from '../../components/select-asrama.vue';
const filter = ref({
    kegiatan: null,
    date: null,
});

const loading = ref({
    data: false,
    submit: false,
});

const rows = ref([]);
const dates = ref([]);
function optionDatePicker(date) {
    if (!filter.value.kegiatan) {
        return (date = null);
    }
    let tanggalMulai = moment(filter.value.kegiatan.tanggal_mulai).format('YYYY/MM/DD');
    let tanggalSelesai = moment(filter.value.kegiatan.tanggal_selesai).format('YYYY/MM/DD');
    return date >= tanggalMulai && date <= tanggalSelesai;
}

async function getData() {
    const response = await api.get(route('pesantren_asrama.kegiatan.absensi.data'), {
        params: {
            kegiatan_id: filter.value.kegiatan.id,
            asrama_id: filter.value.asrama.id,
            date: filter.value.date,
        },
    });

    rows.value = response.data.students;
    dates.value = response.data.dates;
}

watch(
    () => filter.value.kegiatan,
    (kegiatan) => {
        const date = moment().format('YYYY/MM/DD');
        let tanggalMulai = moment(kegiatan.tanggal_mulai).format('YYYY/MM/DD');
        let tanggalSelesai = moment(kegiatan.tanggal_selesai).format('YYYY/MM/DD');
        console.log(date, tanggalMulai, tanggalSelesai);
        if (date >= tanggalMulai && date <= tanggalSelesai) {
            filter.value.date = date;
        } else {
        }
    },
);

const generateFilterAsrama = computed(() => {
    if (filter.value.kegiatan && !filter.value.kegiatan.semua_asrama) {
        return {
            id: filter.value.kegiatan.asrama.map((x) => x.id),
        };
    }
});

function checkHadirSemua(date) {
    const total = rows.value.length;
    let totalHadir = 0;
    for (const student of rows.value) {
        console.log(student);
        for (const absensi of student.absensi) {
            console.log(absensi);
            if (absensi.date == date && absensi.absensi == 'hadir') {
                totalHadir++;
            }
        }
    }

    return total === totalHadir;
}

function hadirSemua(date) {
    for (const student of rows.value) {
        console.log(student);
        for (const absensi of student.absensi) {
            console.log(absensi);
            if (absensi.date == date) {
                absensi.absensi = 'hadir';
            }
        }
    }
}

async function submit() {
    loading.value.submit = true;
    try {
        const response = await api.post(route('pesantren_asrama.kegiatan.absensi.input'), {
            kegiatan_id: filter.value.kegiatan.id,
            students: rows.value,
        });
        toast.request(response.status, response.message);
        if (response.status) {
        }
    } finally {
        loading.value.submit = false;
    }
}
</script>
