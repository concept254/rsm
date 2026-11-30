<script setup>
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Pagination from './Pagination.vue';

// "Show all N items" under a first page of results; page links if there are very many.
const props = defineProps({ data: Object });
const busy = ref(false);
const showAll = () => {
    const url = new URL(window.location.href);
    url.searchParams.set('all', '1');
    url.searchParams.delete('page');
    router.get(url.pathname + url.search, {}, { preserveState: true, preserveScroll: true, onStart: () => (busy.value = true), onFinish: () => (busy.value = false) });
};
</script>

<template>
    <div v-if="data.total > data.data.length && data.current_page === 1 && data.per_page < 100" class="mt-10 text-center">
        <button type="button" class="btn !min-w-64" :disabled="busy" @click="showAll">{{ busy ? 'Loading' : `Show all ${data.total} items` }}</button>
    </div>
    <Pagination v-else :data="data" />
</template>
