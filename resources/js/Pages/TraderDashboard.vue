<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Clock, ExternalLink, ImagePlus, LayoutDashboard, Package, Percent, Plus, ReceiptText, Ticket, TriangleAlert, Wallet } from '@lucide/vue';
import Badge from '@/Components/Badge.vue';
import BookingSummary from '@/Components/BookingSummary.vue';
import DashHead from '@/Components/DashHead.vue';
import Stat from '@/Components/Stat.vue';
import { money, useUser } from '@/lib';

defineProps({ store: Object, stats: Object, low: Array, bookings: Array });
const user = useUser();
</script>

<template>
    <Head title="Trader dashboard" />
    <DashHead :title="`Hello, ${user.name.split(' ')[0]}`" :intro="store?.name" :icon="LayoutDashboard">
        <Link v-if="store?.status === 'approved'" :href="`/traders/${store.slug}`" class="btn btn-line btn-sm"><ExternalLink class="size-4" />View my store</Link>
    </DashHead>
    <div v-if="!store" class="card grid justify-items-start gap-3"><p>Set up your store to start adding products.</p><Link href="/trader/manage/stores/create" class="btn">Set up my store</Link></div>
    <template v-else>
        <div v-if="store.status !== 'approved'" class="mb-4 flex flex-wrap items-center gap-3 rounded-2xl bg-soft p-4">
            <Badge :value="store.status" />
            <p class="grow">{{ store.status === 'pending' ? 'Your store is waiting for approval. Complete your profile and add products while you wait.' : 'Your store was not approved. Update it to send it for review again.' }} {{ store.review_note }}</p>
            <Link :href="`/trader/manage/stores/${store.id}/edit`" class="btn btn-sm">Edit store</Link>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <Stat label="Order items to fulfil" :value="stats.open_items" href="/trader/orders" :icon="ReceiptText" :highlight="stats.open_items > 0" />
            <Stat label="Collected sales" :value="money(stats.sales_cents)" :icon="Wallet" />
            <Stat label="Products" :value="stats.products" href="/trader/manage/products" :icon="Package" />
            <Stat label="Awaiting approval" :value="stats.waiting" :icon="Clock" />
        </div>
        <div class="mt-5 flex flex-wrap gap-2">
            <Link href="/trader/manage/products/create" class="btn"><Plus class="size-4" />Add product</Link>
            <Link href="/trader/manage/specials/create" class="btn btn-sun"><Percent class="size-4" />Promote a special</Link>
            <Link href="/trader/manage/gallery/create" class="btn btn-line"><ImagePlus class="size-4" />Add photo</Link>
            <Link href="/bookings" class="btn btn-line"><Ticket class="size-4" />Book a stall</Link>
        </div>
        <div class="mt-5 grid gap-5 xl:grid-cols-2">
            <section class="card">
                <h2 class="flex items-center gap-2 text-xl"><TriangleAlert class="size-5 text-clay" />Running low</h2>
                <ul class="mt-2"><li v-for="p in low" :key="p.id" class="flex justify-between border-t border-soft py-2"><Link :href="`/trader/manage/products/${p.id}/edit`" class="underline">{{ p.name }}</Link><span>{{ p.stock }} left</span></li></ul>
                <p v-if="!low.length" class="mt-2 text-quiet">All products have stock.</p>
            </section>
            <section class="card">
                <h2 class="flex items-center gap-2 text-xl"><Ticket class="size-5 text-clay" />Recent bookings</h2>
                <ul class="mt-2"><li v-for="b in bookings" :key="b.id" class="border-t border-soft py-3"><BookingSummary :booking="b" /></li></ul>
                <p v-if="!bookings.length" class="mt-2 text-quiet">No bookings yet.</p>
            </section>
        </div>
    </template>
</template>
