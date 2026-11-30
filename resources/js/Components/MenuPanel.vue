<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { LogIn, Map, Search, ShoppingBasket, User } from '@lucide/vue';
import { computed } from 'vue';
import { basketCount, homeFor, useUser } from '@/lib';
import SocialLinks from './SocialLinks.vue';

// The open side menu: shown at the top of the main pages and from the Menu tile.
defineEmits(['search']);
const user = useUser();
const page = usePage();
const primary = [['The Market', '/the-market'], ["What's On", '/events'], ['Eat & Drink', '/food-and-entertainment'], ['Traders', '/traders'], ['Shopping', '/shop'], ['Boot Sale', '/car-boot-sale']];
const secondary = [['Our story', '/about'], ['New traders', '/new-traders'], ['Specials', '/specials'], ['Charities', '/charities-we-support'], ['News', '/news'], ['FAQs', '/faqs'], ['Gallery', '/gallery'], ['Getting here', '/getting-here'], ['Contact', '/contact']];
const path = computed(() => page.url.split('?')[0]);
const active = (href) => path.value === href || path.value.startsWith(href + '/');
</script>

<template>
    <div class="flex flex-col">
        <nav aria-label="Main" class="px-7">
            <ul class="grid">
                <li v-for="[name, href] in primary" :key="href">
                    <Link :href="href" :aria-current="active(href) ? 'page' : undefined" class="inline-block py-[5px] text-xs font-bold tracking-[0.2em] uppercase underline decoration-[6px] underline-offset-[3px] transition-colors"
                        :class="active(href) ? 'decoration-sun' : 'decoration-transparent hover:decoration-soft'" style="text-decoration-skip-ink: none">{{ name }}</Link>
                </li>
            </ul>
            <ul class="mt-3 grid grid-flow-col grid-cols-2 grid-rows-5 gap-x-3">
                <li v-for="[name, href] in secondary" :key="href">
                    <Link :href="href" :aria-current="active(href) ? 'page' : undefined" class="inline-block py-[2px] text-[0.8125rem] underline decoration-4 underline-offset-2 hover:text-clay"
                        :class="active(href) ? 'text-ink decoration-sun' : 'text-quiet decoration-transparent'" style="text-decoration-skip-ink: none">{{ name }}</Link>
                </li>
            </ul>
        </nav>
        <div class="mt-3 grid grid-cols-4 border-t border-soft px-2">
            <button type="button" class="tile !h-16 !tracking-normal hover:text-clay" aria-label="Search" @click="$emit('search')"><Search class="size-5" :stroke-width="1.5" aria-hidden="true" /><span aria-hidden="true">Search</span></button>
            <Link href="/getting-here" class="tile !h-16 !tracking-normal hover:text-clay"><Map class="size-5" :stroke-width="1.5" aria-hidden="true" />Map</Link>
            <Link href="/basket" class="tile !h-16 !tracking-normal hover:text-clay">
                <span class="relative"><ShoppingBasket class="size-5" :stroke-width="1.5" aria-hidden="true" />
                    <span v-if="basketCount" class="absolute -top-2 -right-3 grid h-4 min-w-4 place-items-center rounded-full bg-sun px-1 text-[0.625rem] text-deep">{{ basketCount }}<span class="sr-only"> items</span></span></span>
                Basket
            </Link>
            <Link :href="homeFor(user)" class="tile !h-16 !tracking-normal hover:text-clay"><component :is="user ? User : LogIn" class="size-5" :stroke-width="1.5" aria-hidden="true" />{{ user ? 'Account' : 'Sign in' }}</Link>
        </div>
        <SocialLinks small class="justify-center px-2 pt-1 pb-3" />
    </div>
</template>
