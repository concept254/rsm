<script setup>
import { Link } from '@inertiajs/vue3';
import { date, time } from '@/lib';

defineProps({ events: Array });
</script>

<template>
    <ul class="grid gap-2">
        <li v-for="event in events" :key="event.id">
            <Link :href="`/events/${event.slug}`" class="group flex items-center gap-4 rounded-2xl bg-white p-3 hover:bg-soft">
                <span class="grid size-16 shrink-0 place-content-center rounded-xl text-center leading-tight" :class="event.type === 'holiday' ? 'bg-sun' : 'bg-brand text-white group-hover:bg-clay'">
                    <strong class="font-display text-2xl">{{ date(event.starts_at, { day: 'numeric' }) }}</strong>
                    <span class="text-xs">{{ date(event.starts_at, { month: 'short' }) }}</span>
                </span>
                <span><strong class="block">{{ event.title }}</strong>
                    <span class="text-sm text-quiet">{{ date(event.starts_at, { weekday: 'long' }) }} {{ time(event.starts_at) }} {{ event.location }}</span></span>
            </Link>
        </li>
    </ul>
</template>
