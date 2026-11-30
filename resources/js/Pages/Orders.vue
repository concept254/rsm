<script setup>
import { Head, router } from '@inertiajs/vue3';
import { Mail, Phone, ReceiptText } from '@lucide/vue';
import Badge from '@/Components/Badge.vue';
import DashHead from '@/Components/DashHead.vue';
import EmptyState from '@/Components/EmptyState.vue';
import Pagination from '@/Components/Pagination.vue';
import { date, label, money } from '@/lib';

const props = defineProps({ area: String, orders: Object });
const update = (item, event) => {
    const status = event.target.value;
    if (status === 'cancelled' && !window.confirm('Cancel this item? The stock is returned and it cannot be reopened.')) {
        event.target.value = item.status;
        return;
    }
    router.patch(`/${props.area}/order-items/${item.id}`, { status }, { preserveScroll: true, onError: () => (event.target.value = item.status) });
};
</script>

<template>
    <Head title="Orders" />
    <DashHead title="Orders" :intro="area === 'trader' ? 'Items shoppers ordered from your store. Payment is taken at collection.' : 'Every order across all stores.'" :icon="ReceiptText" />
    <EmptyState v-if="!orders.data.length" text="No orders yet." />
    <div v-for="order in orders.data" :key="order.id" class="card mb-3">
        <div class="flex flex-wrap justify-between gap-2">
            <div><strong class="font-display text-lg">{{ order.reference }}</strong><span class="block text-sm text-quiet">Placed {{ date(order.placed) }}. Collect {{ date(order.collect) }}.</span></div>
            <div class="text-sm"><strong class="block">{{ order.name }}</strong>
                <a :href="`tel:${order.phone}`" class="mr-3 inline-flex items-center gap-1 underline"><Phone class="size-3.5" />{{ order.phone }}</a>
                <a :href="`mailto:${order.email}`" class="inline-flex items-center gap-1 underline"><Mail class="size-3.5" />{{ order.email }}</a></div>
        </div>
        <p v-if="order.notes" class="mt-2 rounded-lg bg-canvas p-2 text-sm">{{ order.notes }}</p>
        <ul class="mt-2">
            <li v-for="item in order.items" :key="item.id" class="flex flex-wrap items-center gap-3 border-t border-soft py-2">
                <span class="min-w-40 grow">{{ item.quantity }} × {{ item.name }}<span v-if="area === 'admin'" class="block text-sm text-quiet">{{ item.store }}</span></span>
                <span>{{ money(item.price_cents * item.quantity) }}</span>
                <Badge :value="item.status" />
                <select v-if="item.status !== 'cancelled'" class="input !min-h-9 !w-auto !py-1 text-sm" :value="item.status" :aria-label="`Status of ${item.name}`" @change="update(item, $event)">
                    <option v-for="s in ['new', 'ready', 'collected', 'cancelled']" :key="s" :value="s">{{ label(s) }}</option>
                </select>
            </li>
        </ul>
        <p class="text-right font-bold">{{ money(order.total_cents) }}</p>
    </div>
    <Pagination :data="orders" />
</template>
