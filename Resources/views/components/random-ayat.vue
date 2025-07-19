<style lang="scss" scoped>
@font-face {
    font-family: surahName;
    src: url('https://quran.kemenag.go.id/css/aldhabi.ttf');
}

.arab {
    font-family: inherit;
    font-size: inherit;
    font-weight: inherit;
    font-style: inherit;
    line-height: inherit;
}

.arab {
    font-family: fontArab !important;
    font-size: 1.8rem;
    line-height: 65px;
    margin-top: 5px;
    margin-right: 0;
    direction: rtl;
}
</style>
<template lang="pug">
q-card(v-if="ayat")
    <!-- q-card-section -->
        .text-center.text-title.text-h5 Potongan Ayat Suci Al-Quran
        <!-- .arab.text-right {{ ayat.arab }} -->
        img(:src="ayat.image.secondary", style="max-width: 100%; float: right")
        .text-right(style="clear: both") {{ ayat.translation }}
</template>
<script setup>
import { ref } from 'vue';
// import { api } from "@/scripts";
import axios from 'axios';
const ayat = ref(null);
const surah = ref([]);

const getSurah = async function () {
    const response = await axios.get(`https://equran.id/api/v2/surat`);
    console.log('list surah', response);
    surah.value = response.data.data;
};

getSurah();
async function getRandomSurah() {
    const response = await axios.get('https://quran-api-id.vercel.app/random');
    console.log(response);
    ayat.value = response.data;
}
getRandomSurah();
</script>
