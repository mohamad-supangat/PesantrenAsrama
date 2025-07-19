<template lang="pug">
q-form(@submit="submit")
    q-dialog(ref='dialog' @hide="onDialogHide" persistent)
        q-card.q-dialog-plugin(style='width: 600px; max-width; 99.5%')
            q-card-section(v-if="!detail_mode")
                .text-h5 {{ (row_id ? "Ubah" : "Tambah") + " Jurnal" }}
            q-toolbar(v-else)
                .text-h5 Lihat Journal Harian
                q-space
                q-btn(icon='mdi-close' @click="onCancelClick" round flat)
            no-items(:loading="loading.data || !pesantren" v-if="!data || !pesantren")
            q-card-section(v-if="data && pesantren")
                .row.q-col-gutter-md
                    .col-12.col-md-6
                        .q-gutter-sm
                            div
                                label Tanggal kegiatan
                                QDatetimePicker(outlined :readonly="detail_mode" v-model="data.activity_date" dense type='date' :rules="[$rules.required()]")
                            div
                                label Jam kegiatan
                                q-input(outlined :readonly="detail_mode" v-model="data.activity_time" dense mask='time' :rules="[$rules.required()]")
                                    template(v-slot:append v-if="!detail_mode")
                                        q-icon.cursor-pointer(name='mdi-clock-outline')
                                            q-popup-proxy(cover transition-show='scale' transition-hide='scale')
                                                q-time(v-model="data.activity_time" format24h)
                                                    .row.items-center.justify-end
                                                        q-btn(v-close-popup label='Ok' icon="mdi-check"  color='primary' flat)
                            div
                                label Judul Kegiatan
                                q-input(:readonly="detail_mode" outlined v-model="data.competence" dense)
                            div
                                label Uraian Kegiatan
                                q-input(:readonly="detail_mode" type='textarea' outlined v-model="data.description" dense :rules="[$rules.required()]")
                            div(v-if="data.is_confirmed")
                                label di konfirmasi
                                div {{ $moment(data.confirm_at).format("DD MMM. YYYY") }}

                                    | {{ data.teacher.name }}
                                div
                                    b {{ data.confirm_note }}
                    .col-12.col-md-6

                        q-banner.bg-grey.text-white.q-my-sm.text-italic.rounded
                          | Fitur upload foto kegiatan sudah di perbaiki
                        div
                            label Foto Kegiatan
                            div(v-if="data.photo_url")
                                q-img(:src="data.photo_url")
                                    q-btn.absolute.all-pointer-events(v-if="!detail_mode" size='sm' icon='mdi-trash-can' round color='red' @click="data.photo_url = null" style='top: 8px; left: 8px')
                                        q-tooltip Hapus foto
                            q-separator
                            template(v-if="!detail_mode")
                                div(v-if="tmp.photo_uri")
                                    q-img(:src="tmp.photo_uri")
                                        q-btn.absolute.all-pointer-events(v-if="!detail_mode" size='sm' icon='mdi-trash-can' round color='red' @click="tmp.photo_uri = null" style='top: 8px; left: 8px')
                                            q-tooltip Hapus foto
                                q-file(v-else accept='.jpg, image/*' @update:model-value="selectFile" outlined label='Pilih gambar' hint='Klik untuk menambah / mengubah foto yang sudah ada' dense)
            q-card-actions(v-if="!detail_mode")
                div
                    q-btn(color='positive' rounded type='submit' :loading="loading.submit" icon='mdi-content-save' :label="data.id ? 'Simpan perubahan' : 'Submit'")
                    q-btn.q-ml-md(rounded flat label='Batal' @click="onCancelClick")
            .text-right
                small {{ row_id }}

</template>
<script>
import ImageCropp from '@/views/components/dialogs/cropper.vue';
import { api, toast, moment } from '@/scripts';
import { genFormData as jsonToFormData } from '@/scripts';
export default {
    props: {
        pesantren_id: String,
        row_id: String,
        detail_mode: Boolean,
    },
    emits: [
        // REQUIRED
        'ok',
        'hide',
    ],

    data() {
        return {
            pesantren: null,
            loading: {
                submit: false,
                data: false,
            },

            data: {
                pesantren: {},
                photo: null,
                pesantren_id: this.pesantren_id,
                activity_date: this.$moment().format('YYYY-MM-DD'),
            },
            tmp: {
                photo_uri: null,
                photo_blob: null,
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
                let data = this.data;
                if (this.tmp.photo_uri && this.tmp.photo_blob) {
                    data['photo'] = this.tmp.photo_blob;
                }
                const response = await api.post(route('pesantren.journal.action'), jsonToFormData(data), {
                    headers: { 'Content-Type': 'multipart/form-data' },
                });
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
                    route('pesantren.journal.show', {
                        id: this.row_id,
                    }),
                );

                this.getPesantren(row.pesantren_id);
                this.data = {
                    ...row,
                    photo: null,
                    photo_url: row.photo ? row.photo.url : null,
                };
            } finally {
                this.loading.data = false;
            }
        },

        // if select file // jalankan dialog
        selectFile(file) {
            this.$q
                .dialog({
                    component: ImageCropp,
                    parent: this,
                    componentProps: {
                        file: file,
                        aspectRatio: 1.3333333333333333,
                    },
                })
                .onOk((data) => {
                    this.tmp.photo_uri = data.canvas.toDataURL();
                    this.data.photo_url = null;
                    data.canvas.toBlob((blob) => {
                        this.tmp.photo_blob = blob;
                    });
                    /* this.refresh(); */
                });
        },
        async getPesantren(id) {
            const pesantren = await api.get(
                route(
                    'pesantren.show',
                    { id: id },
                    {
                        include: 'major',
                    },
                ),
            );
            this.pesantren = pesantren;
        },
    },
    async created() {
        if (this.pesantren_id) {
            this.getPesantren(this.pesantren_id);
        }
        if (this.row_id) {
            this.getData();
        }
    },
};
</script>
