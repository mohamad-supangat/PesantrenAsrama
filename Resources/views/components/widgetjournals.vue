<template lang="pug">
q-card
    q-card-section
        .text-h5 {{ title }}
        .text-caption {{ subtitle }}
            q-btn.float-right(round, color="primary", icon="mdi-refresh", @click="refresh", flat, dense, size="sm")
                q-tooltip refresh data
        template(v-if="rows === null || rows.length == 0")
            no-items(:loading="loading", iconSize="60px", text="Belum ada data")
    template(v-if="!loading && rows && rows.length > 0")
        q-separator(spaced)
        q-scroll-area(v-if="!loading && rows && rows.length > 0", :style="{ height: scrollHeight }")
            q-list(separator)
                q-item(clickable, v-for="row in rows", :key="row.id", @click="showData(row)")
                    q-item-section
                        q-item-label.flex.justify-between(v-if="$auth.type() != 'student'")
                            div {{ row.student.name }}
                            div {{ row.class.name }}
                        q-item-label(caption) {{ $moment(row.date).format('DD MMM. YYYY') }}
                            | |
                            | {{ row.type }}
                            | |
                            | {{ row.hours_in_day }}
                            | Jam Kerja
                        q-item-label {{ row.description }}
                        q-item-label(caption, v-if="!row.confirm_at")
                            span.text-red Absensi belum di konfirmasi
                        q-item-label(v-else, :class="{ 'flex justify-between': true, 'text-red': !row.is_confirmed }")
                            div
                                div {{ row.is_confirmed ? 'di Konfirmasi' : 'di tolak :' }}
                                    | :
                                    | {{ $moment(row.confirm_at).format('DD MMM. YYYY') }}
                                div(v-if="row.teacher") {{ row.teacher.name }}
                            div
                                b {{ row.confirm_note }}
                q-item
                    q-item-section(v-if="hasMorePages && !loading")
                        q-btn(
                            color="primary",
                            size="sm",
                            icon="mdi-refresh",
                            flat,
                            @click="loadMore",
                            label="Muat lebih banyak"
                        )
                    q-item-section(v-if="loading")
                        loading(size="20px", :thickness="2", :horizontal="true", text="Sedang memuat data")
    slot(name="footer")
</template>

<script>
import DialogShow from '../dialog/attendence/form.vue';
import { api, toast } from '@/scripts';
export default {
    props: {
        filter: Object,
        title: String,
        subtitle: String,
        scrollHeight: {
            type: String,
            default: '300px',
        },
    },
    // name: 'ComponentName',
    data() {
        return { page: 1, rows: [], hasMorePages: false, loading: false };
    },
    methods: {
        async getRows() {
            const self = this;
            self.loading = true;
            try {
                const data = await api.get(
                    route('pesantren.attendence.datatable', {
                        filter: this.filter,
                        include: 'teacher',
                        append: this.$auth.type() != 'student' ? 'student,class' : null,
                    }),
                );
                self.hasMorePages = data.hasMorePages;
                data.rows.forEach((row) => {
                    self.rows.push(row);
                });
            } finally {
                self.loading = false;
            }
        },
        loadMore() {
            this.page++;
            this.getRows();
        },
        refresh() {
            this.page = 1;
            this.rows = [];
            this.getRows();
        },
        showData(row) {
            this.$q
                .dialog({
                    component: DialogShow,
                    parent: this,
                    componentProps: {
                        row_id: row.id,
                        detail_mode: true,
                    },
                })
                .onDismiss(() => {
                    this.refresh();
                });
        },
    },
    created() {
        this.getRows();
    },
};
</script>
