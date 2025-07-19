<template>
    <q-card>
        <q-card-section>
            <div class="text-h5">{{ title }}</div>
            <div class="text-caption">
                {{ subtitle }}
                <q-btn
                    round
                    color="primary"
                    class="float-right"
                    icon="mdi-refresh"
                    @click="refresh"
                    flat
                    dense
                    size="sm"
                >
                    <q-tooltip> refresh data </q-tooltip>
                </q-btn>
            </div>

            <template v-if="rows === null || rows.length == 0">
                <loading size="50px" v-if="loading"></loading>
                <no-items v-else iconSize="60px" iconName="mdi-check-circle-outline" text="Belum ada data"></no-items>
            </template>
        </q-card-section>
        <template v-if="!loading && rows && rows.length > 0">
            <q-separator spaced />
            <q-scroll-area
                :style="{
                    height: scrollHeight,
                }"
            >
                <q-list separator>
                    <q-item clickable v-for="row in rows" :key="row.id" @click="showData(row)">
                        <q-item-section>
                            <q-item-label>{{ row.schedule.name }}</q-item-label>
                            <q-item-label v-if="!hideName">{{ row.student.name }}</q-item-label>
                            <q-item-label caption v-if="!hideName">
                                {{ row.student.id_number }} {{ row.class.name }}
                                {{ row.class.school_year }}
                            </q-item-label>
                            <q-item-label v-if="showDate" caption>
                                {{ $moment(row.start_date).format('DD MMM. YYYY') }}
                                s.d. {{ $moment(row.end_date).format('DD MMM. YYYY') }}
                            </q-item-label>
                        </q-item-section>
                    </q-item>
                    <q-item>
                        <q-item-section v-if="hasMorePages && !loading">
                            <q-btn
                                color="primary"
                                size="sm"
                                icon="mdi-refresh"
                                flat
                                @click="loadMore"
                                label="Muat lebih banyak"
                            ></q-btn>
                        </q-item-section>
                        <q-item-section v-if="loading">
                            <loading size="20px" :thickness="2" :horizontal="true" text="Sedang memuat data"></loading>
                        </q-item-section>
                    </q-item>
                </q-list>
            </q-scroll-area>
        </template>

        <slot name="card-bottom" />
    </q-card>
</template>

<script>
import DialogShow from '../dialog/form.vue';
import { api, toast, generateFilter } from '@/scripts';
export default {
    props: {
        filter: Object,
        title: String,
        subtitle: String,
        showDate: Boolean,
        hideName: Boolean,
        showTransfer: Boolean,
        scrollHeight: {
            type: String,
            default: '300px',
        },
        type: {
            type: String,
            default: 'teacher',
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
                    route('pesantren.datatable', {
                        include: 'schedule',
                        ...generateFilter(this.filter),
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
                        type: this.type,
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
