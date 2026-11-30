<script setup>
import { Link, usePage } from '@inertiajs/vue3';

// Grouped dashboard links, shared by the sidebar and the phone drawer.
defineProps({ groups: Array });
const page = usePage();
const active = (href) => {
    const url = page.url.split('?')[0];
    return href === '/admin' || href === '/trader' ? url === href : url === href || url.startsWith(href + '/');
};
</script>

<template>
    <nav aria-label="Dashboard" class="grid gap-5">
        <div v-for="group in groups" :key="group.title">
            <h2 class="mb-1 px-6 font-sans text-[0.625rem] font-bold tracking-[0.28em] text-white/55 uppercase">{{ group.title }}</h2>
            <ul>
                <li v-for="[name, href, icon] in group.links" :key="href">
                    <Link :href="href" :aria-current="active(href) ? 'page' : undefined" class="flex min-h-10 items-center gap-3 border-l-4 px-5 text-sm font-bold transition-colors"
                        :class="active(href) ? 'border-sun bg-white text-deep' : 'border-transparent text-white/85 hover:bg-white/10 hover:text-white'">
                        <component :is="icon" class="size-[18px] shrink-0" :stroke-width="1.6" :class="active(href) && 'text-clay'" aria-hidden="true" />{{ name }}
                    </Link>
                </li>
            </ul>
        </div>
    </nav>
</template>
