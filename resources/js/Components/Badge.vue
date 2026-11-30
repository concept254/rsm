<script setup>
import { label } from '@/lib';

defineProps({ value: String });
const colours = {
    approved: 'bg-[#dcebd5] text-[#27501f]', paid: 'bg-[#dcebd5] text-[#27501f]', collected: 'bg-[#dcebd5] text-[#27501f]', ready: 'bg-soft text-deep',
    pending: 'bg-[#f6e7c4] text-[#6b4a0b]', new: 'bg-[#f6e7c4] text-[#6b4a0b]', proof_uploaded: 'bg-[#f6e7c4] text-[#6b4a0b]', waitlisted: 'bg-[#e4e1ef] text-[#443a6b]',
    declined: 'bg-[#f4dcd8] text-[#7c2f27]', cancelled: 'bg-[#f4dcd8] text-[#7c2f27]', unpaid: 'bg-[#e9e9e6] text-[#444]',
};
</script>

<template>
    <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold whitespace-nowrap" :class="colours[value] || 'bg-[#e9e9e6]'">{{ label(value) }}</span>
</template>
