<template lang="pug">
q-form(@submit="submit")
    q-dialog(ref="dialog", @hide="onDialogHide", persistent)
        q-card.q-dialog-plugin
            q-card-section(v-if="!detail_mode")
                .text-h5 {{ (row_id ? 'Ubah' : 'Tambah') + ' Asrama Pesantren' }}
            q-toolbar(v-else)
                .text-h5 Asrama Pesantren
                q-space
                q-btn(icon="mdi-close", round, flat, @click="onCancelClick")
            Loading(v-if="loading.data")
            q-separator
            q-card-section.scroll(v-if="!loading.data", style="max-height: 68vh")
                .q-gutter-sm
                    q-input.required(
                        :label="__('Nama Asrama')",
                        :readonly="detail_mode",
                        v-model="data.name",
                        :rules="[$rules.required()]"
                    )
                    SelectTeacher(:label="__('Wali Asrama')", :readonly="detail_mode", v-model="data.teacher")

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
import SelectTeacher from '@Teacher/views/components/select-teacher.vue';
import { api, toast, moment } from '@/scripts';
export default {
    props: {
        row_id: String,
        detail_mode: Boolean,
    },
    components: {
        SelectTeacher,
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
                name: null,
                teacher: null,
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
                const response = await api.post(route('pesantren_asrama.asrama.action'), form);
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
                    route('pesantren_asrama.asrama.show', {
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
