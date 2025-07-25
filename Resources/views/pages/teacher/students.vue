<template lang="pug">
Layout
    div
        Datatable(
            :url="$route('pesantren_asrama.students.datatable')",
            :columns="columns",
            :customTd="['status', 'photo']",
            ref="datatable",
            include="major,class,school,asrama",
            :filter="filterCompute",
            showFilter,
            defaultSort="id_number",
            append="photo"
        )
            template(v-slot:filter)
                q-card
                    .q-pa-md
                        .row.q-col-gutter-md
                            .col-6.col-md-4(v-if="hasMultiSchools")
                                SelectSchool(
                                    emitValue,
                                    mapOptions,
                                    :label="__('Filter Sekolah')",
                                    dense,
                                    v-model="filter.school",
                                    clearable
                                )
                            .col-6.col-md-4
                                SelectApi(
                                    :url="$route('school_years.datatable')",
                                    option-value="school_year",
                                    option-label="school_year",
                                    emitValue,
                                    mapOptions,
                                    label="Filter Periode / Tahun Ajaran",
                                    dense,
                                    v-model="filter.school_years",
                                    clearable
                                )

                            .col-6.col-md-4
                                SelectApi(
                                    :url="$route('school_majors.datatable')",
                                    option-value="id",
                                    option-label="name",
                                    emitValue,
                                    mapOptions,
                                    label="Filter Jurusan",
                                    dense,
                                    v-model="filter.school_majors",
                                    clearable
                                )

                            .col-6.col-md-4
                                SelectClass(
                                    :label="__('Filter Kelas')",
                                    dense,
                                    multiple,
                                    v-model="filter.class_ids",
                                    mapOptions,
                                    emitValue,
                                    option-value="id",
                                    option-label="name",
                                    clearable,
                                    :filter="{ school_year: filter.school_years, major_id: filter.school_majors }"
                                )
                            .col-6.col-md-4
                                q-select(
                                    :label="__('Filter Status Siswa')",
                                    dense,
                                    v-model="filterStatus",
                                    mapOptions,
                                    emitValue,
                                    :options="filterStatusOptions"
                                )
                            .col-6.col-md-4
                                SelectAsrama(
                                    :label="__('Filter Asrama')",
                                    dense,
                                    v-model="filter.asrama_ids",
                                    mapOptions,
                                    emitValue,
                                    clearable
                                )
            template(v-slot:custom-photo="{ props }")
                .row.justify-center
                    q-avatar(size="100px")
                        q-img(:src="props.row.photo")

            template(v-slot:custom-status="{ props }")
                .text-center
                    q-chip(size="sm", text-color="white", :color="props.row.status ? 'positive' : 'negative'") {{ props.row.status ? 'Aktiv' : 'Nonaktiv' }}
            template(v-slot:action="{ props }")
                q-btn(
                    round,
                    dense,
                    color="primary",
                    flat,
                    icon="mdi-book-open-variant-outline",
                    @click="showBukuIndukSiswa(props.row)",
                    target="_blank"
                )
                    q-tooltip {{ __('Detail Siswa') }}

                q-btn(
                    v-if="$can('assign student asrama')",
                    round,
                    dense,
                    color="secondary",
                    flat,
                    icon="mdi-notebook-edit-outline",
                    @click="editAsrama(props.row)"
                )
                    q-tooltip {{ __('Ganti Asrama Siswa') }}
</template>
<script setup>
import { ref, computed } from 'vue';
import Layout from '../../layouts/panel-teacher.vue';
import Datatable from '@/views/components/datatable.vue';
import SelectClass from '@Student/views/components/SelectSchoolClass.vue';
import SelectAsrama from '../../components/select-asrama.vue';
import SelectSchool from '@School/views/components/select-school.vue';
import AssignAsramaDialog from '../../components/dialog/student/assign-asrama.vue';

import FormShowStudent from '@Student/views/components/dialogs/form.vue';

import { Dialog } from 'quasar';
import { moment, api, toast, hasMultiSchools } from '@/scripts';

const props = defineProps({});

const datatable = ref(null);

const filterStatusOptions = [
    { label: __('Aktif'), value: 'active' },
    { label: __('Mutasi'), value: 'mutation' },
    { label: __('Alumni'), value: 'graduated' },
];

const filterStatus = ref('active');

const filter = ref({
    class_ids: null,
    school_years: null,
    school_majors: null,
});

const filterCompute = computed(() => {
    let statusFilter = {};
    statusFilter[filterStatus.value] = true;
    return {
        ...filter.value,
        ...statusFilter,
    };
});

function showBukuIndukSiswa(row) {
    Dialog.create({
        component: FormShowStudent,
        componentProps: {
            student: row,
        },
    }).onOk(() => {
        datatable.value.refresh();
    });
}

function editAsrama(row) {
    Dialog.create({
        component: AssignAsramaDialog,
        componentProps: {
            student: row,
        },
    }).onOk(() => {
        datatable.value.refresh();
    });
}
const columns = [
    {
        name: 'photo',
        required: false,
        label: 'Foto Siswa',
        field: 'photo',
        align: 'center',
        sortable: false,
    },

    ...(!hasMultiSchools.value
        ? []
        : [
              {
                  name: 'join.school.code',
                  field: 'school',
                  required: true,
                  label: __('Kode Sekolah'),
                  format: (y, x) => (x.school ? x.school.code : '-'),
                  align: 'left',
                  sortable: true,
              },
          ]),
    {
        name: 'join.class.school_year',
        required: true,
        label: 'Tahun Ajaran (Terakhir)',
        format: (y, x) => (x.class != null ? x.class.school_year : '-'),
        align: 'left',
        sortable: true,
    },
    {
        name: 'join.class.name',
        required: true,
        label: 'Kelas (Terakhir)',
        format: (y, x) => (x.class != null ? x.class.name : '-'),
        align: 'left',
        sortable: true,
    },
    {
        name: 'id_number',
        required: true,
        label: 'NIS',
        field: 'id_number',
        align: 'left',
        sortable: true,
    },
    {
        name: 'name',
        required: true,
        label: 'Nama',
        field: 'name',
        align: 'left',
        sortable: true,
    },

    {
        name: 'details->sex',
        required: false,
        label: 'Jenis Kelamin',
        field: 'sex',
        field: (x) => x.details.sex,
        align: 'left',
        sortable: true,
    },

    {
        name: 'join.asrama.name',
        required: false,
        label: 'asrama',
        format: (y, x) => (x.details.asrama ? x.details.asrama.name : '-'),
        align: 'left',
        sortable: false,
    },

    {
        name: 'actions',
        label: 'Aksi',
        field: '',
    },
];
</script>
