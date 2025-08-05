<template lang="pug">
q-form(@submit="submit")
    q-dialog(ref="dialogRef", @hide="onDialogHide")
        q-card.q-dialog-plugin
            q-toolbar
                .text-h5 {{ __('Form Kegiatan') }}
                template(v-if="detail_mode")
                    q-space
                    q-btn(icon="mdi-close", round, flat, @click="onDialogHide")
            q-separator
            q-card-section
                q-input(
                    :readonly="detail_mode",
                    :label="__('Nama Kegiatan')",
                    v-model="form.nama",
                    hint="",
                    :rules="[$rules.required()]",
                    stack-label
                )
                q-datetime-picker(
                    :readonly="detail_mode",
                    :label="__('Tanggal Mulai Kegiatan')",
                    v-model="form.tanggal_mulai",
                    hint="",
                    :rules="[$rules.required()]",
                    stack-label
                )

                q-datetime-picker(
                    :readonly="detail_mode",
                    :label="__('Tanggal Selesai Kegiatan')",
                    v-model="form.tanggal_selesai",
                    hint="",
                    :rules="[$rules.required()]",
                    stack-label
                )
                q-input(
                    :label="__('Keterangan Kegiatan')",
                    v-model="form.keterangan",
                    type="textarea",
                    stack-label,
                    :readonly="detail_mode"
                )

                q-checkbox(:label="__('Semua asrama')", v-model="form.semua_asrama", :disable="detail_mode")
                SelectAsrama(
                    :readonly="detail_mode",
                    :label="__('Pilih Asrama')",
                    v-if="form.semua_asrama == false",
                    stack-label,
                    multiple,
                    use-chips,
                    v-model="form.asrama"
                )

            q-separator
            q-card-actions(align="right", v-if="!detail_mode")
                q-btn(:label="__('Batal')", @click="onDialogCancel", flat)
                q-btn(
                    color="positive",
                    icon="mdi-content-save",
                    :label="__('Simpan data')",
                    type="submit",
                    :loading="loading.submit",
                    push
                )
</template>

<script setup>
import SelectAsrama from '../../select-asrama.vue';
import { useDialogPluginComponent } from 'quasar';
import { api, toast } from '@/scripts';
import { ref } from 'vue';
const props = defineProps({
    kegiatan: Object,
    detail_mode: Boolean,
});

defineEmits([...useDialogPluginComponent.emits]);

const { dialogRef, onDialogHide, onDialogOK, onDialogCancel } = useDialogPluginComponent();
function onOKClick() {
    onDialogOK();
}

const loading = ref({ submit: false });
const form = ref(
    props.kegiatan
        ? props.kegiatan
        : {
              semua_asrama: false,
              asrama: [],
          },
);
async function submit() {
    loading.value.submit = true;
    try {
        const response = await api.post(route('pesantren_asrama.kegiatan.action'), form.value);
        toast.request(response.status, response.message);
        if (response.status) {
            onDialogOK();
        }
    } finally {
        loading.value.submit = false;
    }
}
</script>
