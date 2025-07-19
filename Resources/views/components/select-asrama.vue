<template>
    <SelectApi :url="$route('pesantren_asrama.asrama.datatable')" include="teacher" option-value="id">
        <template v-slot:selected-item="{ props }">
            <div class="flex justify-between">
                <q-item-label>
                    {{ props.opt.name }}
                    <template v-if="props.opt.teacher">({{ props.opt.teacher.name }})</template></q-item-label
                >
            </div>
        </template>

        <template v-slot:option="{ props }">
            <q-item-section>
                <q-item-label> {{ props.opt.name }}</q-item-label>
                <q-item-label caption v-if="props.opt.teacher">
                    {{ props.opt.teacher.name }}
                </q-item-label>
            </q-item-section>
        </template>
    </SelectApi>
</template>
