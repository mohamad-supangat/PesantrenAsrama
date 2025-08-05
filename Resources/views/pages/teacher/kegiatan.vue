<template lang="pug">
Layout
    Datatable(
        :url="$route('pesantren_asrama.kegiatan.datatable')",
        :columns="columns",
        :customTd="['asrama']",
        ref="datatable",
        append="total_students,total_asrama",
        include="createdBy"
    )
        template(v-slot:custom-asrama="{ props }")
            q-chip(v-if="props.row.semua_asrama", color="primary", textColor="white", size="sm") {{ __('Semua Asrama') }}
            .wrap(style="width: 300px !important", v-else)
                q-chip(v-for="asrama of props.row.asrama", size="sm") {{ asrama.name }}

        template(v-slot:top-left)
            q-btn(:label="__('Tambah Kegiatan')", color="positive", icon="mdi-plus", push, @click="add")
        template(v-slot:action="{ props }")
            q-btn(@click="showData(props.row)", round, dense, flat, icon="mdi-eye", color="primary")
                q-tooltip Lihat Detail
            q-btn(@click="updateData(props.row)", round, dense, flat, icon="mdi-pencil", color="secondary")
                q-tooltip {{ __('Edit Kegiatan') }}
            q-btn(@click="deleteData(props.row)", round, dense, color="negative", flat, icon="mdi-trash-can-outline")
                q-tooltip {{ __('Hapus Kegiatan') }}
</template>
<script setup>
import Layout from '../../layouts/panel-teacher.vue';
import SelectClass from '@Student/views/components/SelectSchoolClass.vue';
import DialogForm from '../../components/dialog/kegiatan/form.vue';

import { useQuasar } from 'quasar';
import { ref } from 'vue';
import { api, toast, moment, copy } from '@/scripts';

const $q = useQuasar();
const datatable = ref(null);

function showData(row) {
    $q.dialog({
        component: DialogForm,
        componentProps: {
            kegiatan: row,
            detail_mode: true,
        },
    }).onOk(() => {
        datatable.value.refresh();
    });
}

function add() {
    $q.dialog({
        component: DialogForm,
    }).onOk(() => {
        datatable.value.refresh();
    });
}

function updateData(row) {
    $q.dialog({
        component: DialogForm,
        parent: this,
        componentProps: {
            kegiatan: copy(row),
        },
    }).onOk(() => {
        datatable.value.refresh();
    });
}

function deleteData(row) {
    $q.dialog({
        title: 'Lanjutkan',
        message: `Apakah kamu yakin akan menghapus data ${row.nama}??`,
        ok: {
            label: 'Lanjutkan',
            color: 'negative',
            icon: 'mdi-trash-can-outline',
        },
        cancel: 'Batal',
        persistent: true,
    }).onOk(() => {
        api.delete(
            route('pesantren_asrama.kegiatan.force_delete', {
                id: row.id,
            }),
        ).then((d) => {
            toast.request(d.status, d.message);
            if (d.status) {
                datatable.value.refresh();
            }
        });
    });
}

const columns = ref([
    {
        name: 'nama',

        label: __('Nama Kegiatan'),
        field: 'nama',
        align: 'left',
        sortable: true,
    },

    {
        name: 'taggal_mulai',
        field: 'tanggal_mulai',

        label: __('Tanggal Mulai'),
        format: (x) => moment(x).format('LL'),
        align: 'left',
        sortable: true,
    },

    {
        name: 'tanggal_selesai',
        field: 'tanggal_selesai',

        label: __('Tanggal Selesai'),
        format: (x) => moment(x).format('LL'),
        align: 'left',
        sortable: true,
    },

    {
        name: 'total_asrama',
        field: 'total_asrama',

        label: __('Total Asrama'),
        align: 'left',
        sortable: false,
    },
    {
        name: 'asrama',
        field: 'asrama',
        label: __('Asrama'),
        align: 'left',
        sortable: false,
    },

    {
        name: 'total_students',
        field: 'total_students',

        label: __('Total Santri'),
        align: 'left',
        sortable: false,
    },

    {
        name: 'keterangan',

        field: 'keterangan',
        label: __('Keterangan'),
        align: 'left',
        sortable: true,
    },

    {
        name: 'join.createdBy.name',
        field: (x) => x.created_by.name,
        label: __('Guru'),
        align: 'left',
        sortable: true,
    },

    {
        name: 'actions',
        label: 'Aksi',
        field: '',
    },
]);
</script>
