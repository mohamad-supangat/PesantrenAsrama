<template lang="pug">
q-card
    q-card-section
        .text-h6 {{ __('Grafik Aktifitas Absensi ') }}
        VChart(:option="chartOption", style="min-height: 300px")
</template>
<script setup>
import { ref, computed } from 'vue';
import { api } from '@/scripts';
import { use as chartUse } from 'echarts/core';
import { CanvasRenderer } from 'echarts/renderers';
import { LineChart } from 'echarts/charts';
import { ToolboxComponent, TooltipComponent, GridComponent, LegendComponent } from 'echarts/components';
import VChart from 'vue-echarts';

chartUse([ToolboxComponent, TooltipComponent, GridComponent, LegendComponent, LineChart, CanvasRenderer]);

const props = defineProps({
    schedule_id: String,
});

const dates = ref([]);
const activities = ref({
    student: [],
    teacher: [],
});

const chartOption = computed(() => {
    return {
        tooltip: {
            trigger: 'axis',
            axisPointer: {
                type: 'shadow',
            },
        },
        legend: {},
        grid: {
            bottom: '1',
            containLabel: true,
        },
        xAxis: {
            type: 'category',
            data: dates.value,
            axisLabel: {
                // show: true,
                interval: 0,
                rotate: 50,
            },
        },
        yAxis: {
            type: 'value',
        },
        series: [
            {
                name: 'Aktifitas Guru (Mengkonfirmasi)',
                type: 'line',
                data: activities.value.teacher,
            },
            {
                name: 'Aktifitas Siswa',
                type: 'line',
                data: activities.value.student,
            },
        ],
    };
});
async function getData() {
    const data = await api.get(
        route('pesantren.attendence.activities', {
            schedule_id: props.schedule_id,
        }),
    );
    dates.value = data.dates;
    activities.value.teacher = data.activities.teacher;
    activities.value.student = data.activities.student;
    console.log(data);
}

getData();
</script>
