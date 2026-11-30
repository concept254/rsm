<script setup>
import { computed, ref } from 'vue';
import { money } from '@/lib';

// One series, so the heading names it and no legend is needed.
const props = defineProps({ data: Array, caption: String });
const active = ref(null);
const max = computed(() => Math.max(...props.data.map((d) => d.value), 1));
const best = computed(() => props.data.findIndex((d) => d.value === max.value));
const labelled = (i) => active.value === i || (active.value === null && (i === best.value || i === props.data.length - 1) && props.data[i].value > 0);
</script>

<template>
    <figure>
        <figcaption class="font-display text-lg font-bold">{{ caption }}</figcaption>
        <div class="mt-3 flex h-48 items-stretch gap-0.5 border-b border-[#bbb7af]" @mouseleave="active = null">
            <button v-for="(d, i) in data" :key="d.label" type="button" class="flex min-w-0 flex-1 flex-col items-center justify-end" :aria-label="`Week of ${d.label}: ${money(d.value)}`"
                @mouseenter="active = i" @focus="active = i" @blur="active = null" @click="active = i">
                <span class="mb-1 h-4 text-xs font-semibold whitespace-nowrap">{{ labelled(i) ? money(d.value) : '' }}</span>
                <span class="w-full max-w-10 rounded-t" :class="active === i ? 'bg-deep' : 'bg-clay'" :style="{ height: d.value ? `${Math.max((d.value / max) * 82, 2)}%` : '0' }"></span>
            </button>
        </div>
        <div class="mt-1 flex gap-0.5 text-center text-[11px] text-quiet"><span v-for="(d, i) in data" :key="d.label" class="flex min-w-0 flex-1 justify-center whitespace-nowrap" :class="(data.length - 1 - i) % 2 && 'max-sm:invisible'">{{ d.label }}</span></div>
        <details class="mt-3 text-sm">
            <summary class="cursor-pointer font-semibold">Show as a table</summary>
            <table class="mt-2 w-full text-left"><thead><tr><th scope="col">Week starting</th><th scope="col" class="text-right">Value</th></tr></thead>
                <tbody><tr v-for="d in data" :key="d.label" class="border-t border-soft"><td>{{ d.label }}</td><td class="text-right tabular-nums">{{ money(d.value) }}</td></tr></tbody></table>
        </details>
    </figure>
</template>
