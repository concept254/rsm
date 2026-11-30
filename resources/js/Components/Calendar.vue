<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import { date, time } from '@/lib';

const props = defineProps({ month: String, events: Array, marketDays: Array });
const pad = (n) => String(n).padStart(2, '0');
const iso = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
const first = computed(() => new Date(`${props.month}-01T00:00`));
const title = computed(() => first.value.toLocaleDateString('en-ZA', { month: 'long', year: 'numeric' }));
const today = iso(new Date());
const selected = ref(null);
watch(() => props.month, () => (selected.value = null));

const cells = computed(() => {
    const start = first.value;
    const blanks = (start.getDay() + 6) % 7; // weeks start on Monday
    const length = new Date(start.getFullYear(), start.getMonth() + 1, 0).getDate();
    const days = Array.from({ length }, (_, i) => {
        const key = `${props.month}-${pad(i + 1)}`;
        return {
            key, number: i + 1,
            market: props.marketDays.find((m) => m.date === key),
            events: props.events.filter((e) => e.starts_at.slice(0, 10) <= key && (e.ends_at || e.starts_at).slice(0, 10) >= key),
        };
    });
    return [...Array(blanks).fill(null), ...days];
});
const shown = computed(() => cells.value.find((c) => c?.key === selected.value));
const go = (offset) => {
    const d = new Date(first.value.getFullYear(), first.value.getMonth() + offset, 1);
    // Keeps any date filter chosen above the cards.
    router.get('/events', { ...Object.fromEntries(new URLSearchParams(window.location.search)), month: iso(d).slice(0, 7) }, { preserveScroll: true, preserveState: true });
};
const colour = (type) => ({ holiday: 'bg-sun text-[#1d1d1b]', boot_sale: 'bg-deep text-white' })[type] || 'bg-clay text-white';
</script>

<template>
    <div class="card !p-3 sm:!p-5">
        <div class="mb-3 flex items-center justify-between">
            <button type="button" class="btn btn-line btn-sm" aria-label="Previous month" @click="go(-1)"><ChevronLeft class="size-5" /></button>
            <h2 class="text-xl sm:text-2xl" aria-live="polite">{{ title }}</h2>
            <button type="button" class="btn btn-line btn-sm" aria-label="Next month" @click="go(1)"><ChevronRight class="size-5" /></button>
        </div>
        <div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-quiet">
            <span v-for="d in ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']" :key="d" class="py-1">{{ d }}</span>
        </div>
        <div class="grid grid-cols-7 gap-1">
            <template v-for="(cell, i) in cells" :key="cell?.key ?? `blank-${i}`">
                <span v-if="!cell"></span>
                <button v-else type="button" class="flex min-h-12 min-w-0 flex-col items-center gap-1 rounded-lg border-2 p-1 text-sm sm:min-h-20 sm:items-stretch sm:text-left"
                    :class="[cell.market?.is_open ? 'bg-soft' : 'bg-canvas', selected === cell.key ? 'border-ink' : cell.key === today ? 'border-sun' : 'border-transparent']"
                    :aria-pressed="selected === cell.key" :aria-label="`${date(cell.key)}${cell.market?.is_open ? ', market day' : ''}${cell.events.length ? ', ' + cell.events.map((e) => e.title).join(', ') : ''}`"
                    @click="selected = cell.key">
                    <strong>{{ cell.number }}</strong>
                    <span class="flex gap-0.5 sm:hidden"><i v-for="e in cell.events.slice(0, 3)" :key="e.id" class="size-1.5 rounded-full" :class="colour(e.type)"></i></span>
                    <span v-for="e in cell.events.slice(0, 2)" :key="'t' + e.id" class="hidden truncate rounded px-1 text-xs sm:block" :class="colour(e.type)">{{ e.title }}</span>
                </button>
            </template>
        </div>
        <ul class="mt-3 flex flex-wrap gap-4 text-xs">
            <li class="flex items-center gap-1.5"><i class="size-3 rounded bg-soft ring-1 ring-brand"></i>Market day</li>
            <li class="flex items-center gap-1.5"><i class="size-3 rounded bg-clay"></i>Event</li>
            <li class="flex items-center gap-1.5"><i class="size-3 rounded bg-sun"></i>Holiday</li>
        </ul>
        <div v-if="shown" class="mt-4 rounded-xl bg-canvas p-4" aria-live="polite">
            <h3>{{ date(shown.key, { weekday: 'long', day: 'numeric', month: 'long' }) }}</h3>
            <p v-if="shown.market">{{ shown.market.is_open ? 'The market is open.' : 'The market is closed.' }} {{ shown.market.has_boot_sale ? 'Includes a car boot sale.' : '' }} {{ shown.market.notes }}</p>
            <ul>
                <li v-for="e in shown.events" :key="e.id"><Link :href="`/events/${e.slug}`" class="font-semibold underline">{{ e.title }}</Link> {{ time(e.starts_at) }}</li>
            </ul>
            <p v-if="!shown.market && !shown.events.length" class="text-quiet">Nothing planned.</p>
        </div>
    </div>
</template>
