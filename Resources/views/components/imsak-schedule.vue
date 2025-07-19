<style lang="scss">
#table-header {
    height: 65vh;

    thead tr:first-child th {
        background-color: var(--q-primary);
    }

    thead tr th {
        // display: none;
        position: sticky;
        z-index: 1;
    }

    thead tr:first-child th {
        top: 0;
    }
}
</style>
<template lang="pug">
.text-center.text-h5 Jadwal Imsakiyah Ramadhan {{ hijri.getFullYear() }} H / {{ today.getFullYear() }} M
.text-center.text-h5 {{ data.city }}
q-separator(spaced)
.row.q-col-gutter-md.justify-center
    .col-12.col-sm-6
        q-select(:options="cities", v-model="data.city", outlined, label="Kota / Kabupaten")

    .col-12
        Loading(v-if="loading")
        q-markup-table#table-header(v-else)
            thead.bg-primary.text-white
                tr
                    th Tanggal
                    th(align="center") Imsak
                    th(align="center") Subuh
                    th(align="center") Terbit
                    th(align="center") Dhuha
                    th(align="center") Dzuhur
                    th(align="center") Ashar
                    th(align="center") Maghrib
                    th(align="center") Isya

            tbody
                tr(v-for="row in data.schedules", :key="row.tanggal")
                    td {{ row.tanggal }}
                    td(align="center") {{ row.imsyak }}
                    td(align="center") {{ row.shubuh }}
                    td(align="center") {{ row.terbit }}
                    td(align="center") {{ row.dhuha }}
                    td(align="center") {{ row.dzuhur }}
                    td(align="center") {{ row.ashr }}
                    td(align="center") {{ row.magrib }}
                    td(align="center") {{ row.isya }}
</template>
<script setup>
import '../../js/hijri-date.js';
import { ref, watch } from 'vue';
import axios from 'axios';

const props = defineProps({
    defaultProvince: String,
    defaultCity: String,
});

const loading = ref(false);
const today = new Date();
const hijri = today.toHijri();

const cities = ref([]);
const provinces = ref([]);

const data = ref({
    province: '',
    city: '',
    schedules: [],
});

const getCities = async function () {
    const response = await axios.get(`https://raw.githubusercontent.com/lakuapik/jadwalsholatorg/master/kota.json`);
    console.log('list kab / kota', response.data);
    cities.value = response.data;

    if (props.defaultCity) {
        data.value.city = props.defaultCity;
    } else {
        data.value.city = cities.value[0];
    }
};
getCities();

// const getProvinsi = async function () {
//   const response = await axios.get(
//     `https://equran.id/api/v2/imsakiyah/provinsi`,
//   );
//   console.log("list provinsi", response);
//   for (const province of response.data.data) {
//     provinces.value.push(province);
//   }
//
//   if (props.defaultProvince) {
//     data.value.province = props.defaultProvince;
//   } else {
//     data.value.province = provinces.value[0];
//   }
// };
// getProvinsi();

const getImsak = async function () {
    loading.value = true;
    const response = await axios.get(
        `https://raw.githubusercontent.com/lakuapik/jadwalsholatorg/master/adzan/${data.value.city}/${moment().format('Y')}/${moment().format('MM')}.json`,
    );
    console.log('jadwal imsak', response);
    data.value.schedules = response.data;
    loading.value = false;
};

// watch(
//   () => data.value.province,
//   () => {
//     getCities();
//   },
// );
watch(
    () => data.value.city,
    () => {
        getImsak();
    },
);
</script>
