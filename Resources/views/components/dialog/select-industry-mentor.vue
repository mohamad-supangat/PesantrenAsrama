<template>
    <q-form @submit="submit">
        <q-dialog ref="dialog" @hide="onDialogHide" persistent>
            <q-card class="q-dialog-plugin">
                <q-card-section>
                    <div class="text-h5">Pilih Pembimbing Industri Pesantren</div>
                </q-card-section>
                <q-card-section class="text-center">
                    <h5>{{ industry.name }}</h5>

                    <SelectApi
                        :url="$route('industries.mentors.datatable')"
                        v-model="data.industry_mentor"
                        outlined
                        optionLabel="name"
                        optionValue="id"
                        mapOptions
                        :filter="{
                            industry_id: industry.id,
                        }"
                        hint="Silahkan buat data mentor baru jika belum tersedia / update data baru jika ada perubahan data"
                        :rules="[$rules.required()]"
                    >
                        <template v-slot:selected-item="{ props }" v-if="data.industry_mentor">
                            <div>
                                <div>{{ props.opt.name }}</div>
                                <div class="text-grey">{{ props.opt.job }} | {{ props.opt.phone_number }}</div>
                            </div>
                        </template>
                        <template v-slot:option="{ props }">
                            <q-item-section>
                                <div>
                                    <div>{{ props.opt.name }}</div>
                                    <div class="text-grey">{{ props.opt.job }} | {{ props.opt.phone_number }}</div>
                                </div>
                            </q-item-section>
                        </template>
                    </SelectApi>
                </q-card-section>

                <q-card-actions class="justify-center" v-if="!data.industry_mentor">
                    <q-btn
                        @click="addNewMentor"
                        label="Buat data Pembimbing baru"
                        color="secondary"
                        icon="mdi-plus"
                        push
                    />
                </q-card-actions>
                <q-card-actions>
                    <div>
                        <q-btn
                            color="positive"
                            rounded
                            type="submit"
                            :loading="loading.submit"
                            icon="mdi-content-save"
                            :label="data.id ? 'Simpan perubahan' : 'Submit ' + title"
                        ></q-btn>
                        <q-btn class="q-ml-md" rounded flat label="Batal" @click="onCancelClick" />
                    </div>
                </q-card-actions>
            </q-card>
        </q-dialog>
    </q-form>
</template>
<script>
import { api, toast, moment } from '@/scripts';
import MentorFormDialog from '@Industry/views/components/dialogs/mentors/form.vue';

export default {
    props: {
        industry_mentor: Object,
        pesantren_id: String,
        industry: Object,
    },
    emits: [
        // REQUIRED
        'ok',
        'hide',
    ],

    data() {
        return {
            api: {
                mentor: api,
            },
            title: 'Pembimbing Industri',
            loading: {
                submit: false,
                data: false,
            },

            data: {
                industry_mentor: null,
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

        // add mentor dialog form
        addNewMentor() {
            this.$q
                .dialog({
                    component: MentorFormDialog,
                    parent: this,
                    componentProps: {
                        industry: this.industry,
                    },
                })
                .onOk((result) => {
                    this.data.industry_mentor = result.industry_mentor;

                    /* this.$refs.table.refresh(); */
                });
        },

        async submit() {
            this.loading.submit = true;
            try {
                const response = await api.post(
                    route('pesantren.select_industry_mentor', {
                        pesantren_id: this.pesantren_id,
                        industry_mentor_id: this.data.industry_mentor.id,
                    }),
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
                const row = await api.show(this.row_id);
                this.data = row;
            } finally {
                this.loading.data = false;
            }
        },
    },
    created() {
        if (this.industry_mentor) {
            this.data.industry_mentor = this.industry_mentor;
        }
    },
};
</script>
