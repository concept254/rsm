<script setup>
import { siFacebook, siInstagram, siTiktok, siWhatsapp, siX, siYoutube } from 'simple-icons';
import { computed } from 'vue';
import { useSite } from '@/lib';

// Only the networks with an address saved under Settings are shown.
const props = defineProps({
    variant: { type: String, default: 'icons' }, // icons, or list (icon and name)
    tone: { type: String, default: 'light' }, // light for pale backgrounds, dark for charcoal
    small: Boolean, // one tight row, for the side menu
});
const site = useSite();
const networks = [['facebook', siFacebook], ['instagram', siInstagram], ['tiktok', siTiktok], ['x', siX], ['youtube', siYoutube], ['whatsapp', siWhatsapp]];
const links = computed(() => networks.filter(([key]) => site.value[key]).map(([key, icon]) => ({
    key, icon, href: key === 'whatsapp' ? `https://wa.me/${site.value.whatsapp.replace(/\D/g, '')}` : site.value[key],
})));
</script>

<template>
    <ul v-if="links.length" class="flex" :class="variant === 'list' ? 'flex-col gap-1' : small ? 'flex-wrap gap-1' : 'flex-wrap gap-2'" aria-label="Follow the market">
        <li v-for="link in links" :key="link.key">
            <a :href="link.href" target="_blank" rel="noopener" :aria-label="`${link.icon.title} (opens in a new tab)`" :title="link.icon.title" class="transition-colors"
                :class="[variant === 'list' ? 'flex min-h-10 items-center gap-4 font-bold' : ['grid place-items-center rounded-full', small ? 'size-8' : 'size-9'],
                    variant === 'list' ? (tone === 'dark' ? 'hover:text-sun' : 'hover:text-clay') : tone === 'dark' ? 'bg-white/10 text-white hover:bg-sun hover:text-deep' : 'bg-deep text-white hover:bg-clay']">
                <svg viewBox="0 0 24 24" class="size-4 shrink-0" fill="currentColor" aria-hidden="true"><path :d="link.icon.path" /></svg>
                <span v-if="variant === 'list'">{{ link.icon.title }}</span>
            </a>
        </li>
    </ul>
</template>
