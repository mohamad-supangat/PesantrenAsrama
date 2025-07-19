<template lang="pug">
q-select(:options="options.filtered_surah", use-input, @filter="filterFn")
</template>
<script setup>
import { ref } from 'vue';
import axios from 'axios';

const options = ref({
    surah: [],
    filtered_surah: [],
});

function filterFn(val, update, abort) {
    update(() => {
        const needle = val.toLowerCase();
        options.value.filtered_surah = options.value.surah.filter((v) => v.toLowerCase().indexOf(needle) > -1);
    });
}

const getSurah = async function () {
    const response = await axios.get(`https://equran.id/api/v2/surat`);
    console.log('list surah', response);
    for (const surah of response.data.data) {
        // console.log(surah);
        options.value.surah.push(surah.namaLatin);
        options.value.filtered_surah.push(surah.namaLatin);
    }
};

getSurah();
</script>
