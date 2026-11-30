<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { LogIn, Map, Menu, Search, ShoppingBasket, User, X } from '@lucide/vue';
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import { basketCount, homeFor, useUser } from '@/lib';
import MenuPanel from './MenuPanel.vue';

// "open" pages start with the full side menu, which folds into the tool rail on scroll.
const props = defineProps({ open: Boolean });
const user = useUser();
const page = usePage();
const menu = ref(null);
const finder = ref(null);
const field = ref(null);
const term = ref('');
const atTop = ref(true);
const expanded = computed(() => props.open && atTop.value);
const path = computed(() => page.url.split('?')[0]);

const close = () => {
    menu.value?.close();
    finder.value?.close();
};
const openFinder = async () => {
    menu.value?.close();
    finder.value.showModal();
    await nextTick();
    field.value?.focus();
};
const search = () => {
    if (term.value.trim().length < 2) return;
    close();
    router.get('/search', { q: term.value.trim() });
};
// Two thresholds stop the menu flickering around a single point.
const onScroll = () => {
    if (window.scrollY > 60) atTop.value = false;
    else if (window.scrollY < 12) atTop.value = true;
};
let stop;
onMounted(() => {
    window.addEventListener('scroll', onScroll, { passive: true });
    stop = router.on('start', close);
    onScroll();
});
onBeforeUnmount(() => {
    window.removeEventListener('scroll', onScroll);
    stop?.();
});

const tools = computed(() => [
    { name: 'Search', icon: Search, action: openFinder },
    { name: 'Map', icon: Map, href: '/getting-here' },
    { name: 'Basket', icon: ShoppingBasket, href: '/basket', count: basketCount.value },
    { name: user.value ? 'Account' : 'Sign in', icon: user.value ? User : LogIn, href: homeFor(user.value) },
]);
</script>

<template>
    <!-- Full side menu, wide screens only. -->
    <div v-if="open" class="fixed top-0 left-0 z-[45] hidden max-h-dvh w-[15rem] overflow-y-auto bg-white shadow-[0_18px_36px_rgb(0_0_0/0.12)] transition-[translate,visibility] duration-300 lg:block print:!hidden"
        :class="expanded ? 'visible translate-x-0' : 'invisible -translate-x-full'">
        <Link href="/" class="mx-7 mt-4 mb-3 inline-block rounded-full">
            <img src="/brand/badge.svg" alt="Rosebank Sunday Market, home" class="size-20" width="80" height="80" />
        </Link>
        <MenuPanel @search="openFinder" />
    </div>

    <!-- Tool rail: down the left edge on wide screens, along the bottom on phones. -->
    <nav aria-label="Menu and tools" class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-5 bg-white pb-[env(safe-area-inset-bottom)] shadow-[0_0_28px_rgb(0_0_0/0.12)] lg:inset-x-auto lg:top-0 lg:bottom-0 lg:left-0 lg:flex lg:w-[5.5rem] lg:flex-col lg:overflow-y-auto lg:pb-0 print:hidden"
        :class="expanded && 'lg:invisible'">
        <button type="button" class="tile shrink-0 bg-deep text-white hover:bg-brand" aria-haspopup="dialog" @click="menu.showModal()">
            <Menu class="size-6" :stroke-width="1.5" aria-hidden="true" />Menu
        </button>
        <component :is="tool.href ? Link : 'button'" v-for="tool in tools" :key="tool.name" :href="tool.href" :type="tool.href ? undefined : 'button'" class="tile shrink-0 bg-white hover:bg-canvas"
            :aria-current="tool.href === path ? 'page' : undefined" :class="tool.href === path ? 'text-clay' : 'text-ink'" @click="tool.action?.()">
            <span class="relative">
                <component :is="tool.icon" class="size-6" :stroke-width="1.5" aria-hidden="true" />
                <span v-if="tool.count" class="absolute -top-2 -right-3 grid h-5 min-w-5 place-items-center rounded-full bg-sun px-1 text-[0.6875rem] tracking-normal text-deep">{{ tool.count }}<span class="sr-only"> items</span></span>
            </span>
            {{ tool.name }}
        </component>
        <Link href="/" class="mt-auto hidden justify-center py-4 lg:flex" aria-label="Rosebank Sunday Market, home"><img src="/brand/mark.svg" alt="" class="size-11" width="44" height="44" /></Link>
    </nav>

    <!-- Logo bar: phones always, wide screens on pages without the side menu. -->
    <header class="relative z-30 flex justify-center bg-white py-3 print:py-0" :class="open ? 'lg:hidden' : 'lg:justify-start lg:pl-[8.5rem]'">
        <Link href="/" class="rounded-full"><img src="/brand/badge.svg" alt="Rosebank Sunday Market, home" class="size-20" width="80" height="80" /></Link>
    </header>

    <dialog ref="menu" class="drawer m-0 h-dvh max-h-none w-[18rem] max-w-[86vw] overflow-y-auto bg-white text-ink shadow-2xl backdrop:bg-black/55" aria-label="Site menu" @click.self="menu.close()">
        <!-- Clicks inside the panel never reach the dialog itself, so only the backdrop closes it. -->
        <div class="min-h-full" @click="$event.target.closest('a') && close()">
            <div class="flex items-start justify-between">
                <button type="button" class="tile !h-[5.5rem] !w-[5.5rem] bg-deep text-white hover:bg-brand" autofocus @click="menu.close()"><X class="size-6" :stroke-width="1.5" aria-hidden="true" />Close</button>
                <Link href="/" class="m-2 rounded-full"><img src="/brand/badge.svg" alt="Home" class="size-[4.5rem]" width="72" height="72" /></Link>
            </div>
            <MenuPanel class="pt-5" @search="openFinder" />
        </div>
    </dialog>

    <dialog ref="finder" class="drawer m-0 h-auto max-h-dvh w-full max-w-none bg-white text-ink shadow-2xl backdrop:bg-black/55 lg:left-[5.5rem] lg:w-[34rem]" aria-labelledby="finder-title" @click.self="finder.close()">
        <div class="p-6 sm:p-10">
            <div class="mb-5 flex items-center justify-between gap-3">
                <h2 id="finder-title" class="text-2xl sm:text-3xl">Search the market</h2>
                <button type="button" class="grid size-11 shrink-0 place-items-center rounded-full hover:bg-canvas" aria-label="Close search" @click="finder.close()"><X class="size-6" /></button>
            </div>
            <form role="search" class="flex flex-col gap-3 sm:flex-row" @submit.prevent="search">
                <input ref="field" v-model="term" type="search" class="input !min-h-12" placeholder="Traders, products, news, events" aria-label="Search the market" minlength="2" />
                <button class="btn shrink-0"><Search class="size-4" aria-hidden="true" />Search</button>
            </form>
            <p class="eyebrow mt-8 mb-3">Popular</p>
            <ul class="flex flex-wrap gap-x-6 gap-y-3">
                <li v-for="[name, href] in [['Traders', '/traders'], ['Specials', '/specials'], ['Events', '/events'], ['Boot sale', '/car-boot-sale']]" :key="href">
                    <Link :href="href" class="mark" @click="close">{{ name }}</Link>
                </li>
            </ul>
        </div>
    </dialog>
</template>
