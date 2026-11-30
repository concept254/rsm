<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, CalendarDays, CalendarPlus, Clock, MapPin } from '@lucide/vue';
import AdSlot from '@/Components/AdSlot.vue';
import RichText from '@/Components/RichText.vue';
import SmartImage from '@/Components/SmartImage.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';
import { date, time, useSite } from '@/lib';

const props = defineProps({ event: Object });
const site = useSite();

// Builds a calendar file in the browser so visitors can save the date.
const save = () => {
    const clean = (v) => String(v || '').replace(/[\;,]/g, '\\$&').replace(/\r?\n/g, '\\n');
    const stamp = (v) => v.replace(/[-:]/g, '') + '00';
    const lines = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Rosebank Sunday Market//EN', 'BEGIN:VEVENT', `UID:event-${props.event.id}@rosebanksundaymarket`,
        `DTSTAMP:${stamp(props.event.starts_at)}`, `DTSTART;TZID=Africa/Johannesburg:${stamp(props.event.starts_at)}`,
        props.event.ends_at ? `DTEND;TZID=Africa/Johannesburg:${stamp(props.event.ends_at)}` : null,
        `SUMMARY:${clean(props.event.title)}`, `LOCATION:${clean(props.event.location || site.value.address)}`, `DESCRIPTION:${clean(props.event.summary)}`, 'END:VEVENT', 'END:VCALENDAR'];
    const url = URL.createObjectURL(new Blob([lines.filter(Boolean).join('\r\n')], { type: 'text/calendar' }));
    const link = Object.assign(document.createElement('a'), { href: url, download: `${props.event.slug}.ics` });
    link.click();
    URL.revokeObjectURL(url);
};
</script>

<template>
    <Head :title="event.title" />
    <div class="wrap grid gap-10 py-10 lg:grid-cols-[1fr_18rem]">
        <article class="min-w-0">
            <Link href="/events" class="inline-flex items-center gap-1 font-semibold text-clay underline"><ArrowLeft class="size-4" />Calendar</Link>
            <p class="date-block mt-6 !flex w-max text-sm font-bold">{{ date(event.starts_at, { weekday: 'long', day: 'numeric', month: 'long' }) }}</p>
            <h1 class="mt-4 text-3xl md:text-5xl">{{ event.title }}</h1>
            <p v-if="event.summary" class="mt-2 text-lg">{{ event.summary }}</p>
            <SmartImage :src="event.image" :alt="event.title" :icon="CalendarDays" class="my-5 aspect-video rounded-2xl" />
            <RichText :text="event.description" />
        </article>
        <aside class="grid content-start gap-4">
            <div class="grid gap-3 bg-canvas p-6">
                <p class="flex gap-2"><CalendarDays class="size-5 shrink-0 text-clay" />{{ date(event.starts_at, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) }}</p>
                <p v-if="time(event.starts_at)" class="flex gap-2"><Clock class="size-5 shrink-0 text-clay" />{{ time(event.starts_at) }}<template v-if="event.ends_at && time(event.ends_at)"> to {{ time(event.ends_at) }}</template></p>
                <p class="flex gap-2"><MapPin class="size-5 shrink-0 text-clay" />{{ event.location || site.address }}</p>
                <button type="button" class="btn" @click="save"><CalendarPlus class="size-5" />Add to my calendar</button>
            </div>
            <AdSlot placement="sidebar" tall />
        </aside>
    </div>
    <SubscribeBand title="Never miss out on events" text="Get updates on the latest events from the market." />
</template>
