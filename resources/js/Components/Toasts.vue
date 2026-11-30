<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { CircleAlert, CircleCheck, X } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { basket } from '@/lib';

// Flash messages, basket notices and the loading overlay for slow networks.
const page = usePage();
const closed = ref(false);
const busy = ref(false);
const message = computed(() => page.props.flash?.error || page.props.flash?.success || '');
watch(() => page.props.flash, () => (closed.value = false));

let timer;
const stops = [];
onMounted(() => {
    stops.push(router.on('start', () => {
        clearTimeout(timer);
        timer = setTimeout(() => (busy.value = true), 450);
    }));
    stops.push(router.on('finish', () => {
        clearTimeout(timer);
        busy.value = false;
    }));
});
onBeforeUnmount(() => stops.forEach((stop) => stop()));
</script>

<template>
    <div v-if="busy" class="fixed inset-0 z-[60] grid place-items-center bg-canvas/60" role="status">
        <div class="flex items-center gap-3 rounded-full bg-white px-5 py-3 font-semibold shadow-xl">
            <span class="size-6 animate-spin rounded-full border-4 border-soft border-t-clay"></span>Loading
        </div>
    </div>
    <div class="pointer-events-none fixed inset-x-3 bottom-20 z-50 grid justify-items-center gap-2 lg:bottom-5" aria-live="polite">
        <div v-if="message && !closed" class="pointer-events-auto flex max-w-lg items-center gap-3 rounded-2xl px-4 py-3 text-white shadow-xl" :class="page.props.flash?.error ? 'bg-[#7c2f27]' : 'bg-deep'">
            <component :is="page.props.flash?.error ? CircleAlert : CircleCheck" class="size-5 shrink-0" aria-hidden="true" />{{ message }}
            <button type="button" aria-label="Close message" @click="closed = true"><X class="size-4" /></button>
        </div>
        <div v-if="basket.notice" class="rounded-full bg-deep px-4 py-2 text-sm text-white shadow-xl">{{ basket.notice }}</div>
    </div>
</template>
