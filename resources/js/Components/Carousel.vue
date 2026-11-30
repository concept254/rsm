<script setup>
import { ArrowLeft, ArrowRight } from '@lucide/vue';
import { ref } from 'vue';

// A row that swipes on phones and steps with square arrows elsewhere. Children are <li>.
const props = defineProps({ count: Number, label: String });
const track = ref(null);
const current = ref(1);
const step = () => {
    const first = track.value.firstElementChild;
    return first ? first.getBoundingClientRect().width + parseFloat(getComputedStyle(track.value).columnGap || 0) : track.value.clientWidth;
};
const move = (by) => track.value.scrollBy({ left: by * step(), behavior: 'smooth' });
const onScroll = () => {
    const atEnd = track.value.scrollLeft + track.value.clientWidth >= track.value.scrollWidth - 4;
    current.value = atEnd && track.value.scrollLeft > 0 ? props.count : Math.round(track.value.scrollLeft / step()) + 1;
};
</script>

<template>
    <div role="group" :aria-label="label">
        <ul ref="track" class="scroll-x flex snap-x snap-mandatory gap-3 [&>li]:shrink-0 [&>li]:snap-start" tabindex="0" @scroll.passive="onScroll"><slot /></ul>
        <div class="mt-3 flex items-center justify-between">
            <p class="text-[0.6875rem] font-bold tracking-[0.2em] uppercase" aria-live="polite">{{ current }} of {{ count }}</p>
            <div class="flex">
                <button type="button" class="grid size-12 place-items-center bg-deep text-sun hover:bg-brand" aria-label="Previous" @click="move(-1)"><ArrowLeft class="size-5" /></button>
                <button type="button" class="grid size-12 place-items-center bg-deep text-sun hover:bg-brand" aria-label="Next" @click="move(1)"><ArrowRight class="size-5" /></button>
            </div>
        </div>
    </div>
</template>
