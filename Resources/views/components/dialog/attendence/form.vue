<template>
    <q-form @submit="submit">
        <q-dialog ref="dialog" @hide="onDialogHide">
            <q-card class="q-dialog-plugin" style="width: 1000px; max-width; 99.5%">
                <q-card-section v-if="!detail_mode">
                    <div class="text-h5">
                        {{ (row_id ? 'Ubah' : 'Tambah') + ' Absensi Harian' }}
                    </div>
                </q-card-section>
                <q-toolbar v-else>
                    <div class="text-h5">Lihat Absen Harian</div>
                    <q-space />
                    <q-btn icon="mdi-close" @click="onCancelClick" round flat />
                </q-toolbar>
                <q-separator />

                <no-items :loading="loading.data" v-if="!data" />
                <q-card-section v-if="data" class="scroll" style="max-height: 70vh">
                    <div class="row q-col-gutter-md">
                        <div class="col-12 col-md-6">
                            <div class="q-gutter-sm">
                                <div>
                                    <label>Tanggal</label>
                                    <QDatetimePicker
                                        outlined
                                        :readonly="detail_mode"
                                        v-model="data.date"
                                        dense
                                        type="date"
                                        :rules="[$rules.required()]"
                                    />
                                </div>

                                <div>
                                    <label>Absensi Sholat Wajib</label>
                                    <q-select
                                        :readonly="detail_mode"
                                        outlined
                                        v-model="data.type"
                                        :options="[0, 1, 2, 3, 4, 5]"
                                        dense
                                    />

                                    <q-checkbox
                                        v-if="!detail_mode"
                                        v-model="data.menstruation"
                                        label="Centang jika sedang haid / berhalangan"
                                        :readonly="detail_mode"
                                    />
                                    <span v-if="detail_mode && data.menstruation" class="text-bold">
                                        ( Haid / Berhalangan)
                                    </span>
                                </div>

                                <q-separator />
                                <template v-if="true">
                                    <div v-for="(item, key) in data.boolean_details" :key="key">
                                        <div v-if="typeof item === 'object'" class="row q-col-gutter-sm">
                                            <div class="col-12">
                                                <strong>{{ generateTitle(key) }}</strong>
                                            </div>
                                            <div v-for="(subitem, subkey) in item" :key="subkey" class="col-6">
                                                <q-checkbox
                                                    :disable="detail_mode"
                                                    v-model="data.boolean_details[key][subkey]"
                                                    :label="generateTitle(subkey)"
                                                />
                                            </div>
                                        </div>
                                        <div v-else class="q-ml-2 col-12">
                                            <q-checkbox
                                                :disable="detail_mode"
                                                v-model="data.boolean_details[key]"
                                                :label="generateTitle(key)"
                                            />
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="q-gutter-sm">
                                <template v-if="true">
                                    <div v-for="(item, key) in data.string_details" :key="key">
                                        <div v-if="typeof item === 'object'" class="row">
                                            <div class="col-12">
                                                <q-checkbox
                                                    :disable="detail_mode"
                                                    v-model="data.string_details[key].status"
                                                    :label="generateTitle(key)"
                                                />
                                            </div>
                                            <template v-if="data.string_details[key].status">
                                                <div
                                                    v-for="(subitem, subkey) in item.details"
                                                    :key="subkey"
                                                    class="col-12"
                                                >
                                                    <SelectSurah
                                                        v-if="subkey.includes('surat') && key.includes('quran')"
                                                        use-input
                                                        :rules="[$rules.required()]"
                                                        v-model="data.string_details[key].details[subkey]"
                                                        :label="generateTitle(subkey)"
                                                        outlined
                                                        dense
                                                        stackLabel
                                                    />

                                                    <q-input
                                                        v-else
                                                        :rules="[$rules.required()]"
                                                        v-model="data.string_details[key].details[subkey]"
                                                        :label="generateTitle(subkey)"
                                                        :type="subkey.includes('materi') ? 'textarea' : null"
                                                        outlined
                                                        dense
                                                        stackLabel
                                                    />
                                                </div>
                                            </template>
                                        </div>
                                        <div v-else class="q-ml-2 col-12"></div>
                                    </div>
                                </template>
                                <q-separator />
                                <div>
                                    <label>Uraian Keterangan / lain - lain</label>
                                    <q-input
                                        :readonly="detail_mode"
                                        type="textarea"
                                        outlined
                                        v-model="data.description"
                                        dense
                                        placeholder="Misal: ketiduran, perjalan jauh, naik kereta / pesawat"
                                    />
                                </div>

                                <div v-if="data.is_confirmed">
                                    <label>di konfirmasi</label>
                                    <div>
                                        {{ $moment(data.confirm_at).format('DD MMM. YYYY') }}
                                        {{ data.teacher.name }}
                                    </div>
                                    <div>
                                        <b>{{ data.confirm_note }}</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </q-card-section>
                <q-separator />
                <q-card-actions v-if="!detail_mode">
                    <div>
                        <q-btn
                            color="positive"
                            rounded
                            type="submit"
                            :loading="loading.submit"
                            icon="mdi-content-save"
                            :label="data.id ? 'Simpan perubahan' : 'Simpan Data'"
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
import { api, toast } from '@/scripts';
import SelectSurah from '../../../components/select-surah.vue';
export default {
    components: { SelectSurah },
    props: {
        pesantren_id: String,
        row_id: String,
        detail_mode: Boolean,
        show_type_input: {
            type: Boolean,
            default: false,
        },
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
                pesantren_id: this.pesantren_id,
                date: this.$moment().format('YYYY-MM-DD'),
                type: 0,
                boolean_details: {
                    puasa: false,
                    shalat_wajib: {
                        subuh: false,
                        jamaah_subuh: false,
                        duhur: false,
                        ashar: false,
                        mahrib: false,
                        isya: false,
                    },
                    shalat_sunah: {
                        tarawih: false,
                        witir: false,
                        tahajud: false,
                        dluha: false,
                    },
                },
                string_details: {
                    shalat_jumat: {
                        status: false,
                        details: {
                            nama_imam: '',
                            nama_khatib: '',
                            nama_masjib: '',
                            materi_ceramah: '',
                        },
                    },
                    tadarus_alquran: {
                        status: false,
                        details: {
                            surat: '',
                            ayat: '',
                            tempat: '',
                        },
                    },
                    kultum_subuh: {
                        status: false,
                        details: {
                            nama_ustadz: '',
                            nama_masjid: '',
                            materi: '',
                        },
                    },
                },
                menstruation: false,
            },
        };
    },
    computed: {},
    methods: {
        generateTitle(text) {
            return text
                .replace(/_/g, ' ')
                .toLowerCase()
                .replace(/(?<= )[^\s]|^./g, (a) => a.toUpperCase());
        },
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
                const response = await api.post(route('pesantren.attendence.action'), {
                    ...this.data,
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
                    route('pesantren.attendence.show', {
                        id: this.row_id,
                    }),
                );

                if (!this.detail_mode && row.details === null) {
                    row.details = this.data.details;
                    row.string_details = this.data.string_details;
                }

                this.data = {
                    ...row,
                    photo: null,
                    photo_url: row.photo ? row.photo.url : null,
                };
            } finally {
                this.loading.data = false;
            }
        },
    },

    watch: {
        'data.type'() {
            this.data.start_time = this.$moment().format('hh:mm');
            this.data.end_time = this.$moment().format('hh:mm');
        },
    },
    created() {
        if (this.row_id) {
            this.getData();
        }
    },
    mounted() {},
};
</script>
