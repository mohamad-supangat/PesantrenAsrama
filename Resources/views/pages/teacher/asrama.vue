<template lang="pug">
Layout
    Datatable(
        :url="$route('pesantren_asrama.asrama.datatable')",
        :columns="columns",
        :customTd="['teacher']",
        ref="datatable",
        append="",
        include="teacher"
    )
        template(v-slot:top-left)
            q-btn(:label="__('Tambah Asrama')", color="positive", icon="mdi-plus", push, @click="add")
        template(v-slot:action="{ props }")
            q-btn(@click="showData(props.row)", round, dense, flat, icon="mdi-eye", color="primary")
                q-tooltip Lihat Detail
            q-btn(
                @click="updateData(props.row)",
                round,
                dense,
                flat,
                icon="mdi-pencil",
                color="secondary",
                v-if="$can('manage industry')"
            )
                q-tooltip Ubah Data
            q-btn(
                @click="deleteData(props.row)",
                round,
                dense,
                color="negative",
                flat,
                icon="mdi-trash-can-outline",
                v-if="$can('manage industry')"
            )
                q-tooltip Hapus
</template>
<script setup>
import Layout from '../../layouts/panel-teacher.vue';
import SelectClass from '@Student/views/components/SelectSchoolClass.vue';
import DialogForm from '../../components/dialog/asrama/form.vue';

import { useQuasar } from 'quasar';
import { ref } from 'vue';
import { api, toast, moment } from '@/scripts';

const $q = useQuasar();
const datatable = ref(null);

function showData(row) {
    $q.dialog({
        component: DialogForm,
        componentProps: {
            row_id: row.id,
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
            row_id: row.id,
        },
    }).onOk(() => {
        datatable.value.refresh();
    });
}

function deleteData(row) {
    $q.dialog({
        title: 'Lanjutkan',
        message: `Apakah kamu yakin akan menghapus data ${row.name}??`,
        ok: {
            label: 'Lanjutkan',
            color: 'negative',
            icon: 'mdi-trash-can-outline',
        },
        cancel: 'Batal',
        persistent: true,
    }).onOk(() => {
        api.delete(
            route('pesantren.schedule.force_delete', {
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
        name: 'name',
        required: true,
        label: __('Nama Asrama'),
        field: 'name',
        align: 'left',
        sortable: true,
    },

    {
        name: 'join.teacher.name',
        required: true,
        label: __('Wali Asrama'),
        format: (y, x) => (x.teacher ? x.teacher.name : '-'),
        align: 'left',
        sortable: true,
    },

    {
        name: 'end_date',
        required: true,
        label: 'Tgl. Selsai',
        field: 'end_date',
        format: (x) => moment(x).format('LL'),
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
