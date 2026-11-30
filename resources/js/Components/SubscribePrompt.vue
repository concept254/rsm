<script setup>
import { usePage } from '@inertiajs/vue3';
import { X } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { useUser } from '@/lib';
import SubscribeForm from './SubscribeForm.vue';

// A quiet invitation in the corner after half a minute. Closing it is remembered.
const KEY = 'rsm-prompt-closed';
const page = usePage();
const user = useUser();
const due = ref(false);
const quiet = /^\/(basket|orders|login|register|forgot|reset|unsubscribe|contact)/;
const show = computed(() => due.value && !user.value && !quiet.test(page.url));
const dismiss = () => {
    due.value = false;
    try {
        localStorage.setItem(KEY, '1');
    } catch {
        /* private browsing: it stays closed for this visit */
    }
};
watch(() => page.props.flash?.success, (message) => message === 'You are subscribed.' && dismiss());
let timer;
onMounted(() => {
    let closed = false;
    try {
        closed = localStorage.getItem(KEY) === '1';
    } catch {
        /* storage unavailable */
    }
    if (!closed) timer = setTimeout(() => (due.value = true), 30000);
});
onBeforeUnmount(() => clearTimeout(timer));
</script>

<template>
    <aside v-if="show" class="fixed right-3 bottom-20 left-3 z-[35] bg-deep p-5 text-white shadow-2xl sm:left-auto sm:w-96 lg:right-6 lg:bottom-6 print:hidden" aria-label="Newsletter invitation">
        <button type="button" class="absolute top-2 right-2 grid size-9 place-items-center rounded-full hover:bg-white/10" aria-label="Close invitation" @click="dismiss"><X class="size-5" /></button>
        <h2 class="mb-1 pr-8 text-xl">The Sunday update</h2>
        <p class="mb-3 text-sm text-white/85">Event dates, new traders and specials by email.</p>
        <SubscribeForm stacked />
        <button type="button" class="mt-3 text-sm underline" @click="dismiss">No thanks</button>
    </aside>
</template>
