<template>
    <q-form @submit="submit">
        <q-dialog ref="dialog" @hide="onDialogHide" persistent>
            <q-card class="q-dialog-plugin" :style="detail_mode ? 'width:800px; max-width:99.5%' : null">
                <q-toolbar>
                    <div class="text-h5">{{ log }}</div>
                    <q-space />
                    <q-btn icon="mdi-close" @click="onCancelClick" v-if="detail_mode" round flat />
                </q-toolbar>
                <loading v-if="loading.data" />
                <q-card-actions
                    v-if="!loading.data && detail_mode"
                    class="justify-between scroll"
                    style="max-height: 68vh"
                >
                    <div>
                        <!-- transfer pesantren status  -->
                        <div
                            style="border: 1px dotted #333; border-radius: 20px; padding: 8px 15px"
                            class="text-primary"
                            v-if="data.transfered_from_name || data.transfered_to_name"
                        >
                            <div v-if="data.transfered_from_name">
                                Di pindahkan dari {{ data.transfered_from_name }}
                            </div>
                            <div v-if="data.transfered_to_name">Di pindahkan ke {{ data.transfered_to_name }}</div>
                        </div>
                    </div>
                    <q-btn-group>
                        <q-btn-dropdown
                            v-if="type == 'student'"
                            color="blue"
                            icon="mdi-history"
                            label="Kelola Data Kegiatan"
                        >
                            <q-list>
                                <Link
                                    v-close-popup
                                    @click="onCancelClick"
                                    :href="
                                        $route('pesantren.student.attendences', {
                                            pesantren_id: row_id,
                                        })
                                    "
                                >
                                    <q-item>
                                        <q-item-section avatar dense>
                                            <q-icon name="mdi-pencil" />
                                        </q-item-section>
                                        <q-item-section>
                                            <q-item-label>Absensi Siswa</q-item-label>
                                        </q-item-section>
                                    </q-item>
                                </Link>

                                <Link
                                    v-close-popup
                                    @click="onCancelClick"
                                    :href="
                                        $route('pesantren.student.journals', {
                                            pesantren_id: row_id,
                                        })
                                    "
                                >
                                    <q-item>
                                        <q-item-section avatar dense>
                                            <q-icon name="mdi-pencil" />
                                        </q-item-section>
                                        <q-item-section>
                                            <q-item-label>Jurnal Kegiatan Siswa</q-item-label>
                                        </q-item-section>
                                    </q-item>
                                </Link>
                            </q-list>
                        </q-btn-dropdown>

                        <q-btn-dropdown color="secondary" icon="mdi-printer">
                            <q-list>
                                <q-item
                                    v-if="data.state === 'request' && $can('manage pesantren')"
                                    clickable
                                    v-close-popup
                                    @click="printDocument('request_document')"
                                >
                                    <q-item-section avatar dense>
                                        <q-icon name="mdi-printer" />
                                    </q-item-section>
                                    <q-item-section>
                                        <q-item-label>Surat Permohonan</q-item-label>
                                    </q-item-section>
                                </q-item>
                                <q-item
                                    v-if="data.state === 'request' && $can('manage pesantren')"
                                    clickable
                                    v-close-popup
                                    @click="printDocument('confirm_document')"
                                >
                                    <q-item-section avatar dense>
                                        <q-icon name="mdi-printer" />
                                    </q-item-section>
                                    <q-item-section>
                                        <q-item-label>Surat Konfirmasi</q-item-label>
                                    </q-item-section>
                                </q-item>

                                <q-item
                                    v-if="data.state === 'accepted' && $can('manage pesantren')"
                                    clickable
                                    v-close-popup
                                    @click="printDocument('covering_letter')"
                                >
                                    <q-item-section avatar dense>
                                        <q-icon name="mdi-printer" />
                                    </q-item-section>
                                    <q-item-section>
                                        <q-item-label>Surat Pengantar</q-item-label>
                                    </q-item-section>
                                </q-item>

                                <q-item clickable v-close-popup @click="printDocument('attendence')">
                                    <q-item-section avatar dense>
                                        <q-icon name="mdi-printer" />
                                    </q-item-section>
                                    <q-item-section>
                                        <q-item-label>Absensi Siswa</q-item-label>
                                    </q-item-section>
                                </q-item>

                                <q-item clickable v-close-popup @click="printDocument('journal')">
                                    <q-item-section avatar dense>
                                        <q-icon name="mdi-printer" />
                                    </q-item-section>
                                    <q-item-section>
                                        <q-item-label>Jurnal Kegiatan Siswa</q-item-label>
                                    </q-item-section>
                                </q-item>
                            </q-list>
                        </q-btn-dropdown>
                    </q-btn-group>
                </q-card-actions>
                <q-card-section v-if="!loading.data">
                    <div class="row q-col-gutter-md">
                        <div
                            :class="{
                                'col-12': true,
                                'col-md-6': detail_mode,
                            }"
                        >
                            <div class="q-gutter-sm">
                                <div>
                                    <label>Siswa</label>
                                    <SelectApi
                                        dense
                                        :readonly="!!student || detail_mode || edit"
                                        :url="
                                            $route('students.datatable', {
                                                include: 'class',
                                            })
                                        "
                                        v-model="data.student"
                                        outlined
                                        optionLabel="name"
                                        optionValue="id"
                                        mapOptions
                                        :rules="[$rules.required()]"
                                    >
                                        <template v-slot:selected-item="{ props }">
                                            <div class="q-py-sm">
                                                <q-item-section>
                                                    <q-item-label>{{ props.opt.name }}</q-item-label>
                                                    <q-item-label caption v-if="!detail_mode">
                                                        {{ props.opt.id_number }}
                                                        {{ props.opt.class.name }}
                                                        {{ props.opt.class.school_year }}
                                                    </q-item-label>
                                                    <div v-else>
                                                        <q-item-label caption>
                                                            {{ data.student.id_number }}
                                                            {{ data.class.name }}
                                                            {{ data.class.school_year }}
                                                        </q-item-label>
                                                        <q-item-label
                                                            >No. Hp : {{ data.student.phone_number }}</q-item-label
                                                        >
                                                    </div>
                                                </q-item-section>
                                            </div>
                                        </template>
                                        <template v-slot:option="{ props }">
                                            <q-item-section>
                                                <q-item-label>{{ props.opt.name }}</q-item-label>
                                                <q-item-label caption>
                                                    {{ props.opt.id_number }}
                                                    {{ props.opt.class.name }}
                                                    {{ props.opt.class.school_year }}
                                                </q-item-label>
                                            </q-item-section>
                                        </template>
                                    </SelectApi>
                                </div>

                                <div v-if="data.student">
                                    <label>Jadwal Pesantren</label>
                                    <SelectApi
                                        dense
                                        :readonly="!!schedule || detail_mode || edit"
                                        :url="$route('pesantren.schedule.datatable')"
                                        v-model="data.schedule"
                                        outlined
                                        optionLabel="name"
                                        optionValue="id"
                                        mapOptions
                                        :filter="{
                                            class_ids: data.student.class_id,
                                            state: 'open',
                                        }"
                                        noItemText="Tidak ada jadwal tersedia"
                                        :rules="[$rules.required()]"
                                    ></SelectApi>
                                </div>
                                <div>
                                    <div v-if="type != 'student' && !detail_mode && !edit">
                                        <label>Status</label>
                                        <q-select
                                            outlined
                                            :rules="[$rules.required()]"
                                            v-model="data.state"
                                            :options="[
                                                {
                                                    value: 'accepted',
                                                    label: 'Diterima dan mulai prakeri',
                                                },
                                                {
                                                    value: 'rejected',
                                                    label: 'Tidak di terima',
                                                },
                                            ]"
                                            mapOptions
                                            emitValue
                                            dense
                                        />
                                    </div>

                                    <div>
                                        <label>Tanggal Pesantren</label>
                                        <QDatetimePicker
                                            :readonly="
                                                (type == 'student' && data.schedule.allow_date_edit == false) ||
                                                detail_mode
                                            "
                                            outlined
                                            v-model="data.start_date"
                                            dense
                                            type="date"
                                            :rules="[$rules.required()]"
                                        ></QDatetimePicker>
                                    </div>
                                    <div>
                                        <label>S.d. Tanggal</label>

                                        <QDatetimePicker
                                            :readonly="
                                                (type == 'student' && data.schedule.allow_date_edit == false) ||
                                                detail_mode
                                            "
                                            outlined
                                            v-model="data.end_date"
                                            dense
                                            type="date"
                                            :rules="[$rules.required()]"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </q-card-section>
                <q-card-section v-if="!detail_mode">
                    <q-banner class="shadow-2 rounded">
                        <template v-slot:avatar>
                            <q-icon name="mdi-information-outline" color="primary" />
                        </template>
                        Pastikan semua form sudah terisi
                        <div>Terimakasih..</div>
                    </q-banner>
                </q-card-section>
                <q-card-actions v-if="!detail_mode">
                    <div>
                        <q-btn
                            color="positive"
                            rounded
                            type="submit"
                            :loading="loading.submit"
                            icon="mdi-content-save"
                            :disable="!data.student || !data.schedule"
                            :label="data.id ? 'Simpan perubahan' : 'Submit ' + title"
                        ></q-btn>
                        <q-btn class="q-ml-md" rounded flat label="Batal" @click="onCancelClick" />
                    </div>
                </q-card-actions>
                <div class="text-right">
                    <small>{{ row_id }}</small>
                </div>
            </q-card>
        </q-dialog>
    </q-form>
</template>
<script>
import { isEmpty } from 'lodash';
import { api, toast, moment } from '@/scripts';
//import ListAssessment from "components/Widgets/Pesantren/ListAssessment";

export default {
    components: {
        // ListAssessment,
    },
    props: {
        student: Object,
        schedule: Object,
        row_id: String,
        type: {
            type: String,
            default: 'teacher',
        },
        edit: {
            type: Boolean,
            default: false,
        },
        detail_mode: Boolean,
    },
    emits: [
        // REQUIRED
        'ok',
        'hide',
    ],

    data() {
        return {
            title: 'Kepesertaan',
            loading: {
                submit: false,
                data: false,
            },
            data: {
                state: null,
                supervisor: null,
            },
        };
    },
    computed: {
        log() {
            if (this.detail_mode) {
                return 'Detail Pesantren';
            }
            if (this.type === 'teacher') {
                return (this.edit ? 'Ubah' : 'Tambah') + ' Kepesertaan';
            } else {
                return 'Pendaftaran Kegiatan Pesantren';
            }
        },
    },

    methods: {
        // following method is REQUIRED
        // (don't change its name --> "show")
        show() {
            this.$refs.dialog.show();
        },

        // following method is REQUIRED
        // (don't change its name --> "hide")
        hide() {
            this.$refs.dialog.hide();
        },

        onDialogHide() {
            // required to be emitted
            // when QDialog emits "hide" event
            this.$emit('hide');
        },

        onOKClick() {
            // on OK, it is REQUIRED to
            // emit "ok" event (with optional payload)
            // before hiding the QDialog
            this.$emit('ok');
            // or with payload: this.$emit('ok', { ... })

            // then hiding dialog
            this.hide();
        },

        onCancelClick() {
            // we just need to hide dialog
            this.hide();
        },

        async submit() {
            this.loading.submit = true;
            try {
                let form = {
                    ...this.data,
                    student_id: this.data.student.id,
                    schedule_id: this.data.schedule.id,
                    log: this.log,
                };

                if (!form.state) {
                    form.state = form.schedule.default_pesantren_state;
                }

                delete form.last_attendence_time;
                delete form.student;
                delete form.supervisor;
                delete form.schedule;

                const response = await api.post(route('pesantren.action'), form);
                this.$toast.request(response.status, response.message);
                if (response.status) {
                    this.onOKClick();
                }
            } finally {
                this.loading.submit = false;
            }
        },
        async getData() {
            this.loading.data = true;
            try {
                const row = await api.get(
                    route('pesantren.show', {
                        id: this.row_id,
                    }),
                );
                this.data = {
                    ...row,
                    start_date: this.$moment(row.start_date).format('YYYY-MM-DD'),
                    end_date: this.$moment(row.end_date).format('YYYY-MM-DD'),
                };
            } finally {
                this.loading.data = false;
            }
        },
        printDocument(type) {
            let row = this.data;
            window.open(
                route('pesantren.print.document', {
                    type: type,
                    id: row.id,
                }),
                '_blank',
            );
        },
        changeState(state) {
            let row = this.data;

            if (state == 'reject') {
                this.$q
                    .dialog({
                        title: `Alasan Kenapa di tolak`,
                        prompt: {
                            model: '',
                            isValid: (val) => val.length > 2, // << here is the magic
                            type: 'textarea', // optional
                        },
                        ok: {
                            label: 'Submit',
                        },
                        cancel: true,
                        persistent: true,
                    })
                    .onOk((text) => {
                        api.post(
                            route('pesantren.update', {
                                id: row.id,
                            }),
                            {
                                state: 'rejected',
                                log: 'Menolak penempatan siswa',
                            },
                        ).then((d) => {
                            this.$toast.request(d.status, d.message);
                            if (d.status) {
                                this.getData();
                            }
                        });
                    });
            } else {
                api.post(
                    route('pesantren.update', {
                        id: row.id,
                    }),
                    {
                        state: 'accepted',
                        log: 'menyetujui penempatan siswa',
                    },
                ).then((d) => {
                    this.$toast.request(d.status, d.message);
                    if (d.status) {
                        this.getData();
                    }
                });
            }
        },

        deleteData() {
            let row = this.data;
            this.$q
                .dialog({
                    title: 'Lanjutkan',
                    message: `Apakah kamu yakin akan menghapus data Pesantren ${row.student.name}??`,
                    ok: {
                        label: 'Lanjutkan',
                        color: 'negative',
                        icon: 'mdi-trash-can-outline',
                    },
                    cancel: 'Batal',
                    persistent: true,
                })
                .onOk(() => {
                    api.forceDelete(row.id).then((d) => {
                        this.$toast.request(d.status, d.message);
                        if (d.status) {
                            this.onCancelClick();
                        }
                    });
                });
        },
    },
    watch: {
        async 'data.student'(student) {
            if (student && !this.detail_mode) {
                const supervisor = await api.get(
                    route('school_classes.get_teacher', {
                        id: student.class_id,
                    }),
                );

                this.data.supervisor = isEmpty(supervisor) ? null : supervisor;
            }
        },
        'data.schedule'(value) {
            if (this.row_id == null) {
                this.data.start_date = value.start_date;
                this.data.end_date = value.end_date;
            }
        },
    },
    created() {
        if (this.row_id) {
            this.getData();
        } else {
            this.data.student = this.student;
            this.data.schedule = this.schedule;
        }
    },
};
</script>
