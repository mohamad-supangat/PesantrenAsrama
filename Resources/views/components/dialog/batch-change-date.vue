<template lang="pug">
q-form(@submit="submit")
    q-dialog(ref="dialogRef", @hide="onDialogHide")
        q-card.q-dialog-plugin
            q-card-section
                .text-h5 {{ __('Ubah Tanggal Pesantren Masal') }}
                <!-- div {{ ids }} -->

            q-card-section
                .q-gutter-md
                    q-banner.bg-blue.rounded.text-white
                        strong Semua data yang di tandai akan di ubah semua tanggal Pesantren dengan tanggal yang baru !!
                        template(v-slot:avatar)
                            q-icon(name="mdi-information-outline", color="white")
                    div
                        label Tgl. Mulai Pesantren
                        QDatetimePicker(
                            hint="Tgl. pertama siswa masuk ke industri",
                            v-model="form.start_date",
                            outlined,
                            :rules="[$rules.required()]"
                        )

                    div
                        label Tgl. Selesai Pesantren
                        QDatetimePicker(
                            hint="Tgl. terakhir siswa masuk ke industri",
                            v-model="form.end_date",
                            outlined,
                            :rules="[$rules.required()]"
                        )
                    div
                        label Status Siswa Pesantren
                        q-select(
                            v-model="form.state",
                            mapOptions,
                            emitValue,
                            outlined,
                            stack-label,
                            :options="statusOptions",
                            :rules="[$rules.required()]"
                        )

            q-card-actions(align="right")
                q-btn(
                    rounded,
                    color="positive",
                    label="Simpan data",
                    icon="mdi-content-save",
                    type="submit",
                    :loading="loading.submit"
                )
                q-btn(label="Batal", flat, @click="onDialogCancel")
</template>

<script setup>
import { useDialogPluginComponent, Dialog } from 'quasar';
import { ref } from 'vue';
import { api, toast } from '@/scripts';
const props = defineProps({
    ids: {
        type: Array,
        required: true,
    },
    start_date: String,
    end_date: String,
});

defineEmits([...useDialogPluginComponent.emits]);

const { dialogRef, onDialogHide, onDialogOK, onDialogCancel } = useDialogPluginComponent();
function onOKClick() {
    onDialogOK();
}

const form = ref({
    start_date: props.start_date,
    end_date: props.end_date,
    state: null,
});

const statusOptions = [
    {
        label: 'Menunggu konfirmasi sekolah',
        value: 'proccess',
    },
    {
        label: 'Sedang Pesantren',
        value: 'accepted',
    },
    {
        label: 'Selesai Pesantren',
        value: 'done',
    },
];

const loading = ref({
    submit: false,
});

async function submit() {
    Dialog.create({
        title: 'Lanjutkan',
        message: `Apakah data yang di masukan sudah benar ?`,
        ok: {
            label: 'Lanjutkan',
        },
        cancel: 'Batal',
        persistent: true,
    }).onOk(async () => {
        loading.value.submit = true;
        try {
            const response = await api.post(route('pesantren.batch_action_change_date'), {
                ids: props.ids,
                start_date: form.value.start_date,
                end_date: form.value.end_date,
                state: form.value.state,
            });
            toast.request(response.status, response.message);
            if (response.status) {
                onDialogOK();
            }
        } finally {
            loading.value.submit = false;
        }
    });
}
</script>
