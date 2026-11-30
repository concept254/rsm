<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { Banknote, Check, FileCheck, Ticket, X } from '@lucide/vue';
import BookingSummary from '@/Components/BookingSummary.vue';
import DashHead from '@/Components/DashHead.vue';
import EmptyState from '@/Components/EmptyState.vue';
import Pagination from '@/Components/Pagination.vue';
import { label } from '@/lib';

defineProps({ status: String, bookings: Object });
const update = (booking, data, question) => (!question || window.confirm(question)) && router.patch(`/admin/bookings/${booking.id}`, data, { preserveScroll: true });
</script>

<template>
    <Head title="Bookings" />
    <DashHead title="Bookings" intro="Check payments and confirm spaces." :icon="Ticket">
        <Link v-for="s in ['', 'pending', 'approved', 'declined', 'cancelled']" :key="s" :href="s ? `/admin/bookings?status=${s}` : '/admin/bookings'" class="btn btn-sm" :class="status === s ? '' : 'btn-line'">{{ s ? label(s) : 'All' }}</Link>
    </DashHead>
    <EmptyState v-if="!bookings.data.length" text="No bookings here." />
    <div v-for="b in bookings.data" :key="b.id" class="card mb-3">
        <BookingSummary :booking="b" />
        <p v-if="b.trader" class="mt-2 text-sm"><strong>{{ b.trader.store || b.trader.name }}</strong><template v-if="b.trader.store">, {{ b.trader.name }}</template> <a v-if="b.trader.phone" :href="`tel:${b.trader.phone}`" class="underline">{{ b.trader.phone }}</a></p>
        <div class="mt-3 flex flex-wrap gap-2">
            <a v-if="b.has_proof" :href="`/bookings/${b.id}/proof`" class="btn btn-line btn-sm"><FileCheck class="size-4" />Proof of payment</a>
            <template v-if="b.status !== 'cancelled'">
                <button v-if="b.status !== 'approved'" type="button" class="btn btn-sm" @click="update(b, { status: 'approved' })"><Check class="size-4" />Approve</button>
                <button v-if="b.payment_status !== 'paid'" type="button" class="btn btn-sun btn-sm" @click="update(b, { payment_status: 'paid' })"><Banknote class="size-4" />Mark paid</button>
                <button v-else type="button" class="btn btn-line btn-sm" @click="update(b, { payment_status: 'unpaid' }, 'Mark this booking as unpaid?')">Mark unpaid</button>
                <button v-if="b.status === 'pending'" type="button" class="btn btn-danger btn-sm" @click="update(b, { status: 'declined' }, 'Decline this booking?')"><X class="size-4" />Decline</button>
                <button v-if="b.status === 'approved'" type="button" class="btn btn-danger btn-sm" @click="update(b, { status: 'cancelled' }, 'Cancel this booking?')">Cancel</button>
            </template>
        </div>
    </div>
    <Pagination :data="bookings" />
</template>
