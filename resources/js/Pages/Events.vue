<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { CalendarDays, Check, ChevronDown } from '@lucide/vue';
import { reactive, ref, watch } from 'vue';
import AdSlot from '@/Components/AdSlot.vue';
import Calendar from '@/Components/Calendar.vue';
import EmptyState from '@/Components/EmptyState.vue';
import EventCard from '@/Components/EventCard.vue';
import EventList from '@/Components/EventList.vue';
import PageHead from '@/Components/PageHead.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';

const props = defineProps({ month: String, events: Array, marketDays: Array, upcoming: Array, filters: Object, listing: Object });
const form = reactive({ ...props.filters });
const picking = ref(props.filters.when === 'dates');
const busy = ref(false);
watch(() => props.filters, (value) => {
    Object.assign(form, value);
    picking.value = value.when === 'dates';
});
const periods = [['', 'Any time'], ['week', 'This week'], ['sunday', 'This Sunday'], ['month', 'This month']];

const apply = (extra = {}) => {
    const query = { month: props.month, when: form.when, type: form.type, ...extra };
    if (query.when === 'dates') Object.assign(query, { from: form.from, to: form.to });
    router.get('/events', Object.fromEntries(Object.entries(query).filter(([, v]) => v)), {
        preserveState: true, preserveScroll: true, onStart: () => (busy.value = true), onFinish: () => (busy.value = false),
    });
};
const choose = (when) => {
    form.when = when;
    picking.value = false;
    apply();
};
const chooseDates = () => {
    form.when = 'dates';
    apply();
};
const toCalendar = () => document.getElementById('calendar').scrollIntoView({ behavior: 'smooth' });
</script>

<template>
    <Head title="What's on" />
    <PageHead title="What's on" eyebrow="Plan your Sunday" intro="Market Sundays, performances, car boot sales and holidays." :icon="CalendarDays" :image="listing.items.find((e) => e.image)?.image" :art="3">
        <div class="mt-6 grid max-w-2xl justify-items-start gap-3">
            <div class="grid w-full grid-cols-2 gap-px sm:flex sm:flex-wrap" role="group" aria-label="When">
                <button v-for="[value, name] in periods" :key="value" type="button" class="chip" :aria-pressed="(form.when || '') === value" @click="choose(value)">
                    {{ name }}<span class="chip-radio" aria-hidden="true"><Check class="size-3" :class="(form.when || '') !== value && 'opacity-0'" /></span>
                </button>
                <button type="button" class="chip" :aria-pressed="form.when === 'dates'" :aria-expanded="picking" @click="picking = !picking">
                    Select dates<span class="chip-radio" aria-hidden="true"><Check class="size-3" :class="form.when !== 'dates' && 'opacity-0'" /></span>
                </button>
            </div>
            <form v-if="picking" class="flex flex-wrap items-end gap-3 bg-black/55 p-4 backdrop-blur-sm" @submit.prevent="chooseDates">
                <label class="text-sm font-bold">From<input v-model="form.from" type="date" class="input mt-1 block" required /></label>
                <label class="text-sm font-bold">To<input v-model="form.to" type="date" class="input mt-1 block" :min="form.from" /></label>
                <button class="btn btn-sun">Show events</button>
            </form>
            <label class="chip relative !pr-0">
                <span class="sr-only">Type of event</span>
                <select v-model="form.type" class="min-h-12 appearance-none bg-transparent pr-10 text-[0.6875rem] font-bold tracking-[0.18em] uppercase [&>option]:text-ink" @change="apply()">
                    <option value="">Everything</option><option value="event">Events</option><option value="market">Market days</option><option value="boot_sale">Car boot sales</option><option value="holiday">Holidays</option>
                </select>
                <ChevronDown class="pointer-events-none absolute right-3 size-4 text-sun" aria-hidden="true" />
            </label>
            <button type="button" class="flex min-h-10 items-center gap-2 text-xs font-bold tracking-[0.18em] text-sun uppercase hover:underline" @click="toCalendar"><CalendarDays class="size-5" aria-hidden="true" />View the calendar</button>
        </div>
    </PageHead>
    <div class="wrap relative z-10 pt-8 pb-6 lg:-mt-16 lg:pt-0" :class="busy && 'opacity-60'" aria-live="polite">
        <div v-if="listing.items.length" class="grid-cards"><EventCard v-for="e in listing.items" :key="e.id" :event="e" /></div>
        <EmptyState v-else text="Nothing is listed for those dates. The market still opens every Sunday unless a notice says otherwise.">
            <button type="button" class="btn btn-sm" @click="((form.type = ''), choose(''))">Show everything coming up</button>
        </EmptyState>
        <div v-if="listing.total > listing.items.length" class="mt-10 text-center">
            <button type="button" class="btn !min-w-64" :disabled="busy" @click="apply({ all: 1 })">Show all {{ listing.total }} items</button>
        </div>
    </div>
    <AdSlot placement="directory" />
    <section id="calendar" class="scroll-mt-4 py-10">
        <div class="wrap">
            <h2 class="mb-6 text-3xl lg:text-4xl">Market calendar</h2>
            <div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
                <Calendar :month="month" :events="events" :market-days="marketDays" class="min-w-0 self-start !bg-canvas" />
                <aside class="grid content-start gap-3">
                    <h3 class="text-xl">Coming up</h3>
                    <EventList v-if="upcoming.length" :events="upcoming" class="[&_a]:!bg-canvas" />
                    <p v-else class="text-quiet">No upcoming events yet.</p>
                    <AdSlot placement="sidebar" tall />
                </aside>
            </div>
        </div>
    </section>
    <SubscribeBand title="Never miss out on events" text="Get updates on the latest events from the market." />
</template>
