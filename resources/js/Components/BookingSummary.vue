<script setup>
import { date, money } from '@/lib';
import Badge from './Badge.vue';

defineProps({ booking: Object });
</script>

<template>
    <div class="flex flex-wrap items-start justify-between gap-2">
        <div>
            <strong class="block">{{ date(booking.date) }}, {{ booking.type }}</strong>
            <span class="text-sm text-quiet">{{ booking.reference }}, {{ money(booking.amount_cents) }}<template v-if="booking.extra_tables">, {{ booking.extra_tables }} extra table(s)</template></span>
            <span v-if="booking.note" class="block text-sm">{{ booking.note }}</span>
        </div>
        <div class="flex gap-1.5"><Badge :value="booking.status" /><Badge :value="booking.payment_status" /></div>
    </div>
</template>
