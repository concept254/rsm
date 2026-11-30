<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { CircleCheck, Printer } from '@lucide/vue';
import Badge from '@/Components/Badge.vue';
import { date, money } from '@/lib';

defineProps({ order: Object });
const print = () => window.print();
</script>

<template>
    <Head :title="`Order ${order.reference}`" />
    <div class="wrap !max-w-3xl pt-16 pb-10">
        <div class="card">
            <h1 class="flex items-center gap-2 text-2xl md:text-3xl"><CircleCheck class="size-8 text-clay" />Order {{ order.reference }}</h1>
            <p class="mt-2">Collect on {{ date(order.collect, { weekday: 'long', day: 'numeric', month: 'long' }) }} and pay each trader at their stall. Save or print this page.</p>
            <ul class="mt-4 divide-y divide-soft">
                <li v-for="item in order.items" :key="item.id" class="flex flex-wrap items-center justify-between gap-2 py-3">
                    <span><strong>{{ item.quantity }} × {{ item.name }}</strong><span class="block text-sm text-quiet">{{ item.store }}</span></span>
                    <span class="flex items-center gap-2"><Badge :value="item.status" />{{ money(item.price_cents * item.quantity) }}</span>
                </li>
            </ul>
            <p class="mt-2 flex justify-between border-t-2 border-ink pt-3 text-xl font-bold"><span>Total to pay</span><span>{{ money(order.total_cents) }}</span></p>
            <div class="mt-5 flex flex-wrap gap-3 print:hidden">
                <button type="button" class="btn" @click="print"><Printer class="size-4" />Print</button>
                <Link href="/shop" class="btn btn-line">Keep shopping</Link>
            </div>
        </div>
    </div>
</template>
