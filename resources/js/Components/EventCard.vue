<script setup>
import { Link } from '@inertiajs/vue3';
import { CalendarDays, Car, PartyPopper, Store } from '@lucide/vue';
import { computed } from 'vue';
import { date, time } from '@/lib';
import SmartImage from './SmartImage.vue';

const props = defineProps({ event: Object });
const kinds = { event: [null, CalendarDays], market: ['Market day', Store], boot_sale: ['Boot sale', Car], holiday: ['Holiday', PartyPopper] };
const kind = computed(() => kinds[props.event.type] || kinds.event);
const days = computed(() => {
    const { starts_at: from, ends_at: to } = props.event;
    return to && to.slice(0, 10) !== from.slice(0, 10) ? [from, to] : [from];
});
</script>

<template>
    <Link :href="`/events/${event.slug}`" class="group flex flex-col bg-white">
        <div class="relative">
            <SmartImage :src="event.image" :alt="event.title" :icon="kind[1]" class="aspect-[4/3]" />
            <span v-if="kind[0]" class="tag">{{ kind[0] }}</span>
            <p class="date-block absolute -bottom-6 left-3">
                <template v-for="(day, i) in days" :key="day">
                    <span v-if="i" aria-hidden="true">—</span><span v-if="i" class="sr-only">to</span>
                    <span class="grid min-w-8 justify-items-center">
                        <strong class="font-display text-lg leading-tight font-normal">{{ date(day, { day: '2-digit' }) }}</strong>
                        <span class="text-[0.625rem] font-bold tracking-[0.12em] uppercase">{{ date(day, { month: 'short' }) }}</span>
                    </span>
                </template>
            </p>
        </div>
        <div class="flex grow flex-col items-start px-4 pt-11 pb-3">
            <p class="text-xs font-bold text-clay">{{ date(event.starts_at, { weekday: 'long' }) }} {{ time(event.starts_at) }}</p>
            <h3 class="mt-1 text-xl">{{ event.title }}</h3>
            <p v-if="event.summary" class="mt-2 line-clamp-3 text-sm text-quiet">{{ event.summary }}</p>
            <span class="mark mt-3 group-hover:decoration-clay">View event</span>
        </div>
    </Link>
</template>
