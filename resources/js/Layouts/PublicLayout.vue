<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { CalendarDays, Megaphone, PartyPopper, TriangleAlert, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import AdSlot from '@/Components/AdSlot.vue';
import SiteFooter from '@/Components/SiteFooter.vue';
import SiteHeader from '@/Components/SiteHeader.vue';
import SubscribePrompt from '@/Components/SubscribePrompt.vue';
import Toasts from '@/Components/Toasts.vue';

const page = usePage();
const hidden = ref([]);
const notices = computed(() => (page.props.announcements ?? []).filter((n) => !hidden.value.includes(n.id)));
const icons = { event: CalendarDays, holiday: PartyPopper, alert: TriangleAlert, notice: Megaphone };
const colours = { alert: 'bg-[#7c2f27] text-white', holiday: 'bg-sun text-deep', event: 'bg-clay text-white', notice: 'bg-deep text-white' };
// Pages that begin with a large photo header start with the full side menu open.
const heroPages = ['Home', 'Content', 'Story', 'Guide', 'Charities', 'Traders', 'Shop', 'Specials', 'News', 'Events', 'Gallery', 'Contact', 'SearchResults'];
const open = computed(() => heroPages.includes(page.component));
</script>

<template>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[70] focus:bg-sun focus:px-4 focus:py-2 focus:font-bold focus:text-deep">Skip to content</a>
    <SiteHeader :key="String(open)" :open="open" />
    <div class="lg:pl-[5.5rem] print:!pl-0">
        <div v-for="notice in notices" :key="notice.id" class="text-sm print:hidden" :class="colours[notice.type] || colours.notice">
            <div class="wrap flex items-center gap-3 py-2" :class="open && 'lg:!pl-44'">
                <component :is="icons[notice.type] || Megaphone" class="size-5 shrink-0" aria-hidden="true" />
                <p class="grow"><strong>{{ notice.title }}.</strong> {{ notice.message }}
                    <component :is="notice.link_url?.startsWith('/') ? Link : 'a'" v-if="notice.link_url" :href="notice.link_url" class="font-bold underline">Read more</component></p>
                <button type="button" class="grid size-8 shrink-0 place-items-center rounded-full hover:bg-black/15" :aria-label="`Dismiss ${notice.title}`" @click="hidden.push(notice.id)"><X class="size-4" /></button>
            </div>
        </div>
        <main id="main" class="min-h-[60vh]" :class="!open && 'bg-canvas'"><slot /></main>
        <AdSlot placement="footer" paid-only />
        <SiteFooter />
    </div>
    <SubscribePrompt />
    <Toasts />
</template>
