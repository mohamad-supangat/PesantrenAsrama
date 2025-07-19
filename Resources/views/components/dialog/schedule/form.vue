<template lang="pug">
q-form(@submit="submit")
    q-dialog(ref="dialog", @hide="onDialogHide", persistent)
        q-card.q-dialog-plugin
            q-card-section(v-if="!detail_mode")
                .text-h5 {{ (row_id ? 'Ubah' : 'Tambah') + ' Jadwal Pesantren' }}
            q-toolbar(v-else)
                .text-h5 Jadwal Pesantren
                q-space
                q-btn(icon="mdi-close", round, flat, @click="onCancelClick")
            Loading(v-if="loading.data")
            q-separator
            q-card-section.scroll(v-if="!loading.data", style="max-height: 68vh")
                .q-gutter-sm
                    div
                        label {{ __('Judul Jadwal') }}
                        q-input(
                            outlined,
                            :readonly="detail_mode",
                            v-model="data.name",
                            dense,
                            :rules="[$rules.required()]",
                            hint="Contoh: Pesantren 1876H",
                            v-uppercase
                        )

                    div
                        label {{ __('Tahun Ajaran') }}
                        q-input(
                            outlined,
                            :readonly="detail_mode",
                            v-model="data.school_year",
                            dense,
                            :rules="[$rules.required()]",
                            hint="Contoh: 2022-2023",
                            v-uppercase,
                            mask="####-####"
                        )
                    div
                        label Tgl. Mulai
                        QDatetimePicker(
                            v-model="data.start_date",
                            :rules="[$rules.required()]",
                            outlined,
                            dense,
                            :readonly="detail_mode"
                        )
                        <!-- q-input(outlined, :readonly="detail_mode", v-model="data.start_date", dense, :rules="[$rules.required()]", type="date") -->
                    div
                        label Tgl. Selesai
                        QDatetimePicker(
                            v-model="data.end_date",
                            :rules="[$rules.required()]",
                            outlined,
                            dense,
                            :readonly="detail_mode"
                        )
                        <!-- q-input(outlined, :readonly="detail_mode", v-model="data.end_date", dense, :rules="[$rules.required()]", type="date") -->
                    div
                        label Catatan informasi
                        q-input(
                            outlined,
                            :readonly="detail_mode",
                            v-model="data.note",
                            dense,
                            type="textarea",
                            placeholder="Masukan Catatan informasi untuk dilaporkan kepada siswa"
                        )
                    q-separator
                    div
                        q-item(tag="label", v-ripple)
                            q-item-section(avatar)
                                q-checkbox(v-model="data.enable_attendence", :disable="detail_mode")
                            q-item-section
                                q-item-label Aktifkan fitur absensi harian
                    div
                        q-item(tag="label", v-ripple)
                            q-item-section(avatar)
                                q-checkbox(v-model="data.enable_journal", :disable="detail_mode")
                            q-item-section
                                q-item-label Aktifkan fitur jurnal kegiatan harian
                    div
                        q-item(tag="label", v-ripple)
                            q-item-section(avatar)
                                q-checkbox(v-model="data.force_open", :disable="detail_mode")
                            q-item-section
                                q-item-label Paksa buka pendaftaran Pesantren
                                q-item-label(caption) Pendaftaran akan selalu terbuka ketika sudah melewati tgl. mulai Pesantren

            q-separator
            q-card-actions(v-if="!detail_mode")
                div
                    q-btn(
                        color="positive",
                        rounded,
                        type="submit",
                        :loading="loading.submit",
                        icon="mdi-content-save",
                        :label="data.id ? 'Simpan perubahan' : 'Submit'"
                    )
                    q-btn.q-ml-md(rounded, flat, label="Batal", @click="onCancelClick")
            .text-right
                small {{ row_id }}
</template>
<script>
import SelectClass from '@Student/views/components/SelectSchoolClass.vue';
import { api, toast, moment } from '@/scripts';
export default {
    props: {
        row_id: String,
        detail_mode: Boolean,
    },
    components: {
        SelectClass,
    },
    emits: [
        // REQUIRED
        'ok',
        'hide',
    ],

    data() {
        return {
            loading: {
                submit: false,
                data: false,
            },
            data: {
                enable_journal: true,
                enable_attendence: true,
                force_open: false,
                allow_date_edit: false,
                default_pesantren_state: 'accepted',
                classes: [],
            },
        };
    },
    computed: {},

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
                };
                delete form.classes;
                const response = await api.post(route('pesantren.schedule.action'), form);
                toast.request(response.status, response.message);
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
                    route('pesantren.schedule.show', {
                        id: this.row_id,
                    }),
                );
                this.data = row;
            } finally {
                this.loading.data = false;
            }
        },
    },
    created() {
        if (this.row_id) {
            this.getData();
        }
    },
};
</script>
