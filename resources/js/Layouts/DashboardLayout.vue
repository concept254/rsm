<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { Bell, CalendarCheck, CalendarDays, Car, ClipboardCheck, ExternalLink, FileText, HandHeart, Images, LayoutDashboard, LogOut, Mail, Megaphone, Menu, MessageSquare, Newspaper, Package, Percent, Presentation, ReceiptText, Settings, Store, Ticket, User, Users, X } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import DashNav from '@/Components/DashNav.vue';
import Toasts from '@/Components/Toasts.vue';
import { label, useUser } from '@/lib';

const page = usePage();
const user = useUser();
const admin = ['super_admin', 'manager'];
const office = [...admin, 'staff'];

const groups = computed(() => {
    const role = user.value?.role;
    if (role === 'trader') {
        return [
            { title: 'My shop', links: [['Overview', '/trader', LayoutDashboard], ['My store', '/trader/manage/stores', Store], ['Products', '/trader/manage/products', Package], ['Specials', '/trader/manage/specials', Percent], ['Photos', '/trader/manage/gallery', Images]] },
            { title: 'Market day', links: [['Orders', '/trader/orders', ReceiptText], ['Bookings', '/bookings', Ticket]] },
            { title: 'Me', links: [['Account', '/account', User]] },
        ];
    }
    if (role === 'customer') {
        return [{ title: 'My market', links: [['My account', '/account', User], ['Boot sale booking', '/bookings', Car], ['Become a trader', '/apply', Store]] }];
    }
    return [
        { title: 'Today', links: [['Overview', '/admin', LayoutDashboard, office], ['Approvals', '/admin/approvals', ClipboardCheck, admin], ['Bookings', '/admin/bookings', Ticket, admin], ['Orders', '/admin/orders', ReceiptText, admin], ['Enquiries', '/admin/enquiries', MessageSquare, office]] },
        { title: 'Website', links: [['News', '/admin/manage/posts', Newspaper, office], ['Events', '/admin/manage/events', CalendarDays, office], ['Announcements', '/admin/manage/announcements', Bell, office], ['Gallery', '/admin/manage/gallery', Images, office], ['Slideshow', '/admin/manage/slides', Presentation, admin], ['Pages', '/admin/manage/pages', FileText, admin]] },
        { title: 'Marketplace', links: [['Market Sundays', '/admin/manage/market-days', CalendarCheck, admin], ['Stores', '/admin/manage/stores', Store, admin], ['Products', '/admin/manage/products', Package, admin], ['Specials', '/admin/manage/specials', Percent, admin], ['Advertising', '/admin/manage/ads', Megaphone, admin], ['Charities', '/admin/manage/charities', HandHeart, admin]] },
        { title: 'People and system', links: [['Users and staff', '/admin/manage/users', Users, ['super_admin']], ['Subscribers', '/admin/subscribers', Mail, admin], ['Settings', '/admin/settings', Settings, ['super_admin']], ['My profile', '/account', User, office]] },
    ].map((g) => ({ ...g, links: g.links.filter((l) => l[3].includes(role)) })).filter((g) => g.links.length);
});

// The top bar names the area you are in.
const place = computed(() => {
    const url = page.url.split('?')[0];
    const matches = groups.value.flatMap((g) => g.links.map(([name, href]) => ({ group: g.title, name, href }))).filter((l) => url === l.href || url.startsWith(l.href + '/'));
    return matches.sort((a, b) => b.href.length - a.href.length)[0];
});
const initials = computed(() => (user.value?.name || '').split(/\s+/).slice(0, 2).map((w) => w.charAt(0)).join('').toUpperCase());

const drawer = ref(null);
let stop;
onMounted(() => (stop = router.on('start', () => drawer.value?.close())));
onBeforeUnmount(() => stop?.());
</script>

<template>
    <div class="dash min-h-screen bg-canvas lg:grid lg:grid-cols-[16rem_1fr]">
        <div class="on-dark hidden bg-deep text-white lg:sticky lg:top-0 lg:block lg:h-screen lg:overflow-y-auto print:!hidden">
            <Link href="/" class="flex justify-center py-6" aria-label="Back to the website"><img src="/brand/badge-light.svg" alt="" class="size-24" width="96" height="96" /></Link>
            <DashNav :groups="groups" class="pb-8" />
        </div>
        <div class="min-w-0">
            <header class="sticky top-0 z-40 flex h-16 items-center gap-3 border-b border-soft bg-white pr-3 sm:pr-6 print:hidden">
                <button type="button" class="tile !h-16 !w-16 shrink-0 !gap-1 bg-deep text-white lg:!hidden" aria-haspopup="dialog" @click="drawer.showModal()"><Menu class="size-5" aria-hidden="true" />Menu</button>
                <p class="min-w-0 grow leading-tight lg:pl-8">
                    <span class="eyebrow block truncate !text-[0.625rem]">{{ place?.group || 'Dashboard' }}</span>
                    <span class="block truncate font-display">{{ place?.name || 'Rosebank Sunday Market' }}</span>
                </p>
                <Link href="/" class="btn btn-line btn-sm max-sm:!hidden"><ExternalLink class="size-4" aria-hidden="true" />View website</Link>
                <Link href="/account" class="flex items-center gap-2.5" aria-label="My account">
                    <span class="grid size-10 place-items-center rounded-full bg-sun text-sm font-bold text-deep" aria-hidden="true">{{ initials }}</span>
                    <span class="hidden leading-tight md:block"><strong class="block text-sm">{{ user?.name }}</strong><span class="text-xs text-quiet">{{ label(user?.role) }}</span></span>
                </Link>
                <Link href="/logout" method="post" as="button" class="grid size-10 shrink-0 place-items-center rounded-full hover:bg-canvas" aria-label="Sign out" title="Sign out"><LogOut class="size-5" /></Link>
            </header>
            <main class="min-w-0 p-4 pb-20 sm:p-6 lg:p-8"><slot /></main>
        </div>
        <dialog ref="drawer" class="drawer on-dark m-0 h-dvh max-h-none w-[17rem] max-w-[86vw] overflow-y-auto bg-deep text-white backdrop:bg-black/55" aria-label="Dashboard menu" @click.self="drawer.close()">
            <div class="min-h-full pb-6" @click="$event.target.closest('a') && drawer.close()">
                <div class="flex items-center justify-between">
                    <button type="button" class="tile !h-16 !w-16 bg-white !text-deep" autofocus @click="drawer.close()"><X class="size-5" aria-hidden="true" />Close</button>
                    <img src="/brand/badge-light.svg" alt="" class="mr-3 size-14" width="56" height="56" />
                </div>
                <DashNav :groups="groups" class="mt-5" />
                <Link href="/" class="mt-6 flex items-center gap-3 border-t border-white/15 px-6 pt-4 text-sm font-bold"><ExternalLink class="size-[18px]" />View website</Link>
            </div>
        </dialog>
    </div>
    <Toasts />
</template>
