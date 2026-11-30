<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { CalendarPlus, ClipboardCheck, History, LayoutDashboard, Mail, Megaphone, MessageSquare, Newspaper, ReceiptText, Store, Ticket, Wallet } from '@lucide/vue';
import BarChart from '@/Components/BarChart.vue';
import DashHead from '@/Components/DashHead.vue';
import Stat from '@/Components/Stat.vue';
import { date, money, useUser } from '@/lib';

const props = defineProps({ stats: Object, nextMarket: String, weeks: Array, activity: Array });
const user = useUser();
const manager = ['super_admin', 'manager'].includes(user.value.role);
</script>

<template>
    <Head title="Dashboard" />
    <DashHead title="Market overview" :intro="nextMarket ? `Next market: ${date(nextMarket)}` : 'No upcoming market date is listed.'" :icon="LayoutDashboard">
        <Link href="/admin/manage/posts/create" class="btn btn-sm"><Newspaper class="size-4" />Write news</Link>
        <Link href="/admin/manage/events/create" class="btn btn-line btn-sm"><CalendarPlus class="size-4" />Add event</Link>
        <Link href="/admin/manage/announcements/create" class="btn btn-line btn-sm"><Megaphone class="size-4" />Announce</Link>
    </DashHead>
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <Stat label="Waiting for approval" :value="stats.approvals" :href="manager ? '/admin/approvals' : undefined" :icon="ClipboardCheck" :highlight="stats.approvals > 0" />
        <Stat label="Bookings for next market" :value="stats.next_bookings" :href="manager ? '/admin/bookings' : undefined" :icon="Ticket" />
        <Stat label="Open enquiries" :value="stats.enquiries" href="/admin/enquiries" :icon="MessageSquare" />
        <Stat label="Live trader stores" :value="stats.traders" :icon="Store" />
        <Stat label="Orders, last 30 days" :value="stats.orders" :href="manager ? '/admin/orders' : undefined" :icon="ReceiptText" />
        <Stat label="Email subscribers" :value="stats.subscribers" :href="manager ? '/admin/subscribers' : undefined" :icon="Mail" />
        <Stat v-if="stats.booking_income_cents !== null" label="Booking fees paid, 30 days" :value="money(stats.booking_income_cents)" :icon="Wallet" />
    </div>
    <div v-if="manager" class="mt-5 grid gap-5 xl:grid-cols-[3fr_2fr]">
        <section class="card min-w-0">
            <BarChart :data="weeks" caption="Shop order value, last 8 weeks" />
            <p v-if="!weeks.some((w) => w.value)" class="mt-2 text-sm text-quiet">No orders in this period yet.</p>
        </section>
        <section class="card">
            <h2 class="flex items-center gap-2 text-lg"><History class="size-5 text-clay" />Recent activity</h2>
            <ul class="mt-2"><li v-for="a in activity" :key="a.id" class="border-t border-soft py-2 text-sm"><strong>{{ a.action }}</strong><span class="block text-quiet">{{ a.who }}, {{ a.when }}</span></li></ul>
            <p v-if="!activity.length" class="mt-2 text-quiet">Nothing yet.</p>
        </section>
    </div>
</template>
