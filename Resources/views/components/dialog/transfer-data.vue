<template>
    <q-form @submit="submit">
        <q-dialog ref="dialog" @hide="onDialogHide" persistent>
            <q-card class="q-dialog-plugin" :style="'width:800px; max-width:99.5%'">
                <q-toolbar>
                    <div class="text-h5">
                        {{ log }}
                    </div>
                </q-toolbar>
                <no-items :loading="loading.data" v-if="!data" />
                <q-card-section v-if="data">
                    <div class="row q-col-gutter-md">
                        <div
                            :class="{
                                'col-12 col-md-6': true,
                            }"
                        >
                            <div class="q-gutter-sm">
                                <div>
                                    <label>Siswa</label>
                                    <SelectApi
                                        dense
                                        :readonly="true"
                                        :modelValue="data.student"
                                        outlined
                                        optionLabel="name"
                                        optionValue="id"
                                        mapOptions
                                        :rules="[$rules.required()]"
                                    >
                                        <template v-slot:selected-item="{ props }">
                                            <div class="q-py-sm">
                                                <q-item-section>
                                                    <q-item-label>
                                                        {{ props.opt.name }}
                                                    </q-item-label>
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
                                                        <q-item-label>
                                                            No. Hp : {{ data.student.phone_number }}
                                                        </q-item-label>
                                                    </div>
                                                </q-item-section>
                                            </div>
                                        </template>
                                        <template v-slot:option="{ props }">
                                            <q-item-section>
                                                <q-item-label>
                                                    {{ props.opt.name }}
                                                </q-item-label>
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
                                        :readonly="true"
                                        :modelValue="data.schedule"
                                        outlined
                                        optionLabel="name"
                                        optionValue="id"
                                        mapOptions
                                        noItemText="Tidak ada jadwal tersedia"
                                        :rules="[$rules.required()]"
                                    >
                                    </SelectApi>
                                </div>

                                <div>
                                    <label>Inudstri Sekarang</label>
                                    <SelectApi
                                        dense
                                        :readonly="true"
                                        :url="$route('industries.datatable')"
                                        :modelValue="data.industry"
                                        outlined
                                        optionLabel="name"
                                        optionValue="id"
                                        mapOptions
                                        :rules="[$rules.required()]"
                                    >
                                        <template v-slot:selected-item="{ props }">
                                            <div class="q-py-sm">
                                                <q-item-section>
                                                    <q-item-label>
                                                        {{ props.opt.name }}
                                                    </q-item-label>
                                                    <q-item-label caption>
                                                        {{ props.opt.area }} |
                                                        {{ props.opt.field_of_work }}
                                                    </q-item-label>
                                                </q-item-section>
                                            </div>
                                        </template>
                                        <template v-slot:option="{ props }">
                                            <q-item-section>
                                                <q-item-label>
                                                    {{ props.opt.name }}
                                                </q-item-label>
                                                <q-item-label caption>
                                                    {{ props.opt.area }} | {{ props.opt.field_of_work }}
                                                </q-item-label>
                                            </q-item-section>
                                        </template>
                                    </SelectApi>
                                </div>

                                <div>
                                    <label>Pindah Ke</label>
                                    <SelectApi
                                        dense
                                        :url="$route('industries.datatable')"
                                        v-model="data.transfer_industry"
                                        outlined
                                        optionLabel="name"
                                        optionValue="id"
                                        mapOptions
                                        :rules="[$rules.required()]"
                                    >
                                        <template v-slot:selected-item="{ props }">
                                            <div class="q-py-sm">
                                                <q-item-section>
                                                    <q-item-label>
                                                        {{ props.opt.name }}
                                                    </q-item-label>
                                                    <q-item-label caption>
                                                        {{ props.opt.area }} |
                                                        {{ props.opt.field_of_work }}
                                                    </q-item-label>
                                                </q-item-section>
                                            </div>
                                        </template>
                                        <template v-slot:option="{ props }">
                                            <q-item-section>
                                                <q-item-label>
                                                    {{ props.opt.name }}
                                                </q-item-label>
                                                <q-item-label caption>
                                                    {{ props.opt.area }} | {{ props.opt.field_of_work }}
                                                </q-item-label>
                                            </q-item-section>
                                        </template>
                                    </SelectApi>
                                </div>

                                <div>
                                    <label>Tanggal pindah</label>
                                    <QDatetimePicker
                                        outlined
                                        v-model="data.transfer_date"
                                        dense
                                        type="date"
                                        :rules="[$rules.required()]"
                                    />
                                    <!-- <q-input -->
                                    <!--   outlined -->
                                    <!--   v-model="data.transfer_date" -->
                                    <!--   dense -->
                                    <!--   type="date" -->
                                    <!--   :rules="[$rules.required()]" -->
                                    <!-- /> -->
                                    <small>
                                        akan menjadi tanggal selesai di tempat Pesantren yang lama, dan tanggal mulai
                                        Pesantren di tempat yang baru
                                    </small>
                                </div>
                                <div>
                                    <label>S.d. Tanggal</label>
                                    <QDatetimePicker
                                        outlined
                                        v-model="data.end_date"
                                        dense
                                        type="date"
                                        :rules="[$rules.required()]"
                                    />
                                    <q-input
                                        outlined
                                        v-model="data.end_date"
                                        dense
                                        type="date"
                                        :rules="[$rules.required()]"
                                    />
                                </div>

                                <div>
                                    <label>Guru Pembimbing / Wali Kelas</label>
                                    <SelectApi
                                        dense
                                        :url="$route('teachers.datatable')"
                                        v-model="data.supervisor"
                                        outlined
                                        optionLabel="name"
                                        optionValue="id"
                                        mapOptions
                                        :rules="[$rules.required()]"
                                    >
                                    </SelectApi>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <q-list separator bordered>
                                <q-item>
                                    <q-item-section>
                                        <span class="text-h6"> Ketentuan pindah tempat Pesantren</span>
                                    </q-item-section>
                                </q-item>
                                <q-item>
                                    <q-item-section>
                                        Data lama akan masih ada namun akan bersetatus selesai / di tolak
                                    </q-item-section>
                                </q-item>
                                <q-item>
                                    <q-item-section>
                                        Data lama akan di ganti tanggal selesai dengan tgl. pindahan
                                    </q-item-section>
                                </q-item>
                            </q-list>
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
                <q-card-actions>
                    <div>
                        <q-btn
                            color="positive"
                            rounded
                            type="submit"
                            :loading="loading.submit"
                            icon="mdi-content-save"
                            :disable="
                                !data.student ||
                                !data.schedule ||
                                !data.industry ||
                                !data.transfer_industry ||
                                !data.transfer_date ||
                                !data.supervisor
                            "
                            label="Lakukan perpindahan"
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
import { api, toast, moment } from '@/scripts';

export default {
    props: {
        student: Object,
        industry: Object,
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
            title: 'Penempatan Pesantren',
            loading: {
                submit: false,
                data: false,
            },
            data: {
                supervisor: null,
            },
        };
    },
    computed: {
        log() {
            return 'Memindahkan tempat Pesantren';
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

                    industry_id: this.data.industry.id,

                    transfer_industry_id: this.data.transfer_industry.id,
                    supervisor_id: this.data.supervisor.id,
                    log: this.log,
                };

                delete form.student;
                delete form.industry;
                delete form.supervisor;
                delete form.schedule;
                delete form.transfer_industry;

                const response = await api.post(
                    route('pesantren.transfer', {
                        id: this.row_id,
                    }),
                    form,
                );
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

                let transfer_date = this.$moment();
                if (this.$moment().unix() <= this.$moment(row.start_date).unix()) {
                    transfer_date = this.$moment(row.start_date);
                }

                this.data = {
                    ...row,
                    start_date: this.$moment(row.start_date).format('YYYY-MM-DD'),
                    end_date: this.$moment(row.end_date).format('YYYY-MM-DD'),
                    transfer_date: transfer_date.format('YYYY-MM-DD'),
                };
            } finally {
                this.loading.data = false;
            }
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

                this.data.supervisor = supervisor;
            }
        },
    },
    created() {
        this.getData();
    },
};
</script>
