<template lang="pug">
q-form(@submit="submit")
    q-dialog(ref="dialogRef", @hide="onDialogHide")
        q-card.q-dialog-plugin
            q-card-section
                .text-h5 {{ __('Edit Asrama Siswa') }}
                q-input(v-if="student", :label="__('Siswa')", v-model="student.name", stack-labe, readonly)
                SelectAsrama(:label="__('Pilih Asrama')", v-model="form.asrama_id", stack-label, emitValue, mapOptions)

            q-card-actions(align="right")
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
import { api, toast } from '@/scripts';
import { useDialogPluginComponent } from 'quasar';
import { ref } from 'vue';
const props = defineProps({
    student: Object,
});

defineEmits([...useDialogPluginComponent.emits]);

const { dialogRef, onDialogHide, onDialogOK, onDialogCancel } = useDialogPluginComponent();
function onOKClick() {
    onDialogOK();
}

const loading = ref({ submit: false });
const form = ref({});
async function submit() {
    loading.value.submit = true;
    try {
        const response = await api.post(route('pesantren_asrama.students.assign_asrama'), {
            student_id: props.student.id,
            asrama_id: form.value.asrama_id,
        });
        toast.request(response.status, response.message);
        if (response.status) {
            onDialogOK();
        }
    } finally {
        loading.value.submit = false;
    }
}
</script>
