<template lang="pug">
q-form
    q-card
        q-toolbar
            .text-h5 Form Sertifikat
            q-space
            q-btn(
                icon="mdi-printer",
                color="blue",
                size="sm",
                push,
                label="Cetak Sertifikat",
                @click="printDocument(pesantren_id, 'certificate')"
            )
        no-items(v-if="!data", :loading="loading.data")
        q-card-section(v-else)
            .row.q-col-gutter-md
                .col-6
                    q-markup-table(dense, separator="cell", border)
                        thead
                            tr
                                th.text-center.text-bold(colspan="3") ASPEK TEKNIK
                            tr
                                th No.
                                th Bidang Pekerjaan/Kompetensi
                                th Nilai (Angka)

                        tbody
                            tr(v-for="(row, index) in data.major", :key="index")
                                td.text-center {{ index + 1 }}
                                td {{ row.label }}
                                td.text-center
                                    input.text-center(name="", v-model="row.value", type="number")

                .col-6
                    q-markup-table(dense, separator="cell", border)
                        thead
                            tr
                                th.text-center.text-bold(colspan="3") ASPEK NON TEKNIK
                            tr
                                th No.
                                th Komponen Penilaian
                                th Nilai (Angka)
                        tbody
                            tr(v-for="(row, index) in data.general", :key="index")
                                td.text-center {{ index + 1 }}
                                td {{ row.label }}
                                td.text-center
                                    input.text-center(name="", v-model="row.value", type="number")

            q-btn(
                color="positive",
                @click="submit",
                label="Simpan data nilai sertifikat",
                push,
                :loading="loading.submit",
                icon="mdi-content-save"
            )
</template>
<script charset="utf-8">
export default {
    props: {
        pesantren_id: {
            type: String,
            required: true,
        },
    },
    data() {
        return {
            loading: {
                data: false,
                submit: false,
            },
            data: null,
        };
    },
    methods: {
        async getData() {
            this.loading.data = true;
            try {
                const row = await api.getCertificate(this.pesantren_id);
                this.data = row;
            } finally {
                this.loading.pesantren = false;
            }
        },
        async submit() {
            this.loading.submit = true;
            try {
                const response = await api.saveAssessment('certificate', this.pesantren_id, {
                    data: this.data,
                });

                this.$toast.request(response.status, response.message);
            } finally {
                this.loading.submit = false;
            }
        },
        printDocument() {},
    },
    created() {
        if (this.pesantren_id) {
            this.getData();
        }
    },
};
</script>
