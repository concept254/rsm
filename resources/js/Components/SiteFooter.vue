<script setup>
import { Link } from '@inertiajs/vue3';
import { useSite } from '@/lib';
import SocialLinks from './SocialLinks.vue';
import SubscribeForm from './SubscribeForm.vue';

const site = useSite();
const columns = [
    ['Visit', [['The Market', '/the-market'], ['Eat and drink', '/food-and-entertainment'], ["What's on", '/events'], ['Gallery', '/gallery'], ['Market news', '/news'], ['Getting here', '/getting-here']]],
    ['Shop and trade', [['All traders', '/traders'], ['Products', '/shop'], ['Specials', '/specials'], ['New traders', '/new-traders'], ['Car boot sale', '/car-boot-sale'], ['Book a spot', '/bookings']]],
    ['About', [['Our story', '/about'], ['FAQs', '/faqs'], ['Charities', '/charities-we-support'], ['Contact us', '/contact'], ['Advertise with us', '/contact?topic=Advertising']]],
];
const tel = (value) => `tel:${String(value).replace(/\s/g, '')}`;
const year = new Date().getFullYear();
</script>

<template>
    <footer class="bg-deep pt-14 pb-28 text-white lg:pb-10 print:hidden">
        <div class="wrap grid gap-12 lg:grid-cols-[17rem_1fr] lg:gap-16">
            <div>
                <img src="/brand/badge-light.svg" alt="Rosebank Sunday Market" class="mb-5 size-28" width="112" height="112" loading="lazy" />
                <p class="font-display leading-relaxed">Craft, art, antiques and food, every Sunday on the Rosebank Mall rooftop. Trading for change.</p>
                <address class="mt-5 grid gap-1.5 text-sm text-white/80 not-italic">
                    <span>{{ site.address }}</span>
                    <span>{{ site.hours }}</span>
                    <span v-if="site.phone">Visitors <a class="underline hover:text-sun" :href="tel(site.phone)">{{ site.phone }}</a></span>
                    <span v-if="site.phone_traders">Traders <a class="underline hover:text-sun" :href="tel(site.phone_traders)">{{ site.phone_traders }}</a></span>
                    <a v-if="site.email" class="break-all underline hover:text-sun" :href="`mailto:${site.email}`">{{ site.email }}</a>
                </address>
            </div>
            <div>
                <div class="grid gap-4 xl:grid-cols-[11rem_1fr] xl:gap-8">
                    <h2 class="text-2xl xl:pt-2">Stay up to date</h2>
                    <SubscribeForm />
                </div>
                <div class="mt-10 grid grid-cols-2 gap-8 md:grid-cols-4">
                    <nav v-for="[title, links] in columns" :key="title" :aria-label="title">
                        <h2 class="mb-3 font-sans text-xs font-bold tracking-[0.24em] text-white/70 uppercase">{{ title }}</h2>
                        <ul class="grid gap-1">
                            <li v-for="[name, href] in links" :key="href"><Link :href="href" class="inline-block py-1 text-sm hover:text-sun">{{ name }}</Link></li>
                        </ul>
                    </nav>
                    <div>
                        <h2 class="mb-3 font-sans text-xs font-bold tracking-[0.24em] text-white/70 uppercase">Follow</h2>
                        <SocialLinks variant="list" tone="dark" class="text-sm" />
                    </div>
                </div>
                <div class="mt-10 flex flex-wrap gap-x-6 gap-y-2 border-t border-white/15 pt-5 text-sm text-white/70">
                    <Link href="/privacy-policy" class="hover:text-sun">Privacy policy</Link>
                    <Link href="/terms" class="hover:text-sun">Terms of use</Link>
                    <span class="sm:ml-auto">© {{ year }} Rosebank Sunday Market</span>
                </div>
            </div>
        </div>
    </footer>
</template>
