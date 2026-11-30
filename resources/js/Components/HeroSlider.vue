<script setup>
import { Link } from '@inertiajs/vue3';
import { CalendarDays, ChevronLeft, ChevronRight, Pause, Play } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { date, useSite } from '@/lib';

// A large photo with a gold panel laid over it. The "aside" slot holds this week's picks.
const props = defineProps({ slides: Array, nextMarket: Object });
const site = useSite();
const list = computed(() => (props.slides?.length ? props.slides : [{ id: 0, title: 'Discover something new every Sunday', cta_label: 'Browse traders', cta_url: '/traders' }]));
const current = ref(0);
const playing = ref(true);
const hover = ref(false);
const loaded = reactive({});
const failed = reactive({});

// Own image first, then the online fallback, then the artwork shipped with the site.
const sources = (slide, i) => [slide.image, site.value.hero_fallback_url, `/images/hero-${(i % 3) + 1}.svg`].filter(Boolean);
const source = (slide, i) => sources(slide, i)[failed[slide.id] || 0];
const next = () => (current.value = (current.value + 1) % list.value.length);
const previous = () => (current.value = (current.value - 1 + list.value.length) % list.value.length);

let timer;
let startX = null;
const swipe = (event) => {
    const moved = event.changedTouches[0].clientX - startX;
    if (Math.abs(moved) > 50) moved < 0 ? next() : previous();
};
onMounted(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) playing.value = false;
    timer = setInterval(() => playing.value && !hover.value && !document.hidden && next(), 6500);
});
onBeforeUnmount(() => clearInterval(timer));
const tag = (url) => (url?.startsWith('/') ? Link : 'a');
</script>

<template>
    <div class="grid lg:grid-cols-[1fr_14rem] lg:p-3 lg:pb-0 lg:pr-0 xl:grid-cols-[1fr_16rem]">
        <section class="relative min-w-0" aria-roledescription="carousel" aria-label="Market highlights"
            @mouseenter="hover = true" @mouseleave="hover = false" @focusin="hover = true" @focusout="hover = false"
            @touchstart.passive="startX = $event.touches[0].clientX" @touchend.passive="swipe">
            <div class="relative isolate h-72 overflow-hidden bg-brand sm:h-96 lg:h-full lg:min-h-[38rem]">
                <div v-for="(slide, i) in list" :key="slide.id" class="absolute inset-0 transition-opacity duration-700" :class="i === current ? 'opacity-100' : 'opacity-0'">
                    <img :key="source(slide, i)" :src="source(slide, i)" alt="" class="h-full w-full object-cover"
                        :loading="i === 0 ? 'eager' : 'lazy'" @load="loaded[slide.id] = true" @error="failed[slide.id] = (failed[slide.id] || 0) + 1" />
                </div>
                <div v-if="!loaded[list[current]?.id]" class="absolute top-1/2 left-1/2 size-10 -translate-1/2 animate-spin rounded-full border-4 border-white/30 border-t-white lg:left-1/4" role="status"><span class="sr-only">Loading photo</span></div>
            </div>
            <div class="relative z-10 mx-3 -mt-14 flex flex-col bg-sun text-deep lg:absolute lg:inset-y-4 lg:right-4 lg:m-0 lg:w-[23rem] xl:w-[27rem]">
                <div class="grid grow content-center">
                    <div v-for="(slide, i) in list" :key="slide.id" class="col-start-1 row-start-1 self-center p-6 pb-4 transition-opacity duration-500 sm:p-10 sm:pb-6" :class="i === current ? 'opacity-100' : 'invisible opacity-0'" :aria-hidden="i !== current">
                        <p class="eyebrow !text-ink">Every Sunday in Rosebank</p>
                        <component :is="i === 0 ? 'h1' : 'h2'" class="mt-3 text-3xl uppercase sm:text-4xl lg:text-3xl xl:text-4xl">{{ slide.title }}</component>
                        <p v-if="slide.subtitle" class="mt-4">{{ slide.subtitle }}</p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <component :is="tag(slide.cta_url)" v-if="slide.cta_label && slide.cta_url" :href="slide.cta_url" class="btn hover:!bg-brand">{{ slide.cta_label }}</component>
                            <component :is="tag(slide.cta2_url)" v-if="slide.cta2_label && slide.cta2_url" :href="slide.cta2_url" class="btn btn-line">{{ slide.cta2_label }}</component>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2 px-4 pb-3 sm:px-8 sm:pb-5">
                    <Link v-if="nextMarket" href="/events" class="inline-flex min-h-9 items-center gap-2 text-sm font-bold underline-offset-4 hover:underline">
                        <CalendarDays class="size-4" aria-hidden="true" />Next market: {{ date(nextMarket.date, { day: 'numeric', month: 'long' }) }}
                    </Link>
                    <div v-if="list.length > 1" class="ml-auto flex items-center">
                        <button type="button" class="grid size-9 place-items-center rounded-full hover:bg-black/10" aria-label="Previous slide" @click="previous"><ChevronLeft class="size-5" /></button>
                        <button v-for="(slide, i) in list" :key="slide.id" type="button" class="grid size-6 place-items-center" :aria-label="`Show slide ${i + 1}`" :aria-current="i === current" @click="current = i">
                            <span class="size-2.5 rounded-full border border-deep" :class="i === current && 'bg-deep'"></span>
                        </button>
                        <button type="button" class="grid size-9 place-items-center rounded-full hover:bg-black/10" aria-label="Next slide" @click="next"><ChevronRight class="size-5" /></button>
                        <button type="button" class="grid size-9 place-items-center rounded-full hover:bg-black/10" :aria-label="playing ? 'Pause slideshow' : 'Play slideshow'" @click="playing = !playing">
                            <component :is="playing ? Pause : Play" class="size-4" />
                        </button>
                    </div>
                </div>
            </div>
        </section>
        <slot name="aside" />
    </div>
</template>
